<?php


class PaymentTinkoffModel extends PaymentModel{

	public function __construct(){
		parent::__construct(self::TINKOFF);
	}
	private $api;
	public function api(){
		if(empty($this->api)){
			$conf = $this->config()->tinkoffPayment;
			$this->api = new ApiTinkoff($conf, $this->log()); 
		}
		return $this->api;
	}
	private $log;
	public function log(){
		if(empty($this->log)){
			$file = $this->config()->path->logs . 'tinkoff.log';
			$this->log = new Zend_Log(new Zend_Log_Writer_Stream($file));
		}
		return $this->log;
	}

	

	public function startPaymentOrder($user, $order, $sum, $return_url,$notify_url){
		$sum = intval($sum);
		if($sum < 1) throw new Exception();
		$order_id = $order->id;
		$pay_id = $this->nextPayId();
		$res = $this->api()->createPayment(
				$order_id, $pay_id, $sum, 
				$return_url,$notify_url, 
				$user->email
		);
		$this->createPayment($pay_id, $order_id, $res->PaymentId, $sum, $res);
		return (object)[
			'type'=>'redirect', 
			'url' => $res->PaymentURL, 
			'debug' => $res
		];
	}

	protected function _checkPaymentsStatus($pay){
		try{
			$res = $this->api()->getPayment($pay->yd_id);
			$status = $this->api()->getStatusInfo($res->Status);
			if($status->finish){
				if($status->success){
					$this->commitPayment($pay, $res);
				}else{
					$this->cancelPayment($pay, $res);
				}
				return true;
			}else{
				$this->tempPayment($pay, $res);
				return false;
			}
		}catch(Exception $ex){
			$this->errorPayment($pay, $ex);
		}
		return false;
	}
}


