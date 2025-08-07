<?php
/*
Страны

CREATE TABLE `cms` (
  `id` int(11) NOT NULL,
  `status` enum('public','locked') NOT NULL DEFAULT 'public',
  `ctime` datetime NOT NULL,
  `mtime` datetime NOT NULL,
  `type` int(11) NOT NULL,
  `date` date NOT NULL,
  `header` varchar(256) DEFAULT NULL,
  `teaser` text,
  `content` text,
  `gallery` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8
insert into id values('cms', 1);


*/
	
class CmsModel extends Base_SimpleModel{

	// type  - пока только один для раздела "события""
	const EVENTS = 1;

	const PUBLIC = 'public';
	const LOCKED = 'locked';

	static $STATUS = [
		'public'=>'Опубликовано',
		'locked'=>'Скрыто'
	];

	public function __construct(){
		$this->table = 'cms';
		$this->whereFields = ['id', 'type', 'status', 'section'];
		$this->sort = 'date desc';
	}

	protected function prepareObject($obj){
		$dt = $this->datetime();
		$obj->_date = $dt->date_db2ui($obj->date);
		$obj->_ctime = $dt->db2ui($obj->ctime);
		$obj->_mtime = $dt->db2ui($obj->mtime);
		$obj->_status = self::$STATUS[$obj->status];
		$obj->_gallery = [];
		if($obj->gallery){
			$media = $this->model()->media();
			$obj->_gallery  =  json_decode($obj->gallery);
			foreach($obj->_gallery as $p)
				$p->_img = $p->img ?  $media->getInfo($p->img)->url : null;
		}
		return $obj;
	}
	
	protected function prepareData($data){
		$data['type'] = self::EVENTS;
		$data['section'] = $data['section'];
		if(! empty($data['date']))
			$data['date'] = $this->datetime()->date_ui2db($data['date']);
		return  $data;
	}
	


}
