<?php
/*
Базовый класс для всех видов услуг.

*/
class ServiceModel extends Base_SimpleModel{

	// тип услуги
	const TOUR = 'tour';
	const EXCURSION  = 'excursion';
	const GUIDE   = 'guide';
	const TRANSLATOR = 'translator';
	const ANY = 'any'; // тур или экскурсия

	static $TYPE = [
        // варианты словоформ: им.ед.ч, им.мн.ч, род.ед.ч.
		self::TOUR => ['Тур', 'Туры', 'Тура'],
		self::EXCURSION  => ['Экскурсия', 'Экскурсии', 'Экскурсии'],
		self::GUIDE   => ['Гид', 'Гиды', 'Гида'],
		self::TRANSLATOR => ['Переводчик', 'Переводчики', 'Переводчика'],
	];
	public static function getTypes(){
		return self::$TYPE;
	}
	public static function isValidType($type){
		return isset(self::$TYPE[$type]);
	}
	public static function isTour($data){
	    return self::_checkType($data, self::TOUR);
    }
    public static function isExcursion($data){
	    return self::_checkType($data, self::EXCURSION);
    }
    private static function _checkType($data, $type){
        $o = is_array($data) ? (object)$data : (is_object($data) ? $data : (object)['type' => $data]);
        return property_exists($o, 'type') && $o->type == $type;
    }

    /**
     * Название услуги в им. падеже ед. число.
     * @param $type
     * @return string
     */
    public static function getTypeName($type){
		return self::$TYPE[$type][0];
	}

    /**
     *  Название услуги в им. падеже мн.число.
     * @param $type
     * @return string
     */
	public static function getTypeNames($type){
		return self::$TYPE[$type][1];
	}

    /**
     * Название услуги в род. падеже ед. число.
     * @param $type
     * @return string
     */
    public static function getTypeNameGenitive($type){
        return self::$TYPE[$type][2];
    }
    public static function isTrip($type){
		switch($type){
            case ServiceModel::ANY:
			case ServiceModel::TOUR:
			case ServiceModel::EXCURSION:
				return true;
			case ServiceModel::GUIDE:
			case ServiceModel::TRANSLATOR:
				return false;
			default:
				throw new Exception("Not implemented: $type");
		}
	}

	// статус услуги
	const CREATE = 'create';
	const CHECK  = 'check';
	const BACK   = 'back';
	const ACTIVE = 'active';
	const ALOCK  = 'alock';
	const SLOCK  = 'slock';
	const STOP   = 'stop';


	static $STATUS = [
		self::CREATE => 'Подготовка',
		self::CHECK  => 'Проверка',
		self::BACK   => 'Отклонено',
		self::ACTIVE => 'Опубликовано',
		self::ALOCK  => 'Заблокировано администратором',
		self::SLOCK  => 'Заблокировано поставщиком',
		self::STOP   => 'Завершено'
	];
	public static function getStatuses(){
		return self::$STATUS;
	}

	public static function getStatusName($status){
		return self::$STATUS[$status];
	}

	public function getServiceModel($type){
		return self::isTrip($type) ? $this->model()->tour() : $this;
	}

	protected function check($crit, $error = 'Check error'){
		if(! $crit) throw new Exception($error);
	}

	public function __construct(){
		$this->table = 'service';
		$this->sort = 'ctime asc';
		//$this->whereFields = ['id', 'type', 'seller', 'status', 'target',  'food', 'star', 'town'];
	}


	// TODO  ПАТЧ  - потом убрать!
	// убираем из объекта поля, которые переедут  в оферы
	private function removeOfferFields($obj){
		$remove = ['quota', 'quota1', 'quota2', 'prices', 'prices_partner'];
		foreach($remove as $key) unset($obj->$key);
	}






	protected function prepareObject($obj){
		$this->removeOfferFields($obj);
		$obj->_type = self::getTypeName($obj->type);
		// признак доступности к продаже
		if($obj->stop_date <= date('Y-m-d')){
			$statuses = [self::STOP, self::CREATE, self::BACK];
			if(! in_array($obj->status, $statuses))
				$obj->status = self::STOP;
		}
		if(self::isTrip($obj->type)){
			$media = $this->model()->media();
			$obj->_img = ! empty($obj->img) ?  $media->getInfo($obj->img)->url : null;

			$obj->_program = null;
			if(! empty($obj->program)){
				$obj->_program  =  json_decode($obj->program);
				if(is_array($obj->_program)){
					foreach($obj->_program as $p)
						$p->_img = empty($p->img) ? null : $media->getInfo($p->img)->url;
				}else{
					$obj->_program = null;
				}
			}
			$obj->_gallery = [];
			if(! empty($objbj->gallery)){
				$obj->_gallery  =  json_decode($obj->gallery);
				foreach($obj->_gallery as $p)
					$p->_img = $p->img ?  $media->getInfo($p->img)->url : null;
			}
			if(! empty($obj->duration)){
			    if(self::isTour($obj))
					$obj->_duration = self::prepareDayNight($obj->duration);
				else
					$obj->_duration = self::prepareHourMin($obj->duration);
			}
		}
		// обработка многоязычных полей
		ML::prepareFields($obj, ['name', 'teaser', 'info']);

		return $obj;
	}




	static function prepareDayNight($val){
		$str  = new LJoin(', ');
		$str->number($val+1, 'number-day');
		if($val) $str->number($val, 'number-night');
		return $str;
	}
	static function prepareHourMin($val){
		$m = $val % 60;
		$h = ($val - $m) / 60;
		$str = new LJoin(' ');
		if($h) $str->number($h, 'number-hour');
		if($m) $str->number($m, 'number-min');
		return $str;
	}



	// @TODO добавить проверку что все отели заполнены!
	public static function validateService($srv){
		$type = $srv->type;
		$isTrip = self::isTrip($type);

		$required = [
			'langs' => L('my-services-form-langs'),
			'teaser' => L('my-services-form-teaser'),
			'info' => L('my-services-form-info'),
		];
		if($isTrip){
			$required['target'] = L('my-services-form-target');
			$required['duration'] = self::isTour($srv) ?  L('my-services-form-nights') :  L('my-services-form-duration');
			$required['img'] = L('my-services-form-img');
			$required['gallery'] = L('my-services-form-gallery');
		}
		$list = [];
		foreach ($required as $key => $name){
			if($srv->$key == '' || $srv->$key == '[]')
				$list[] = $name;

		}
		return $list;
	}

	public function addService($seller_id, $data){
		$this->check(!empty($data['type']));
		$type = $data['type'];


		$db = $this->db();
		$db->beginTransaction();
		try{
			// добавляем сервис
			$id = $this->_insertService($db, $seller_id, $data);
			// добавляем связаные поля сервиса
			$this->updateServiceMva($db, $id, $data);
			// добавляем  данные тура/экскурсии
			if(self::isTrip($type))
				$this->model()->tour()->_addTour($db, $id, $data);
			// добавляем офер, для тура - отель c офером
			/*
			$offer = $data['offer'];
			if (self::isTour($type)){
				$hotel = $data['hotel'];
				$this->model()->hotel()->_addHotelAndOffer($db, $id, $hotel, $offer);
			}else{
	        	$offer['type'] = $type;
	        	$this->model()->offer()->_addOffer($db, $id, $offer);
	        }
	        */
	        if(isset($data['offer'])){
				$offer = $data['offer'];
				if (self::isTour($type)){
					$hotel = $data['hotel'];
					$this->model()->hotel()->_addHotelAndOffer($db, $id, $hotel, $offer);
				}else{
		        	$offer['type'] = $type;
		        	$this->model()->offer()->_addOffer($db, $id, $offer);
		        }
		    }

	        $db->commit();
			return $id;
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
	}

	public function updateService($id, $data){
		$this->check(!empty($data['type']));
		$type = $data['type'];
		Zend_Registry::get('logger')->debug(
			'updating service',
			['id' => $id, 'data' => $data, 'typ' => gettype($data), 'type' => $type, 'isTrip' => self::isTrip($type)]
		);

		$db = $this->db();
		$db->beginTransaction();
		try{
			$this->_updateService($db, $id, $type, $data);
			if(self::isTrip($type))
				$this->model()->tour()->_updateTour($db, $id, $data);
			$db->commit();
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
	}

	private function _insertService($db, $seller_id, $data){
		$fields = [
			'type', 'seller',
			'stop_days', 'pay_days', 'terms',
			'town', 'langs', 'teaser', 'info', 'name'
		];
		$insert = [];
		foreach($fields as $key)
			if(isset($data[$key]))
				$insert[$key] = $data[$key];

		$insert['seller'] = $seller_id;
		$insert['status'] = self::CREATE;
		$insert['rating'] = 0;
		$insert['ctime'] = $insert['mtime'] = $this->now();

		$id = $this->model()->id()->nextval('service', $db);
		$insert['id'] = $id;

		$db->insert('service',$insert);
		return $id;
	}

	private function _updateService($db, $id, $type, $data){
		$fields = [
			'stop_days', 'pay_days', 'terms',
			'town', 'langs', 'teaser', 'info',
			'rating', 'name'
		];
		$update = [];
		foreach($fields as $key)
			if(isset($data[$key]))
				$update[$key] = $data[$key];
		$update['mtime'] = $this->now();

		// обновляем базу
		$db->update('service', $update, $db->quoteInto('id=?', $id));

		$this->updateServiceMva($db, $id, $data);
		// при изменении СРОКА авторелиза
		// обновляем ДАТЫ оферов и сервиса
		if(isset($update['stop_days']))
			$this->model()->offer()->updateXDate($db, $id);

	}

	private function updateServiceMva($db, $id, $data){
		$mva = ['langs' => 'lang'];
		foreach($mva as $key => $entity){
			if(empty($data[$key]))
				continue;
			$list = json_decode($data[$key]);
			$table = 'service_'.$entity;
			$db->delete($table, $db->quoteInto('service=?', $id));
			$sort = 1;
			foreach($list as $entity_id)
				$db->insert($table,['service'=>$id, $entity=>$entity_id, 'sort' => $sort++]);
		}

	}


	public function setRating($id, $rating){
		$update = [
			'rating' => $rating,
			'mtime' => $this->now()
		];
		$db = $this->db();
		$db->update('service', $update, $db->quoteInto('id=?', $id));
	}



	/** получить услугу для отображения на сайте */
	public function getSaleService($id, $type, $lang){
		$model = $this->getServiceModel($type);
		$srv = $model->get($id);
		if(empty($srv) || $srv->type != $type)
			return null;
		if($srv->status != self::ACTIVE && $srv->status !== self::STOP) {
			return null;
		}
		$srv->isOutOfStock = $srv->status === self::STOP;
		$model->joinKeys([$srv], true);

		# язык, на котором показывать услугу
		# на русском сайте показываем только русские туры
		# на английском только английские
		# на иностранном только иностранные и английские!
		# иначе показывать нельзя
		$showLang = ML::getShowLang($srv, $lang);
		if(empty($showLang))
			return null;
		$srv->showLang = $showLang;
		$lang_id = $showLang->id;
		# все оферы в отдельное поле, вдруг понадобится
		$srv->_offers_all = $srv->_offers;
		# оставляем только доступные для языка сайта
		$offers = [];
		foreach($srv->_offers as $o)
			if($o->lang == $lang_id)
				$offers[] = $o;
		$srv->_offers = $offers;
		return $srv;
	}


	public function getSaleList($type, $opt){
		if(empty($opt)) $opt = (object)[];


		$opt->status = self::ACTIVE;
		$opt->type = $type == self::ANY ? [self::EXCURSION, self::TOUR] : $type;
		$model = $this->getServiceModel($type);
		$list = $model->getList($opt);
		$model->joinKeys($list, true);
		return $list;
	}


	protected function _select($select, $opt){
		$opt = clone $opt;
		if(! empty($opt->status)){
			if($opt->status == self::STOP){
				$select->where('service.stop_date is null or stop_date <= now()');
				unset($opt->status);
			}else{
				$select->where('service.stop_date > now()');
				$select->where('service.status = ?', $opt->status);
			}
		}
		$this->_where($select, $opt,'service',['id', 'type', 'seller', 'town']);

		if(isset($opt->lang)){
			$lang = $opt->lang;
			$select->join(
				'service_lang',
				'service_lang.service = service.id and service_lang.lang='.$lang,
				[]
			);
		}

		if(isset($opt->sale)){
			$sub = $this->model()->offer()->selectSaleOfferServices($opt->sale);
			$select->where("service.id in ($sub)");
		}
	}

	public function joinKeys($services, $sale = false){
		if(empty($services)) return;

		// многие-ко-многим
		$mva = ['langs' => 'lang'];
		foreach($mva as $key => $entity){
			$dict = [];
			$map  = [];
			foreach($services as $t){
				$ids = json_decode($t->$key);
				$map[$t->id] = $ids;
				foreach($ids as $id)
					$dict[$id] = false;
			}
			if(! empty($dict)){
				$list = $this->db()->select()
					->from($entity)
					->where('id in (?)', array_keys($dict))
					->query()->fetchAll(Zend_Db::FETCH_OBJ);
				foreach($list as $l){
					ML::prepareFields($l, ['name']);
					$dict[$l->id] = $l;
				}
			}
			$field = '_'.$key;
			foreach($services as $t){
				$t->$field = [];
				foreach($map[$t->id] as $id)
					if(! empty($dict[$id]))
						$t->$field[] = $dict[$id];
			}
		}
		// один-ко-многим
		$join = ['seller', 'town'];
		foreach($join as $key){
			$dict = [];
			foreach($services as $t)
				$dict[$t->$key] = false;
			$list = $this->db()->select()
				->from($key)
				->where('id in (?)', array_keys($dict))
				->query()->fetchAll(Zend_Db::FETCH_OBJ);
			foreach($list as $l){
				if($key == 'town')
					ML::prepareFields($l, ['name']);
				$dict[$l->id] = $l;
			}
			$field = '_'.$key;
			foreach($services as $t)
				if(! empty($dict[$t->$key]))
					$t->$field = $dict[$t->$key];
		}
		// офферы - отдельно
		$idx = [];
		foreach($services as $l){
			$idx[$l->id] = $l;
			$l->_offers = [];
		}
		$opt = ['service' => array_keys($idx), 'join_date'=> true, 'sale'=>true];
		$offers = $this->model()->offer()->getOffers((object)$opt);
		foreach($offers as $o)
			$idx[$o->service]->_offers[] = $o;

		//echo '<pre>'; print_r($services[0]);echo '</pre>'; die();
	}


	public function activeServiceSubquery(){
		$sub = $this->model()->offer()->selectSaleOfferServices();
		return $this->db()
			->select()
			->from('service', [])
			->where("service.id in ($sub)")
			->where('status = ?', self::ACTIVE);
	}




	// TOD: unused ???
	public static function applyDiscount($price, $discount){
		$price  = $price * 1;
		if(empty($price)) throw new Exception();
		$len = mb_strlen($discount);
		if($len < 2) throw new Exception();
		$unit = mb_substr($discount, -1);
		$disc = mb_substr($discount, 0, $len-1);
		if($unit == '₽')
			$price = $price - $disc;
		else if($unit == '%')
			$price = round($price - $price * $disc/100.0);
		else
			throw new Exception();
		if($price < 0)
			throw new Base_ModelException("Комиссия больше 100%");
		return $price;
	}



	static $ACTION_SELLER = [
		self::CREATE => [self::CHECK],
		self::BACK   => [self::CHECK],
		self::ACTIVE => [self::SLOCK],
		self::SLOCK  => [self::ACTIVE]
	];
	static $ACTION_ADMIN = [
		self::CHECK  => [self::ACTIVE, self::BACK],
		self::ACTIVE => [self::ALOCK],
		self::ALOCK  => [self::ACTIVE]
	];
	private function isValidAction($seller, $prev, $next){
		$actions = $seller ? self::$ACTION_SELLER : self::$ACTION_ADMIN;
		return (isset($actions[$prev]) && in_array($next, $actions[$prev]));
	}


	public function changeStatusSeller($id, $status, $seller){
		$this->_changeStatus($id, $status, $seller);
	}
	public function changeStatusAdmin($id, $status){
		$this->_changeStatus($id, $status, null);
	}





	private function _changeStatus($id, $status, $seller){
		$db = $this->db();
		$db->beginTransaction();
		try{
			$service = $db->select()
				->forUpdate()
				->from('service')
				->where('id=?', $id)
				->query()->fetch(Zend_Db::FETCH_OBJ);
			if(empty($service))
				throw new Base_ModelException("Услуга не найдена");
			if($seller && $service->seller != $seller)
				throw new Base_ModelException("Услуга не найдена");
			if($service->status == $status)
				return;
			if(! $this->isValidAction($seller, $service->status, $status))
				throw new Base_ModelException("Действие недоступно");
			// при публикации админом
			if(! $seller && $service->status == self::CHECK && $status == self::ACTIVE){
				// проверяем наличие партнерских цен у всех оферов
				if(! $this->model()->offer()->isPartnerPricesComplete($id))
					throw new Base_ModelException("Комиссии партнеров не настроены!");
			}
			$update = ['status' => $status, 'mtime' =>$this->now()];
			$db->update('service', $update, $db->quoteInto('id=?', $id));
			$this->model()->event()->onServiceStatus($db, $service->id, $seller != null, $service->status, $status);
			// обновляем счетчик ожидающих подтверждения
			if($service->status == self::CHECK || $status == self::CHECK)
				$this->updateCounters($db);
			$db->commit();
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
	}
	public function updateCounters() {
		$db = $this->db();
		$sql = [
			"update counter set value = 0 where type='service'",
			"replace into counter(type,name, value) ".
			"select 'service', type, count(*) from service ".
			"where status='check' and stop_date > now() group by type"
		];
		foreach ($sql as $query)
			$db->query($query);
	}
	public function blockAllActive($seller, $is_block){
        $db = $this->db();
        if($is_block == true){
            $old_status = self::ACTIVE;
            $new_status = self::ALOCK;
        }else{
            $old_status = self::ALOCK;
            $new_status = self::ACTIVE;
        }
        $db->update(
            'service',
            [
                'status' => $new_status,
                'mtime' =>$this->now()
            ],
            [
                $db->quoteInto('seller=?', $seller),
                $db->quoteInto('status=?', $old_status)
            ]
        );
    }






	/*
	Статистика по услугам продавца
	*/
	public function getSellerStat($user_id){
		$cols = [
			'type' => 'type',
			#'status' => 'status',
			'status1' => "if(service.stop_date > now(), status, 'stop')",
			'count' => 'count(*)',
			'mintime' => 'min(ctime)',
			'maxtime' => 'max(mtime)'
		];
		$list = $this->db()->select()
			->from('service', $cols)
			->where('seller=?', $user_id)
			//->group(['status', 'type'])
			->group(['status1', 'type'])
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);

		//$cols['status'] = "if(service.stop_date > now(), status, 'stop')";


		/*
		echo $this->db()->select()
			->from('service', $cols)
			->where('seller=?', $user_id)
			->group(['status', 'type']);
		*/

		//if(empty($list))
		//	return null;
		$dt = $this->datetime();

		$dtype = new Report_Dimension();
		foreach(self::getTypes() as $key => $names)
			$dtype->add($key, $names[0]);
		$dstatus = new Report_Dimension();
		foreach(self::getStatuses() as $key => $name)
			$dstatus->add($key, $name);
		$value = new Report_Sum();
		$value1 = new Report_Max();
		$report = new Report_Cross($dtype, $dstatus, [$value]);
		foreach($list as $l)
			//$report->add($l->type, $l->status, [$l->count]);
			$report->add($l->type, $l->status1, [$l->count]);


		return $report;
	}



}

/*
* Перекрестный отчет
* Накопление и агрегнирование данных и паредоставлегни для отрисовки
* Размерность - имя, список значений, суммы
*/






