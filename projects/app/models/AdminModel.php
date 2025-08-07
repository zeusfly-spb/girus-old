<?php
/*
Админы.
Аккаунты создает администратор, первый пароль автоматически генерится  и отображатся
Пользователь при первом входе меняет пароль на постоянный
Защита от подбора, с каждой ошбкой ввода нарастающий тайм-аут
Если пользователь забыл пароль, администратор сбрасывает его на новый одноразовый

CREATE TABLE `admin` (
  `id` int(11) PRIMARY KEY,
  `login` varchar(128) UNIQUE not null,
  `salt` char(32) not null,
  `passwd` char(32) not null,
  `passwdstart` varchar(64) default null,
  `ctime` datetime not null,
  `ltime` datetime not null,
  `mtime` datetime not null,
  `ecount` int(11) not null default 0,
  `status` tinyint(4) not null default 1,
  `role` int(11) not null default 0,
  `name` text default null
) ENGINE=InnoDB DEFAULT CHARSET=utf8;  



*/
	
class AdminModel extends Base_Model{


	protected function prepareObject($obj){
		$dt = $this->datetime();
		$obj->_ctime = $dt->db2ui($obj->ctime);
		$obj->_ltime = $dt->db2ui($obj->ltime);
		$obj->_mtime = $dt->db2ui($obj->mtime);
		return $obj;
	}


	public function get($id){
		$obj = $this->db()
			->select()
			->from('admin')
			->where('id=?', $id)
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
		return $this->prepare($obj);
	}

	// проверка пользвоателя при авторизации по куке
	public function getAuthUser($id){
		$user = $this->get($id);
		if(! $user || ! $user->status)
			return null;
		// признак необходимости перелогиниться
		if(strcmp($user->mtime, $user->ltime) > 0){
			die('modif time');
			return null;
		}
		return $this->prepare($user);
	}
	
	// вход по логинеу и паролю
	public function login($login, $password){
		$user = $this->db()
			->select()
			->from('admin')
			->where('login=?', $login)
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
		if(empty($user))
			throw new Base_AuthException("Пользователь не найден");
		if($user->status != 1)
			throw new Base_AuthException("Пользователь заблокирован");
		if($user->ecount > 3){
			$last = $this->datetime()->db2unix($user->ltime);
			$next = $last + $user->ecount * 10;
			$time = time();
			if($next > $time)
				throw new Base_AuthException("Слишком много ошибок. Пожалуйста, подождите ".($next - $time)." сек.");
		}
		if($this->pwd($password, $user->salt) != $user->passwd){
			$this->setLoginFailed($user->id);
			throw new Base_AuthException("Логин или пароль указаны неверно");
		}
		// успешная авторизация
		$this->setLoginComplete($user->id);
		$this->prepare($user);
		return $user;
	}

	private function pwd($password, $userSalt){
		return md5($password.$this->config()->authSalt.$userSalt);
	}

	private function setLoginComplete($id){
		$db = $this->db();
		$db->update(
			'admin',
			array('ecount' => 0,  'ltime' => $this->now()), 
			$db->quoteInto('id=?', $id)
		);
	}
	private function setLoginFailed($id){
		$db = $this->db();
		$db->update('admin',
			array('ecount' => new Zend_Db_Expr('ecount + 1'), 'ltime' => $this->now()), 
			$db->quoteInto('id=?', $id)
		);
	}

	public function getList(){
		$list = $this->db()
			->select()
			->from('admin')
			->order('login')
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);
		return $this->prepare($list);
	}
	public function set($id, $data){
		$update = array();
		$user = $this->get($id);
		if(empty($user))
			throw new Base_ModelException("Пользователь не найден");
		$fields = ['status'=>1,'role'=>1, 'login'=>1, 'name'=> 0];
		foreach($fields as $key => $val)
			if(isset($data[$key]) && $data[$key] != $user->$key){
				$update[$key] = $data[$key];
				if($val)
					$update['mtime'] = $this->now();
			}
		if(empty($update))
			return;
		$db = $this->db();
		$db->update('admin', $update, $db->quoteInto('id=?', $id));
	}


	public function add($data){
		$login = strtolower($data['login']);
		$status = $data['status'] ? 1 : 0;
		$role = $data['role'] ? 1 : 0;
		$name = $data['name'];
		$id = $this->model()->id()->nextval('admin');
		$password = $this->genPassword($login);
		$salt = $this->genSalt();
		$pwd = $this->pwd($password, $salt);
		$now = $this->now();
		$data = array(
			'id' => $id, 
			'login' => $login, 
			'salt' => $salt, 
			'passwd' => $pwd,
			'passwdstart' => $password, 
			'ctime' => $now,
			'mtime' => $now,
			'ltime' => $now,
			'ecount' => 0,
			'status' => $status,
			'role' => $role,
			'name' => $name,
		);
		try{
			$this->db()->insert('admin', $data);
			return $id;
		}catch(Exception $ex){
			if($this->isDuplicateKey($ex))
				throw new Base_ModelException("Логин уже есть в базе");
			else
				throw $ex;
		}
	}


	

	// установить новый пароль при первом входе
	public function changePassword($id, $password){
		$salt = $this->genSalt();
		$pwd = $this->pwd($password, $salt);
		$data = array(
			'salt' => $salt,
			'passwd' => $pwd, 
			'passwdstart' => null
		); 
		$db = $this->db();
		$db->update('admin', $data, $db->quoteInto('id=?', $id));

	}

	// сбросить пароль пользователю
	public function resetPassword($id){
		$password = $this->genPassword($id);
		$salt = $this->genSalt(); 
		$pwd = $this->pwd($password, $salt);
		$data = [
			'salt' => $salt,
			'passwd' => $pwd, 
			'passwdstart' => $password,
			'mtime' => $this->now(),
			'ecount' => 0,
		]; 
		$db = $this->db();
		$db->update('admin', $data, $db->quoteInto('id=?', $id));
	}
	public function genPassword($data){
		$pwd = md5($data.'1asjhysrf134789r3'.microtime(), true);
		$pwd = base64_encode($pwd);
		$pwd = preg_replace('/[=\/\+]/', '', $pwd);
		return substr($pwd, 0, 12);
	}

	public function genSalt(){
		return md5('1zsr[mj1'.microtime().'1apyjm1s3f'); 
	}


}

