<?php
/*
Хранилище файлов.
Храним все файлы подряд, не разделяя по типу и назначению.

Имя файла = его код в 16-ом представлении, 6 цифр (16 млн файлов).
Файлы разложены по директориям, имя директории  = две hex цифры (256 поддиректорий)
2 уровня директорий  = 65536 директорий

CREATE TABLE `media` (
  `id` int PRIMARY KEY,
  `name` varchar(256) UNIQUE NOT NULL,
  `type` enum('', 'SightModel', 'TargetModel', 'TourModel') not null default '',
  `size` bigint NOT NULL,
  `mtime` datetime NOT NULL,
  `link` varchar(256) default NULL,
  `resize` tinyint default 1 comment '0 - не надо, 1 - надо, от 2 до 5 - кол-во попыток с ошибкой'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

cd htdocs
mkdir  media
chmod g+w media

*/

class MediaModel extends Base_Model{

    const TYPE_DEFAULT = '';
    const TYPE_SIGHT   = 'SightModel';
    const TYPE_TARGET  = 'TargetModel';
    const TYPE_TOUR    = 'TourModel';

	public function __construct(){
		$conf = Zend_Registry::get('config');
		$this->path = $conf->path->media;
		$this->url  = $conf->url->media;
	}

	public function upload($name, $ext){
		$ft = new Zend_File_Transfer_Adapter_Http();
		$ft->addValidator('Count',false, array('min'=>1, 'max'=>1))
            ->addValidator('Size',false,array('max' => 1024*1024 * 5))
            ->addValidator('Extension',false, array('extension' => $ext));
		$ft->setOptions(array('useByteString' => false));
		$fname = $ft->getFileName($name);
		// проверка типа
		if(! $ft->receive()){
			$messages = implode("; ", $ft->getMessages());
			throw new Base_ModelException("Невозможно загрузить файл: ".$messages);
		}
		return $this->add($fname);
	}

	/**
	* Добавить новый файл
	* @param string $file исходный файл во временной папке
	*/
	public function add($file, $link = null){
		// получаем размер
		$size = filesize($file);
		if($size === FALSE)
			throw new Exception('Can`t get filesize: '.$file);
		// получаем тип
		$type = pathinfo($file, PATHINFO_EXTENSION);
		if($type == '')
			throw new Exception('Can`t get extension: '.$file);
		$type = strtolower($type);
		if($type == 'jpeg')
			$type = 'jpg';
		// генерим новое имя
		$id = $this->model()->id()->nextval('media');
		// преобразуем в hex и меняем порядок цифр на обратный 
		$name = strrev(dechex($id));
		// выравниваем нулями справа до 6 цифр 
		for($i = strlen($name); $i < 6; $i++) $name .= '0';

		$name = $name.'.'.$type;
		$info = $this->getInfo($name);
		
		// добавляем запись в базу
		$now = $this->now();
		$data = array(
			'id'    => $id,
			'name'  => $name,
			'size'  => $size,
			'mtime' => $now,
			'link'  => $link
		);
		$db = $this->db();
		$db->beginTransaction();
		try{
			$db->insert('media', $data);
			$this->moveFile($file, $info->path);
			$db->commit();
			return $info;
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}	
	}

	public function getInfo($name, $prefix = null){
		$tree = preg_replace('/^(..)(..)/', '$1/$2/', $name);
		return (object)array(
			'name' => $name,
			'path' => $this->path . ($prefix ?: '') . $tree,
			'url'  => $this->url  . ($prefix ?: '') . $tree,
		);
	}

    public function getResizedInfoUrl($name, $sizes) {
	    $img  = $this->getByName($name) ?: (object)['resize' => 1];
	    $info = [self::TYPE_DEFAULT => $this->getInfo($name)->url];
	    foreach ($sizes as $route => $size) {
	        $routes = explode(',', $route);
	        foreach ($routes as $r) {
                // ресайза еще не было или он был с ошибками - используем основное изображение, иначе измененное.
                $info[$r] = $this->getInfo($name, $img->resize ? null : self::getResizedPath(self::getMainRoute($route), $size))->url;
            }
        }
	    return $info;
    }

	private static function moveFile($srcFile, $dstFile){
		$path  = pathinfo($dstFile, PATHINFO_DIRNAME);
		if(! file_exists($path)){
			if(! mkdir($path, 0777, true))
				throw new Exception("Can't create dir: $path");
		}
		if(! rename($srcFile, $dstFile))
			throw new Exception('Can`t rename file: '.$srcFile.' -> '.$dstFile);
	}

	public function link($db, $link, $img){
		$db->update('media', ['link'=>null], $db->quoteInto('link=?', $link));
		if(! empty($img))
			$db->update('media', ['link'=>$link], $db->quoteInto('name=?', $img));
	}

    public function setType($img, $type) {
        if(! empty($img)) {
            $db = $this->db();
            $db->update('media', ['type' => $type, 'resize' => 1], $db->quoteInto('name=?', $img));
        }
    }

    public function getResizable($limit, $offset) {
        return $this->db()
            ->select()
            ->from('media')
            ->where('resize between 1 and 4') // делаем не более 5 попыток ресайза
            ->order('resize')
            ->limit($limit, $offset)
            ->query()
            ->fetchAll(Zend_Db::FETCH_OBJ);
    }

    private function setResizeResult($name, $result) {
        $db = $this->db();
        $db->update('media', ['resize' => $result], $db->quoteInto('name=?', $name));
    }

    public static function getResizedPath($route, $size) {
	    return "{$route}/{$size[0]}_{$size[1]}/";
    }

    public function resize($img) {
	    $name       = $img->name;
        $mediaClass = $img->type;
        if ($mediaClass !== self::TYPE_DEFAULT) {
            $tmp = tempnam($this->path, "{$name}.");
            try {
                $routes = (new ReflectionClass($mediaClass))->getConstants()['IMAGE_SIZE'];
                foreach ($routes as $route => $size) {
                    $fname = $this->getInfo($name)->path;
                    if (is_file($fname)) {
                        $resizer = new ImageResize_ImageResize($fname);
                        $t_w = $size[0]; $t_h = $size[1];
                        $s_w = $resizer->getSourceWidth();
                        $s_h = $resizer->getSourceHeight();
                        $ratio = $s_w / $s_h;
                        if ($s_w > $s_h) {
                            $image = $resizer->resize($t_h * $ratio, $t_h         );
                        } else {
                            $image = $resizer->resize($t_w         , $t_w / $ratio);
                        }
                        $image->save($tmp, null, null, 0644);
                        self::moveFile($tmp, $this->getInfo($name, self::getResizedPath(self::getMainRoute($route), $size))->path);
                    }
                }
            } catch(Exception $ex) {
                $this->setResizeResult($name, $img->resize + 1);
                @unlink($tmp);
                throw $ex;
            }
        }
        $this->setResizeResult($name, 0);
    }

    private static function getMainRoute($routes) {
	    return explode(',', $routes)[0];
    }

    public function getByName($name) {
	    return $this->db()
            ->select()
            ->from('media')
            ->where('name = ?', $name)
            ->query()
            ->fetch(Zend_Db::FETCH_OBJ);
    }

}
