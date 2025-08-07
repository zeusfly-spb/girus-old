<?php
/*
Пользователи.

drop table user;


CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `type` enum('client','partner', 'seller') NOT NULL,
  `email` varchar(128) NOT NULL,
  `salt` char(32) NOT NULL,
  `passwd` char(32) NOT NULL,
  `ctime` datetime NOT NULL,
  `ltime` datetime NOT NULL,
  `mtime` datetime NOT NULL,
  `ecount` int(11) NOT NULL DEFAULT '0',
  `status` tinyint(4) NOT NULL DEFAULT '1',
  `name` varchar(256) NOT NULL,
  `phone` varchar(256) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`type`,`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 


// продавцы и партнеры  
drop table seller;
drop table partner;

create table seller(
 id integer not null,
 inn varchar(12) not null,
 orgname varchar(256) not null,
 primary key(id),
 foreign key (id) references user(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

create table partner(
 id integer not null,
 inn varchar(12) not null,
 orgname varchar(256) not null,
 primary key(id),
 foreign key (id) references user(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

*/
	
class UserModel extends Base_Model{


	const CLIENT = 'client';
	const SELLER = 'seller';
	const PARTNER = 'partner';

	static $TYPE = [
		self::CLIENT => 'Покупатель',
		self::PARTNER => 'Партнер',
		self::SELLER => 'Поставщик',
	];
	public static function getTypes(){
		return self::$TYPE;
	}

	const LOCKED = 0;
	const ACTIVE = 1;
	const CHECK = 2;

	static $STATUS = [
		self::LOCKED => 'Заблокирован',
		self::ACTIVE => 'Активен',
		self::CHECK => 'Проверка',
	];
	public static function getStatuses($type = null){
		$status = self::$STATUS;
		if($type == self::CLIENT)
			unset($status[self::CHECK]);
		return $status;
	}



	protected function prepareObject($obj){
		$dt = $this->datetime();
		$obj->_ctime = $dt->db2ui($obj->ctime);
		$obj->_ltime = $dt->db2ui($obj->ltime);
		$obj->_mtime = $dt->db2ui($obj->mtime);
		return $obj;
	}

	public function getArray(array $ids){
		$list = $this->db()
			->select()
			->from('user')
			->where('id in (?)', $ids)
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);
		return $this->prepare($list);
	}
	


	public function getList($opt = null){
		$select = $this->db()->select()->from('user');
		
		$this->_filter($select, $opt);

		if(! empty($opt->join_seller))
			$select->join('seller', 'seller.id = user.id');
		if(! empty($opt->join_partner))
			$select->join('partner', 'partner.id = user.id');

		if(! empty($opt->sort)) $select->order($opt->sort);

		$limit = 100;
		$offset = 0;
		if(! empty($opt->limit)) $limit = $opt->limit;
		if(! empty($opt->offset)) $offset = $opt->offset;
		$select->limit($limit, $offset);

		//echo $select;
		$list = $select->query()->fetchAll(Zend_Db::FETCH_OBJ);
		if(empty($list))
			return $list;
		$list =  $this->prepare($list);


		if(! empty($opt->join)){
			foreach($opt->join  as $entity){
				$idx = [];
				foreach($list as $l)
					$idx[$l->$entity] = true;
				$join = $this->model()->$entity()->getArray(array_keys($idx));
				foreach($join as $l)
					$idx[$l->id] = $l;
				$field = '_'.$entity;
				foreach($list as $l)
					$l->$field = $idx[$l->$entity];
			}
		}
		
		if(! empty($opt->join_service_stat)){
			$idx = [];
			foreach($list as $l)
				if($l->type == self::SELLER)
					$idx[$l->id] = null;
			if(! empty($idx)){
				$join = $this->db()->select()
					->from('service', [
						'id' => 'seller', 
						'count'=>'count(*)', 
						'wait'=>"sum(if(status='check', 1, 0))"
					])
					->where('seller in (?)', array_keys($idx))
					->group('seller')
					->query()->fetchAll(Zend_Db::FETCH_OBJ);
				foreach($join as $j)
					$idx[$j->id] = (object)['count'=>$j->count, 'wait'=>$j->wait];
			}
			foreach($list as $l)
				$l->_service_stat = isset($idx[$l->id]) ? $idx[$l->id] : null;
		}
		return $list;
	}
	
	public function getCount($opt = null){
		$select = $this->db()->select()->from('user', ['count'=>'count(*)']);
		$this->_filter($select, $opt);
		//echo $select;
		return $select->query()->fetch(Zend_Db::FETCH_OBJ)->count;
	}

	private function _filter($select, $opt = null){
		if(! empty($opt->status))
			$select->where('status=?', $opt->status);
		
		if(! empty($opt->type))
			$select->where('type=?', $opt->type);

		if(! empty($opt->msg)){
			if($opt->msg == 'unread' )
				$select->where('msg_user > 0');
			else
				$select->where('msg_total > 0');

		}


		if(! empty($opt->search)){
			$val = $opt->search.'%';
			$op = 'COLLATE UTF8_GENERAL_CI like';
			$where = "name $op '$val' OR email $op '$val'";
			if(preg_match('/^\d+$/', $opt->search))
				$where .= " OR phone $op '$val'";
			$select->where($where);
		}
		//echo "$select"; die();
	}
	


	

	public function setStatus($id, $status){
		if(! isset(self::$STATUS[$status])) 
				throw new Exception('Invalid status: '.$status);
		if($status == self::CHECK) 
				throw new Exception('Invalid status: '.$status);
		
		$db = $this->db();
		$db->beginTransaction();	
		try{
			$user = $db->select()
				->from('user')
				->where('id=?', $id)
				->forUpdate()
				->query()
				->fetch(Zend_Db::FETCH_OBJ);
			if(empty($user))
				throw new Base_ModelException("User not found");
			if($user->status == $status){
				$db->commit();
				return;	
			}
			$db->update('user', ['status' => $status, 'mtime' => $this->now()], $db->quoteInto('id=?', $id));
			
			if($user->status == self::CHECK && $status == self::ACTIVE){
				$this->model()->event()->onUserCheck($db, $user->type, $user->name, $user->email);
				$this->updateCounters($db);
			}

			// Блокируем/публикуем все предложения поставщика.
			if($user->type == self::SELLER && in_array($status, [self::ACTIVE, self::LOCKED])){
			    $this->model()->service()->blockAllActive($id, $status == self::LOCKED);
            }
			//die();
			$db->commit();
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}
	}


	public function get($id, $type = null){
		$select = $this->db()
			->select()
			->from('user')
			->where('user.id=?', $id);
		if($type == 'seller')
			$select->join('seller', 'seller.id = user.id');
		if($type == 'partner')
			$select->join('partner', 'partner.id = user.id');
		$obj = $select->query()->fetch(Zend_Db::FETCH_OBJ);
		return $this->prepare($obj);
	}
	public function getByEmail($type, $email){
		$obj = $this->db()
			->select()
			->from('user')
			->where('type=?', $type)
			->where('email=?', $email)
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
		return $this->prepare($obj);

	}

	
	
	protected function setLoginComplete($id){
		$db = $this->db();
		$db->update(
			'user',
			array('ecount' => 0,  'ltime' => $this->now()), 
			$db->quoteInto('id=?', $id)
		);
	}
	protected function setLoginFailed($id){
		$db = $this->db();
		$db->update('user',
			array('ecount' => new Zend_Db_Expr('ecount + 1'), 'ltime' => $this->now()), 
			$db->quoteInto('id=?', $id)
		);
	}

	
	

	protected function add($data, $db){
		
		$type = $data->type;
		$status = self::ACTIVE;
		if($type != self::CLIENT)
			$status = self::CHECK;

		$id = $this->model()->id()->nextval('user', $db);
		$now = $this->now();
		$insert = [
			'id'     => $id, 
			'ctime'  => $now,
			'mtime'  => $now,
			'ltime'  => $now,
			'ecount' => 0,
			'status' => $status,
			'type'   => $data->type,
			'email'  => $data->email,
			'name'   => $data->name,
			'phone'  => $data->phone,
			'passwd' => $data->passwd,
			'salt'   => $data->salt
		];

		// вставка
		try{
			$db->insert('user', $insert);
			if($type != self::CLIENT){
			    if($type == self::PARTNER) {
			        while(true) {
                        try {
                            $db->insert($type, [
                                'id' => $id,
                                'inn' => $data->inn,
                                'orgname' => $data->orgname,
                                'code' => rand(100000, 999999)
                            ]);
                            break;
                        } catch (Exception $ex) {
                            if ($this->isDuplicateKey($ex)) {
                                usleep(rand(1, 10));
                            } else {
                                throw $ex;
                            }
                        }
                    }
                } else {
                    $db->insert($type, [
                        'id' => $id,
                        'inn' => $data->inn,
                        'orgname' => $data->orgname
                    ]);
                }
				$this->updateCounters($db);
			}
			return $id;
		}catch(Exception $ex){
			if($this->isDuplicateKey($ex))
				throw new Base_AuthException("Email уже зарегистрирован");
			else
				throw $ex;
		}
	}


	private function updateCounters($db){
		$sql = [
			"update counter set value = 0 where type='user'",
			"replace into counter(type,name, value) ".
			"select 'user', type, count(*) from user ".
			"where status=2 group by type"
		];
		foreach ($sql as $query){
			//echo $query."<br>";
			$db->query($query);
		}
	}



	// установить новый пароль 
	public function changePassword($id, $password){
		$salt = $this->genSalt();
		$pwd = $this->pwd($password, $salt);
		$update = ['salt' => $salt, 'passwd' => $pwd, 'mtime' => $this->now()]; 
		$db = $this->db();
		$db->update('user', $update, $db->quoteInto('id=?', $id));
	}

	// сохранить профиль
	public function saveProfile($id, $data){
		$update = ['name' => $data['name'], 'phone' => $data['phone']];
		$update['mtime'] = $this->now();
		$db = $this->db();
		$db->update('user', $update, $db->quoteInto('id=?', $id));
	}

	public function pwd($password, $userSalt){
		return md5($password.$this->config()->authSalt.$userSalt);
	}

	public function genSalt(){
		return md5('xj7r1234xrjk7134'.microtime().'2nxys2prx89y13'); 
	}


	// сохранить организацию
	public function saveOrg($type, $id, $data){
		$update = ['inn' => $data['inn'], 'orgname' => $data['orgname']];
		//$update['mtime'] = $this->now();
		$db = $this->db();
		$db->update($type, $update, $db->quoteInto('id=?', $id));
	}

	public function getSellersNameMap(){
        $sellers = $this->db()
            ->select()
            ->from('seller')
            ->join('user', 'seller.id = user.id')
            ->where('user.status=?', self::ACTIVE)
			->order('orgname asc')
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);
		$list = [];
		foreach ($sellers as $l)
			$list[$l->id] = $l->orgname;
		return $list;
	}



	public function getSeller($id){
		$obj = $this->db()
			->select()
			->from('seller')
			->where('id=?', $id)
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
		return $obj;
	}
	public function getPartner($id){
		$obj = $this->db()
			->select()
			->from('partner')
			->where('id=?', $id)
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
		return $obj;
	}


}

