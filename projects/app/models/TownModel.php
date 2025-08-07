<?php
/*
Города

drop table town;
CREATE TABLE `town` (
  `id` int(11) NOT NULL,
  `name` varchar(256) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8

insert into id values('town', 1);


*/

	
class TownModel extends Base_SimpleModel{

	public function __construct(){
		$this->table = 'town';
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
	
	
	protected function _select($select, $opt){
		parent::_select($select, $opt);
		if(! empty($opt->sale)){
			$cols = [
				'town'=>'service.town', 
				'tour_minprice' => 'min(price)',
				'tour_count' => 'count(*)',
			];
			$subselect = $this->model()->tour()
				->activeServiceSubquery()
				->columns($cols)->group('town');
			if(! empty($opt->sale->type))
				$subselect->where('service.type=?', $opt->sale->type);
			$select->join(['s'=>$subselect], 's.town = town.id', ['tour_minprice', 'tour_count']);
			//echo '<pre>'.$select. '</pre>';
		}
	}
	public function  getSiteList($opt = null){
		if(empty($opt)) 
			$opt = (object)[];
		if(empty($opt->sale)) 
			$opt->sale = (object)[];
		$opt->top = true;
		if(empty($opt->sort))
			$opt->sort = 'tour_count desc';
		return $this->getList($opt);
	}

	public function getFilterTowns($filter){
		$db = $this->db();
		
		$sub = $this->model()->offer()->selectSaleOfferServices($filter);

		$select = $db->select()->distinct()
			->from('service', ['town'])
			->join('tour', 'tour.service = service.id and tour.type = service.type', [])
			->join(['s' => $sub], 's.service = service.id', [])
			->where('service.status=?',ServiceModel::ACTIVE)
			->where('service.type=?', $filter->type)
			->where('tour.target=?',$filter->target);
			
		//echo "<pre>$select</pre>"; 
		return $db->fetchCol($select);
	}
}

