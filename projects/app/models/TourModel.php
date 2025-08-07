<?php
/*
Тур

для сфинкса JSON->MVA делается так: substring(field, 2, CHAR_LENGTH(field)-2)

*/

class TourModel extends ServiceModel
{

    const IMAGE_SIZE = ['tours,excursions,guides' => [270, 223]]; // routing => [width, height]

	const TRANSFER_SELF = '0';
	const TRANSFER_INCLUDED = '1';

	public static function getTransferTypes(){
		return [
			self::TRANSFER_SELF => L('tour-transfer-self'),
			self::TRANSFER_INCLUDED => L('tour-transfer-included'),
		];
	}
	public static function getTransferTypeName($transfer){
		$tt = self::getTransferTypes();
		return isset($tt[$transfer]) ? $tt[$transfer] : null;
	}

	public function __construct(){
		parent::__construct();
	}

	protected function prepareObject($obj){
		parent::prepareObject($obj);
		$media      = $this->model()->media();
		$obj->_img  = $obj->img ?  $media->getInfo($obj->img)->url : null;
        $obj->_rimg = $obj->img ? $media->getResizedInfoUrl($obj->img, self::IMAGE_SIZE) : null;


		$obj->_gallery = [];
		if($obj->gallery){
			$obj->_gallery  =  json_decode($obj->gallery);
			foreach($obj->_gallery as $p)
				$p->_img = $p->img ?  $media->getInfo($p->img)->url : null;
		}
		$obj->_transfer = self::getTransferTypeName($obj->transfer);

		$obj->_program = null;
		if($obj->program){
			ML::prepareProgram($obj);
			if(is_array($obj->_program)){
				foreach($obj->_program as $p)
					$p->_img = empty($p->img) ? null : $media->getInfo($p->img)->url;
			}else{
				$obj->_program = null;
			}
		}

		return $obj;
	}

	public function get($id){
		$obj = $this->db()
			->select()
			->from('service')
			->join('tour',  'tour.service = service.id')
			->where('id=?', $id)
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
		return $this->prepare($obj);
	}

	/*

	Фильтры по общим параметрам услуг
	type тип услуги, см ServiceModel
	status статус, для сайта тольок ServiceModel::ACTIVE
	town город (откуда)
	lang язык (обслуживания)

	Фильтры, связанные с офером передаются в параметре-объекте sale:
	Цена указывается за 2 взрослых в одном  2-местном номере
	pricemin/pricemax  мин и/или макс цена, включительно
	ppricemin/ppricemax  мин и/или макс цена для партнера
	datemin/datemax  мин и/или  макс даты офера, включительно
	month месяцы, 1 январь 2 февраль и т.д.
	quarter сезоны, 1 зима 2 весна и т.д.


	Фильтры по параметрам тура/экскурсии:
	target направление
	partcount кол-во участников
	transfer трансфер, 0 или 1, см TourModel::getTransferTypes
	sight достопримечательности
	category категории
	tematics тематики
	collection коллекции (толькол туры)
	difficulty Сложность (только туры)

	durmin/durmax мин и/или макс длительность, включительно
	для туров указывается в ночах, для экскурсий в минутах

	*/

	protected function _select($select, $opt){
		parent::_select($select, $opt);

		$select->join('tour',  'tour.service = service.id and tour.type = service.type');

		// фильтры по полям таблицы tour
		$this->_where($select, $opt, 'tour', [
			'target', 'partcount',
			'transfer', 'difficulty' // только для туров
		]);
		if(isset($opt->durmin)) $select->where("duration >= ?", $opt->durmin);
		if(isset($opt->durmax)) $select->where("duration <= ?", $opt->durmax);

		// по присоединиенным таблицам
		$joined = ['sight', 'category',  'tematics', 'collection'];
		$db = $this->db();
		foreach ($joined as $entity)
			if(isset($opt->$entity)){
				$val = $opt->$entity;
				$where = is_array($val) ? "$entity in (?)" : "$entity = ?";
				$sub = $this->db()->select()
					->from('tour_'.$entity, ['tour'])
					->where($where, $val);
				$select->where("tour.service in ($sub)");
			}
		/*
		Наличие такуой таблицы означает связь один ко многим.
		Если из таблицы выбрается один ключ, можно джойнить напрямую.
		Если много, прямым джойном нельзя, запись тура может размножиться
		В этом случае необходимо джойнить с подзапросом или как-то еще.
		На практике эти два вида зарпоса дают одинаоквый explain:
		select * from tour inner join tour_xxx
			on tour_xx.tour = tour.service and tour_xxx.xxx = ...
		select * from tour where service in(
			select tour from tour_xx where tour_xx.xxx = ...
		)
		Поэтому вместо джойна всегда можно использоать in(подзарос).
		*/

		//$q = "$select";
		//$q = preg_replace('/(FROM|INNER|WHERE|[(]SELECT|AND)/', "\n$1", $q);
		//$q = preg_replace('/\n+/', "\n", $q);
		//echo "<pre>$q</pre>";
	}

	protected function _addTour($db, $id, $data){
		$this->check(!empty($data['type']));
		$type = $data['type'];
		$this->check(self::isTrip($type));

		$fields = [
			'type',
			'target', 'duration','img','gallery','program',
			'sights', 'targets', 'timetable',
			'partcount',
			//'activities',
 		];
 		if(self::isTrip($type)){
 			$fields[] = 'categories';
			$fields[] = 'tematics';
 		}
 		if(self::isTour($type)){
			$fields[] = 'collections';
			$fields[] = 'difficulty';
			$fields[] = 'transfer';
		}

		$insert = ['service' => $id, 'food' => null];
		foreach($fields as $key)
			if(isset($data[$key]))
				$insert[$key] = $data[$key];
        // оставляем питание в экскурсии
        if (self::isExcursion($data) && isset($data['food']))
            $insert['food'] = $data['food'];
        foreach($insert as $k => $v)
			if(is_array($v))
				throw new Exception("$k is ".print_r($v, true));

		if (!isset($insert['difficulty'])
            || $insert['difficulty'] == 0
        ) {
            $insert['difficulty'] = 1;
        }
        $db->insert('tour', $insert);
		$this->updateMva($db, $id, $data);

	}

	protected function _updateTour($db, $id, $data){
		$this->check(!empty($data['type']));
		$type = $data['type'];
		$this->check(self::isTrip($type));

		$fields = [
			'target', 'duration','img', 'gallery', 'program',
			'sights','targets','timetable',
			'partcount',
			//'activities',
		];
		if(self::isTrip($type)){
 			$fields[] = 'categories';
			$fields[] = 'tematics';
 		}
 		if(self::isTour($type)){
			$fields[] = 'collections';
			$fields[] = 'difficulty';
			$fields[] = 'transfer';
		}

		$update = [];
		foreach($fields as $key)
			if(isset($data[$key]))
				$update[$key] = $data[$key];
		// nullable fields
		foreach(['partcount', 'transfer', 'difficulty'] as $key)
			if(isset($update[$key]) && $update[$key] == '')
				$update[$key] = null;

        if (self::isExcursion($type) && isset($data['food'])) {
			$update['food'] = $data['food'];
		}
		if (!empty($update)) {
			$db->update('tour', $update, $db->quoteInto('service=?', $id));
		}
		Zend_Registry::get('logger')->debug('update mva', ['id' => $id, 'data' => $data]);
		$this->updateMva($db, $id, $data);
		if (! empty($data['img'])) {
            $this->model()->media()->setType($data['img'], MediaModel::TYPE_TOUR);
        }
    }

	private function setClassifierItems($serviceId, $serviceType, $classifierType, $classifierItems) {
		$data = [$classifierType => json_encode($classifierItems), "type" => $serviceType];
		$this->updateService($serviceId, $data);
	}

	public function addToClassifier($serviceId, $serviceType, $classifierType, $classifierItemId) {
		$srv = $this->getSaleService($serviceId, $serviceType, "ru");
		if (!$srv || !$srv->$classifierType) {
			return;
		}
		$classifierItems = json_decode($srv->$classifierType);
		$classifierItemsNew = [];
		foreach ($classifierItems as $cid) {
			if (intval($cid) === intval($classifierItemId)) {
				// классификатор уже проставлен
				return;
			}
			$classifierItemsNew[]= strval($cid);
		}
		$classifierItemsNew []= strval($classifierItemId);
		$this->setClassifierItems($serviceId, $serviceType, $classifierType, $classifierItemsNew);
	}

	public function removeFromClassifier($serviceId, $serviceType, $classifierType, $classifierItemId) {
		$srv = $this->getSaleService($serviceId, $serviceType, "ru");
		if (!$srv || !$srv->$classifierType) {
			return;
		}
		$classifierItems = json_decode($srv->$classifierType);
		$newItems = [];
		$shouldUpdate = false;
		foreach ($classifierItems as $cid) {
			if (intval($cid) !== intval($classifierItemId)) {
				$newItems []= strval($cid);
			} else {
				$shouldUpdate = true;
			}
		}
		if ($shouldUpdate) {
			$this->setClassifierItems($serviceId, $serviceType, $classifierType, $newItems);
		}
	}

	private function updateMva($db, $id, $data){
		$mva = [
			'sights' => 'sight',
			'targets' => 'target',
			//'activities' => 'activity',
			'collections' => 'collection',
			'categories' => 'category',
			'tematics' => 'tematics',
		];
		$type =  $data['type'];
		foreach($mva as $key => $entity){
			if(empty($data[$key]))
				continue;
			$list = json_decode($data[$key]);
			$table = 'tour_'.$entity;
			$db->delete($table, $db->quoteInto('tour=?', $id));
			$sort = 1;
			$added = [];
			foreach($list as $entity_id){
				if (isset($added[$entity_id])) {
					continue;
				}
				$insert = ['tour'=>$id, $entity=>$entity_id, 'sort' => $sort++];
				if($entity == 'tematics'){
					list($category, $tematics) = explode('_', $entity_id);
					$insert['category'] = $category;
					$insert['tematics'] = $tematics;
					$insert['service_type'] = $type;
				}else if($entity == 'category'){
					$insert['service_type'] = $type;

				}
				$db->insert($table,$insert);
				$added[$entity_id] = true;
			}
		}
	}

	public function joinKeys($tours, $sale = false){
		if(empty($tours)) return;
		parent::joinKeys($tours, $sale);

		// многие-ко-многим
		$mva = [
			//'activities' => 'activity',
			'sights' => 'sight',
			'targets' => 'target',
			'collections' => 'collection',
		];
		$media = $this->model()->media();
		foreach($mva as $key => $entity){
			$dict = [];
			$map  = [];
			foreach($tours as $t){
				$ids = json_decode($t->$key);
				$map[$t->id] = $ids;
				foreach($ids as $id)
					$dict[$id] = false;
				if($key == 'targets')
					$dict[$t->target] = false;
			}
			if(! empty($dict)){
			    $list = $this->model()->$entity()->getList((object)['id' => array_keys($dict)]);
				foreach($list as $l){
					$dict[$l->id] = $l;
					if(isset($l->img)){
						$l->_img = $media->getInfo($l->img)->url;
					}
				}
			}
			$field = '_'.$key;
			foreach($tours as $t){
				$t->$field = [];
				foreach($map[$t->id] as $id)
					if(! empty($dict[$id]))
						$t->$field[] = $dict[$id];
				if($key == 'targets' && ! empty($dict[$t->target]))
					$t->_target =  $dict[$t->target];
			}
		}
		// один-ко-многим
        // предполагается, что списки однотипные.
        if (self::isExcursion($tours[0])) {
            $dict = [];
            foreach ($tours as $t)
                $dict[$t->food] = false;
            $list = $this->model()->food()->getList((object)['id' => array_keys($dict)]);
            //echo '<pre>';print_r($list); die();
            foreach ($list as $l)
                $dict[$l->id] = $l;
            foreach ($tours as $t)
                if (! empty($dict[$t->food]))
                    $t->_food = $dict[$t->food];
        } else {
//           	$ids = array_map(function($t){return $t->service;}, $tours);

           	$dict = [];
           	foreach ($tours as $t){
           		$t->_hotels = [];
           		$dict[$t->service] = $t;
           	}
           	$filter =  ['tour' => array_keys($dict)];
            $hotels = $this->model()->hotel()->getList((object)$filter);
           	$this->model()->hotel()->joinKeys($hotels);
           	foreach ($hotels as $h){
           		$t = $dict[$h->tour];
           		$t->_hotels[] = $h;
           	}
        }
	}

	public function activeToursSubquery(){
		$select = $this->activeServiceSubquery();
		$select->join('tour',  'tour.service = service.id and tour.type = service.type', []);
		return $select;
	}

}
