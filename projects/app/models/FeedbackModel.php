<?php
/*
Отзывы ог турах клиентов 
Модерация админом
Параметры - дата, оценка(число), текст
Статус отзыва  - Новый/Опубликован/Отклонен




drop table if exists feedback;


CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `user` int(11) NOT NULL,
  `service` int(11) NOT NULL,
  `status` enum('create','active','delete') NOT NULL,
  `rating` int(11) NOT NULL,
  `msg` text NOT NULL,
  `ctime` datetime NOT NULL,
  `mtime` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user`) REFERENCES `user` (`id`),
  FOREIGN KEY (service, user, id) REFERENCES ord(service, user, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;


ALTER TABLE ord add UNIQUE KEY(service, user, id);

*/

	
class FeedbackModel extends Base_SimpleModel{

	const CREATE = 'create';
	const ACTIVE = 'active';
	const DELETE = 'delete';

	static $STATUS = [
		self::CREATE => 'Проверка',
		self::ACTIVE => 'Опублоиковано',
		self::DELETE => 'Удалено',
	];

	public static function getStatuses(){
		return self::$STATUS;
	}

	public function __construct(){
		$this->table = 'feedback';
		$this->sort = 'ctime asc';
		$this->whereFields = ['id','user','service', 'status'];
	}

	protected function prepareObject($obj){

		$dt = $this->datetime();
		$obj->_ctime = $dt->db2ui($obj->ctime);
		$obj->_mtime = $dt->db2ui($obj->mtime);
		$obj->date = substr($obj->ctime, 0, 10);
		$obj->_date = substr($obj->_ctime, 0, 10);
		if(! empty($obj->service_type))
			$obj->_service_type_name = ServiceModel::getTypeName($obj->service_type);
		if(! empty($obj->service_info))
			$obj->_service_info = json_decode($obj->service_info)->text;
		if(! empty($obj->order_date))
			$obj->_order_date = $dt->date_db2ui($obj->order_date);
		return $obj;
	}



	public function addFeedback($order, $rating, $text){
		$now = $this->now();
		$data = [
			'id' => $order->id,
			'user' => $order->user,
			'service' => $order->service,
			'status' => self::CREATE,
			'rating' => $rating,
			'msg' => $text,
			'ctime' => $now,
			'mtime' => $now,
		];
		$db = $this->db();
		$db->beginTransaction();	
		try{
			$db->insert('feedback', $data);
			$this->updateCounters($db);
			$db->commit();
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
	}
	
	public function setStatus($id, $status){
		if(empty(self::$STATUS[$status]))
			throw new Exception("Illegal argument: status $status");
		$now = $this->now();
		//$status = $isPublic ? self::ACTIVE : self::DELETE;
		$db = $this->db();
		$db->beginTransaction();	
		try{
			$db->update('feedback', ['status' => $status, 'mtime' => $now], $db->quoteInto('id=?', $id));
			$this->updateCounters($db);
			$db->commit();
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
	}
	private function updateCounters($db){
		$db->query(
			"replace into counter (type, name, value) ".
			"select 'feedback', 'client', count(*) ".
			"from feedback where status='CREATE'"
		);
	}


	protected function _select($select, $opt){
		parent::_select($select, $opt);
		if(isset($opt->join_user))
			$select->join('user', 'user.id = feedback.user', ['user_name' => 'user.name']);
		if(isset($opt->join_order))
			$select->join('ord', 'ord.id = feedback.id', [
				'order_date'=> 'ord.date',
				'order_qty'=> 'ord.qty',
				'service_info'=> 'ord.service_info',
				'service_type'=> 'ord.service_type',
			]);
	}
	


}

