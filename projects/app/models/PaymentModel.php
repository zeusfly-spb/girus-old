<?php
/*
Платежи


drop table pay;

 CREATE TABLE `pay` (
  `id` int(11) NOT NULL,
  `ord` int(11) NOT NULL,
  `value` int(11) NOT NULL,
  `type` tinyint(4) NOT NULL DEFAULT '1',
  `status` enum('started','completed','canceled') NOT NULL,
  `ctime` datetime NOT NULL,
  `mtime` datetime NOT NULL,
  `info` text,
  `yd_id` varchar(64) NOT NULL,
  `yd_start` text,
  `yd_stop` text,
  `yd_error` text,
  PRIMARY KEY (`id`),
  KEY `ord` (`ord`),
  CONSTRAINT `pay_ibfk_1` FOREIGN KEY (`ord`) REFERENCES `ord` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 

insert into id values('pay', 0);



*/

abstract class PaymentModel extends Base_SimpleModel{

	const YANDEX = 1;
	const TINKOFF = 2;

	static $TYPE = [
		self::YANDEX => 'yandex',
		self::TINKOFF => 'tinkoff'
	];
	public static function getType($type){
		if(! isset(self::$TYPE[$type])) 
			throw new Exception("Invalid pay type $type");
		return self::$TYPE[$type];
	}

	// статусы платежа
	const STARTED = 'started'; // забронировано
	const COMPLETED = 'completed'; // оплачено
	const CANCELED = 'canceled'; // отменено
	
	static $STATUS = [
		self::STARTED => 'В обработке',
		self::COMPLETED => 'Подтверждено',
		self::CANCELED => 'Отменено',
	];
	public static function getStatuses(){
		return self::$STATUS;
	}
	public $type;

	public function __construct($type){
		$this->type = $type;
		$this->table = 'pay';
		$this->sort = 'ctime asc';
		$this->whereFields = ['ord', 'status', 'type'];
	}
	protected function prepareObject($obj){

		$dt = $this->datetime();
		$obj->_ctime = $dt->db2ui($obj->ctime);
		$obj->_mtime = $dt->db2ui($obj->mtime);
		if(! empty($obj->service_type))
			$obj->_service_type_name = ServiceModel::getTypeName($obj->service_type);
		if(! empty($obj->service_info))
			$obj->_service_info = json_decode($obj->service_info)->text;
		if(! empty($obj->order_date))
			$obj->_order_date = $dt->date_db2ui($obj->order_date);
		return $obj;
	}

	protected function _select($select, $opt){
		parent::_select($select, $opt);
		if(isset($opt->join_user))
			$opt->join_order = true;
		if(isset($opt->join_order))
			$select->join('ord', 'ord.id = pay.ord', [
				'order_date'=> 'ord.date',
				'order_qty'=> 'ord.qty',
				'order_cost'=> 'ord.cost',
				'service'=> 'ord.service',
				'service_info'=> 'ord.service_info',
				'service_type'=> 'ord.service_type',
				'user'=> 'ord.user',
			]);
		if(isset($opt->join_user))
			$select->join('user', 'user.id = ord.user', ['user_name' => 'user.name']);
	}

	public function getOrderPayments($order_id){
		$opt = (object)['ord'=>$order_id];
		return $this->getList($opt);
	}

	// новый код патежа
	protected function nextPayId(){
		return  $this->model()->id()->nextval('pay');
	}

	// создание патежа
	protected function createPayment($pay_id, $order_id, $ext_id, $sum, $response){
		$now = $this->now();
		$this->db()->insert('pay', [
			'type' => $this->type,
			'id' => $pay_id,
			'ord' => $order_id,
			'value' => $sum,
			'status' => self::STARTED,
			'ctime' => $now,
			'mtime' => $now,
			'info' => '',
			'yd_id' => $ext_id,
			'yd_start'=> $this->json($response)
		]);
	}

	// успешное завершение платежа
	protected function commitPayment($pay, $res){
		$now = date("Y-m-d H:i:s");
		$db = $this->db();
		$db->beginTransaction();
		try{
			$data = [
				'status' => self::COMPLETED,
				'yd_stop'=> $this->json($res)
				
			];
			$this->_updatePayment($pay->id, $data, $db);
			$this->model()->order()
				->_paymentOrder($db, $pay->ord, $pay->value, $now);
			$db->commit();
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
	}
	// отмена платежа
	protected function cancelPayment($pay, $res){
		$this->_updatePayment($pay->id, [
			'status' => self::CANCELED,
			'yd_stop'=> $this->json($res)
		]);
	}
	// ошибка, статус платежа неизвестен
	protected function errorPayment($pay, $error){
		$this->_updatePayment($pay->id, ['yd_error'=> "$error"]);
	}

	// отмена платежа
	protected function tempPayment($pay, $res){
		$this->_updatePayment($pay->id, ['yd_temp'=>$this->json($res)]);
	}

	// обновление данных платежа
	private function _updatePayment($id, $data, $db = null){
		if(empty($db))
			$db = $this->db();
		$data['mtime'] = $this->now();
		$db->update('pay', $data, $db->quoteInto('id = ?', $id));
	}

	abstract public function startPaymentOrder(
		$user, $order, $sum, $return_url, $notify_url
	);
	abstract protected function _checkPaymentsStatus($pay);


	public function checkPaymentsStatus($order_id){
		$payments = $this->getOrderPayments($order_id);
		$changed = false;
		foreach ($payments as $pay){
			if(empty($pay->yd_id)){
				$this->cancelPayment($pay, "test payment");
				$changed  = true;
				continue;
			}
			if($pay->status == self::STARTED){
				if($this->_checkPaymentsStatus($pay))
					$changed = true;
				break;
			}
		}
		return $changed;
	}

	public function botPayment($limit = 100, $log = null){
		$list = $this->db()
			->select()
			->from('pay')
			->where('type=?', $this->type)
			->where('status=?', self::STARTED)
			->order('id')
			->limit($limit)
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);
		$log->info("pending payments: ".count($list));
		if(empty($list))
			return;
		$closed = 0;
		foreach($list as $pay){
			// старые тестовые платежи
			if(empty($pay->yd_id)){
				$this->cancelPayment($pay, "test payment");
				$closed++;
				continue;
			}
			if($this->_checkPaymentsStatus($pay))
				$closed++;
		}
		$log->info("closed payments: ".$closed);
	}
	



}

/*
public function _add($db, $data){
	$id = $this->model()->id()->nextval('pay', $db);
	$db->insert('pay', [
		'id' => $id,
		'ord' => $data['ord'],
		'value' => $data['value'],
		'status' => $data['status'],
		'ctime' => $data['time'],
		'mtime' => $data['time'],
		'info' => $data['info']
	]);
	return $id;
}
*/
	
