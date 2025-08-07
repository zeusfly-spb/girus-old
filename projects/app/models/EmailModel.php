<?php
/*
Отправка писем

drop table email;

create table email(
 id integer not null comment 'id',
 msg text not null comment 'message',
 ctime datetime not null comment 'created',
 rtime datetime default null comment 'last retry',
 rcount integer default 0 comment 'resend count',
 status tinyint default 0 comment 'status',
 debug text default null comment 'debug info',
 primary key (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='email queue';

insert into id values('email', 1);





*/

class EmailModel extends Base_Model{

	// статусы 
	const WAIT = 0;
	const SENT = 1;
	const FAIL = 2;

	
	//public function newId(){
	//	return $this->model()->id()->nextval('email');
	//}

	public function add($msg){
		$db = $this->db();
		$db->beginTransaction();
		try{
			$id = $this->_add($msg, $db);
			$db->commit();
			return $id;
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
	}

	public function _add($msg, $db){
		$id = $this->model()->id()->nextval('email',  $db);
		$db->insert('email', [
			'id'=> $id,
			'msg'=> json_encode($msg, JSON_UNESCAPED_UNICODE),
			'ctime' => $this->now(),
			'status' => self::WAIT, 
			'rcount' => 0, 
			
		]);
	}





	public function setSent($id){
		$this->setStatus($id, self::SENT, null);
	}
	public function setFail($id, $ex){
		$this->setStatus($id, self::FAIL, "$ex");
	}

	private function setStatus($id, $status, $debug){
		$data = [
			'status' =>  $status,
			'debug' => $debug,
			'rtime' => $this->now(),
			'rcount' => $this->expr('rcount+1'),
		];
		$db = $this->db();
		$db->update('email', $data, $db->quoteInto('id=?', $id));
	}

	public function getQueueMessage($maxRepeat, $minId = 0){
		return $this->db()
			->select()
			->from('email')
			->where('status <> ?', self::SENT)
			->where('rcount < ?', $maxRepeat)
			->where('id > ?', $minId)
			->order('id')
			->limit(1)
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
	}

	public function deleteOld($days){
		$time =   time() - $days * 24 * 60 * 60;
		$date = date("Y-m-d H:i:s", $time);
		$db = $this->db();
		$db->delete('email', $db->quoteInto('ctime < ?', $date));
	}

}

