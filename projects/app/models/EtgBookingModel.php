<?php
/*
Отели - бронирование

 CREATE TABLE `etg_booking` (
  `id` int(11) NOT NULL,
  `token` char(32) NOT NULL,
  `ctime` datetime NOT NULL,
  `mtime` datetime DEFAULT NULL,
  `status` enum('card','start','process','complete','error','canceled') NOT NULL,
  `message` varchar(64) DEFAULT NULL,
  `status_card` varchar(64) DEFAULT NULL,
  `status_finish` varchar(64) DEFAULT NULL,
  `status_process` varchar(64) DEFAULT NULL,
  `book` text NOT NULL,
  `info` text NOT NULL,
  `card` text,
  `res` text,
  `debug` text,
  PRIMARY KEY (`token`),
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 

*/
	
class EtgBookingModel extends Base_Model{
	private $api;

	private function api(){
		if(empty($this->api))
			$this->api = new EtgApi();
		return $this->api;
	}


	public function bookingPrepare($book_hash){
		// генерим номер заказа
		$id = $this->model()->id()->nextval('etg');
		// отправляем запрос
		$req = (object)[];
		$req->language = 'ru';
		$req->book_hash = $book_hash;
		$req->partner_order_id = $id;
		$req->user_ip = $_SERVER['REMOTE_ADDR'];
		$res = $this->api()->etg('/hotel/order/booking/form/', $req);
		// проверяем ответ
		if($res->partner_order_id != $id)
			throw new Exception("Invalid partner_order_id!");
		if(empty($res->item_id) || empty($res->order_id)) 
			throw new Exception("Invalid response!");
		// выбираем известный нам рублевый тип оплаты и фиксируем в ответе
		$payment_type = $this->selectPaymentType($res->payment_types);
		if($payment_type == null)
			throw new Exception("Invalid payment_types");
		$res->paytype = $payment_type;
		$res->token = $this->createBookingToken($id);
		return $res;
	}
	private function selectPaymentType($list){
		foreach($list as $p)
			if(in_array($p->type, ['now', 'deposit']) && $p->currency_code == 'RUB')
				return $p;
		return null;
	}


	// сгенерировать уникальный токен
	private function createBookingToken($id){
		// уникальный постфикс из id
		// base36(число) + hex(длина от base36)
		// 1-> 2 символа, 0xffffffff -> 8 символов
		$key = base_convert($id, 10, 36);
		$key .= dechex(strlen($key)); 
		// добиваем слева случайными байтами до 32 символов
		$key = substr(base64_encode(random_bytes(3*8)).$key, -32);
		$key = str_replace(array('+','/'), array('-','_'), $key);
		return $key;
		// 32 символа, например 5B0zV49X0k-EceDk_wcGEGawcN9zldr5
	}




	/* Запуск процедуры бронирования, сохраняем в базу и редирект */
	public function bookingStart($data, $url){
		// todo проверить что на клиенте все нужное добавили !!!!
		$paytype = $data->book->paytype;
		if($paytype->is_need_credit_card_data){
			$status = 'card';
			$card = $this->json([
				'pay_uuid' => $this->gen_uuid4(), 
				'init_uuid' => $this->gen_uuid4()
			]);
		}else{
			$status = 'start';
			$card = null;
		}
		$f = $data->book->form;
	 	$name = $f->first_name . ' ' . $f->last_name;
	 	$template = $this->model()->template()->getTemplate('etg.booking');
		$msg = $template->apply($f->email, ['name' => $name,'link' => $url]);

		$db = $this->db();
		$db->beginTransaction();
		try{
			$db->insert('etg_booking', [
				'id' => $data->id, 
				'token' => $data->token, 
				'ctime' => $this->now(),
				'status' => $status,
				'message' => 'в обработке',
				'book' => $this->json($data->book),
				'info' => $this->json($data->info),
				'card' => $card
			]);
			$this->model()->email()->_add($msg, $db);	
			$db->commit();
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		} 
	}



	private function getBookingByToken($token){
		$uuid =  $this->gen_uuid4();
		$rex = '/^[a-fA-F0-9]{8}-[a-fA-F0-9]{4}-[a-fA-F0-9]{4}-[a-fA-F0-9]{4}-[a-fA-F0-9]{12}$/';
		if(! preg_match($rex, $uuid))
			throw new Exception("INVALID UUID");
		
		$r = $this->db()
			->select()
			->from('etg_booking')
			->where('token=?', $token)
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
		if($r)
			foreach(['book', 'info', 'card', 'res'] as $key)
				$r->$key = empty($r->$key) ? null : json_decode($r->$key);
		return $r;
	}


	/*
	Обработка процедуры бронирования
	В зависимости от статуса выполняет разные запорсы и обновляет статус 	
	*/
	public function bookingProcess($token, $url){
		// извлекаем текущее состояние состояние
		$book = $this->getBookingByToken($token);
		if($book == null)
			return null;	
		switch($book->status){
			// регистрация токена карты
			case 'card':
				$this->registerCardToken($book);
				$book = $this->getBookingByToken($token);
				if($book->status != 'start')
					return $book;
			// запуск бронирования
			case 'start':
				$this->startBookingProcess($book, $url);
				$book = $this->getBookingByToken($token);
				if($book->status != 'process')
					return $book;
			// проверка статуса
			case 'process':
				$this->refreshBookStatus($book);
				return $this->getBookingByToken($token);
			// заказ уже обработан, возращаем то, что есть
			case 'complete':
			case 'canceled':
			case 'error':
				return $book;
			default:
				//return $book;
				throw new Exception('Invaluid booking status: '.$book->status);
		}
	}

	private function registerCardToken($book){
		try{
			$this->api()->createCardToken(
				$book->book->item_id, 
				$book->book->form, 
				$book->book->paytype->is_need_cvc, 
				$book->card
			);
			$etg = 'ok';
			$status = 'start';
			$message = 'в обработке';
		}catch(EtgException $ex){
			$etg = $ex->etg;
			$status = 'error';
			$message = $ex->getCardTokenMessage();
		}
		$this->updateStatus('status_card', $status, $etg, $message, $book->id);
	}

	private function startBookingProcess($book, $url){
		try{
			$res = $this->api()->finishBooking($book, $url);
			$etg = 'ok';
			$status = 'process';
			$message = 'в обработке';
		}catch(EtgException $ex){
			$etg = $ex->etg;
			if($etg ==  'timeout'){
				$status = 'start'; 
				$message = 'в обработке';
			}elseif($etg == 'double_booking_finish'){
				$status = 'process';
				$message = 'в обработке';
			}else{
				$status = 'error';
				$message =  $ex->getFinishBookingMessage();;
			}
		}
		$this->updateStatus('status_finish', $status, $etg, $message, $book->id);
	}

	private function refreshBookStatus($book){
		$id = $book->id;
		$res = null;
		$debug = null;
		try{
			$res = $this->api()->getBookingStatus($id);
			$etg = $res->status;
			if($etg == 'ok'){
				$status = 'complete';
				$message = 'успешно завершено';
			}else{
				$status = 'process';
				$message = $etg == '3ds' ? 'ожидает оплаты' : 'в обработке';
			}
		}catch(EtgException $ex){
			$etg = $ex->etg;
			$debug = "$ex";
			if($etg == 'unknown'){
				$status = 'process';
				$message = 'в обработке';
			}else{
				$status = 'error';
				$message =  $ex->getBookingStatusMessage();
			} 
		}
		$this->updateStatus('status_process', $status, $etg, $message, $id, $res, $debug);
	}



	private function updateStatus(
			$stage, $status, $etg_status, $message, $id, 
			$res = null, $debug= null
	){
		$update = [
			'status' => $status, 
			'message' => $message,
			$stage => $etg_status, 
			'mtime' => $this->now()
		];
		if(! empty($res))
			$update['res'] = $this->json($res);
		if(! empty($debug))
			$update['debug'] = "$debug";
		$this->db()->update('etg_booking', $update, 'id='.$id);
	}

	public function bookingCancel($book){
		try{
			$req = (object)['partner_order_id' => $book->id];
			$this->api()->etg('/hotel/order/cancel/', $req);
			$update = [
				'status' => 'canceled', 
				'message' => 'отменено пользователем',
				'mtime' => $this->now()
			];
			$this->db()->update('etg_booking', $update, 'id='. $book->id);
			return true;
		}catch(EtgException $ex){
			if($ex->etg == 'order_not_found' || $etg->etg == 'order_not_cancellable')
				return false;
			throw $ex;
		}
		
	}

	
	private function gen_uuid4(){
		// ^[a-fA-F0-9]{8}-[a-fA-F0-9]{4}-[a-fA-F0-9]{4}-[a-fA-F0-9]{4}-[a-fA-F0-9]{12}$. 
		$r = strtoupper(bin2hex(random_bytes(16)));
		return implode('-', [ 
			substr($r, 0, 8), 
			substr($r, 8, 4),
			substr($r, 12, 4),
			substr($r, 16, 4),
			substr($r, 20)
		]);
	}

	
}

