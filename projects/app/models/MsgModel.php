<?php
/*
Обратная связь
Переписка всех с админом
(покупателя и поставщика  отдельно  - всместе с заказом, до заказа?)

письма для админа и от админа
юзер
	- форма на всех страницах кабинета 
	- страница всей переписки с админами одним списком
	- отображается признак "есть непрочитанные сообщения"
	- он сбрасывается после полной загрузки страницы переписки/сообщения
	* для пользвоателя достаточно двух признаков в user
		время последенего сообщения и последнего посмотра переписки
	* для админа нужно отмечать факт просмотра конкретного письма

админ 
	- интерфейс типа почты  
	- все письма входящие или исходящие (отн админа)
	- фиксируем какой админ написал, но показываем только админам
	- админ отвечает, либо жмет кнопку обработано, либо отправляет в мусорку
	- во всех этих случаях у письма ставится пометка "обработано" скодом админа и временем
	- у админов отображается признак "есть необработанные сообщения" 
	- чтобы работало быстро, нужны счетчики (как и для новых туров,Ю юзеров и так далее)
	- полезны дополнительные флажки (важно и так далее)

опции (необязательные)
	- пометки "важное" и т.п.
	- вставка ссылки на страницу сайта
	- аттачменты

insert into id values('msg', 0);

CREATE TABLE `msg` (
  `id` int(11) NOT NULL,
  `author` enum('user','admin') NOT NULL,
  `user` int(11) NOT NULL,
  `admin` int(11) DEFAULT NULL,
  `ctime` datetime NOT NULL,
  `rtime` datetime DEFAULT NULL,
  `msg` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user` (`user`),
  KEY `admin` (`admin`),
  CONSTRAINT `msg_ibfk_1` FOREIGN KEY (`user`) REFERENCES `user` (`id`),
  CONSTRAINT `msg_ibfk_2` FOREIGN KEY (`admin`) REFERENCES `admin` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8



Поля
 admin - у исходящих отправитель, у входящих - тот кто обработал (ответил или нажал кнопку)
 rtime - у исходящих - момент посмотра юзером, у входящих - момент ответа?

Может, стоит отделить "обработанные" от "входящих" прям типом?

необработанные
where folder = in && admin is null  //  или rtime is null


CREATE TABLE counter (
  name varchar(64) NOT NULL,
  value integer NOT NULL,
  PRIMARY KEY (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8

*/

	
class MsgModel extends Base_SimpleModel{

	const USER = 'user';
	const ADMIN  = 'admin';

	static $AUTHOR = [
		self::USER => 'Пользователь',
		self::ADMIN  => 'Администратор',
	];
	public static function getAuthors(){
		return self::$AUTHOR;
	}


	public function __construct(){
		$this->table = 'msg';
		$this->whereFields = ['id', 'author', 'user', 'admin'];
	}
	public static function fmtDateTime($val){
		if(empty($val)) return $val;
		if(! preg_match('/^(\d{4})-(\d{2})-(\d{2}) (\d{2}:\d{2})/', $val, $m))
			return null;
		$months = [
			'','января','февраля','марта','апреля','мая','июня',
			'июля','августа','сентября','октября','ноября','декабря'];
		return $m[3] .' '.$months[$m[2]*1].' '.$m[1].' в '.$m[4];
	}



	protected function prepareObject($obj){
		$dt = $this->datetime();
		$obj->_ctime = $this->fmtDateTime($obj->ctime);
		$obj->_rtime = $obj->rtime ? $this->fmtDateTime($obj->rtime) : null;
		$obj->_orgname = null;
		if(! empty($obj->_seller)) $obj->_orgname = $obj->_seller;
		if(! empty($obj->_partner)) $obj->_orgname = $obj->_partner;
		return $obj;
	}
	
	protected function prepareData($data){
		return $data;
	}

	public function addUserMessage($user_id, $msg){
		$now = $this->now();
		$id = $this->model()->id()->nextval($this->table);
		$db = $this->db();
		$db->beginTransaction();	
		try{
			$db->insert('msg', [
				'id' => $id,
				'author' => self::USER,
				'ctime' => $now,
				'user' => $user_id,
				'msg' => $msg,
			]);
			$this->updateCounters($db , $user_id);
			$this->model()->event()->onMessage($db, $user_id, self::USER, $msg);
			$db->commit();
			return $id;
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
	}
	private function updateCounters($db, $user_id){
		// всего сообщений в переписке с юзером 
		$total = $db->select()
			->from('msg', ['count'=>'count(*)'])->where('user = ?', $user_id)
			->query()
			->fetch(Zend_Db::FETCH_OBJ)
			->count;
		// непрочитанных сообщений, с групировкой пользователь/админ
		$list = $db->select()
			->from('msg', ['author'=>'author', 'count'=>'count(*)'])
			->where('user = ?', $user_id)
			->where('rtime is null')
			->group('author')
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);

		// обновление счетчиков пользователя
		// непорчитанные сообщения от и для пользователя, общее кол-во сообщений
		$update = ['msg_user' => 0, 'msg_admin' => 0, 'msg_total'=>$total];
		foreach($list as $l)
			$update['msg_'.$l->author] = $l->count;
		$db->update('user', $update, $db->quoteInto('id=?', $user_id));

		

		// получаем количество непрочитанных сообщений  от пользвоателей, 
		// c группировкой по типу пользователя
		// и обновляем  глобальные счетчики админов
		$list = $db->select()
			->from('user', ['type'=>'type', 'count'=>'count(*)'])
			->where('msg_user > 0')
			->group('type')
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);
		$counter = [];
		foreach(UserModel::getTypes() as $type => $name)
			$counter[$type] = 0;
		foreach($list as $l)
			$counter[$l->type] = $l->count;
		$replace = [];
		foreach($counter as $type => $value)
			$replace[] = "('msg', '$type', $value)";
		$sql = 'replace into counter (type, name, value) values'.implode(', ', $replace);
		$db->query($sql);
		
	}

	public function getCounters(){
		return $this->db()->select()->from('counter')->query()->fetchAll(Zend_Db::FETCH_OBJ);
	}





	public function setUserRead($user_id, array $ids){
		if(empty($ids)) return;
		$now = $this->now();
		$db = $this->db();
		$db->beginTransaction();	
		try{
			$rowcount = $db->update('msg', ['rtime' => $now], [
				'rtime is null',
				$db->quoteInto('id in(?)', $ids),
				$db->quoteInto('user = ?', $user_id),
				$db->quoteInto('author = ?',  self::ADMIN)
			]);
			// @TODO глобальные счетчики админа в этом случае не меняются!!!
			if($rowcount > 0)
				$this->updateCounters($db , $user_id);
			$db->commit();
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
	}

	public function addAdminMessage($admin_id, $user_id, $msg, array $ids){
		$now = $this->now();
		$id = $this->model()->id()->nextval($this->table);
		$db = $this->db();
		$db->beginTransaction();	
		try{
			$db->insert('msg', [
				'id' => $id,
				'author' => self::ADMIN,
				'ctime' => $now,
				'user' => $user_id,
				'admin' => $admin_id,
				'msg' => $msg,
			]);
			if(! empty($ids))
				$this->_setAdminRead($db , $user_id, $admin_id,  $ids);
			$this->updateCounters($db , $user_id);
			$this->model()->event()->onMessage($db, $user_id, self::ADMIN, $msg);
			$db->commit();
			return $id;
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
	}

	public function setAdminRead($user_id, $admin_id, array $ids){
		
		$db = $this->db();
		$db->beginTransaction();	
		try{
			$this->_setAdminRead($db , $user_id, $admin_id,  $ids);
			$db->commit();
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
	}


	private function _setAdminRead($db, $user_id, $admin_id, array $ids){
		$now = $this->now();
		$rowcount = $db->update('msg', ['rtime' => $now, 'admin'=> $admin_id], [
			'rtime is null',
			$db->quoteInto('id in (?)',  $ids),
			$db->quoteInto('user=?', $user_id),
			$db->quoteInto('author=?',  self::USER)
		]);
		if($rowcount > 0)
			$this->updateCounters($db, $user_id);
	}




	protected function _select($select, $opt){
		parent::_select($select, $opt);

		if(isset($opt->ctime_max))
			$select->where('ctime < ?', $opt->ctime_max);


		if(isset($opt->join_user)){
			$select->join('user', 'user.id = msg.user', [
				'_user_type' => 'user.type', 
				'_user_name' => 'user.name', 
				'_user_email' => 'user.email',
				'_user_phone' => 'user.phone',
			]);
			$select->joinLeft('seller', 'seller.id = msg.user', ['_seller'=>'seller.orgname']);
			$select->joinLeft('partner', 'partner.id = msg.user', ['_partner'=>'partner.orgname']);
			
		}
		if(isset($opt->join_admin))
			$select->joinLeft('admin', 'admin.id = msg.admin', ['_admin_name'=>'admin.name']);
		//echo $select."<br>"; 

	}
	


}

