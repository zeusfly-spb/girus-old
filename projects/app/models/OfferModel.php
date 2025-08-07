<?php
/* 
* Предложения (даты цены квоты) 
* пока все в старых таблицах, потом переклоючим на новые 

Выборка доступных услуг в поиске и при бронировании 
Все услуги, у которых не наступила дата авторедилза
Квоту вообще не проверяем никак!
будем предлагать написать письмо



@TODO - при добавлдении редактировании оферов проверять,
чтобы не создавались дубликаты.


Для тура + отеля: все даты должны быть уникальтными

	select o.hotel, d.date
	from offer o 
	inner join offer_date d on d.offer = o.id
	where o.service = $service
	group by o.hotel, d.date
	having count(*) > 1






Для прочих услуг - все даты должны быть уникальными
	









А) когда в одном отеле на одну дату несколько оферов
Б) когда создается такйо же офер по ценам  и датам




*/
class OfferModel extends Base_SimpleModel{






	/**
	* Запрос всех service.id из доступных к бронированию оферов
	* Включая в том числе оферы с исчерпанной квотой
	* Но исключая оферы с наступившей датой авторелиза 
	*/
	public function selectSaleOfferServices($filter = null){
		$select = $this->db()
			->select()
			->distinct()
			->from('offer_date', ['service'])
			->where('offer_date.xdate >= now()');
		if(! empty($filter)){
			$dates = [
				'datemin' => 'offer_date.date >= ?', 
				'datemax' => 'offer_date.date <= ?', 
			];
			foreach($dates as $key => $where)
				if(! empty($filter->$key)){
					$select->where($where, $filter->$key); 
				}

			foreach(['month', 'quarter'] as $time)
				if(! empty($filter->$time)){
					$val = $filter->$time;
					$op = is_array($val) ? ' in (?)' : ' = ?';
					$select->where("$time(offer_date.date) $op", $val); 	
				}
				
			$prices = [
				'pricemin' => 'offer.price >= ?', 
				'pricemax' => 'offer.price <= ?', 
				'ppricemin' => 'offer.price_partner >= ?', 
				'ppricemax' => 'offer.price_partner <= ?'
			];
			$joined = false;
			foreach($prices as $key => $where)
				if(! empty($filter->$key)){
					if(! $joined)
						$select->join('offer', 'offer.id = offer_date.offer', []);
					$select->where($where, $filter->$key); 
				}

		}
		//echo "<pre>".preg_replace('/(WHERE|AND)/', "\n$1", $select)."</pre>";
		return $select; 
	}





	protected function prepareObject($obj){
		if(! empty($obj->_dates)){
			$dt = $this->datetime();
			foreach($obj->_dates as $key => $val)
				$val->_date = $dt->date_db2ui($val->date);
		}
	}





	// получить один офер по id
	public function getOffer($offer_id, $joinDates = true){
		$opt = (object)['id' => $offer_id, 'join_date'=> $joinDates];
		$list = $this->getOffers($opt);
		return empty($list) ? null : $list[0];
	}

	// получить все оферы услуги по service_id
	public function getServiceOffers($service_id, $joinDates = true){
		$opt = (object)['service' => $service_id, 'join_date'=> $joinDates];
		return $this->getOffers($opt);
	}


	/*
	// получить языковые варианты  офера по id
	public function getOff($off, $joinDates = true){
		$opt = (object)['off' => $off, 'join_date'=> $joinDates];
		return $this->getOffers($opt);
	}
	*/




	


	private function getLangCodes(){
		$langs = $this->model()->lang()->getList();
		$lmap = [];
		foreach ($langs as $l)
			$lmap[$l->id] = strtolower($l->code);
		return $lmap;
	}
	private function prepareMlOffers($list){
		$lmap = $this->getLangCodes();
		$offs = [];
		foreach ($list as $l){
			$id = $l->off;
			if(empty($offs[$id]))
				$offs[$id] = ['off' => $id, 'langs' => []];
			$code = $lmap[$l->lang];
			$offs[$id]['langs'][$code] = $l; 
		}
		return array_values($offs);
		
	}

	// получить все оферы услуги по service_id, скруппировать по языкам
	public function getServiceMlOffers($service_id, $joinDates = true){
		$opt = (object)['service' => $service_id, 'join_date'=> $joinDates];
		$list =  $this->getOffers($opt);
		return $this->prepareMlOffers($list);
	}


	public function getMlOffer($service_id, $off_id){
		$opt = (object)['service' => $service_id,'off' => $off_id, 'join_date'=> true];
		$list = $this->getOffers($opt);
		if(empty($list)) return  null;
		$list  = $this->prepareMlOffers($list);
		return $list[0];
	}



	




	// выбрать оферы по уcловиям
	public function getOffers($opt){
		$select =  $this->db()->select()->from('offer');
		// @todo left join tour_offer
		$this->filter($select, $opt);
		$list = $select->query()->fetchAll(Zend_Db::FETCH_OBJ);
		if(! empty($opt->join_date))
			$this->joinDates($list, $opt);
		return $this->prepare($list);
	}

	private function filter($select, $opt){
		if(empty($opt)) return;
		$keys = ['id', 'service', 'off', 'lang'] ;
		foreach ($keys as $key)
			if(! empty($opt->$key)){
				$val = $opt->$key;
				$op = is_array($val) ? ' in (?)' : ' = ?';
				$select->where($key.$op, $val);
			}
		if(! empty($opt->sale))
			$select->where('stop_date >= now()');

		
	}



	private function joinDates(array $offers, $opt = null){
		if(empty($offers))
			return;
		$idx = [];
		foreach($offers as $l){
			$l->_dates = [];
			$idx[$l->id] = $l;
		}

		$select = $this->db()->select()
			->from('offer_date')
			->where('offer in(?)', array_keys($idx))
			->order('date asc');
		if(! empty($opt) && ! empty($opt->sale))
			$select->where('xdate >= now()');

		$list = $select->query()->fetchAll(Zend_Db::FETCH_OBJ);
		foreach($list as $d)
			$idx[$d->offer]->_dates[$d->date] = $d;
		foreach($offers as $o)
			$this->prepareSaleDates($o);
	}

	private function prepareSaleDates($offer){
		$now = date('Y-m-d');
		$offer->_sale_dates = [];
		foreach($offer->_dates as $d)
			if($d->xdate > $now && $d->stock > 0)
				$offer->_sale_dates[] = (object)[
					'value' => $d->date, 
					'stock' => $d->stock, 
					'stock1' => $d->stock1, 
					'stock2' => $d->stock2, 
					'text'=> preg_replace('/(\d+)-(\d+)-(\d+)/', '$3.$2.$1', $d->date)
				];
	}


	// получить офер для обновления данных без джойнов и обработок
	// при отсутствуии бросить ислкючение 
	private function _getOffer($db, $offer_id){
		$offer = $db->select()
			->from('offer')
			->where('id=?', $offer_id)
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
		if(empty($offer))
			throw new Base_ModelException("Услуга не найдена");
		return $offer;
	}





	// добавление офера из кабинета поставщика
	public function addOffer($service_id, $data){
		$db = $this->db();
		$db->beginTransaction();	
		try{
			$this->_addOffer($db, $service_id, $data);
			$db->commit();
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
	}

	// добавление офера внутри транзакции 
	// (public  - для  ServiceModel, создание услуги)
	public function _addOffer($db, $service_id, $data){
		$now = $this->now();
		$type = $data['type'];
		$isTour = ServiceModel::isTour($type);
		$lang_prices = $data['prices'];
		$off = null;
		foreach ($lang_prices as $lang => $lprice){
			// подставляем в данные цены и квоты конкртеного языка
			$lang_id = $lprice['lang_id'];
			foreach(['prices', 'quota1', 'quota2', 'quota'] as $key)
				if(isset($lprice[$key]))
					$data[$key] = $lprice[$key];
			$data = $this->preparePriceQuota($data, $type);

			$id = $this->model()->id()->nextval('offer', $db);
			if(empty($off)) $off  = $id;
			// собираем данные офера
			$insert = [
				'id' => $id, 
				'off' => $off, 
				'type' => $type, 
				'service' => $service_id,
				'lang' => $lang_id, 
				'ctime' => $now, 
				'mtime' => $now, 
				'prices' => json_encode($data['prices']), 
				'price' => $data['price'], 
				'quota' => $data['quota'], 
				'quota1' => $data['quota1'],
				'quota2' => $data['quota2'], 
			];
			if($isTour)
				$insert['hotel'] = $data['hotel']; 
			// сохраняем офер
			$db->insert('offer', $insert);
			// сохраняем даты офера
			$this->_updateOfferDates($db, $id, $service_id, $data);
		}
		
		$this->_checkDuplicatedDates($db, $service_id, $type);
		$this->updateXDate($db, $service_id); 
	}

	// цены и квоты у разных услуг устроены и хранятся по-разному
	private function preparePriceQuota($data, $service_type){
		$data['price'] = $this->getDefaultPrice($data['prices'], $service_type);
		if(ServiceModel::isTour($service_type))
			$data['quota'] = $data['quota1'] + $data['quota2'];
		else
			$data['quota1'] = $data['quota2'] = 0;
		return $data;
	}

	private function _getMlOfferIds($db, $off_id){
		$list = $db->select()
			->from('offer', ['id', 'lang'])
			->where('off=?', $off_id)
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);
		if(empty($list))
			throw new Base_ModelException("Услуга не найдена");
		$map = [];
		foreach ($list as $l) $map[$l->lang]  = $l->id;
		return $map;
	}
	


	// обновление группы языковых оферов в кабинете поставщика
	public function updateOffer($service_id, $type, $off_id, $data){
		//echo '<pre>';print_r($data); //die();

		$now = $this->now();
		$isTour = ServiceModel::isTour($type);
		$lang_prices = $data['prices'];


		$db = $this->db();
		$db->beginTransaction();	
		try{
			$ids = $this->_getMlOfferIds($db, $off_id);
			
			foreach(array_values($lang_prices) as $lprice){
				// подставляем в данные цены и квоты конкртеного языка
				$lang_id = $lprice['lang_id'];
				$offer_id = $ids[$lang_id];

				foreach(['prices', 'quota1', 'quota2', 'quota'] as $key)
					if(isset($lprice[$key]))
						$data[$key] = $lprice[$key];
				$data = $this->preparePriceQuota($data, $type);

				$fields = ['price','quota', 'quota1', 'quota2']; 
				$update = ['mtime' => $now, 'prices' => json_encode($data['prices'])];
				foreach($fields as $key)
					$update[$key] = $data[$key];

				$db->update('offer', $update, $db->quoteInto('id=?', $offer_id));
				$this->_updateOfferDates($db, $offer_id, $service_id, $data);
			}
			$this->_checkDuplicatedDates($db, $service_id, $type);
			$this->updateXDate($db, $service_id); 
			$db->commit();
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
	}

	// сохранение дат офера
	private function _updateOfferDates($db, $offer_id, $service_id, $data){
		//$dates = json_decode($data['dates']);
		$dates = $data['dates'];
		if(empty($dates))
			throw new Base_ModelException('Empty dates');

		
		$insert = [
			'offer' => $offer_id,
			'service' => $service_id,
			'stock' => $data['quota'], 
			'stock1' => $data['quota1'], 
			'stock2' => $data['quota2'], 
			'qty' => 0,
			'qty1' => 0,
			'qty2' => 0,
			// xdate обновится триггером!
		];
		$db->delete('offer_date', $db->quoteInto('offer=?', $offer_id));
		foreach ($dates as $date){
			$insert['date'] = $date; 
			$db->insert('offer_date', $insert);
		}
		
	}

	// удаление всех оферов отеля
	public function _deleteHotelOffers($db, $service_id, $hotel_id){
		// удаляем даты оферов
		$subq = $db->select()
			->from('offer', ['id'])
			->where('hotel = ?', $hotel_id);

		$db->delete('offer_date', "offer in($subq)");
		// удаляем оферы
		$db->delete('offer', $db->quoteInto('hotel=?', $hotel_id));
		// обвноялем авторелизы
		$this->updateXDate($db, $service_id);
	}




	
	public function deleteMlOffer($service_id, $off_id){

		$db = $this->db();
		$db->beginTransaction();	
		try{

			$offer = $this->getMlOffer($service_id, $off_id);
			if(empty($offer))
				throw new Base_ModelException('Offer not found');
			$hotel_id = null;
			$ids = [];
			foreach(array_values($offer['langs']) as $o){
				if(empty($hotel_id)) $hotel_id = $o->hotel;
				$ids[] = $o->id;
			}
			// запрещаем удалять последний офер отеля
			if($hotel_id){
				$hcount = $this->_getHotelMlOffersCount($db, $hotel_id);
				if($hcount < 2)
					throw new Base_ModelException('Can`t delete last hotel offer');
			}
			// удаляем даты оферов
			$db->delete('offer_date', $db->quoteInto('offer in (?)', $ids));
			// удаляем оферы
			$db->delete('offer', $db->quoteInto('id in (?)', $ids));
			// обвноялем авторелизы
			$this->updateXDate($db, $service_id);
			
			$db->commit();
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
	}

	/*
	public function deleteOffer($id){
		$db = $this->db();
		$db->beginTransaction();	
		try{
			$offer = $this->_getOffer($db, $id);
			if(empty($offer))
				throw new Base_ModelException('Offer not found');
			// запрещаем удалять последний офер отеля
			if($offer->hotel){
				$hcount = $this->_getHotelOffersCount($db, $offer->hotel);
				if($hcount < 2)
					throw new Base_ModelException('Can`t delete last hotel offer');
			}
			// удаляем даты оферов
			$db->delete('offer_date', $db->quoteInto('offer=?', $id));
			// удаляем оферы
			$db->delete('offer', $db->quoteInto('id=?', $id));
			// обвноялем авторелизы
			$this->updateXDate($db, $offer->service);
			
			$db->commit();
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
	}
	
	public function getHotelOffersCount($hotel_id){
		return  $this->_getHotelOffersCount($this->db(), $hotel_id);
	}

	public function _getHotelOffersCount($db, $hotel_id){
		return $db->select()
			->from('offer', ['count'=>'count(*)'])
			->where('hotel=?', $hotel_id)
			->query()
			->fetch(Zend_Db::FETCH_OBJ)
			->count;
	}
	*/
	public function getHotelMlOffersCount($hotel_id){
		return  $this->_getHotelMlOffersCount($this->db(), $hotel_id);	
	}
	private function _getHotelMlOffersCount($db, $hotel_id){
		return $db->select()
			->from('offer', ['count'=>'count(distinct off)'])
			->where('hotel=?', $hotel_id)
			->query()
			->fetch(Zend_Db::FETCH_OBJ)
			->count;
	}

	



	// установка партнерских цен администратором
	public function setPartnerPrices($offer_id, $prices){
		$db = $this->db();
		$db->beginTransaction();	
		try{
			
			// извлекаем офер
			$offer = $this->_getOffer($db, $offer_id);
			// цена по умолчанию
			$price = $this->getDefaultPrice($prices, $offer->type);
			// 
			$update = [
				'prices_partner' => $prices, 
				'price_partner' => $price,
				'mtime' => $this->now() 
			];
			$db->update('offer', $update, $db->quoteInto('id=?', $offer->id));

			// обновляем мин партнерскую цену сервиса
			$service_id  = $offer->service;
			$min = "select min(price_partner) from offer where service = $service_id";
			$sql = "update service set price_partner = ($min) where id = $service_id";
			$db->query($sql);

			$db->commit();
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}

	}






	// проверить, что для всех оферов сервиса партнерские цены установлоены 
	public function isPartnerPricesComplete($service_id){
		$res = $this->db()
			->select()
			->from('offer', ['id'])
			->where('prices_partner is null')
			->where('service=?', $service_id)
			->where('stop_date >= now()')
			->limit(1)
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
		return empty($res); 
	}	

	// цена по умолчанию - зависит от типа услуги
	private function getDefaultPrice($prices, $type){
//		$index = ServiceModel::isExcursion($type) ? 1 : 0;
		$index = 0; // GIRUS-189 цена всегда из первой позиции
		if(! is_array($prices))
			$prices = json_decode($prices);
		return $prices[$index][0];
	}

	

	/***************** бронирование и возврат *****************/

	/** списание со склада при заказе */
	public function bookStock($db, $offer_id, $date, $count, $count1, $count2){
		$this->changeStock($db, $offer_id, $date, $count, $count1, $count2, true);
	}
	/** зачисление на склад при аннулировании */
	public function backStock($db, $offer_id, $date, $count, $count1, $count2){
		$this->changeStock($db, $offer_id, $date, $count, $count1, $count2, false);
	}

	/** обновление склада при заказе и аннулировании */
	private function changeStock($db, $offer_id, $date, $count, $count1, $count2, $isBook){
		$count = intval($count);
		$this->check($count > 0);
		// бронирование или возврат 
		if($isBook){
			list($stock, $qty) = ["stock - $count", "qty + $count"];
			list($stock1, $qty1) = ["stock1 - $count1", "qty1 + $count1"];
			list($stock2, $qty2) = ["stock2 - $count2", "qty2 + $count2"];
		}else{
			list($stock, $qty) = ["stock + $count", "qty - $count"];
			list($stock1, $qty1) = ["stock1 + $count1", "qty1 - $count1"];
			list($stock2, $qty2) = ["stock2 + $count2", "qty2 - $count2"];
		}
		$update = [
			'stock' => $this->expr($stock),
			'stock1' => $this->expr($stock1),
			'stock2' => $this->expr($stock2),
			'qty' => $this->expr($qty), 
			'qty1' => $this->expr($qty1), 
			'qty2' => $this->expr($qty2), 
		];
		$where = [
			$db->quoteInto('offer = ?', $offer_id),
			$db->quoteInto('date = ?', $date), 
		];
		// для бронирования доп. проверки 
		if($isBook){
			$where[] = $db->quoteInto('stock >= ?', $count);
			$where[] = $db->quoteInto('stock1 >= ?', $count1);
			$where[] = $db->quoteInto('stock2 >= ?', $count2);
			$where[] = 'xdate > now()';
		}

		$rowcount = $db->update('offer_date', $update, $where);
		if($rowcount != 1)
			throw new QuotaException("No quota");
	}

	/** 
	* Триггер для проверки дубликатов
	* Чтобы при бронировании для одной даты был только один офер
	* У тура + отеля даты оферов должны быть уникальными
	* У других услуг вообще все даты оферов должны быть уникальными
	* У других услуг пока только по одному оферу на услугу, 
	* и в базе  сработает уникальный ключ на offer_date(ofer, date)
	* Но все равно оставим и для них проверку, чтобьы потом при дорработках 
	* не возникло проблем 
	*/
	private function _checkDuplicatedDates($db, $service_id, $service_type){
		$select = $db->select()
			->from(['d'=>'offer_date'], ['date'])
			->join(['o' => 'offer'], 'o.id = d.offer',['hotel'])
			->where('d.service=?', $service_id)
			->group(['d.date', 'o.lang'])
			->having('count(*) > 1')
			->order('d.date asc');
		if(ServiceModel::isTour($service_type))
			$select->group('o.hotel');
		//echo $select; die();
		$dates = $db->fetchCol($select);
		if(! empty($dates))
			throw new Base_ModelException(
				"Для этих дату уже настроены квоты и цены: ".
				$this->formatDateList($dates, 10)
			);
		
	}
	private function formatDateList($dates, $max){
		$dt = $this->datetime();
		$list = [];
		foreach($dates as $d)
			$list[] = $dt->date_db2ui($d);
		$list = array_slice($dates, 0, $max);
		$str = implode(", ", $list);
		if(count($dates) > count($list))
			$str.= " и т.д.";
		return $str;
	}



	/** 
	Триггер для обновления дат авториелиза и мин цен
	Вызывается при создании/изменении офера и срока авторелиза сервиса
	Обновляет время авторелиза для дат, оффера и сервиса
	Также обновляет мин цену сервиса

	*/
	public function updateXDate($db, $service_id){
		// обновляем время авторелиза для всех дат оферов сервиса
		$stop_days = "select stop_days from service where id = $service_id";
		$db->query("
			update offer_date 
			set xdate = date_sub(date, INTERVAL ($stop_days) DAY)
			where service = $service_id
		");
		// обновляем время авторелиза для всех оферов сервиса
		$db->query("
			update offer, (
				select offer, max(xdate) as xdate 
				from offer_date 
				where service = $service_id
				group by offer 
			) d set 
			offer.stop_date = d.xdate
			where offer.id = d.offer
		");
		// обновляем время авторелиза и цены сервиса из оферов
		$r = $db
			->select()
			->from('offer', [
				'count' => 'count(*)',
				'price' => 'min(price)',
				'price_partner' => 'min(price_partner)',
				'stop_date' => 'max(stop_date)',
			])
			->where('service=?', $service_id)
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
		// удаление всех оферов запрещено !
		if(empty($r->count))
			throw new Base_ModelException('No offers');
		$update = [
			'price' => $r->price,
			'price_partner' => $r->price_partner,
			'stop_date' => $r->stop_date,
		];
		$db->update('service', $update, $db->quoteInto('id=?', $service_id));

		/*
		$db->query("
			update service s, (
				select 
				max(stop_date) as stop_date,
				min(price) as price, 
				min(price_partner) as price_partner
				from offer 
				where service = $service_id
			) o 
			set 
			s.stop_date = o.stop_date,
			s.price = o.price,
			s.price_partner = o.price_partner 
			where s.id = $service_id
		");
		*/
	}

	protected function check($crit, $error = 'Check error'){
		if(! $crit) throw new Exception($error);
	}

}

