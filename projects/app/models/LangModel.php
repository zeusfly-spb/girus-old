<?php
/*
Языки

drop table lang;
CREATE TABLE `lang` (
  `id` int(11) NOT NULL,
  `code` varchar(3) NOT NULL,
  `name` varchar(256) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8

insert into id values('lang', 0);


*/

	
class LangModel extends Base_SimpleModel{

	public function __construct(){
		$this->table = 'lang';
		$this->sort = 'id asc';
	}

	/*
	public function getByCode($code){
		$obj = $this->db()
			->select()
			->from($this->table)
			->where('code=?', mb_strtoupper($code))
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
		return $this->prepare($obj);
	}
	*/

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

	public function  getSiteList(){
		$opt = (object)[];
		$opt->top = true;
		$opt->tour_count = true;
		return $this->getList($opt);
	}
	protected function _select($select, $opt){
		parent::_select($select, $opt);
		if(! empty($opt->tour_count)){
			$subselect = $this->model()->tour()->activeServiceSubquery()
				->join('service_lang', 'service_lang.service=service.id', ['lang'=>'lang', 'tour_count' => 'count(*)'])
				->group('lang');
			$select->join(['s'=>$subselect], 's.lang = lang.id', ['tour_count']);
		}
		
	}

}

