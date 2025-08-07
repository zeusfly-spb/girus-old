<?php



class Base_AuthKey{

	private $salt;
	private $timeout;
	
	public function __construct($salt, $timeout = 0){
		$this->salt = $salt;
		$this->timeout = $timeout;
	}

	/** Сгенерить ключ */
	public function create($uid){
		assert($uid != 0);
		$time = time();
		$key = $this->createKey($uid , $time);
		return implode('-',array($time, $uid, $key));
	}

	/** Проверить ключ и вернуть код */
	public function validate($value){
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
		if($key !== $this->createKey($uid, $time))
			return null;
		return $uid;
	}

	/** Сгенерить ключ  */
	private function createKey($uid, $time){
		return md5($uid .'-'.$time.'-'.$this->salt);
	}

	
}