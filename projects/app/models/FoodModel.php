<?php
/*
Питание

drop table food;
CREATE TABLE `food` (
  `id` int(11) NOT NULL,
  `code` varchar(3) NOT NULL,
  `name` varchar(256) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8

insert into id values('food', 1);


*/

	
class FoodModel extends Base_SimpleModel{
   

	public function __construct(){
		$this->table = 'food';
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

