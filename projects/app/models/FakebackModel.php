<?php
/*
Фейковые отзывы

  CREATE TABLE `fakeback` (
  `id` int(11) NOT NULL,
  `ctime` datetime NOT NULL,
  `service` int(11) NOT NULL,
  `date` date NOT NULL,
  `name` varchar(256) NOT NULL,
  `rating` int(11) NOT NULL,
  `msg` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `service` (`service`),
  CONSTRAINT `fakeback_ibfk_1` FOREIGN KEY (`service`) REFERENCES `service` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8
insert into getinruss.id (name, value)values('fakeback', 1);




*/
	
class FakebackModel extends Base_SimpleModel{



	public function __construct(){
		$this->table = 'fakeback';
		$this->whereFields = ['id', 'service'];
		$this->sort = 'date asc';
	}

	protected function prepareObject($obj){
		$dt = $this->datetime();
		$obj->_date = $dt->date_db2ui($obj->date);
		$obj->_ctime = $dt->db2ui($obj->ctime);
		$obj->user_name = $obj->name;
		return $obj;
	}
	
	protected function prepareData($data){
		if(! empty($data['date']))
			$data['date'] = $this->datetime()->date_ui2db($data['date']);
		$data['ctime'] = $this->now();
		return  $data;
	}
	
	protected function _select($select, $opt){
		parent::_select($select, $opt);
		if(! empty($opt->join)){
			$select->join('service', 'fakeback.service = service.id', []);
			$select->join('tour', 'fakeback.service = tour.service', ['service_type' => 'type']);
			$select->join('target', 'target.id = tour.target', ['target_name'=>'name']);
			$select->join('town', 'town.id = service.town', ['town_name'=>'name']);
		}
	}



}
