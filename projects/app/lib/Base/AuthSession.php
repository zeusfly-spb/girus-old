<?php
/* Авторизованная сессия
*/
class Base_AuthSession{
	private $model;
	private $key;
	private $salt;
	// таймаут действия выданной куки, 0 - без таймаута
	// означает максю период отсутствия активности польвзоателя
	private $timeout; 
	// срок жизни куки в браузере,  0 - закрывать сессию при закрытии браузера
	private $expires;
	private $domain;
	public $user; 

	public function __construct($model, $key, $salt, $timeout=0 , $expires=0){
		$this->salt = $salt;
		$this->key = $key;
		$this->timeout = $timeout;
		$this->expires = $expires;
		$this->model = $model;
		$this->domain = $this->getDomain();
	}
	public function model(){
		return $this->model;
	}

	/** Инициализация сессии по куке */
	public function init($req){
		$cookie = $req->getCookie($this->key);
		if(empty($cookie) || $cookie == 'delete')
			return null;
		$uid = $this->validateKey($cookie);
		if($uid != null)
			$this->user = $this->model->getAuthUser($uid);
		}

	/** Сгенерить ключ */
	private function createKey($uid){
		assert($uid != 0);
		$time = time();
		$key = $this->hash($uid , $time);
		return implode('-',array($time, $uid, $key));
	}

	/** Проверить ключ и вернуть код */
	private function validateKey($value){
		if(empty($value))
			return null;
		$value = explode('-', $value);
		if(count($value) != 3)
			return null;
		$time = (int)$value[0];
		$uid  = (int)$value[1];
		$key = $value[2];
		if($this->timeout && $time + $this->timeout < time()) 
			return null;
		if($key !== $this->hash($uid, $time))
			return null;
		return $uid;
	}
	/** Сгенерить ключ  */
	private function hash($uid, $time){
		return md5($uid .'-'.$time.'-'.$this->salt);
	}

	/** Сохранить сессию в куке */
	public function keep(){
		$value = '';
		$expires = 0;
		if($this->user){
			$value = $this->createKey($this->user->id);
			$expires = $this->expires ? time() + $this->expires : 0;	
		}
		setcookie($this->key,  $value,  $expires, '/', $this->domain);
	}
	private function getDomain(){
		if(preg_match('/\.\w+\.\w+$/', $_SERVER['HTTP_HOST'], $matches))
			return $matches[0];
		else
			return null;
	}
}

