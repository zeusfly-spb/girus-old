<?php
/*
Курс цбрф

create table currency(
 id varchar(16) not null,
 code varchar(16) not null,
 name varchar(64) not null, 
 primary key(id)
)  ENGINE=InnoDB DEFAULT CHARSET=utf8;

create table course(
 currency varchar(16) not null,
 date date not null,
 nominal integer not null,
 value decimal(16, 4) not null, 
 primary key(currency, date),
 foreign key(currency) references currency(id)
)  ENGINE=InnoDB DEFAULT CHARSET=utf8;


drop table course_date;

create table course_date(
 date date not null,
 mtime datetime not null,
 complete boolean not null default 0,
 from_date date default null,
 debug text default null,
 primary key(date)
)  ENGINE=InnoDB DEFAULT CHARSET=utf8;

*/

/*
Курс цбрф "на завтра" устанавливается сегодня обычно после полудня.
в выходные курс "на завтра" не меняется
курс, установленный в пятницу на субботу, действут три дня (сб вс пн)
в запросе курса на вс и пн дата в ответе будет из субботы

если грузим курс на сегодня или на вчера, то результат уже окончатльный
если грузим курс на завтра, то сначала возвращает сегодняшнюю дату и старый курс
после полудня,если сегодня не выходной, курсы и дата в ответе на завтра изменятся
с наступлением завтра курс больше меняться не будет

итого 
	- обновляем курс за необработанные прошедше дни (один раз каждую дату)
	- обновлям курс на сегодня, один раз при наступлении сегодня
	- обновлям курс на завтра несколько раз в сутки после полудня
	- если в ответе появилась завтрашняя дата, прекращаем повторять запрос
	- при наступлении завтра курс загрузится один раз и больше меняться не будет

	- ведем табличку с диагностиками по каждой дате 
	- в ней дата, время обновления, признак ошибки

Вопрос - как эффективно получить текцщие курсы для набора валют


select * , (select value from course where course.currency = currency.id order by date desc limit 1)
from currency where site > 0 order by site desc;

ТОчность округления 
все валюты имеют разменную единицу 1/100 кроме



*/


class CourseModel extends Base_SimpleModel{
	

	const EUR = 'EUR';  // Евро
	const USD = 'USD';  // Доллар США
	const JPY = 'JPY';  // Японских иен
	const GBP = 'GBP';  // Фунт стерлингов Соединенного королевства
	const NOK = 'NOK';  // Норвежских крон
	const CNY = 'CNY';  // Китайских юаней
	const BRL = 'BRL';  // Бразильский реал
	const HUF = 'HUF';  // Венгерских форинтов
	const HKD = 'HKD';  // Гонконгских долларов
	const DKK = 'DKK';  // Датских крон
	const BGN = 'BGN';  // Болгарский лев
	const BYN = 'BYN';  // Белорусский рубль
	const INR = 'INR';  // Индийских рупий
	const KZT = 'KZT';  // Казахстанских тенге
	const CAD = 'CAD';  // Канадский доллар
	const KGS = 'KGS';  // Киргизских сомов
	const AMD = 'AMD';  // Армянских драмов
	const AUD = 'AUD';  // Австралийский доллар
	const AZN = 'AZN';  // Азербайджанский манат
	const PLN = 'PLN';  // Польский злотый
	const RON = 'RON';  // Румынский лей
	const XDR = 'XDR';  // СДР (специальные права заимствования
	const SGD = 'SGD';  // Сингапурский доллар
	const TJS = 'TJS';  // Таджикских сомони
	const TRY = 'TRY';  // Турецкая лира
	const TMT = 'TMT';  // Новый туркменский манат
	const UZS = 'UZS';  // Узбекских сумов
	const UAH = 'UAH';  // Украинских гривен
	const CZK = 'CZK';  // Чешских крон
	const SEK = 'SEK';  // Шведских крон
	const CHF = 'CHF';  // Швейцарский франк
	const ZAR = 'ZAR';  // Южноафриканских рэндов
	const KRW = 'KRW';  // Вон Республики Корея
	const MDL = 'MDL';  // Молдавских леев






	
	public function getCurrentCourse($curr){
		$date = date('Y-m-d');
		$res = $this->db()
			->select()
			->from('course')
			->where('currency =?', $curr)
			->where('date =?', $date)
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
		return $res ? new Course($res) : null;
	}
	

	public function getSiteList(){
		//$curr = [self::EUR, self::USD, self::JPY, self::GBP, self::NOK, self::CNY];
		$curr = [self::EUR => '€' , self::USD=>'$'];
		$res = [];
		foreach($curr as $c => $name)
			$res[$c] = null;
		$date = date('Y-m-d');
		$list = $this->db()
			->select()
			->from('course')
			->where('currency in (?)', array_keys($curr))
			->where('date =?', $date)
			->query()->fetchAll(Zend_Db::FETCH_OBJ);
		foreach($list as $l)
			$res[$l->currency] = (object)[
				'code'=> $l->currency,
				'sym'=> $curr[$l->currency],
				'nominal' => $l->nominal, 
				'value' => $l->value, 
				'val'=>$l->nominal/$l->value
			];
		$empty = [];
		foreach($curr as $c => $name) 
			if(empty($res[$c]))
				$empty[] = $c;
		if(! empty($empty)){
			$date = $this->addDays($date, -1);
			$list = $this->db()
				->select()
				->from('course')
				->where('currency in (?)', $empty)
				->where('date =?', $date)
				->query()
				->fetchAll(Zend_Db::FETCH_OBJ);
			foreach($list as $l)
				$res[$l->currency] = (object)[
					'code'=> $l->currency,
					'sym'=> $curr[$l->currency],
					'nominal' => $l->nominal, 
					'value' => $l->value, 
					'val'=>$l->nominal/$l->value
				];
			foreach($curr as $c => $name) 
				if(empty($res[$c]))
					unset($res[$c]);
		}
		return $res;
	}

	
	private function getDatesInfo($date, $limit){
		$list =  $this->db()
			->select()
			->from('course_date')
			->order('date desc')
			->limit($limit)
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);
		$map = [];
		foreach($list as $l){
			$canReload = time() - strtotime($l->mtime) > self::RELOAD_TIMEOUT;
			$l->needReload = $canReload && ! $l->complete;
			$map[$l->date] = $l;
		}
		return $map;

	}

	private function addDays($date, $days){
		list($y, $m, $d) = explode('-', $date);
		return date('Y-m-d', mktime(0,0,0, $m, $d + $days, $y));
	}

	

	public function loadAll(){
		echo "LOAD COURCES\n";
		// извлекаем список дат, которые не нужно грузить
		// которые уже загружены или грузились менее 30 минут назад
		// интересует завтра, сегодня, и несколько дней назад
		$past_count = 3;
		$mtime = date('Y-m-d H:i:s', time() - 60 * 30);
		$list = $this->db()
			->select()
			->from('course_date', ['date'])
			->where('complete or mtime > ?', $mtime)
			->order('date desc')
			->limit($past_count + 2)
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);
		
		$skip = [];
		foreach($list as $l)
			$skip[$l->date] = $l;

		// сначала грузим сегодняшний курс
		$today = date('Y-m-d');
		if(empty($skip[$today]))
			$this->loadDate($today, true);

		// затем грузим завтрашний курс
		$tomorrow = $this->addDays($today, +1);
		if(empty($skip[$tomorrow]))
			$this->loadDate($tomorrow, false);

		// затем вчерашний и предыдущие (могли быть пропущены)
		$date = $today;
		for($i = 0; $i < $past_count; $i++){
			$date = $this->addDays($date, -1);
			if(empty($skip[$date]))
				$this->loadDate($date, true);
		}
	}
	// загрузка за определенную дату
	public function loadDate($date, $isPast){

		// yyyy-mm-dd -> dd/mm/yyyy
		try{
			$req_date = preg_replace('/(\d+)-(\d+)-(\d+)/', '$3/$2/$1', $date);
			$url = 'http://www.cbr.ru/scripts/XML_daily.asp?date_req='. $req_date;
			echo "URL $url\n";
			$xml = $this->loadUrl($url);
			$res = $this->parseXML($xml, $date);
			// курс можно считать окончательным, 
			// если дата в запорсе уже наступила 
			// или дата в ответе совпала с датой в запросе
			$complete = $isPast || $res->date == $date;
			// обновляем данные 
			$this->saveDateCourse($res->list, $date,  $res->date, $complete);
		}catch(Exception $ex){
			$this->saveDateError($date, "$ex");
		}

	}

	public function saveDateCourse($list, $course_date, $from_date, $complete){
		$db = $this->db();
		$clist = $db
			->select()
			->from('currency')
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);
		$curr = [];
		foreach($clist as $l) $curr[$l->id] = $l;  

		foreach ($list as $l){
			// todo сверить с существущими данными?
			if(empty($curr[$l->id]))
				$db->insert('currency', [
					'id' => $l->id,
					'code' => $l->code,
					'name' => $l->name
				]);
			$this->replace($db, 'course',[
				'currency' => $l->id,
				'date' => $course_date,
				'nominal' => $l->nominal,
				'value' => $l->value
			]);
		}
		$this->replace($db, 'course_date',[
			'date' => $course_date,
			'complete' => $complete,
			'from_date' => $from_date,
			'debug' => null,
			'mtime' => date('Y-m-d H:i:s'),
		]);
	}	
	private function replace($db, $table, $data){
		$keys = [];
		$vals = [];
		foreach($data as $k => $v){
			$keys[] = $k;
			$vals[] = $v === null ? 'null' : $db->quote($v);
		}
		$sql = "replace into $table(".implode(',', $keys).')values('.implode(',', $vals).')';
		$db->query($sql);
	}

	private function saveDateError($date, $error){
		$this->replace($db, 'course_date',[
			'date' => $date,
			'complete' => false,
			'from_date' => null,
			'debug' => $error,
			'mtime' => date('Y-m-d H:i:s')
		]);
	}



	private function parseXML($xml){
		$result = (object)['date' => null, 'list'=> []]; 
		// разбираем xml
		$root = new SimpleXMLElement($xml);
		// дата курсов dd.mm.yyyy -> yyyy-mm-dd 
		$date = $root['Date'];
		$result->date = preg_replace('/^(\d\d)\.(\d\d)\.(\d\d\d\d)$/', '$3-$2-$1', $date);
		$this->check($result->date != $date, "Invalid date: ".$date);
		// список курсов
		$list = [];
		foreach ($root->Valute as $val){
			$r = (object)[
				'id' => (string)$val->CharCode,
				'code' => (string)$val['ID'],
				'name' => (string)$val->Name,
				'nominal' => (string)$val->Nominal,
				'value' => (string)$val->Value,
			];
			$this->check(!empty($r->id), "Empty id: ".$r->id);
			$this->check(!empty($r->code), "Empty code: ".$r->code);
			$this->check(!empty($r->name), "Empty id: ".$r->name);
			$this->check(preg_match('/^[1-9][0-9]*$/', $r->nominal), "Invalid nominal: ".$r->nominal);
			$this->check(preg_match('/^[0-9]+,[0-9]+$/', $r->value), "Invalid value: ".$r->value);
			$r->value = str_replace(',', '.', $r->value);

			$result->list[] = $r;
		}
		$this->check(! empty($result->list), 'result is empty');
		return $result;
	}

	protected function check($crit, $error = 'Check error'){
		if(! $crit) throw new Exception($error);
	}


	private function loadUrl($url){
		$opt = [
			CURLOPT_URL => $url,
			CURLOPT_RETURNTRANSFER => true, 
			CURLOPT_CONNECTTIMEOUT => 3,
			CURLOPT_TIMEOUT => 100,
			//CURLOPT_VERBOSE => true
		];
		$ch = curl_init(); 
		try{
			$r = curl_setopt_array($ch, $opt);
			if($r !== TRUE)
				throw new Exception("Curl error: ".curl_error($ch));
			$res = curl_exec($ch); 
			$info = curl_getinfo($ch);
		}finally{
			curl_close($ch); 
		}
		$code = $info['http_code'];
		if($code != 200)
			throw new Exception("Invalid http code: $code");
		if($res == '')
			throw new Exception("Empty response");
		return $res;
	}



}
class Course{

	private $data;

	public function __construct($data){
		$this->data = $data;
		/*
		$this->currency = $data->currency;
		$this->nominal = $data->nominal;
		$this->value = $data->value;
		$this->date = $data->date;
		*/
	}
	public function currency(){
		return $this->data->currency;
	}
	public function nominal(){
		return $this->data->nominal;
	}
	public function value(){
		return $this->data->value;
	}
	public function date(){
		return $this->data->date;
	}
	public function toRub($value){
		if(empty($value))
			return 0;
		$d = $this->data;
		return round($value / $d->nominal * $d->value);

	}
	public function fromRub($value){
		if(empty($value))
			return 0;
		$d = $this->data;
		return round($value / $d->value *  $d->nominal);
	}
}