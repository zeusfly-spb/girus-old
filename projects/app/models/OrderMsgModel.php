<?php
/*
Заказ

insert into id values('ord_msg', 0);

drop table ord_msg;

CREATE TABLE `ord_msg` (
  `ord` int(11) NOT NULL,
  `id` int(11) NOT NULL,
  `author` enum('user','seller') NOT NULL,
  `ctime` datetime NOT NULL,
  `rtime` datetime DEFAULT NULL,
  `msg` text NOT NULL,
  PRIMARY KEY (`ord`, `id`),
  FOREIGN KEY (`ord`) REFERENCES `ord` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;



*/

class OrderMsgModel extends Base_SimpleModel{

	const USER  = 'user';
	const SELLER  = 'seller';
	

	public function __construct(){
		$this->table = 'ord_msg';
		$this->sort = 'ctime desc';
		$this->whereFields = ['ord'];
	}
	protected function prepareObject($obj){
		$dt = $this->datetime();
		$obj->_ctime = $dt->db2ui($obj->ctime);
		$obj->_rtime = $obj->rtime ? $dt->db2ui($obj->rtime) : null;
		return $obj;
	}

	public function getOrderMessages($order_id){
		$opt = (object)['ord' => $order_id];
		return $this->getList($opt);
	}
	
	public function addMessage($order_id, $msg, $author, array $ids = []){
		$db = $this->db();
		$db->beginTransaction();	
		try{
			$id = $this->model()->id()->nextval('ord_msg', $db);
			$db->insert('ord_msg', [
				'ord' => $order_id,
				'id' => $id,
				'author' => $author,
				'msg' => $msg,
				'ctime' => $this->now(),
			]);
			if(! empty($ids))
				$this->updateRead($db, $author, $order_id, $ids);
			$this->updateCounters($db, $order_id);
			// отправить письма
			$this->model()->event()->onOrderMessage($db, $order_id, $author, $msg);
			$db->commit();
			return $id;
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
	}

	public function setRead($reader, $order_id, array $ids){
		$db = $this->db();
		$db->beginTransaction();	
		try{
			$this->updateRead($db, $reader, $order_id, $ids);
			$this->updateCounters($db, $order_id);
			$db->commit();
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
	}
	private function updateRead($db, $reader, $order_id, array $ids){
		// кто прочитал -> чьи сообщения
		$author = $reader == self::SELLER ? self::USER : self::SELLER;
		$db->update('ord_msg', ['rtime' => $this->now()], [
			$db->quoteInto('ord = ?', $order_id),
			$db->quoteInto('id in (?)', $ids),
			$db->quoteInto('author = ?', $author)
		]);
	}
	private function updateCounters($db, $order_id){
		$res = $db
			->select()
			->from('ord_msg',[
				'msg_count' => "count(*)",
				'msg_user' => "sum(if(author='user' and rtime is null, 1, 0))",
				'msg_seller' => "sum(if(author='seller' and rtime is null, 1, 0))",
			])
			->where('ord=?', $order_id)
			->query()->fetch(Zend_Db::FETCH_OBJ);
		$db->update('ord', [
			'msg_count'  => $res->msg_count,
			'msg_user'   => $res->msg_user,
			'msg_seller' => $res->msg_seller,
		], $db->quoteInto('id=?', $order_id));

	}






}
