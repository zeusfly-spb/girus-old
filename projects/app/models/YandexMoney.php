<?php

 class YandexMoney{

 	public function __construct(){
 		$conf = $this->config()->yandexMoney;
 		$this->id = $conf->id;
 		$this->key = $conf->key;
 		$this->url = $conf->url;
 	}
 	private function config(){
		return Zend_Registry::get('config');
	}

 	private function auth(){
 		return $this->id.':'.$this->key;
 	}

 	public function getPayment($yd_id){ 
 		return $this->send("payments/$yd_id");
 	}

 	// ткст 4111111111111111
 	public function createPayment($pay_id, $user, $order, $sum, $return_url){ 
 		$req = (object)[];
 		// однофазный платеж, с редиректом
 		$req->capture = true;
		$req->confirmation = (object)[];
		$req->confirmation->type = 'redirect';
		$req->confirmation->return_url = $return_url;
		// метаданные - ключи
		$req->metadata = (object)[];
		$req->metadata->user_id = $user->id;
		$req->metadata->order_id = $order->id;
		$req->metadata->payment_id = $pay_id;
		// сумма и описание платежа
		$amount = (object)[];
 		$amount->value = intval($sum).'.00';
		$amount->currency = 'RUB';
 		$req->amount = $amount;
 		$req->description = 'Оплата заявки № '.$order->id;
		// чек
		$req->receipt = (object)[];
		$req->receipt->customer = ['email' => $user->email];
		$req->receipt->email = $user->email;
		// товар
		$item = (object)[];
		$item->description = "Туристические услуги";
		$item->quantity = "1";
		$item->amount = $amount;
		$item->vat_code = "1";
		$item->payment_subject = "service";
		$item->payment_mode = "full_payment";
		$req->receipt->items = [$item];		
		// ключ идемпотентности
		$time = time();
 		$id = "c-$pay_id-$time";
 		return $this->send('payments', $req, $id);
 	}
 	

 	private function send($uri, $data = null, $id = null){
 		$options = [
			CURLOPT_URL => $this->url.$uri,
			CURLOPT_USERPWD => $this->auth(),
			CURLOPT_RETURNTRANSFER => true, 
			CURLOPT_CONNECTTIMEOUT => 10,
			CURLOPT_TIMEOUT => 10,
		];
		if(! empty($data)){
			$options[CURLOPT_POST] = true;
			$options[CURLOPT_POSTFIELDS] = json_encode($data);
			$options[CURLOPT_HTTPHEADER] = [
				'Content-Type: application/json',
				'Idempotence-Key: '.$id
			];
		}

		$ch = curl_init();
		curl_setopt_array($ch, $options);
		$res = curl_exec($ch); 
		$info = curl_getinfo($ch);
		curl_close($ch); 

		$code = $info['http_code'];
		$this->check($code == 200, "Invalid http_code $code, res: $res");
		$this->check($res != '');
		$json = json_decode($res);
		$this->check(is_object($json));
		return $json;
		

 	}
 	private function check($crit, $error = 'invalid response'){
		if(! $crit) throw new Exception($error);
	}





 }