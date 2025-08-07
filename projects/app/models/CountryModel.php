<?php
/*
Страны

drop table country;
CREATE TABLE `country` (
  `id` int(11) NOT NULL,
  `name` varchar(256) NOT NULL,
  visa boolean not null default 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8

insert into id values('country', 1);


*/
	
class CountryModel extends Base_SimpleModel{

	public function __construct(){
		$this->table = 'country';
		$this->whereFields = ['id', 'visa'];
		$this->sort = 'name_ru asc';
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
