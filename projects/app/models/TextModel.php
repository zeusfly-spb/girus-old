<?php
/*
Достопримечательности

drop table txt;


CREATE TABLE txt (
  id  varchar(256) NOT NULL,
  lang varchar(3) NOT NULL,
  txt text NOT NULL,
  mtime datetime not null,
  muser integer not null,  
  PRIMARY KEY (id, lang)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;




*/


class TextModel extends Base_Model{

    const ALL_LANG = 'all';
    const DEFAULT_LANG = 'ru';
	static $LANG = [self::DEFAULT_LANG, 'en', 'es', 'fr', 'it', 'de', 'ch'];

	public function __construct(){
		//
	}
	private $index;
	public function getIndex(){
		if(empty($this->index))
			$this->index = LangFile::readLangFile();
		return $this->index;
	}

	public function getTexts($keys, $langs){

		//$l = array_flip($langs);
		//print_r($l); die();

		$db = $this->db();
		$select = $db->select()->from('txt', ['id','lang', 'txt']);
		//$key = array_shift($keys);
		//$select->where('id like ?', $key.'%');
		//foreach($keys as $key)
		// $select->orWhere('id like ?', $key.'%');
		$select->where('lang in (?)', $langs);
		$like = [];
		foreach($keys as $key)
			$like[] = $db->quoteInto('id like ?', $key.'%');
		$like = '('.implode(') OR (', $like).')';
		$select->where($like);		
		//echo '<pre>';echo $select;echo '</pre>';
		$list = $select->query()->fetchAll(Zend_Db::FETCH_OBJ);
		
		$res = [];
		foreach($list as $l){
			if(empty($res[$l->id]))
				$res[$l->id] = [];
			$res[$l->id][$l->lang] = $l->txt;
		}
		return $res;
	}

	public function updateIndexStat($index){
		
		$stat = $this->db()
			->select()
			->distinct()
			->from('txt',  ['id', 'lang'])
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);

		$counts = [];
		foreach(self::$LANG as $l) $counts[$l] = 0;
		foreach ($index as $l){
			$l->lang = $counts;
			$l->total = 0;
		}
		foreach ($index as $l){
			if($l->type	 == 'list')
				continue;
			$l->total = 1;
			$p = $l->keys;
			array_pop($p);
			while(count($p)){
				$k = implode('-', $p);
				$index[$k]->total++;
				array_pop($p);
			}

		}
		foreach ($stat as $l){
			
			if(! isset($counts[$l->lang])){
				// язык отключен
				continue;
			}
			if(! isset($index[$l->id])){
				// ключ не используется
				continue;
			}
			$r = $index[$l->id];
			
			$p = $r->keys;
			while(count($p)){
				$k = implode('-', $p);
				$index[$k]->lang[$l->lang]++;
				array_pop($p);
			}
		}
		
	}

	public function get($id){
		$list = $this->db()
			->select()
			->from('txt')
			->where('id=?', $id)
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);
		$res = [];
		foreach(self::$LANG as $l) $res[$l] = '';
		foreach($list as $l) $res[$l->lang] = $l->txt;
		return (object)$res;
	}
	public function save($id, $vals, $user_id){
		//print_r($vals);
		$db = $this->db();
		$db->beginTransaction();	
		try{
			$db->delete('txt', $db->quoteInto('id=?', $id));
			foreach(self::$LANG as $lang)
				if(! empty($vals[$lang]))
					$db->insert('txt', [
						'id' => $id,
						'lang' => $lang,
						'txt' => $vals[$lang],
						'mtime' => $this->now(),
						'muser' => $user_id,
					]);
			$db->commit();
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
	}
	// подгрузка новых ключей
	public function autoInit(){

		$list = $this->db()
			->select()
			->distinct()
			->from('txt',  ['id'])
			->where("lang='ru'")
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);
		$exists  = [];
		foreach($list as $l)
			$exists[$l->id] = true;
		//print_r($exists);
		$index = $this->getIndex();
		foreach ($index as $key => $value){
			if(! empty($exists[$key]))
				continue;
			if(! in_array($value->type, ['string', 'text']))
				continue;
			$text = $value->name;
			echo "add $key=>$text\n";
			$this->save($key, ['ru' => $text], 0);
		}


		//print_r($index);

		
	}

}

class LangFile{

	public static function readLangFile(){
		$conf = Zend_Registry::get('config');
		$file = $conf->path->models.'/lang.txt';

		
		$text = file_get_contents($file);
		$lines = explode("\n", $text);
		$index = [];
		$p = null;
		foreach ($lines as $line){
			//echo "$line\n";
			$r = self::parseLine($line);
			if($r === null) continue;
			// начинается с 0, 
			if($p == null){
				self::check($r->level == 0);
				$r->keys = [$r->key];
				$r->names = [$r->name];
			}else{
				$r->keys = $p->keys;
				$r->names = $p->names;
				if($r->level <= $p->level){
					// тот же или меньший уровень
					if($p->type === null)
						$p->type = $r->keys[0] == 'number' ? 'number' : 'string';
					for($i = $p->level; $i >= $r->level; $i--){
						array_pop($r->keys);
						array_pop($r->names);
					}
				}else{
					// углубление на 1 уровень
					self::check($r->level == $p->level+1, "Level error");
					self::check($p->type === null, "childs on text none");
					$p->type = "list";
				}
				$r->keys[] = $r->key;
				$r->names[] = $r->name;

				self::check(count($r->keys) == $r->level+1, "childs on text none");
			}
			$r->id = implode('-', $r->keys);
			$index[$r->id] = $r;
			$p = $r;
		}
		self::check($p != null, "Empty file");
		if($p->type === null)
			$p->type = 'string';
		return $index;
	}

	private static function parseLine($line){
		if(preg_match('/^\s*#/', $line))
			return null;
		if(trim($line) == '')
			return null;
		

		$rex = '/^(\t*)([a-zA-Z][a-zA-Z0-9]+)\s*:\s*(\S.*?\S)\s*(text|months|wdays|seasons)?\s*$/u';
		if(preg_match($rex, $line, $match)){
			list($_, $level, $key, $name) = $match;
			$type = count($match) > 4 ? $match[4] : null;
			$level = strlen($level);
			return (object)[
				'level' =>$level, 
				'key'   =>$key, 
				'name'  =>$name, 
				'type' =>$type, 
			];
		}

		self::check(false, "Invalid line: '$line'");
	}
	
	private static function check($value, $msg = "invalid file"){
		if(! $value) throw new Exception($msg);
		
	}
}