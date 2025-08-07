<?php
/** 
* Апи vodohod
https://vodohod.com/for-agencies/api-vodohod/#cruises


*/

class VodohodController extends Base_SiteController{



	// апи островка
	public function indexAction(){
		$this->setNoRender();
		$r = $this->_request;
		echo "<pre>test\n";
		$api = new Vodohod();
		$list = $api->get_motorships();
		print_r($list);

	}
	

	/*	
		//echo '<pre>'; print_r(); echo '</pre>';

		if(! $r->isPost()) return;
		$this->setNoRender();

		$uri = $r->getParam('uri');
		$data = $r->getParam('data');
		if(empty($uri) || empty($data))
			throw new Exception();
		$data = json_decode($data);
		$data->language = $this->lang;
		if($uri == 'hotels'){
			$res = $this->getHotels($data->ids, $data->language);
		}else{
			if($uri == '/hotel/order/booking/form/'){
				$data->partner_order_id = $this->model()->id()->nextval('etg');
				$data->user_ip = $_SERVER['REMOTE_ADDR'];
			}
			$res = $this->etg($uri, $data);
		}
		echo json_encode($res, JSON_UNESCAPED_UNICODE);
	}

	private function etg($uri, $data){

		$key = '2426:6d1ea7d3-95dd-41e1-9b8c-8b23c27c110c';
		$url = 'https://api.worldota.net/api/b2b/v3';

		$options = [
			CURLOPT_URL => $url.$uri,
			CURLOPT_USERPWD => $key,
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => json_encode($data),
			CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
			CURLOPT_RETURNTRANSFER => true, 
			CURLOPT_CONNECTTIMEOUT => 10,
			CURLOPT_TIMEOUT => 60,
			//CURLOPT_VERBOSE => true
		];
		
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
		$this->check(isset($json->status) && is_string($json->status));
		$status = $json->status;
		if($status == 'ok'){
			$this->check(isset($json->data));
			return $json->data;
		}else if($status == 'error'){
			$this->check(isset($json->error) && is_string($json->error));
			throw new Exception("etg:".$json->error);
		}else{
			$this->check(false, "Unexpected status value: '$status'");
		}
	}

	private function check($crit, $error = 'invalid response'){
		if(! $crit) throw new Exception($error);
	}

	private function getHotels($ids, $lang){
		$file ="/sites/getinruss/dev/app/bin/testdump.txt";
		$data = file_get_contents($file);
		$lines = explode("\n", $data);
		$rows = [];
		foreach ($lines as $line)
			if(! empty($line)){
				$row = json_decode($line);
				if(empty($row))
					throw new Exception("Invalid row $line");	
				$rows[] = $row;
			}
		$res = [];
		for($i = 0; $i < count($ids); $i++){
			$id = $ids[$i];
			$row = $rows[$i % count($rows)];
			$row->id = $id;
			$res[$id] = $row; 
		}
		return $res;
	}
	*/
}


class Vodohod{
	public function __construct(){
		$this->key = 'v2-c9c25aa19adc81ef8aa8aea3e04f8225';
	}
	public function get_motorships(){
		$res = $this->get('motorships');
		return array_values(get_object_vars($res));
		
	}

	private function get($method, array $data = []){
		$data['pauth'] = $this->key;
		$url = 'https://api.vodohod.com/json/v2/'.$method.'.php?'.http_build_query($data);	
		$options = [
			CURLOPT_URL => $url,
			//CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
			CURLOPT_RETURNTRANSFER => true, 
			CURLOPT_CONNECTTIMEOUT => 10,
			CURLOPT_TIMEOUT => 60,
			//CURLOPT_VERBOSE => true
		];
		$ch = curl_init();
		curl_setopt_array($ch, $options);
		$res = curl_exec($ch); 
		$info = curl_getinfo($ch);
		curl_close($ch); 
		$code = $info['http_code'];
		$this->check($code == 200, "Invalid http_code $code, res: $res");
		$this->check($res != '');
		$json = json_decode($res);
		//$this->check(is_array($json));
		return $json;




	}
	private function check($crit, $error = 'invalid response'){
		if(! $crit) throw new Exception($error);
	}

	/*
	public function getList($filter){
		$query = ['pauth' =>$this->key];
		if(! empty($filter->motorships))
			$query['motorships'] =  implode(',', $filter->motorships);
		// offer — специальное предложение (id спец. предложений через запятую)
		//months — месяц(-ы через запятую);
		//years — год (-ы через запятую);
		//days — продолжительность (в днях)
		//если передано одно число, то считается «от»
		//если передано два числа через запятую, то считается «от и до»
		$url = 'https://api.vodohod.com/json/v2/cruises.php?'.http_build_query($query);	
		
	}
	*/



	//https://api.vodohod.com/json/v2/cruises.php?pauth=%кодПартнёра%
}