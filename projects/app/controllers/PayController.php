<?php
/** 
* Обработка заврешения платежей
*/

class PayController extends Base_SiteController{

	
	public function payAction(){
		$this->setNoRender();
		$log = (new PaymentTinkoffModel())->log();
		try{		
			$r = $this->_request;
			$this->check($r->isPost(), 'POST required');
			$json = $r->getRawBody();
			$this->check(! empty($json), 'Empty body');
			$log->info("NOTIFY RECV: $json");
			$req = json_decode($json);
			$this->check(is_object($req), 'Json object required');
			echo "OK";
		}catch(Exception $ex){
			$msg = $ex->getMessage();
			$log->info("NOTIFY FAIL: $msg");
			echo "ERROR: $msg";
		}
		
	}
	private function check($crit, $msg){
		if($crit === FALSE) throw new Exception($msg);
	}


}