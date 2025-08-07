<?php
/*
Сложность активного тура
*/
	
class DifficultyModel extends Base_SimpleModel{
    
	public function __construct(){
		$this->table = 'difficulty';
	}

	protected function prepareObject($obj){
		ML::prepareFields($obj, ['name']);
		return $obj;
	}
	
	protected function prepareData($data){
		// todo убрать!
		if(! empty($data['name'])){
			$name = json_decode($data['name']);
			$data['name_ru'] = $name->ru; 
		}
		return $data;
	}
	/*
	public function getIdNameList(){
		return $this->db()
			->select()
			->from('difficulty', ['id', 'name'=>'name_ru'])
			->order('id asc')
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);
	}
	*/


}
