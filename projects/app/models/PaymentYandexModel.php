<?php

class PaymentYandexModel extends PaymentModel{

	public function __construct(){
		parent::__construct(self::YANDEX);
	}

	private $ym;
	private function yandex(){
		if(empty($this->ym))
			$this->ym = new YandexMoney(); 
		return $this->ym;
	}
	private function checkYM($crit, $res, $msg = "Invalid YM response"){
		if(! $crit)
			throw new Exception("$msg: ".$this->json($res));
	}

	public function startPaymentOrder($user, $order, $sum, $return_url){
		$sum = intval($sum);
		if($sum < 1) throw new Exception();
		$pay_id = $this->nextPayId();
		$res = $this->yandex()->createPayment($pay_id, $user, $order, $sum, $return_url);
		$this->checkYM(! empty($res->id), $res);
		$this->checkYM(! empty($res->status), $res);
		$this->checkYM($res->status == 'pending', $res);
		$this->createPayment($pay_id, $order->id, $res->id, $sum, $res);
		//return $res;
		return (object)[
			'type'=>'redirect', 
			'url' => $res->confirmation->confirmation_url, 
			'debug' => $res
		];
	}


	protected function _checkPaymentsStatus($pay){
		try{
			$res = $this->yandex()->getPayment($pay->yd_id);
			$this->checkYM(! empty($res->id), $res);
			$this->checkYM(! empty($res->status), $res);
			$this->checkYM($res->id == $pay->yd_id, $res);
			switch ($res->status) {
				case 'pending':	
					return false;
				case 'succeeded': 
					$this->commitPayment($pay, $res);
					return true;
				case 'canceled': 
					$this->cancelPayment($pay, $res);
					return true;
				default: 
					$this->checkYM(false, $res);
			}
		}catch(Exception $ex){
			$this->errorPayment($pay, $ex);
		}
		return false;
	}


	
	

}
