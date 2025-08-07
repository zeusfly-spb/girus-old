<?php
/*
Триггерные уведомления по email
В этом классе инкапсулируем обработку триггерных рассылок
Обрабатывать сразу или через очередь - решим позже

insert into id values('event', 0);

drop table event;

CREATE TABLE `event` (
  `id` int(11) NOT NULL,
  `type` varchar(64) NOT NULL,
  `status` enum('created','completed','failed','error') NOT NULL,
  `rcount` int(11) DEFAULT '0',
  `ctime` datetime NOT NULL,
  `ltime` datetime DEFAULT NULL,
  `data` text,
  `debug` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8



*/

class EventModel extends Base_SimpleModel{

	const MAX_RETRY = 3;

	const CREATED    = 'created';
	const COMPLETED  = 'completed';
	const FAILED     = 'failed';
	const ERROR     = 'error';

	public function __construct(){
		$this->table = 'event';
		$this->sort = 'ctime asc';
		$this->whereFields = ['type', 'status'];
	}

	
	/********** События и обработка **********/


	// регистрация нового пользователя -> письмо пользователю с токеном
	public function onUserRegister($db, $token,  $name, $email, $hasOrder){
		$link = $this->url(['token' => $token], 'token');
		$tpl = $hasOrder ? 'user.register_order':'user.register';
		$this->sendEmail($db, $tpl, $email, ['user.name' => $name, 'link' => $link]);
		// todo письмо админу? или группировать?
	}

	// восстановление пароля -> письмо пользователю с токеном
	public function onUserRestore($db, $token, $name, $email){
		$link = $this->url(['token' => $token], 'token');
		$this->sendEmail($db,'user.register', $email, ['user.name' => $name, 'link' => $link]);
	}

	// подвтерждение регистрации админом -> письмо пользователю со ссылкой токеном
	public function onUserCheck($db, $type, $name, $email){
		$link = $this->url([], $type.'_my');
		$this->sendEmail($db,'user.checked', $email, ['user.name' => $name, 'link' => $link]);
	}

	// Создание заказа -> письмо продавцу и пользователю
	public function onOrderCreate($db, $order_id){
		$this->addEvent($db, 'OrderCreate', ['order_id' => $order_id]);
	}
	public function handleOrderCreate($db, $data){
		$id = $data->order_id;
		$order  = $this->getOrder($id);
		$seller = $this->getUser($order->seller);
		$user = $this->getUser($order->user);
        // Письмо продавцу.
		$this->sendUserEmail($db, 'order.created', $seller, ['link' => $this->getOrderUrl($id, $seller)]);
        // Письмо покупателю, если даты оплаты нет, то такое же, как продавцу, а если есть то с напоминанием об оплате.
		$this->sendUserEmail($db, $order->next_time ? 'order.created.buyer.next_time' : 'order.created', $user, ['link' => $this->getOrderUrl($id, $user)], $order);
	}

    /**
     * Добавляем в очерель ровно одно уведомление об аннулировании для заказа.
     * @param $order_id
     * @return bool флаг того, добавлено уведомление (true) или нет, оно уже есть.
     */
    public function addNewNotifyAnnulEvent($order_id){
        // Проверим, есть ли уже уведомление в очереди.
        $cnt = $this
            ->db()
            ->select()
            ->from($this->table)
            ->where('type = ?', 'BuyerNotifyAnnul')
            ->where('data = ?', json_encode(['order_id' => $order_id], JSON_UNESCAPED_UNICODE))
            ->reset(Zend_Db_Select::COLUMNS)
            ->columns(['count'=>'count(*)'])
            ->query()->fetch(Zend_Db::FETCH_OBJ)
            ->count;
        if(!$cnt){
            // добавляем уведомление
            $this->addNotifyAnnulEvent($order_id);
        }
        return !$cnt;
    }
    private function addNotifyAnnulEvent($order_id){
        $this->addEvent($this->db(), 'BuyerNotifyAnnul', ['order_id' => $order_id]);
    }
    // Обработка события уведомления покупателя, событие генерится ботом проверки статуса заказа.
    public function handleBuyerNotifyAnnul($db, $data){
        $id    = $data->order_id;
        $order = $this->getOrder($id);
        // Посылаем предупреждение только для созданных заказов.
        if($order->status != OrderModel::BOOKED)
            return;
        $user = $this->getUser($order->user);
        // Письмо покупателю с предупреждением о скором аннулировании заказа.
        $this->sendUserEmail($db, 'order.notify_annul.buyer', $user, ['link' => $this->getOrderUrl($id, $user)], $order);
    }

	// отмена заказа -> письмо продавцу и пользователю, а если возврат - письмо админу!
	public function onOrderCancel($db, $order_id, $isExpired, $isBack){
		$this->addEvent($db, 'OrderCancel', ['order_id' => $order_id, 'expired' => $isExpired, 'back' => $isBack]);
	}

	public function handleOrderCancel($db, $data){
		$id = $data->order_id;
		$order  = $this->getOrder($data->order_id);
		$seller = $this->getUser($order->seller);
		$user = $this->getUser($order->user);
		$tpl =  $data->expired ? 'order.expired' : 'order.canceled';
		$this->sendUserEmail($db, $tpl, $seller, ['link' => $this->getOrderUrl($id, $seller)]);
		$this->sendUserEmail($db, $tpl, $user, ['link' => $this->getOrderUrl($id, $user)]);
		if($data->back){
			// @todo письмо админу?
		}
	}

	// возврат средств по заказу -> письмо пользователю
	public function onOrderBack($db, $order_id){
		$this->addEvent($db, 'OrderBack', ['order_id' => $order_id]);
	}
	public function handleOrderBack($db, $data){
		$id = $data->order_id;
		$order  = $this->getOrder($data->order_id);
		$user = $this->getUser($order->user);
		$this->sendUserEmail($db, 'order.back', $user, ['link' => $this->getOrderUrl($id, $user)]);
	}


	// Оплата заказа (частичная или полная) -> письмо продавцу и пользователю
	public function onOrderPay($db, $order_id,  $isPayComplete){
		$this->addEvent($db, 'OrderPay', ['order_id' => $order_id,'paycomplete' => $isPayComplete]);
	}
	public function handleOrderPay($db, $data){
		$id = $data->order_id;
		$order  = $this->getOrder($data->order_id);
		$seller = $this->getUser($order->seller);
		$user = $this->getUser($order->user);
		$tpl =  $data->paycomplete ? 'order.fullpayment' : 'order.payment';
		$this->sendUserEmail($db, $tpl, $seller, ['link' => $this->getOrderUrl($id, $seller)]);
		$this->sendUserEmail($db, $tpl, $user, ['link' => $this->getOrderUrl($id, $user)]);
	}



	public function onOrderMessage($db, $order_id, $author, $msg){
		$this->addEvent($db, 'OrderMessage', ['order_id' => $order_id, 'author' => $author]);
	}
	public function handleOrderMessage($db, $data){
		$id = $data->order_id;
		$author = $data->author;
		$order  = $this->getOrder($data->order_id);
		if($author == OrderMsgModel::USER){
			$seller = $this->getUser($order->seller);
			$this->sendUserEmail($db, 'order.message', $seller, ['link' => $this->getOrderUrl($id, $seller)]);
		}else{
			$user = $this->getUser($order->user);
			$this->sendUserEmail($db, 'order.message', $user, ['link' => $this->getOrderUrl($id, $user)]);
		}
	}
	public function onMessage($db, $user_id, $author, $msg){
		$this->addEvent($db, 'Message', ['user_id' => $user_id, 'author' => $author]);
	}

	public function handleMessage($db, $data){
		$id = $data->user_id;
		$author = $data->author;
		if($author == MsgModel::ADMIN){
			$user = $this->getUser($id);
			$link = $this->url([], $user->type.'_msg');
			$this->sendUserEmail($db, 'admin.message', $user, ['link' => $link]);
		}else{
			// сообщения админу  - групируем
		}
	}
	
	public function onServiceStatus($db, $service_id, $is_seller, $prev_status, $next_status){
		/*
		$this->addEvent($db, 'ServiceStatus', [
			'service_id' => $service_id, 'is_seller' => $is_seller,
			'prev_status' => $prev_status, 'next_status' => $next_status
		]);
		*/

	}
	public function handleServiceStatus($db, $data){
		$id = $data->service_id;
		$is_seller = $data->is_seller;
		$prev_status = $data->prev_status;
		$next_status = $data->next_status;
		if( $is_seller)
			return;
		// отправляем поставщику уведомления о действиях админа
		$service = $this->model()->service()->get($id);
		$seller = $this->getUser($service->seller);
		$url = $this->url(['id' => $id, 'service'=>$service->type], 'seller_service_edit');

		$actions = [
			ServiceModel::ACTIVE => 'опубликовал',
			ServiceModel::BACK   => 'отклонил',
			ServiceModel::ALOCK  => 'заблокировал',
		];
		$action = $actions[$next_status];
		$this->sendUserEmail($db, 'service.status', $seller, ['link' => $url, 'action'=> $action]);

	}




	/********** вспомогательные методы **********/

	private function site(){
		$isTest = $this->config()->isTest;
		if($isTest)
			return "http://getinruss.rj.j-vista.ru";
		else
			return "https://getinrussia.ru";
	}


	private function url(array $params, $route){
		$site = $this->config()->site;
		$uh = new Zend_View_Helper_Url();
		return $site . $uh->url($params, $route);
	}
	private function getOrderUrl($id, $user){
		return $this->url(['id' => $id], $user->type.'_order');
	}

	
	private function check($crit, $error = 'Assertion error'){
		if(! $crit) throw new Exception($error);
	}

	private function getTemplate($id){
		$template = $this->model()->template()->getTemplate($id);
		$this->check(!empty($template));
		return $template;
	}
	private function getOrder($id){
		$order = $this->model()->order()->get($id);
		$this->check(!empty($order));
		return $order;
	}
	private function getUser($id){
		$user = $this->model()->user()->get($id);
		$this->check(!empty($user));
		return $user;
	}
	private function sendEmail($db, $template, $email, $data){
		$msg = $this->getTemplate($template)->apply($email, $data);
		$this->model()->email()->_add($msg, $db);	
	}
	private function sendUserEmail($db, $template, $user, $data, $order = null){
		$data['user.name'] = $user->name;
        if ($order && $order->next_time) {
            $data['order.next_time'] = strftime('%H:%M:%S %d.%m.%Y', strtotime($order->next_time));
            $data['service.type'] = mb_strtolower(ServiceModel::getTypeNameGenitive($order->service_type));
            $service = $this->model()->service()->get($order->service);
            $data['service.name'] = $service->_name->{ML::ru};
            $data['order.ctime'] = strftime('%d.%m.%Y', strtotime($order->ctime));
        }
		$this->sendEmail($db, $template, $user->email, $data);
	}

	protected function prepareObject($obj){
	}

	// добавить событие в очередь обработки
	private function addEvent($db, $type, $data){
		$data =  json_encode($data, JSON_UNESCAPED_UNICODE);
		$id = $this->model()->id()->nextval('event', $db);
		$db->insert('event', [
			'id' => $id,
			'ctime' => $this->now(),
			'status' => self::CREATED,
			'type' => $type,
			'data' => $data,
		]);
	}
	public function dequeueEvent($db, $min_id){
		return $db->select()
			->from('event')
			->where('id > ?', $min_id)
			->where('status in (?) ', [self::CREATED, self::FAILED])
			->order('id')
			->limit(1)
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
	}

	public function setResult($db, $id, $rcount, $status, $debug = null){
		$db->update('event', [
			'status' => $status,
			'debug'  => $debug,
			'rcount' => $rcount,
			'ltime'  => $this->now(),
		], $db->quoteInto('id=?', $id));
	}

	public function processAllEvents($log, $maxCount = 1000){
		$log->debug('start processAllEvents');
		$id = 0;
		for($i = 0; $i < $maxCount; $i++){
			$id = $this->processEvent($id, $log);
			if(empty($id))
				break;
		}
		$log->debug('complete processAllEvents');
	}

	public function processEvent($prev = 0, $log){
		$db = $this->db();
		$db->beginTransaction();
		try{
			$event = $this->dequeueEvent($db, $prev);
			if(empty($event)){
				$db->commit();
				return 0;
			}
			$event->rcount++;
			try{
				$call = 'handle'.$event->type;
				$log->debug('processEvent '.$call.' '.$event->data);
				$this->$call($db, json_decode($event->data));
				$this->setResult($db, $event->id, $event->rcount, self::COMPLETED, null);
			}catch(Exception $ex){
				$status = $event->rcount == self::MAX_RETRY ? self::ERROR : self::FAILED;
				$this->setResult($db, $event->id, $event->rcount, $status, "$ex");
				$log->err($ex);
				echo $ex;
			}
			$db->commit();
			return $event->id;
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		} 
	}
	

}
