<?php
class EtgApi{

	private $url;
	private $key;
	public function __construct(){
		//$this->key = '2426:6d1ea7d3-95dd-41e1-9b8c-8b23c27c110c';
		$this->url = 'https://api.worldota.net/api/b2b/v3';
		$conf = Zend_Registry::get('config');
		if($conf->isTest)
			$this->key = '2426:6d1ea7d3-95dd-41e1-9b8c-8b23c27c110c';
		else
			$this->key = '3309:046ce672-f25e-41ef-90f9-d0fc200b519b';
			//$this->key = '3264:d8f679bd-3bb4-43b1-a24e-ca3169c1b5d7';
	}



	public function etg($uri, $req){
		$url = $this->url.$uri;
		$res =  $this->post($url, $req);
		$this->checkStatusOK($res);
		return $res->data;
	}
	private function checkStatusOK($res){
		$this->check($res->status == 'ok', "Unexpected status: ".$res->status);
	}

	public function createCardToken($item_id, $form, $is_need_cvc, $token){
		$req = (object)[];
		$req->object_id = strval($item_id);
		$req->pay_uuid = $token->pay_uuid;
		$req->init_uuid = $token->init_uuid;
		$req->user_first_name = $form->first_name;
		$req->user_last_name = $form->last_name;
		$req->is_cvc_required = $is_need_cvc;
		if($is_need_cvc)
			$req->cvc = $form->cvc;	
		$core = (object)[];
		$core->card_number = $form->number;
		$core->card_holder = $form->holder;
		$core->month = $form->month;
		$core->year = $form->year;
		$req->credit_card_data_core = $core;
		$url = 'https://api.payota.net/api/public/v1/manage/init_partners';
		$res = $this->post($url, $req);
		$this->checkStatusOK($res);
	}



	public function finishBooking($data, $url){

		$id = $data->id;
		$card = $data->card;
		$form = $data->book->form;
		$rooms = $data->book->rooms;
		$paytype = $data->book->paytype;
		$book_hash = $data->book->book_hash;

		$req = (object)[];
		//$req->arrival_datetime required: False
		$req->language = 'ru';
		$req->partner = (object)[];
		$req->partner->partner_order_id = strval($id);
		$req->partner->book_hash = $book_hash;
		$req->partner->comment = 'test booking'; //внутр. коммент 
		//$req->partner->amount_sell_b2b2c	необязательно

		
		$req->payment_type = (object)[];
		$req->payment_type->type = $paytype->type; // (now, hotel, deposit)
		$req->payment_type->amount = $paytype->amount;
		$req->payment_type->currency_code = $paytype->currency_code;
		if($card){
			$req->payment_type->init_uuid = $card->init_uuid;
			$req->payment_type->pay_uuid = $card->pay_uuid;
		}
		//$req->upsell_data required: False

		// адрес, куда будет  редирект после платежа,  может быть с гет-параметрами
		// обяхзателен для payment_types.type:"now"
		// надо будет заранее сообщить им хост, юудут проверять
		$req->return_path = $url;

		$req->rooms = $rooms;
		
		$req->user = (object)[];
		$req->user->email = $form->email;
		$req->user->phone = $form->phone;
		//$finish->user->comment
		//echo '<pre>'.json_encode($req, JSON_UNESCAPED_UNICODE).'</pre>';	

		return $this->etg('/hotel/order/booking/finish/', $req);
	}
			
	public function getBookingStatus($id){
		$req = (object)['partner_order_id' => $id];
		$res = $this->post($this->url.'/hotel/order/booking/finish/status/', $req);
		//echo '<pre>'.json_encode($res, JSON_UNESCAPED_UNICODE).'</pre>';	
		return $res;
	}



	public function getHotelDump($inc = true, $lang = 'ru'){
		$uri = $inc ?  '/hotel/info/incremental_dump/' : '/hotel/region/dump/';
		return $this->getDumpUrl('/hotel/info/dump/', $lang);
	}
	/*
	public function getRegionDump($lang = 'ru'){
		return $this->getDumpUrl('/hotel/region/dump/', $lang);
	}
	
	doc https://api.worldota.net/api/b2b/v3/hotel/region/dump/
	snd https://api.worldota.net/api/b2b/v3/hotel/region/dump/

	*/
	private function getDumpUrl($uri, $lang){
		$res = $this->get($this->url.$uri, ['language'=>$lang]);
		$this->checkStatusOK($res);
		$data = $res->data;
		$this->check(is_object($data) && isset($data->url) && is_string($data->url));
		return $data->url;
	}





	public function post($url, $data){
		return $this->send(true, $url, $data);
	}
	public function get($url, $data){
		return $this->send(false, $url, $data);
	}


	public function send($post, $url, $data){
		$data  = json_encode($data);
		if($post){
			$options = [
				CURLOPT_POST => true,
				CURLOPT_URL => $url,
				CURLOPT_POSTFIELDS => $data,
				CURLOPT_HTTPHEADER => ['Content-Type: application/json']
			];
			$this->log()->debug("POST $url $data");
		}else{	
			$url = $url.'?data='.urlencode($data);
			$options = [CURLOPT_URL => $url]; 
			$this->log()->debug("GET $url");
		}

		$options[CURLOPT_USERPWD] = $this->key;
		$options[CURLOPT_RETURNTRANSFER] = true;
		$options[CURLOPT_CONNECTTIMEOUT] = 10;
		$options[CURLOPT_TIMEOUT] = 60;
		$options[CURLOPT_VERBOSE] = true;
		
		$ch = curl_init();
		curl_setopt_array($ch, $options);
		$res = curl_exec($ch); 
		$info = curl_getinfo($ch);
		curl_close($ch); 
		//print_r($info);

		$code = $info['http_code'];
		$this->log()->debug("RECV $code $res");
		$this->check($code == 200, "Invalid http_code $code, res: $res");
		$this->check($res != '');

		$json = json_decode($res);
		$this->check(is_object($json));
		$this->check(isset($json->status) && is_string($json->status));
		$status = $json->status;
		if($status == 'error'){
			$this->check(isset($json->error) && is_string($json->error));
			throw new EtgException($json->error, $res);
		}
		return $json;
		
		
	}

	private $log;
	public function log(){
		if(empty($this->log)){
			$conf = Zend_Registry::get('config');
			$file = $conf->path->logs . 'etg.log';
			$this->log = new Zend_Log(new Zend_Log_Writer_Stream($file));
		}
		return $this->log;
	}



	public function downloadFile($url , $fileName){	
		$fp = fopen($fileName, 'w');
		$options = [
			CURLOPT_URL => $url,
			CURLOPT_FILE => $fp, 
			CURLOPT_FOLLOWLOCATION => true, 
			CURLOPT_CONNECTTIMEOUT => 10,
			CURLOPT_TIMEOUT => 60 * 5,
		];
		
		$ch = curl_init();
		curl_setopt_array($ch, $options);
		$res = curl_exec($ch); 
		$info = curl_getinfo($ch);
		curl_close($ch); 
		fclose($fp);
		$code = $info['http_code'];
		if($code != 200)
			throw new Exception("Invalid http_code $code");
	}


	private function check($crit, $error = 'invalid response'){
		if(! $crit) throw new Exception($error);
	}


}

