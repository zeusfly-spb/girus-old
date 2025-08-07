<?php

class ApiTinkoff{

	private $url = 'https://securepay.tinkoff.ru/v2/'; 
	private $terminal;
	private $password; 
	
	private $log;

	public function __construct($conf, $log){
		$this->log = $log;
		$this->terminal = $conf->terminal;
		$this->password = $conf->password;
	}




	public function getPayment($id){

		try{
			$this->log->info("CALL getPayment getPayment($id)");
			$req = ["PaymentId" => $id];
			$res = $this->send('GetState', $req);
			$this->check($res->TerminalKey == $this->terminal);
			$this->check($res->PaymentId == $id);
			$this->check($res->Success == true);
			$this->check(! empty($res->Status));
			$this->check(isset(self::$STATUS[$res->Status]));
			//$this->check($res->OrderId == $pay_id);

			return $res;
		}catch(Exception $ex){
			$this->log->info("FAIL $ex");
			throw $ex;
		}
	}

	// https://oplata.tinkoff.ru/develop/api/payments/init-request/
	public function createPayment(
		$order_id, $pay_id, $sum, 
		$return_url, $notify_url, 
		$email
	){
		try{
			$this->log
				->info("CALL createPayment($order_id, $pay_id, $sum, $return_url, $email)");
			$amount = $sum * 100;
			$req = [
				"Amount" => $amount, 
				"OrderId" => $pay_id, // Номер заказа
				"Description" => 'Оплата заявки № '.$order_id, // Описание заказа
				"Language" => "ru",
				"PayType" => "O",
				"SuccessURL" => $return_url.'?ps='.$pay_id,
				"FailURL" => $return_url.'?pf='.$pay_id,
				"NotificationURL" => $notify_url,
			];
			$receipt = (object)[];
			$receipt->Email = $email;
			//$receipt->Phone = $user->phone;
			$receipt->EmailCompany = "sales@getinrussia.ru";
			$receipt->Taxation = "usn_income";
			$item = (object)[];
			$item->Name =  'Оплата заявки № '.$order_id;
			$item->Quantity = 1;
			$item->Price = $amount;
			$item->Amount = $amount;
			$item->PaymentMethod = "full_payment";
			$item->PaymentObject = "service";
			$item->Tax = "none";
			$receipt->Items = [$item];
	
			$req["Receipt"] = $receipt;

			// "IP"
			// Recurrent CustomerKey - для автоплдатежа
			// RedirectDueDate	Cрок жизни ссылки (не более 90 дней)
			// Временная метка по стандарту ISO8601 в формате YYYY-MM-DDThh:mm:ss±hh:mm	
			// NotificationURL SuccessURL  FailURL
			//"Receipt" =>
			// DATA=> {"key":"val", "key":"val"};
			$res = $this->send('Init', $req);
			$this->check($res->TerminalKey == $this->terminal);
			$this->check($res->Amount == $amount);
			$this->check($res->OrderId == $pay_id);
			$this->check($res->Success == true);
			$this->check($res->Status == 'NEW');
			$this->check(! empty($res->PaymentId));
			$this->check(! empty($res->PaymentURL));
			return $res;
		}catch(Exception $ex){
			$this->log->info("FAIL $ex");
			throw $ex;
		}
	}



	private function token($req){
		$token = '';
		$req['Password'] = $this->password;
		ksort($req);
		foreach($req as $arg){
			if(is_array($arg) || is_object($arg)) continue;
			$token .= $arg;
		}
		return hash('sha256', $token);
	}


	private function send($method, $req){
		$req['TerminalKey'] = $this->terminal;
		$req['Token'] = $this->token($req);
		$req = json_encode($req);

		$this->log->info("SEND $req");

		$curl = curl_init();
		try{
			curl_setopt($curl, CURLOPT_URL, $this->url.$method);
			curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
			curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($curl, CURLOPT_POST, true);
			curl_setopt($curl, CURLOPT_POSTFIELDS, $req);
			curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
			$json = curl_exec($curl);
		}finally{
			curl_close($curl);
		}
		$this->log->info("RECV $json");
		$res = json_decode($json);
		if ($res->ErrorCode !== "0" && $res->ErrorCode !== "1015")
			throw new ApiTinkoffException($res);
		return $res;
	}
	private function check($crit, $msg = "Invalid API response"){
		if(! $crit)
			throw new Exception($msg);
	}

	static $STATUS = [
		'NEW' => 'Создан',
		'FORM_SHOWED' => 'Платежная форма открыта покупателем',
		'DEADLINE_EXPIRED' => 'Время оплаты истекло',
		'ATTEMPTS_EXPIRED' => 'Поптыки оплаты исчерпаны',
		'CANCELED' => 'Платеж отменен',
		'PREAUTHORIZING' => 'Проверка платежных данных',
		'AUTHORIZING' => 'Резервируется',
		'AUTHORIZED' => 'Зарезервирован',
		'AUTH_FAIL' => 'Не прошел авторизацию',
		'REJECTED' => 'Платеж отклонен банком',
		'3DS_CHECKING' => 'Проверяется по протоколу 3-D Secure',
		'3DS_CHECKED' => 'Проверен по протоколу 3-D Secure',
		'REVERSING' => 'Резервирование отменяется',
		'PARTIAL_REVERSED' => 'Резервирование отменено частично',
		'REVERSED' => 'Резервирование отменено',
		'CONFIRMING' => 'Подтверждается',
		'CONFIRMED' => 'Платеж подтвержден',
		'REFUNDING' => 'Возвращается',
		'PARTIAL_REFUNDED' => 'Возвращен частично',
		'REFUNDED' => 'Возвращен полностью',
	];
	public static function getStatusInfo($status){
		$res = (object)[];
		$res->status = $status;
		$res->text = self::$STATUS[$status];

		switch($status){
			case 'CANCELED':
			case 'DEADLINE_EXPIRED':
			case 'ATTEMPTS_EXPIRED': // в доке нет, на картинке есть!
			case 'REJECTED':
            case 'PARTIAL_REFUNDED':
				$res->finish = true;
				$res->success = false;
				break;
			case 'CONFIRMED': // подтвержден
				$res->finish = true;
				$res->success = true;
				break;
			default:
				$res->finish = false;
				break;
		}
		return $res;
	}
}


class ApiTinkoffException extends Exception {
	public $ErrorCode;
	public $Message;
	public $Details;
	public $response;
	public function __construct($res){
		$this->response = $res;
		$this->ErrorCode = $res->ErrorCode;
		$this->Message = isset($res->Message) ? $res->Message : null;
		$this->Details = isset($res->Details) ? $res->Details : null;
		$msg = implode(': ', [$this->ErrorCode, $this->Message , $this->Details]);
		parent::__construct($msg);
	}
}

