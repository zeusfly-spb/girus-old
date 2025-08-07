<?php
/*
Количество участников мероприятия
*/
	
class PartcountModel extends Base_SimpleModel{

	public function __construct(){
		$this->table = 'partcount';
	}

	protected function prepareObject($obj){
		$types = explode(',', $obj->service_type);
		$obj->_service_type = [];
		foreach($types as $type)
			$obj->_service_type[$type] = ServiceModel::getTypeName($type);
		ML::prepareFields($obj, ['name']);
		return $obj;
	}
	
	protected function prepareData($vals){
		$type = $vals['service_type'];
		unset($vals['service_type']);
		$data = [];
		$data['service_type'] = implode(',', $type);
		if(! empty($vals['name'])){
			$name = json_decode($vals['name']);
			$data['name_ru'] = $name->ru; 
			$data['name'] = $vals['name'];
		}
		return  $data;
	}
	protected function _select($select, $opt){
		parent::_select($select, $opt);
		if(! empty($opt->service_type))
			$select->where("service_type LIKE ?", '%'.$opt->service_type.'%');
	}


}
