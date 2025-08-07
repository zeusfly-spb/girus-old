<?php
/*
Условия оплаты, штарфы за аннулирования, график платежей.



Дата авторелиза - неважна.
Дата 100% оплаты всегда меньше даты авторелиза
Начиная с даты опаты все заказы 100% оплачиваются или аннулируются за полчаса максимумю
ПОслений заказ перед датой авторелиза будет за полчаса оплачен или аннулирован.



*/

class Terms{
	private $timeout;
	public $terms;
	public $payDays;
	private $date;
	private $cost;
	/*
	* @param $tour дата тура, ISO datetime
	* @param $cost стоимость заказа
	*/
	public function __construct($timeout, $terms, $payDays, $date, $cost){
		$this->timeout = $timeout;	
		$this->payDays = $payDays;
		$this->date = $date;
		$this->cost = $cost;
		if(empty($terms))
			$this->terms = [];
		else if(is_array($terms))
			$this->terms = $terms;
		else if(is_string($terms))
			$this->terms = json_decode($terms);
		else
			$this->check(false, 'Illegal argument: terms');
			
	}

	public function getAnnulmentTerms(){
		$text = [];
		foreach ($this->terms as $t){
			list($val, $days) = $t;
			$text[]  = 'Аннуляция '.
				($val ? 'со штрафом '.$val.'%' : 'без штрафа'). 
				' за '.Base_Talk::talkNumber($days, 'день', 'дня', 'дней').
				' до начала тура, иначе';
		}
		$text[]  = 'Аннуляция со штрафом 100%';
		/*
		$text[]  = 'Срок полной оплаты: за '.Base_Talk::talkNumber($this->payDays, 'день', 'дня', 'дней').
				' до начала тура';
		*/
		return $text;
	}
	public function getPaymentTerms(){
		$text = $this->getAnnulmentTerms();
		$text[]  = 'Срок полной оплаты: за '.Base_Talk::talkNumber($this->payDays, 'день', 'дня', 'дней').
				' до начала тура';
		return $text;
	}
	


	/**
	* Получить ближайший платеж
	* @param $now текущий момент времени, ISO datetime
	* @param $pay сумма платежей на текущий момент
	*/
	public function getNextPay($now, $pay){
		$plan = $this->createPaySchedule($now, $pay);
		return $plan[0];
	}

	private function percent($value, $percent){
		if($percent == 0) return 0;
		if($percent == 100) return $value;
		return intval(round($value * $percent / 100.0));
	}


	/**
	* Составить график платежей
	* @param $now текущий момент времени, ISO datetime
	* @param $pay сумма платежей на текущий момент
	*/
	public function createPaySchedule($now, $pay){
		// все уже оплачено
		$cost = $this->cost;
		if($pay == $cost) return null;

		// строим базовый график платежей (суммы и даты платежей )
		// из информации о штрафах и даты оплаты
		$list = [];
		// это нужно оплатить сразу
		$list[] = (object)[
			'val' => 100,
			'sum' => $cost,
			'days' => 'now', 
			'time' => $now, 
		];
		list($y, $m, $d) = explode('-', $this->date);
		$count = count($this->terms);
		for($i = 0; $i < $count; $i++){
			list($val, $days) = $this->terms[$i];
			$list[$i]->val = $val;
			$list[$i]->sum = $this->percent($cost, $val);
			// срабатывает датиа 100% оплаты
			if($days <= $this->payDays){
				$days = $this->payDays;
				$val = 100;
			}
			$time = date('Y-m-d H:i:s', mktime(0,0,0, $m, $d-$days+1, $y));
			$list[] = (object)[
				'val' => 100,
				'sum' => $cost,
				'days' => $days, 
				'time' => $time
			];
			if($val == 100)
				break;
		}
		//echo '<pre>PRE = ';print_r($list);
		// корректируем график на текущую дату, с учетом уже оплаченного
		// удаляем оплачнное, а просроченное - в первый срочный платеж 
		$timeout = ($this->timeout + 1) * 60;
		$first_time = date('Y-m-d H:i:s', strtotime($now) + $timeout);
		$first = null;
		$plan = [];
		foreach($list as $l){
			if($l->sum <= $pay){
				// уже оплачено
				continue;
			}else if($l->time <= $first_time){
				// просрочено
				$first = $l;
				$l->days = 'now';
				$l->time = $first_time;
			}else{
				// будущий платеж
				$plan[] = $l;
			}
		}
		if($first)
			array_unshift($plan, $first);
		//echo '<pre>PLAN = ';print_r($plan);die();
		$this->check(!empty($plan), "Illegal state");
		// echo "PLAN\n"; 	$this->dump($plan);
		return $plan;
	}

	/**
	* Рассчитать штраф 
	* @param $now текущий момент времени, ISO datetime
	*/
	public function getFine($now){
		$plan =  $this->getFineSchedule();
		$fine = array_shift($plan);
		$this->check($fine->time == '0000-00-00 00:00:00', "Illegal state");
		foreach ($plan  as $l){
			if($l->time > $now)
				break;
			$fine = $l;
		}
		return $fine->sum;
	}

	/**
	* Расписание штрафов
	*/
	public function getFineSchedule(){
		// строим график штрафов
		$cost = $this->cost;
		list($y, $m, $d) = explode('-', $this->date);
		// в первой строке  - штраф по умолчанию (за любой большой срок)
		$plan = [];
		$plan[] = (object)[
			'val' => 100,
			'sum' => $cost,
			'days' => 'init', 
			'time' => '0000-00-00 00:00:00'
		];
		$count = count($this->terms);
		for($i = 0; $i < $count; $i++){
			list($val, $days) = $this->terms[$i];
			$plan[$i]->val = $val;
			$plan[$i]->sum = $this->percent($cost, $val);
			$time = date('Y-m-d H:i:s', mktime(0,0,0, $m, $d-$days+1, $y));
			$plan[] = (object)[
				'val' => 100,
				'sum' => $cost,
				'days' => $days, 
				'time' => $time
			];
		}
		return $plan;
	}



	private function check($crit, $error = 'terms error'){
		if(! $crit) throw new Exception($error);
	}

	private function validate(){
		$this->check(0 < $this->payDays);
		$p = null;
		foreach ($this->terms as $t){
			list($val, $days) = $this->t;
			$this->check( 0 <= $t[0] && $t[0] < 100 && 0 <= $t[1]);
			if($p) $this->check($t[0] > $p[0] && $t[1] < $p[1]);
			$p = $t;
		}
	}

	private function dump($list){
		$l = (array)($list[0]);
		echo implode("\t", array_keys($l))."\n";
		foreach($list as $l){
			$l = (array)$l;
			echo implode("\t", array_values($l))."\n";
		}
		echo "\n";
	}

	public static function test(){
		$params = '{"rules":[[0,7],[20,4],[50,2]],"pay_days":1,"tour":"2020-03-10","cost":100000}';
		$p = json_decode($params);
		$terms = new Terms(30, $p->rules, $p->pay_days, $p->tour, $p->cost);
		/*
		echo "$params\n";
		echo "payments\n";
		$terms->dump( $terms->createPaySchedule("2019-01-01 00:00:00", 0));
		echo "fines\n";
		$terms->dump($terms->getFineSchedule());
		*/
		$test = [
			'2020-03-01 00:00:00' => 0,
			'2020-03-02 00:00:00' => 0,
			'2020-03-03 00:00:00' => 0,
			'2020-03-04 00:00:00' => 20000,
			'2020-03-05 00:00:00' => 20000,
			'2020-03-06 00:00:00' => 20000,
			'2020-03-07 00:00:00' => 50000,
			'2020-03-08 00:00:00' => 50000,
			'2020-03-09 00:00:00' => 100000,
			'2020-03-10 00:00:00' => 100000
		];
		echo "\n\n== test fines ==\n";
		foreach($test as $now => $val){
			if($terms->getFine($now) == $val)
				echo "test success.\n";
			else
				echo "test failed: $now => $val\n";
		}
		echo "\n\n== test schedules ==\n";

		$test = '[
			{
				"params":{"rules":[[0,7],[20,4],[50,2]],"pay_days":1,"tour":"2020-03-10","cost":100000,"pay":0,"now":"2020-01-01 00:00:00"},
				"result":[{"val":20,"sum":20000,"days":7,"time":"2020-03-04 00:00:00"},{"val":50,"sum":50000,"days":4,"time":"2020-03-07 00:00:00"},{"val":100,"sum":100000,"days":2,"time":"2020-03-09 00:00:00"}]
			},{
				"params":{"rules":[[0,7],[20,4],[50,2]],"pay_days":1,"tour":"2020-03-10","cost":100000,"pay":0,"now":"2020-03-06 12:00:00"},
				"result":[{"val":20,"sum":20000,"days":"now","time":"2020-03-06 12:31:00"},{"val":50,"sum":50000,"days":4,"time":"2020-03-07 00:00:00"},{"val":100,"sum":100000,"days":2,"time":"2020-03-09 00:00:00"}]
			},{
				"params":{"rules":[[0,7],[20,4],[50,2]],"pay_days":1,"tour":"2020-03-10","cost":100000,"pay":0,"now":"2020-03-06 23:50:00"},
				"result":[{"val":50,"sum":50000,"days":"now","time":"2020-03-07 00:21:00"},{"val":100,"sum":100000,"days":2,"time":"2020-03-09 00:00:00"}]
			},
			{
				"params":{"rules":[[0,7],[20,4],[50,2]],"pay_days":1,"tour":"2020-03-10","cost":100000,"pay":50000,"now":"2020-03-06 23:50:00"},
				"result":[{"val":100,"sum":100000,"days":2,"time":"2020-03-09 00:00:00"}]
			}
		]';
		$test = json_decode($test);
		foreach ($test as $t){
			$p = $t->params;
			$terms = new Terms(30, $p->rules, $p->pay_days, $p->tour, $p->cost);
			$res = $terms->createPaySchedule($p->now,  $p->pay);
			if(json_encode($res) == json_encode($t->result)){
				echo "test success.\n";
			}else{
				echo "test failed:\n";
				echo " params: ".json_encode($t->params)."\n";
				echo " result: ".json_encode($t->result)."\n";
				echo " error: ".json_encode($res)."\n";
			}
		}
	}
}


