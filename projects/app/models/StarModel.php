<?php
/*
Категория отеля

drop table star;
CREATE TABLE `star` (
  `id` int(11) NOT NULL,
   `name` varchar(256) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

insert into id values('star', 1);


*/

	
class StarModel extends Base_SimpleModel{

	public function __construct(){
		$this->table = 'star';
		$this->whereFields = ['id', 'acmd'];
	}

	protected function prepareObject($obj){
		ML::prepareFields($obj, ['name']);
		return $obj;
	}
	
	protected function prepareData($data){
		if(! empty($data['name'])){
			$name = json_decode($data['name']);
			$data['name_ru'] = $name->ru; 
		}
        return $data;
	}

}

