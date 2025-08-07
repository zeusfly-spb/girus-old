<?php
/*
Варианты размещения
*/
	
class AcmdModel extends Base_SimpleModel{

	public function __construct(){
		$this->table = 'acmd';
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
