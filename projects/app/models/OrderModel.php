<?php
/*
Заказ

drop table ord;

CREATE TABLE `ord` (
  `id` int(11) NOT NULL,
  `ctime` datetime NOT NULL,
  `ptime` datetime DEFAULT NULL,
  `xtime` datetime DEFAULT NULL,
  `etime` datetime DEFAULT NULL,
  `mtime` datetime NOT NULL,
  `status` enum('booked','completed','canceled','canceling') DEFAULT NULL,
  `cancel_reason` enum('client','expired') DEFAULT NULL,
  `seller` int(11) NOT NULL,
  `user` int(11) NOT NULL,
  `service` int(11) NOT NULL,
  `service_type` enum('tour') NOT NULL,
  `service_info` text NOT NULL,
  `date` date NOT NULL,
  `qty` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `cost` int(11) NOT NULL,
  `pay` int(11) NOT NULL,
  `next_pay` int(11) NOT NULL,
  `next_time` datetime NOT NULL,
  `pay_days` int(11) NOT NULL,
  `terms` text NOT NULL,
  `fine` int(11) DEFAULT NULL,
  `back` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `service_user_ord` (`service`,`user`,`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE `pay` (
  `id` int(11) NOT NULL,
  `ord` int(11) NOT NULL,
  `value` int(11) NOT NULL,
  `status` enum('started','completed') NOT NULL,
  `ctime` datetime NOT NULL,
  `mtime` datetime NOT NULL,
  `info` text,
  PRIMARY KEY (`id`),
  KEY `ord` (`ord`),
  CONSTRAINT `pay_ibfk_1` FOREIGN KEY (`ord`) REFERENCES `ord` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;




alter table ord add column msg_user integer not null default 0;
alter table ord add column msg_seller integer not null default 0;




*/

class OrderModel extends Base_SimpleModel{

	// тайм-аут оплаты, минуты
	const PAY_TIMEIOUT =  120;

	// статусы заказа
	const BOOKED = 'booked';
	const COMPLETED = 'completed';
	const CANCELING = 'canceling';
	const CANCELED = 'canceled';


	static $STATUS = [
		self::BOOKED => 'Подтверждена',
		self::COMPLETED => 'Оплачена',
		self::CANCELING => 'Возврат средств',
		self::CANCELED => 'Аннулирована',
	];

	public static function getStatuses(){
		return self::$STATUS;
	}
	public static function getStatusName($status){
		return self::$STATUS[$status];
	}

	// можно ли отменять заявку в этом статусе
	private function isCancelable($status){
		switch($status){
			case self::BOOKED:
			case self::COMPLETED:
				return true;
			case self::CANCELING:
			case self::CANCELED:
				return false;
			default:
				throw new Exception('Unreachable statement');
		}
	}

	const REASON_CLIENT  = 'client';
	const REASON_EXPIRED  = 'expired';


	public function __construct(){
		$this->table = 'ord';
		$this->sort = 'ctime desc';
		$this->whereFields = ['seller', 'user', 'status', 'service', 'service_type', 'promo' ];
	}
	public function get($id){
		$obj = $this->_get($id);
		if(empty($obj))
			return null;
		if(! $this->isOrderExpired($obj))
			return $obj;
		// если бот не успел аннулировать просроченную заявку
		// аннулируем заявку прямо здесь
		$this->cancelExpired($obj->id);
		return $this->_get($id);
	}

	private function _get($id){
		$obj = $this->db()
			->select()
			->from('ord')
			->where('id=?', $id)
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
		if($obj->visa){
			$obj->visa = $this->model()->visa()->get($id);
			$this->check(! empty($obj->visa));
		}
		return $this->prepare($obj);
	}


	private function isOrderExpired($obj){
		return ($obj->status == self::BOOKED && time() >= strtotime($obj->next_time));
	}

	protected function prepareObject($obj){

		if($obj->status == self::BOOKED){
			// срок платежа
			$delta = strtotime($obj->next_time) - time();
			if($delta <= 0)
				$delta = 1;
			$obj->_next_delta = $delta;
		}

		$dt = $this->datetime();
		$obj->_ctime = $dt->db2ui($obj->ctime);
		$obj->_mtime = $dt->db2ui($obj->mtime);
		$obj->_ptime = $obj->ptime ? $dt->db2ui($obj->ptime) : null;
		$obj->_xtime = $obj->xtime ? $dt->db2ui($obj->xtime) : null;
		$obj->_etime = $obj->etime ? $dt->db2ui($obj->etime) : null;
		$obj->_date  = $dt->date_db2ui($obj->date);
		$obj->_next_time  = $obj->next_time ? $dt->db2ui($obj->next_time) : null;


		$obj->_status = self::$STATUS[$obj->status];
		$terms = new Terms(self::PAY_TIMEIOUT, $obj->terms, $obj->pay_days, $obj->date, $obj->cost);
		$obj->_terms = $terms;
		//$obj->_plan = $terms->createSchedule($now, , 0);

		$obj->_service_type =  ServiceModel::getTypeName($obj->service_type);
		#echo "<pre>";print_r(json_decode($obj->service_info)); die();
		$obj->_service_info = json_decode($obj->service_info)->text;

		$info = $obj->_order_info = json_decode($obj->order_info);

		switch($obj->service_type){
			case ServiceModel::TOUR:
				$room1 = L('orderform-room1');
				$room2 = L('orderform-room2');
				$places = [
					0 => $room2.', '.L('orderform-adult2'),
					1 => $room1.', '.L('orderform-adult1'),
					2 => $room2.', '.L('orderform-adult3'),
					3 => $room2.', '.L('orderform-adult2child1'),
					4 => $room2.', '.L('orderform-adult2child1bed'),
					5 => $room2.', '.L('orderform-adult1child1'),
				];

				$obj->summary = [
					new LNumber($info->man, 'number-man')
				];
				$obj->details = [];
				$man = $info->man;
				//if($info->child)
				//	$man .= ' (взрослых: '.$info->adult.', детей: '. $info->child.')';
				$obj->details[] = [L('my-orders-item-count'), $man];
				$rooms = [];
				foreach($info->rooms as $r){
					list($rtype, $rcount) = $r;
					$rooms[] = $rcount.' x '.$places[$rtype];
				}

				$obj->details[] = [L('my-orders-item-placement'),  implode('<br>', $rooms)];
				break;

			case ServiceModel::EXCURSION:
				$obj->summary = [
					$info->time,
					new LNumber($info->man, 'number-man')
				];

				$obj->details = [
					[L('my-orders-item-time'),  $info->time],
					[L('my-orders-item-count'), $info->man],
				];
				if(! empty($info->child3)){
					$name = new LJoin(' ',L('orderform-childs'), L('orderform-child3'));
					$obj->details[] = [$name , $info->child3];
				}
				if(! empty($info->child14)){
					$name = new LJoin(' ',L('orderform-childs'), L('orderform-child14'));
					$obj->details[] = [$name , $info->child14];
				}

				break;
			case ServiceModel::GUIDE:
			case ServiceModel::TRANSLATOR:
				$obj->summary = [L('my-orders-item-lang').' '.$info->lang];
				$obj->details = [[L('my-orders-item-lang'), $info->lang]];
				break;
			default:
				throw new Exception("Not implemented");

		}

		$obj->isCanVisaOrder = $this->isCanVisaOrder($obj);


		return $obj;
	}


	// можно ли добавить визовую поддержку?
	private function isCanVisaOrder($order){
		// только туры
		// только неаннулированные заказы
		// мин стоимость заказа - 20 евро с человека
		return (
			empty($order->visa) &&
			$order->service_type == ServiceModel::TOUR &&
			in_array($order->status, [self::BOOKED, self::COMPLETED]) &&
			$order->cost >= $this->model()->visa()->getVisaPrice() *  $order->_order_info->man
		);
	}

	// автоблокировка просроченных заявок
	public function getExpiredOrders(){
		$now = date("Y-m-d H:i:s");
		return $this->db()
			->select()
			->from('ord')
			->where('status=?', self::BOOKED)
			->where('next_time <=?', $now)
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);
	}

    // зявки, которые будут аннулированы через 24 часа.
    public function getNearestAnnulOrders(){
        $threshold = date("Y-m-d H:i:s", time() + 24 * 60 * 60);
        return $this->db()
            ->select()
            ->from('ord')
            ->where('status=?', self::BOOKED)
            ->where('next_time <=?', $threshold)
            ->query()
            ->fetchAll(Zend_Db::FETCH_OBJ);
    }

	private function check($crit, $error = 'Assertion error'){
		if(! $crit) throw new Exception($error);
	}

	public function create($order, $user_id){
		// покупатель
		$user = $this->model()->user()->get($user_id);
		$this->check(! empty($user));
		$this->check($user->status == UserModel::ACTIVE);
		$this->check($user->type == UserModel::CLIENT || $user->type == UserModel::PARTNER);


		// офер
		$offer_id = $order->id;
		$offer = $this->model()->offer()->getOffer($offer_id, false);
		$this->check(! empty($offer));
		//echo "<pre>";print_r($order); die();
		$lang = $this->model()->lang()->get($offer->lang);
		$lang_code = mb_strtolower($lang->code);

		// услуга
		$service_id = $offer->service;
		$service = $this->model()->service()->get($service_id);
		$this->check(! empty($service));
		$service_type = $service->type;
		$service = $this->model()->service()->getSaleService($service_id, $service_type, $lang_code);


		//echo "<pre>";print_r($lang_code); die();

		#$model = $this->model()->service()->getServiceModel($service_type);
		#$service = $model->get($service_id);
		#$model->joinKeys([$service]);
		# краткая информация

		$info = $this->getServiceInfo($service, $offer, $lang_code);
		$service_info = $this->json($info);

		$isPartner = ($user->type == UserModel::PARTNER);
		$service_data = $this->model()->orderService()->create($service, $offer, $lang, $isPartner);



		// параметры заказа
		$date = $order->date;
		$order_info = $order->info;
		$info = json_decode($order->info);

		//echo '<pre>';print_r($order); print_r($info);die();


		if($service_type == ServiceModel::TOUR){
			$qty = intval($info->man);
			$qty1 = intval($info->stock1);
			$qty2 = intval($info->stock2);
			$cost = intval($info->cost);
			$this->check($qty > 0, "Invalid qty: $qty");
		}else if($service_type == ServiceModel::EXCURSION){
			$qty = intval($info->man);
			$qty1 = $qty2 = 0;
			$cost = intval($info->cost);
			$this->check($qty > 0, "Invalid qty: $qty");
		}else{
			$qty = 1;
			$qty1 = $qty2 = 0;
			$cost = intval($info->cost);
			$found = false;
			foreach ($service->_langs as $l)
				if($l->code == $info->lang){
					$found = true;
					break;
				}
			$this->check($found, "Invalid lang: ".$info->lang);
		}

		// TODO!!!! стоимость не проверяется ????
		// цена и стоимость
		//$price = $user->type == UserModel::PARTNER ? $service->price_partner :  $service->price;
		//$cost = $price * $qty;

		// дата и время бронирования
		$now = date("Y-m-d H:i:s");

		// ближайший  платеж
		$terms = $service->terms ? json_decode($service->terms) : [];
		$planner = new Terms(self::PAY_TIMEIOUT, $terms, $service->pay_days, $date, $cost);
		$nextPay = $planner->getNextPay($now, 0);


		$seller_id = $service->seller;

		$db = $this->db();
		$db->beginTransaction();
		try{
			$order_id = $this->model()->id()->nextval('ord', $db);
			$db->insert('ord', [
				'id' => $order_id,
				'ctime' => $now,
				'mtime' => $now,
				'status' => self::BOOKED,
				'user' => $user_id,
				'seller' => $seller_id,
				'offer' => $offer_id,
				'lang' => $lang->id,
				'service' => $service_id,
				'service_type' => $service_type,
				'service_info' => $service_info,
				'order_info' => $order_info,
				'pay_days' => $service->pay_days,
				'terms' => $service->terms,
				//'lang' => $lang,
				'date' => $date,
				'qty' => $qty,
				'qty1' => $qty1,
				'qty2' => $qty2,
				//'price' => $price,
				'base_cost' => $cost,
				'cost' => $cost,
				'pay' => 0,
				'next_pay' => $nextPay->sum,
				'next_time' => $nextPay->time,
			]);

			// блокируем квоту, при недостатке бросает исключение
			$this->model()->offer()->bookStock($db, $offer_id, $date, $qty, $qty1, $qty2);
			// письма
			$this->model()->event()->onOrderCreate($db, $order_id);
			// @todo счетчики заказов
			$rowcount = $db->update('user',
				['ord_count' => $this->expr('ord_count + 1')],
				$db->quoteInto('id in (?)', [$user_id, $seller_id])
			);
			$this->check($rowcount == 2);
			// update user set ord_count where $seller_id
			// update user set ord_count where $user_id

			// копия данных услуги
			$this->model()->orderService()->save($order_id, $service_data);

			$db->commit();
			return $order_id;
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
	}



	// обработка оплаты заказа
	public function _paymentOrder($db, $id, $sum, $now){
		$visaPrice = $this->model()->visa()->getVisaPrice();

		$order = $this->_getOrder($db, $id);
		if($order->status != self::BOOKED)
			throw new Base_ModelException('Заявка не может быть оплачена');
		$pay = $order->pay + $sum;
		$update  = ['pay' => $pay, 'mtime' => $now];

		// полная оплата?
		$completed = ($pay >= $order->cost);
		if($completed){
			$update['status'] = self::COMPLETED;
			$update['ptime'] = $now;
			$update['next_pay'] = null;
			$update['next_time'] = null;
		}else{
			$planner = new Terms(self::PAY_TIMEIOUT, $order->terms, $order->pay_days, $order->date, $order->cost);
			$nextPay = $planner->getNextPay($now, $pay);
			$update['next_pay'] = $nextPay->sum;
			$update['next_time'] = $nextPay->time;
		}

		// обновляем заказ
		$rowcount = $db->update('ord',$update, [
			$db->quoteInto('id = ?', $id),
			$db->quoteInto('status = ?', self::BOOKED)
		]);
		$this->check($rowcount == 1);

		if($order->visa){
			$visa = $this->_getVisa($db, $id);
			if($visa->status == VisaModel::READY){
				$visa_cost = $visa->white ? $visaPrice * $visa->qty  : $order->cost;
				if($pay >= $visa_cost){
					$update = [
						'cost' => $visa_cost,
						'status' => VisaModel::PAYED,
						'ptime'=>$now];
					$db->update('visa', $update, $db->quoteInto('ord = ?', $id));
				}
			}
		}
		// уведомления
		$this->model()->event()->onOrderPay($db, $order->id, $completed);
	}

	// применить промо-код
	public function applyPromo($id,  $code){
		$now = date("Y-m-d H:i:s");
		$db = $this->db();
		$db->beginTransaction();
		try{
			$order = $this->_getOrder($db, $id);
			$valid = (
				$order->status == OrderModel::BOOKED &&
				$order->promo == null &&
				$order->pay == 0
			);


			if(! $valid)
				throw new Base_ModelException(L('my-promo-locked'));
			$promo = $this->model()->promo()->_get($db, $code);
			if(empty($promo))
				throw new Base_ModelException(L('my-promo-notfound'));
			if(! $promo->_available)
				throw new Base_ModelException(L('my-promo-invalid'));
			if(strpos($promo->service_type, $order->service_type) === false)
				throw new Base_ModelException(L('my-promo-locked'));
			// вычисляем стоимости
			$promo_cost = $promo->_value;
			if($promo->percent)
				$promo_cost = round($order->base_cost /100.00 * $promo->_value);
			$order_cost = $order->base_cost - $promo_cost;
			if($order_cost <= 0)
				throw new Base_ModelException(L('my-promo-locked'));



			$planner = new Terms(self::PAY_TIMEIOUT, $order->terms, $order->pay_days, $order->date, $order_cost);
			$nextPay = $planner->getNextPay($now, 0);

			$promo_value = 	$promo->_value.' '.$promo->_unit;
			$promo_info = $this->json(['time' => $now, 'value' => $promo_value]);
			// обновление заявки
			$update = [
				'promo' => $code,
    			'promo_info' => $promo_info,
    			'promo_cost' => $promo_cost,
				'cost' => $order_cost,
				'next_pay' => $nextPay->sum,
				'next_time' => $nextPay->time,
				'mtime' => $now
			];

			$rowcount = $this->model()->promo()->setUsed($db, $code);
			$this->check($rowcount == 1);
			$rowcount = $db->update('ord',$update, $db->quoteInto('id = ?', $id));
			$this->check($rowcount == 1);
			$db->commit();
			return $promo_value;
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
	}

	// отмена заказа пользователем
	public function cancelClient($id, $user_id){
		return $this->cancelOrder($id, self::REASON_CLIENT, $user_id);
	}
	// отмена заказа по таймауту
	public function cancelExpired($id){
		return $this->cancelOrder($id, self::REASON_EXPIRED);
	}
	// омена заказа
	// @@TODO !!! дождаться подвисших платежей ???????
	private function cancelOrder($id, $cancel_reason, $user_id = null){

		$db = $this->db();
        $withTransaction = !($db->getConnection()->inTransaction());
        if($withTransaction)
    		$db->beginTransaction();
		try{
			// ищем и проверяем заказ
			$order = $this->_getOrder($db, $id);
			if(! $this->isCancelable($order->status)){
                if($withTransaction)
    				$this->rollback($db);
				return false;
			}
			if($cancel_reason == self::REASON_CLIENT){
				$this->check($order->user == $user_id);
				$now = date("Y-m-d H:i:s");
			}else if($cancel_reason == self::REASON_EXPIRED){
				$this->check($this->isOrderExpired($order));
				$now = $order->next_time;
			}else{
				throw new Exception("Invalid cancel_reason: '$cancel_reason'");
			}
			// сумма к возврату
			$back = $order->pay;
			// вычисляем штраф и сумму к возврату
			$terms = new Terms(self::PAY_TIMEIOUT, $order->terms, $order->pay_days, $order->date, $order->cost);
			$fine = $terms->getFine($now);
			// если предоплаты  не хватаетна штраф, штрафуем на все
			if($fine > $back)
				$fine = $back;
			$back = $back - $fine;
			// если визовая заявка оплачена, за нее тоже есть штраф
			$visa_fine = 0;
			if($order->visa){
				$visa = $this->_getVisa($db, $id);
				if($visa->status != VisaModel::READY){
					$visa_fine = $visa->cost;
					// если предоплаты  не хватает на штраф, штрафуем на все
					if($visa_fine > $back)
						$visa_fine = $back;
					$back = $back - $visa_fine;
				}
			}
			// есть ли сумма к возврату?
			$isBack = ($back > 0);

			// обновление статуса
			$update = [
				'fine' => $fine,
				'back' => $back,
				'visa_fine' => $visa_fine,
				'mtime' => $now,
				'xtime' => $now,
				'etime' => $isBack ? null : $now,
				'status' =>  $isBack ? self::CANCELING : self::CANCELED,
				'cancel_reason' => $cancel_reason,
			];

			$rowcount = $db->update('ord',$update, [
				$db->quoteInto('id = ?', $id),
				$db->quoteInto('status = ?', $order->status)
			]);
			$this->check($rowcount == 1);
			if($order->visa)
				$db->update('visa',
					['status'=>VisaModel::CANCELED, 'etime'=>$now],
					$db->quoteInto('ord = ?', $id)
				);

			// возвращаем квоту
			$this->model()->offer()->backStock(
				$db, $order->offer, $order->date,
				$order->qty, $order->qty1, $order->qty2
			);
			// отправить письма покупателю, продавцу и админу
			$this->model()->event()->onOrderCancel(
				$db, $order->id, $cancel_reason==self::REASON_EXPIRED, $isBack
			);
			// увеличить счетчик возвратов у админа
			if($isBack)
				$this->updateBackCounter($db);
            if($withTransaction)
                $db->commit();
			return true;
		}catch(Exception $ex){
            if($withTransaction)
                $this->rollback($db, $ex);
            return false;
		}
	}

	// средства возвращены
	public function setBackComplete($id){
		$now = date("Y-m-d H:i:s");
		$db = $this->db();
		$db->beginTransaction();
		try{
			// ищем и проверяем заказ
			$order = $this->_getOrder($db, $id);
			if($order->status != self::CANCELING)
				throw new Base_ModelException('Действие не может быть выполнено');
			// обновление статуса
			$rowcount = $db->update('ord',
				['status' => self::CANCELED, 'mtime' => $now, 'etime' => $now],
				[$db->quoteInto('id = ?', $id),	$db->quoteInto('status = ?', $order->status)]
			);
			$this->check($rowcount == 1);
			// отправить письма
			$this->model()->event()->onOrderBack($db, $order->id);
			$this->updateBackCounter($db);
			$db->commit();
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
	}

	private function updateBackCounter($db){
		$sql =
			"replace into counter(type,name, value) ".
			"select 'order', 'back', count(*) from ord ".
			"where status= 'canceling'";
		$db->query($sql);
	}


	public function _getOrder($db, $id){
		$order = $db->select()
			->forUpdate()
			->from('ord')
			->where('id=?', $id)
			->query()->fetch(Zend_Db::FETCH_OBJ);
		$this->check(! empty($order));
		return $order;
	}
	public function _getVisa($db, $id){
		$visa = $db->select()
		->forUpdate()
		->from('visa')
		->where('ord=?', $id)
		->query()->fetch(Zend_Db::FETCH_OBJ);
		$this->check(! empty($visa));
		return $visa;
	}



	// краткая информация об услуге для заказа
	private function getServiceInfo($service, $offer, $lang){

		$isTrip = ServiceModel::isTrip($service->type);
		$isTour = ServiceModel::isTour($service->type);
		$info = (object)[];

		$langs = [];
		foreach ($service->_langs as $l) $langs[] = $l->code;
		$langs = implode('/', $langs);

		$town = $service->_town->_name->$lang;


		if($isTrip){
			$info->target = $service->_target->_name->$lang;
			$info->town = $town;
			$info->duration = $service->duration;
			$info->langs = $langs;

			$unit = $isTour ? 'number-night' : 'number-min';
			$duration = LNumber::talk($info->duration, $unit, $lang);

			$text = [
				$info->target,
				$info->town,
				$duration,
				$info->langs,
			];

			if($isTour){
				$hotel = null;
				foreach($service->_hotels as $h)
					if($h->id == $offer->hotel){
						$hotel = $h;
						break;
					}
				if($hotel){
					$info->hotel = $hotel->_name->$lang;

					if(empty($hotel->_star) || empty($hotel->_star->_name->$lang))
						$info->star = '';
					else
						$info->star = $hotel->_star->_name->$lang;

					if(empty($hotel->_food) || empty($hotel->_food->_name->$lang))
						$info->food = '';
					else
						$info->food = $hotel->_food->_name->$lang;

					$text[] = $info->hotel;
					$text[] = $info->star;
					$text[] = $info->food;
				}
			}else{
				$info->food = $service->_food->code;
				$text[] = $info->food;
			}
		}else{
			$info->town = $town;
			$info->langs = $langs;
			$text = [
				$info->town,
				$info->langs,
			];
		}
		$info->text = implode(', ', array_filter($text));
		return $info;
	}



	protected function _select($select, $opt){
		parent::_select($select, $opt);
	}




	public function joinKeys($objects){
		if(empty($objects)) return;

		// один-ко-многим
		$join = ['user','seller'];
		foreach($join as $key){
			$dict = [];
			foreach($objects as $t)
				$dict[$t->$key] = false;
			$list = $this->db()->select()
				->from($key)
				->where('id in (?)', array_keys($dict))
				->query()->fetchAll(Zend_Db::FETCH_OBJ);
			foreach($list as $l)
				$dict[$l->id] = $l;
			$field = '_'.$key;
			foreach($objects as $t)
				if(! empty($dict[$t->$key]))
					$t->$field = $dict[$t->$key];
		}

	}
	// статистика по заказам пользоdателя
	public function getUserStat($user_type, $user_id){
		$cols = [
			'status' => 'status',
			'count' => 'count(*)',
			'cost' => 'avg(cost)',
			'mintime' => 'min(ctime)',
			'maxtime' => 'max(mtime)'
		];
		$field = $user_type == UserModel::SELLER ? 'seller' : 'user';
		$list = $this->db()->select()
			->from('ord', $cols)
			->where($field.'=?', $user_id)
			->group('status')
			->order('status asc')
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);
		if(empty($list)) return null;
		$dt = $this->datetime();
		$total = (object)[
			'status' => 'total',
			'count' => 0,
			'cost' => 0,
			'mintime' => '9999-99-99 00:00:00',
			'maxtime' => '0000-00-00 00:00:00'
		];
		foreach($list as $l){
			$total->count += $l->count;
			$total->cost += $l->cost * $l->count;
			if($total->mintime > $l->mintime)
				$total->mintime = $l->mintime;
			if($total->maxtime < $l->maxtime)
				$total->maxtime = $l->maxtime;
			$l->_mintime = $dt->db2ui($l->mintime);
			$l->_maxtime = $dt->db2ui($l->maxtime);
			$l->cost = intval(round($l->cost));

		}
		$total->cost =  intval(round($total->cost/$total->count));
		$total->_mintime = $dt->db2ui($total->mintime);
		$total->_maxtime = $dt->db2ui($total->maxtime);
		$list[] = $total;
		return $list;
	}



}
