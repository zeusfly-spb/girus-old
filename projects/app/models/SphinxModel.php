<?php
/*
Базовый класс для всех видов услуг.

TODO

$list = $this->model->lang()->getSiteList();
$list = $this->model->town()->getSiteList($opt);
$list = $this->model->target()->getSiteList($opt);
$this->model()->sight()->getSiteList($opt);



TODO
- преобразование модель <-> сфинкс сделать аккуратне
	- в запросе параметры не квотятся, поэтому  жестко приводить к int
	- в условиях убирать пустые параметры ,  [] null 0 пропускать условие
	- в условиях жестко проверять формат даты , если неверный, пропускать условие
	- в обратном преобразовании аккуратно превращать 0 в nullь и для даты тоже

+ сделать в запросе параметр partner
	+по нему переключаться, с какими цуенаи работаем
	+на входе и на выходе пусть одинаковые будут, просто price
	- имена фасета цены пофиксить!

- результаты поиска
	- к объектам прицеплять данные из поиска (кол-во, мин цену и т.п.)
	- добавиьт доп проверку статуса, что в базе тур еще доступен!!!

- в фасетах количество оферов
	- добавить count(distinct service)



сделать пучку запросов типа


select groupby() as key, count(distinct service) as count
FROM tour WHERE xdate > 20201226 AND type = 1 AND category = 2 group by collection;




*/
class SphinxModel extends Base_Model{





	static $params = [
		// идентификаторы
		'type' => 'i',
		'town' => 'i',
		'lang' => 'i',
		'sight' => 'i',
		'target' => 'i',
		'transfer' => 'i',
		'partcount' => 'i',
		'category' => 'i',
		'tematics' => 'i',
		'difficulty' => 'i',
		'collection' => 'i',
		'month' => 'i',
		'quarter' => 'i',
		'acmd' => 'i',
		'target_top' => 'i',
		// непрерывные величины
		'date' => 'v',
		'duration' => 'v',
		'price' => 'v',
		'rating' => 'v',
		//'aaa'=>'v'
		//'price_partner' => 'v'
	];


	private function prepareFacets($opt){
		if(empty($opt->facet))
			return [];
		$facets = $opt->facet;
		$all = array_keys(self::$params);
		if($facets == '*') return $all;
		$list = [];
		foreach($all as $key)
			if(in_array($key, $facets))
				$list[] = $key;
		return $list;
	}



	private function whereKey($opt, $key){
		if(! isset($opt->$key))
			return null;
		$val = self::model2sphinx($key, $opt->$key);
		if($val === null)
			return null;
		if(is_array($val)){
			if(empty($val))
				return null;
			if(count($val) > 1){
				$val = implode(',', $val);
				return "$key in ($val)";
			}else{
				$val = $val[0];
			}
		}
		return  "$key = $val";

	}
	private function whereRange($key, $opt){
		// партнерские цены в другом поле
		$field = $key;
		if($key == 'price' && ! empty($opt->partner))
			$field = 'price_partner';

		$where = [];
		$edges = ['min' => '>=', 'max' => '<='];
		foreach($edges as $edge => $op){
			$param = $key . $edge;
			if(isset($opt->$param)){
				$val = self::model2sphinx($key, $opt->$param);
				if($val === null) continue;
				$where[] = "($field $op $val)";
			}
		}
		return empty($where) ? null : implode(' AND ', $where);
	}


	/**
	* Подготовить условия выборки (where)
	*/
	private function where($opt){
		// исклоючаем просроченные оферы
		$today = date('Ymd');
		$where = ['xdate' => "xdate > $today"];
		// обрабатываем известные параметры
		foreach(self::$params as $key => $type){
			if($type == 'i')
				$w = $this->whereKey($opt, $key);
			else
				$w = $this->whereRange($key, $opt);
			if($w != null)
				$where[$key] = $w;
		}
		return $where;
	}

	private function getIntParam($opt, $key, $min, $max, $def){
		if(! isset($opt->$key)) return $def;
		$val = $opt->$key;
		if(! is_numeric($val)) return $def;
		$val = intval($val);
		if($val < $min) return $min;
		if($val > $max) return $max;
		return $val;
	}


	public function searchTargets($opt = null){
		if(empty($opt))	 $opt = (object)[];
		$attrPrice = empty($opt->partner) ? 'price':  'price_partner';
		$where = $this->where($opt);
		$limit = $this->getIntParam($opt, 'limit', 0, 1000, 10);
		$offset = $this->getIntParam($opt, 'offset', 0, 100000, 0);
		$sort = 'total desc';

		$query = new SpinnxSelect();
		$query->select("target, count(distinct service) as total, min($attrPrice) as pricemin, max($attrPrice) as pricemax");
		$query->from("tour");
		$query->group("target");
		$query->order($sort);
		$query->limit($limit);
		$query->offset($offset);
		$query->where(array_values($where));
		$query->meta(true);
		$sql = $query->toSql();
		$conn = $this->model()->sphinxdb();
		$rs = $conn->query($sql);
		$res = (object)[];
		$res->sql = $sql;
		$res->list = $rs->fetchAll(Zend_Db::FETCH_OBJ);
		$res->total = $this->readMeta($rs);
		return $res;

	}
	public function searchCollections($opt = null){
		if(empty($opt))	 $opt = (object)[];
		$attrPrice = empty($opt->partner) ? 'price':  'price_partner';
		$where = $this->where($opt);
		$limit = $this->getIntParam($opt, 'limit', 0, 1000, 10);
		$offset = $this->getIntParam($opt, 'offset', 0, 100000, 0);
		$sort = 'total desc';

		$query = new SpinnxSelect();
		$query->select(
			"GROUPBY() as collection, count(distinct service) as total, ".
			"min($attrPrice) as pricemin, max($attrPrice) as pricemax"
		);
		$query->from("tour");
		$query->group("collection");
		$query->order($sort);
		$query->limit($limit);
		$query->offset($offset);
		$query->where(array_values($where));
		$query->meta(true);
		$sql = $query->toSql();
		$conn = $this->model()->sphinxdb();
		$rs = $conn->query($sql);
		$res = (object)[];
		$res->sql = $sql;
		$res->list = $rs->fetchAll(Zend_Db::FETCH_OBJ);
		$res->total = $this->readMeta($rs);
		return $res;

	}


	public function searchSitghts($opt = null){
		if(empty($opt))	 $opt = (object)[];


		$attrPrice = empty($opt->partner) ? 'price':  'price_partner';

		$where = $this->where($opt);
		$limit = $this->getIntParam($opt, 'limit', 0, 1000, 10);
		$offset = $this->getIntParam($opt, 'offset', 0, 100000, 0);
		$sort = 'total desc';


		$query = new SpinnxSelect();
		$query->select(
			"groupby() as sight, count(distinct service) as total,".
			"min($attrPrice) as pricemin, max($attrPrice) as pricemax"
		);
		$query->from("tour");
		$query->group("sight");
		$query->order($sort);
		$query->limit($limit);
		$query->offset($offset);
		$query->where(array_values($where));
		$query->meta(true);


		$sql = $query->toSql();
		//echo "<hr><pre>\n$sql\n</pre><hr>\n"; die();
		$conn = $this->model()->sphinxdb();
		$rs = $conn->query($sql);
		$res = (object)[];
		$res->sql = $sql;
		$res->list = $rs->fetchAll(Zend_Db::FETCH_OBJ);
		$res->total = $this->readMeta($rs);
		return $res;

	}

	/*
	* Итого
	*/
	public function searchTotal(){
		$where = $this->where((object)[]);

		$sql = [];

		$q = new SpinnxSelect();
		$q->select("type, count(distinct service) as total");
		$q->from("tour")->group("type")->where(array_values($where));
		$sql[] = $q->toSql();

		$q = new SpinnxSelect();
		$q->select("count(distinct target) as total");
		$q->from("tour")->where(array_values($where))->limit(1);
		$sql[] = $q->toSql();

		$q = new SpinnxSelect();
		$q->select("count(distinct seller) as total");
		$q->from("tour")->where(array_values($where))->limit(1);
		$sql[] = $q->toSql();

		$sql = implode(';', $sql);

		//echo "<pre>$sql</pre>"; die();
		$conn = $this->model()->sphinxdb();
		$rs = $conn->query($sql);

		$res = (object)[];
		$types = array_flip(self::$MAPPNING['type']);
		$list = $rs->fetchAll(Zend_Db::FETCH_OBJ);
		foreach($list as $l){
			$type = $types[$l->type];
			$res->$type = $l->total;
		}
		$rs->nextRowset();
		$list = $rs->fetchAll(Zend_Db::FETCH_OBJ);
		$res->target = $list[0]->total;

		$rs->nextRowset();
		$list = $rs->fetchAll(Zend_Db::FETCH_OBJ);
		$res->seller = $list[0]->total;

		return $res;


	}



	/*
	* Поиск услуг
	*/
	public function searchServices($opt = null){

		if(empty($opt))	 $opt = (object)[];


		$limit = $this->getIntParam($opt, 'limit', 0, 1000, 10);
		$offset = $this->getIntParam($opt, 'offset', 0, 100000, 0);

		$sort = empty($opt->sort) ? null : $opt->sort;
		$sorts = [
			'price asc' => 'pricemin asc',
			'price desc' => 'pricemax desc',
			'date asc' => 'datemin asc',
			'date desc' => 'datemax desc',
			'rating asc' => 'rating asc',
			'rating desc' => 'rating desc',
		];
		$sort = isset($sorts[$sort]) ? $sorts[$sort] : 'pricemin asc';


		// с какими ценами работаем, обычными или партнерскими
		$attrPrice = empty($opt->partner) ? 'price':  'price_partner';

		$query = new SpinnxSelect();
		$query->select(
			"service, count(*), ".
			"min(date) as datemin, max(date) as datemax, ".
			"min($attrPrice) as pricemin, max($attrPrice) as pricemax"
		);
		$query->from("tour");
		$query->group("service");
		$query->order($sort);
		$query->limit($limit);
		$query->offset($offset);
		$where = $this->where($opt);
		$query->where(array_values($where));
		$query->meta(true);

		// добавляем  фасеты
		// если  фасету не соответствует условия where, добавляем в хвост запроса
		// иначе добавляем в отдлельный мультизапрос со сброшенным условием
		$facets = $this->prepareFacets($opt);
		$inline = [];
		$outline = [];
		//$mquery = [];



		foreach($facets as $key){
			if(isset($where[$key])){
				// доп запорс для фасета с условием
				$q = $this->createOutlineFacet($query, $key, $where, $attrPrice);
				$outline[$key] = $q->toSql();
			}else{
				// иначе фасет к основному запосу
				$inline[] = $key;
				$this->addInlineFacet($query, $key);
			}
		}


		$sql = $query->toSql();
		//echo "<hr><pre>\n$sql\n</pre><hr>\n"; die();

		// выполняем запрос
		$conn = $this->model()->sphinxdb();
		$rs = $conn->query($sql);
		// собираем результат
		$res = (object)[];

		// запрос,  для отладки
		$res->sql = $sql;

		// список найденного
		$res->list = $rs->fetchAll(Zend_Db::FETCH_OBJ);

		// чистаем фасеты
		$res->facet = [];




		foreach($inline as $key)
			$res->facet[$key] = $this->readInlineFacet($rs, $key);
		// метаданные
		$res->total = $this->readMeta($rs);





		foreach ($outline as $key =>$sql){
			$res->sql .= ";\nmulty-query:\n$sql";
			$rs = $conn->query($sql);
			$list = $rs->fetchAll(Zend_Db::FETCH_OBJ);
			$facet = [];
			$type = self::$params[$key];
			if($type == 'i'){
				foreach($list as $l)
					$facet[self::sphinx2model($key, $l->key)] = $l->count;
			}else{
				if(! empty($list)){
					$l = $list[0];
					$facet['min'] = $l->min;
					$facet['max'] = $l->max;
				}
				$facet = (object) $facet;
			}
			$res->facet[$key] = $facet;
		}
		if(empty($res)) throw new Exception("Error Processing Request", 1);

		return $res;
	}




	private function addInlineFacet($query, $key){
		$type = self::$params[$key];
		if($type == 'i'){
			$query->addFacet("FACET $key LIMIT 0, 1000");
		}else{
			$query->addFacet("FACET $key ORDER BY $key ASC LIMIT 0, 1");
			$query->addFacet("FACET $key ORDER BY $key DESC LIMIT 0, 1");
		}
	}


	private function readInlineFacet($rs, $key){
		$type = self::$params[$key];

		if($type == 'i'){
			$rs->nextRowset();
			$list = $rs->fetchAll(Zend_Db::FETCH_OBJ);

			$count  = 'count(*)';
			$facet = [];
			foreach ($list as $l){
				$id = self::sphinx2model($key, $l->$key);
				$facet[$id] = intval($l->$count);
			}
			return $facet;
		}else{
			$facet = (object)[];

			$rs->nextRowset();
			$min = $rs->fetchAll(Zend_Db::FETCH_OBJ);
			if(!empty($min))
				$facet->min = $min[0]->$key;

			$rs->nextRowset();
			$max = $rs->fetchAll(Zend_Db::FETCH_OBJ);
			if(!empty($max))
				$facet->max = $max[0]->$key;

			return $facet;
		}
	}




	private function createOutlineFacet($query, $key, $where, $attrPrice){
		// сбрасываем все условия на ключ фасета
		// и делаем запро с с группировкой
		unset($where[$key]);


		$q = new SpinnxSelect();
		$q->from("tour");
		$q->limit(1000);
		$q->where(array_values($where));
		$type = self::$params[$key];
		if($type == 'i'){
			$q->select("groupby() as key, count(distinct service) as count");
			$q->group($key);
		}else{
			$attr = $key == 'price' ? $attrPrice : $key;
			$q->select("min($attr) as min, max($attr) as max");
		}
		return $q;
	}







	private function readMeta($rs){
		$rs->nextRowset();
		$list = $rs->fetchAll(Zend_Db::FETCH_OBJ);
		foreach($list as $l)
			if($l->Variable_name == 'total_found')
				return $l->Value;
		return null;
	}




	/*
	для экономии места в индексе тип сервиса (mysql enum) хрангим как число
	Также сфинкс не умеет хранить null значения в числовых атрибутах
	При индексировании он превращает их в нули, проблема с полем transfer (mysql boolean)
	Поэтому требуется преобразование данных туда и обратно
	*/

	static function model2sphinx($attr, $val){
		return self::map_attr($attr, $val, false);
	}
	static function sphinx2model($attr, $val){
		return self::map_attr($attr, $val, true);
	}




	static $MAPPNING = [
		'type' => [
			ServiceModel::TOUR => "1",
			ServiceModel::EXCURSION => "2",
		],
		'transfer' =>  [
			TourModel::TRANSFER_SELF."" => "1",
			TourModel::TRANSFER_INCLUDED."" => "2",
			null => "0",
		]
	];

	static function map_date($val, $reverse){
		if(empty($val))
			return null;
		if($reverse)
			$date = preg_replace('/^(\d{4})(\d{2})(\d{2})$/', '$1-$2-$3', $val);
		else
			$date = preg_replace('/^(\d{4})-(\d{2})-(\d{2})$/', '$1$2$3', $val);
		// если на входе неправильный формат, строка не изменилась!
		if($date == $val) return null;
		return $date;
	}

	// TODO  джоабвить проверки is_numeric($val) !!!

	static function map_attr($attr, $val, $reverse){
		if($attr == 'date')
			return self::map_date($val, $reverse);
		if(! isset(self::$MAPPNING[$attr]))
			return $val == 0 ? null : $val;
		$map = self::$MAPPNING[$attr];
		if($reverse)
			$map = array_flip($map);
		if(is_array($val)){
			$res = [];
			foreach ($val as $v)
				if(isset($map[$v]))
					$res[] = $map[$v];
			return empty($res) ? null : $res;
		}else{
			return isset($map[$val]) ? $map[$val] : null;
		}
	}




}

class SpinnxSelect{

	public $select	 = null;
	public $from  = 'tour';
	public $where = [];
	public $group = null;
	public $order = null;
	public $limit = 10;
	public $offset = 0;
	public $facet = [];
	public $meta = false;
	public $max_matches = 10000;

	public function select($select){
		$this->select = $select;
		return $this;
	}
	public function from($from){
		$this->from = $from;
		return $this;
	}

	public function group($group){
		$this->group = $group;
		return $this;
	}
	public function order($order){
		$this->order = $order;
		return $this;
	}
	public function limit($limit){
		$this->limit = $limit;
		return $this;
	}
	public function offset($offset){
		$this->offset = $offset;
		return $this;
	}
	public function meta($meta){
		$this->meta = $meta;
		return $this;
	}


	public function addFacet($facet){
		$this->facet[] = $facet;
		return $this;
	}


	public function where($where){
		if(empty($where))
			return;
		if(is_array($where))
			$where = implode("\nAND ", $where);
		$this->where[] = $where;
		return $this;
	}




	public function toSql(){

		$sql  = "SELECT ".$this->select ."\nFROM tour ";
		if(!empty($this->where))
			$sql .="\n WHERE (".implode(")\nAND (",  $this->where).") ";
		if(!empty($this->group))
			$sql .= "\nGROUP BY ".$this->group;
		if($this->order)
			$sql .= "\nORDER BY ".$this->order;
		$sql .= "\nLIMIT ".$this->offset.','. $this->limit;

		$sql .= "\nOPTION  max_matches=".$this->max_matches;
		foreach ($this->facet as $facet)
			$sql .= "\n$facet";
		if($this->meta)
			$sql .= ";\nSHOW META";
		return $sql;

	}

}
