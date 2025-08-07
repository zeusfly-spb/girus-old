<?php
/*
Категории туров и экскурсий
*/
	
class CategoryModel extends Base_SimpleModel{

	// тип услуги
	const TOUR = 'tour';
	const EXCURSION  = 'excursion';
	static $TYPE = [
		self::TOUR => 'Тур',
		self::EXCURSION  => 'Экскурсия',
	];

	public function __construct(){
		$this->table = 'category';
		$this->whereFields = ['id', 'service_type'];
	}

	protected function prepareObject($obj){
		$obj->_service_type = self::getTypeName($obj->service_type);
		ML::prepareFields($obj, ['name']);
		return $obj;
	}

	public static function getTypeName($type){
		return self::$TYPE[$type];
	}

	protected function prepareData($data){
		// todo убрать!
		if(! empty($data['name'])){
			$name = json_decode($data['name']);
			$data['name_ru'] = $name->ru; 
		}
		return $data;
	}



	public function getCategoryTematicsList($service_type){
		$db = $this->db();
		$clist = $db->select()
			->from('category', ['id', 'name'=>'name_ru'])
			->where('service_type=?', $service_type)
			->order('id asc')
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);
		$tlist = $db->select()
			->from('tematics', ['id', 'name'=>'name_ru'])
			->where('service_type=?', $service_type)
			->order('name_ru asc')
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);
		$ctlist = $db->select()
			->from('category_tematics', ['category', 'tematics'])
			->where('service_type=?', $service_type)
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);

		$ctmap = [];
		foreach($ctlist as $l)
			$ctmap[$l->category.'_'.$l->tematics] = true;

		// составляем полный список
		$list = [];
		foreach ($clist as $c){
			$list[] = $c;
			foreach($tlist as $t){
				$id = $c->id.'_'.$t->id;
				if(isset($ctmap[$id]))
					$list[] = (object)[
						'id' => $id,
						'name' => $t->name,
						'parent' => $c->id
					];
			}
		}

		return $list;

	}

	/*
	public function getIdNameList(){
		return $this->db()
			->select()
			->from('collection', ['id', 'name'=>'name_ru'])
			->order('id asc')
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);
	}
	*/



}
