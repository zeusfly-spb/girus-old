<?php
/*
Направления

drop table target;
CREATE TABLE `target` (
  `id` int(11) NOT NULL,
  `name` varchar(256) NOT NULL,
  `img` varchar(16) DEFAULT NULL,
  `top` boolean NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8

insert into id values('target', 0);


*/

	
class RegionModel extends Base_SimpleModel{

	public function __construct(){
		$this->table = 'region';
		$this->whereFields = ['id'];
		$this->sort = 'id asc';
	}

	protected function prepareObject($obj){
		ML::prepareFields($obj, ['name', 'info']);
		$media = $this->model()->media();
		$obj->_img = $obj->img ?  $media->getInfo($obj->img)->url : null;

		return $obj;
	}

	protected function prepareData($vals){
		$data = [];
		if(! empty($vals['link']))
			$data['link'] = Base_Translit::seolink($vals['link']);
		if(! empty($vals['name'])){
			$data['name'] = $vals['name'];
			$name = json_decode($vals['name']);
			$data['name_ru'] = $name->ru; 
		}
		if(! empty($vals['img']))
			$data['img'] = $vals['img'];
		if(! empty($vals['info']))
			$data['info'] = $vals['info'];
        return $data;
	}

}

