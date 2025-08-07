<?php
/**
Заявки на оформление виз


alter table ord add visa_qty integer not null default 0 after back;
alter table ord add visa_cost integer not null default 0 after visa_qty;
alter table ord add visa_white boolean default null after visa_cost;
alter table ord add visa_status enum('ready', 'payed') default null after visa_white;


alter table ord change visa_qty visa_qty integer default null;
alter table ord change visa_cost visa_cost integer default null;



CREATE TABLE `visa` (
  `ord` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `white` tinyint(1) NOT NULL,
  `status` enum('ready','payed','completed') NOT NULL,
  `cost` int(11) DEFAULT NULL,
  `fine` int(11) DEFAULT NULL,
  `ctime` datetime NOT NULL,
  `ptime` datetime DEFAULT NULL,
  `etime` datetime DEFAULT NULL,
  PRIMARY KEY (`ord`),
  CONSTRAINT `visa_ibfk_1` FOREIGN KEY (`ord`) REFERENCES `ord` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8

 CREATE TABLE `visa_form` (
  `visa` int(11) NOT NULL,
  `id` int(11) NOT NULL,
  `country` int(11) NOT NULL,
  `form` text NOT NULL,
  PRIMARY KEY (`visa`,`id`),
  KEY `country` (`country`),
  CONSTRAINT `visa_form_ibfk_2` FOREIGN KEY (`country`) REFERENCES `country` (`id`),
  CONSTRAINT `visa_form_ibfk_3` FOREIGN KEY (`visa`) REFERENCES `visa` (`ord`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 

alter table visa  change status status enum('ready','payed','completed', 'canceled') NOT NULL;

*/
class VisaModel extends Base_SimpleModel{

	const VISA_PRICE_EUR = 20;

	const READY = 'ready';
	const PAYED = 'payed';
	const COMPLETED = 'completed';
	const CANCELED = 'canceled';

	static $STATUS = [
		self::READY => 'Подтверждена',
		self::PAYED => 'Оплачена',
		self::COMPLETED => 'Обработана',
		self::CANCELED => 'Аннулирована',
	];

	public static function getStatuses(){
		return self::$STATUS;
	}
	public static function getStatusName($status){
		return self::$STATUS[$status];
	}




	public function __construct(){
		$this->table = 'visa';
		$this->whereFields = ['ord', 'status'];
	}
	

	protected function prepareObject($obj){
		$dt = $this->datetime();
		$obj->_ctime = $dt->db2ui($obj->ctime);
		$obj->_ptime = $obj->ptime ? $dt->db2ui($obj->ptime) : null;
		$obj->_etime = $obj->etime ? $dt->db2ui($obj->etime) : null;
		return $obj;
	}


	

	// стоимость визы с человека (20 евро) в рублях
	public function getVisaPrice(){
		$course = $this->model()->course()->getCurrentCourse(CourseModel::EUR);
		return empty($course) ? null : $course->toRub(self::VISA_PRICE_EUR);
	}

	public function getVisaForms($order_id){
		$list = $this->db()
			->select()
			->from('visa_form')
			->join('country', 'visa_form.country=country.id', ['country_name'=>'country.name', 'white' => 'country.visa'])
			->where('visa_form.visa=?', $order_id)
			->order('id asc')
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);
		foreach($list as $l)
			$l->form = json_decode($l->form);
		return $list;
	}



	public function get($order_id){
		$obj = $this->db()
			->select()
			->from('visa')
			->where('ord=?', $order_id)
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
		self::prepareObject($obj);
		return $obj;

	}

	protected function _select($select, $opt){
		parent::_select($select, $opt);
		$select->join('ord', 'visa.ord=ord.id', [
			'ord_status' => 'ord.status',
			'ord_cost' => 'ord.cost',
			'ord_pay' => 'ord.pay',
		]);
	}

	
	public function joinKeys($list){
		if(empty($list)) return;
		$idx = [];
		foreach ($list as $l){
			$l->country = [];
			$idx[$l->ord] = $l;
		}

		$clist = $this->db()
			->select()
			->from('country', ['visa', 'name'])
			->join('visa_form', 'visa_form.country=country.id', ['id'=>'visa'])
			->where('visa_form.visa in(?)', array_keys($idx))
			->order(['country.visa asc', 'country.name'])
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);
		foreach($clist as $l){
			$obj = $idx[$l->id];
			$obj->country[] = $l;
		}
	}
	


	public function setComplete($order_id){
		$now = $this->now();
		$update = [
			'status' => self::COMPLETED,
			'etime' => $now
		];
		$db = $this->db();
		$where = [
			$db->quoteInto('ord=?', $order_id),
			$db->quoteInto('status=?', self::PAYED),
		];

		$rowcount = $db->update('visa', $update, $where);
		if(! $rowcount)
			throw new Base_ModelException("Visa not found");
	}


	public function removeVisa($order_id){
		$db = $this->db();
		$db->beginTransaction();	
		try{
			// извлекаем заказ и проверяем заказ
			$visa = $this->get($order_id);
			if(empty($visa->status))
				throw new Base_ModelException("Visa not found");
			if($visa->status != self::READY)
				throw new Base_ModelException("Invalid visa status");
			// удаляем заказ визы
			
			
			$db->delete('visa_form',$db->quoteInto('visa=?', $order_id));
			$db->delete('visa',$db->quoteInto('ord=?', $order_id));
			$db->update('ord', ['visa'=>null], $db->quoteInto('id=?', $order_id));
			$db->commit();
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
		
	}

	public function addVisa($order_id, $vlist){
		$qty = count($vlist);
		$this->check($qty > 0);
		$white = $this->isWhite($vlist);
		// проверяем заказ, вне транзакции, чтобы сработали автоблокировки
		$order = $this->model()->order()->get($order_id);
		$this->check($order->isCanVisaOrder);


		$visaPrice = $this->getVisaPrice();

		$now = $this->now();
		$db = $this->db();
		$db->beginTransaction();	
		try{
			// извлекаем заказ с блокировкой
			$order = $this->model()->order()->_getOrder($db, $order->id);
			// достаточно ли предоплаты для виз ?
			$visa_cost = $white ? $visaPrice * $qty  : $order->cost;
			$isPayed = ($order->pay >= $visa_cost);
			// обновляем заказ
			$db->update('ord', ['visa' => $qty], $db->quoteInto('id = ?', $order_id));
			// добавляем заказ визы
			$db->insert('visa',[
				'ord'    => $order_id,
				'ctime'  => $now,
				'qty'    => $qty,
				'white'  => $white,
				'cost'   => $isPayed ? $visa_cost : null,
				'status' => $isPayed ? self::PAYED : self::READY,
				'ptime'  => $isPayed ? $now : null
				
			]);
			// сохраняем анкеты
			for($i = 0; $i < $qty; $i++){
				$visa = $vlist[$i];
				$db->insert('visa_form',[
					'id' => ($i+1),
					'visa' => $order_id,
					'country' => $visa->country,
					'form' => $this->json($visa),
				]);
			}
			$db->commit();
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
	}

	// проверка наличия стран из черного/белого сиска
	private function isWhite($vlist){
		$cid = [];
		foreach($vlist as $l)
			$cid[] = $l->country;
		
		$clist = $this->model()->country()->getArray($cid);
		$cmap = [];
		foreach ($clist as $l)
			$cmap[$l->id] = $l;
		$isWhite = true;
		foreach($vlist as $l){
			$this->check(! empty($cmap[$l->country]));
			$country = $cmap[$l->country];
			if(! $country->visa)
				$isWhite = false;
		}
		return $isWhite;
 	}


	private function check($crit, $error = 'Assertion error'){
		if(! $crit) throw new Exception($error);
	}

}