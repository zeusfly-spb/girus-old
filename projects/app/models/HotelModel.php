<?php
/*
Варианты размещения - отели
*/

class HotelModel extends Base_SimpleModel{
	protected $whereFields = ['tour'];
	/*
	protected $toJson = [
		'name' => TextModel::DEFAULT_LANG,
		'info' => TextModel::DEFAULT_LANG,
	];
	*/

	public function __construct(){
		$this->table = 'hotel';
	}

	protected function prepareObject($obj){
		// обработка многоязычных полей
		ML::prepareFields($obj, ['name', 'info']);
		return $obj;
	}

	protected function prepareData($data){
		$res = [];
		foreach(['food', 'star', 'name', 'info'] as $key)
			if(isset($data[$key]))
				$res[$key] = $data[$key];
		return $res;
	}

	// метод для добавления к туру отеля с офером
	public function addHotelAndOffer($service_id, $hotel, $offer){
		$db = $this->db();
		$db->beginTransaction();    
		try{
			$id = $this->_addHotelAndOffer($db, $service_id, $hotel, $offer);
			$db->commit();
			return  $id; 
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
	}

	// метод для добавления к туру отеля с офером  внутри транзакции
	// вызывается при создании тура и при добавлении офера к существующему туру
	public function _addHotelAndOffer($db, $service_id, $hotel, $offer){
		$hotel_id = $this->model()->id()->nextval('hotel', $db);
		
		$insert = $this->prepareData($hotel);
		$insert['id'] = $hotel_id;
		$insert['tour'] = $service_id;
		$db->insert('hotel', $insert);    

		$offer['hotel'] = $hotel_id;
		$offer['type'] = ServiceModel::TOUR;
		$this->model()->offer()->_addOffer($db, $service_id, $offer);

		return $hotel_id; 
	}

	public function addHotel($service_id, $hotel){
		$data = $this->prepareData($hotel);
		$data['tour'] = $service_id;
		$db = $this->db();
		$db->beginTransaction();    
		try{
			$id = $this->model()->id()->nextval('hotel', $db);
			$data['id'] = $id;
			$db->insert('hotel', $data);    
			$db->commit();
			return  $id; 
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
	}
	public function getHotel($id){
		return $db->select()
			->from('hotel')
			->where('id=?', $id)
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
	}



	public function updateHotel($id, $data){
		$this->set($id, $data);
	}


	public function deleteHotel($id){
		$db = $this->db();
		$db->beginTransaction();    
		try{
			// получаем код тура
			$h = $db->select()
				->from('hotel', ['tour'])
				->where('id=?', $id)
				->query()
				->fetch(Zend_Db::FETCH_OBJ);
			if(empty($h))
				throw new Base_ModelException('Hotel not found');
			
			$service_id = $h->tour;

			// убеждаемся, что отель не последний
			if($this->_getHotelCount($db, $service_id) < 2)
				throw new Base_ModelException('Can`t delete last hotel');
			// удаляем все оферы отеля
			$this->model()->offer()->_deleteHotelOffers($db, $service_id, $id);
			// удаляем сам отель
			$db->delete('hotel', $db->quoteInto('id=?', $id));

			$db->commit();
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}


	}

	public function getTourHotels($tour_id){
		return $this->getListMultilang((object)['tour' => $tour_id]);
	}
	public function getHotelCount($service_id){
		return $this->_getHotelCount($this->db(), $service_id);
	}
	private function _getHotelCount($db, $service_id){
		return $db->select()
			->from('hotel', ['count'=>'count(*)'])
			->where('tour=?', $service_id)
			->query()
			->fetch(Zend_Db::FETCH_OBJ)
			->count;
	}


	public function joinKeys($hotels){
		if(empty($hotels))
			return;
		$dict = [];
		foreach ($hotels as $h)
			$dict[$h->id] = $h;
		$join = ['food', 'star'];
		foreach($join as $key) {
			$map = [];
			foreach ($hotels as $h)
				$map[$h->$key] = false;
			$list = $this->model()->$key()->getList((object)['id' => array_keys($map)]);
			foreach ($list as $l)
				$map[$l->id] = $l;
			$field = '_' . $key;
			foreach ($dict as $h)
				$h->$field = $map[$h->$key];
		}
		//echo '<pre>';print_r($hotels);die;
	}
	

}
