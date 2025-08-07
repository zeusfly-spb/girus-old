<?php
/*
Токены

CREATE TABLE token(
 id varchar(256) CHARACTER SET latin1 PRIMARY KEY,
 type tinyint not null,
 status tinyint not null,
 ctime datetime not null,
 mtime datetime not null,
 email integer not null,
 data text not null,
 debug text default null
) ENGINE=InnoDB DEFAULT CHARSET=utf8;  

*/

class TokenModel extends Base_Model{

	// статус токена 
	const STATUS_NEW  = 0;
	const STATUS_OK   = 1;
	const STATUS_FAIL = 2;

	// сгенерировать уникальный ключ токена
	// достаточно длинный, чтобы сложно было подобрать 
	private function create($id){
		// уникальный постфикс из id
		// base36(число) + hex(длина от base36)
		// 1-> 2 символа, 0xffffffff -> 8 символов
		$key = base_convert($id, 10, 36);
		$key .= dechex(strlen($key)); 
		// добиваем слева случайными байтами до 32 символов
		$key = substr(base64_encode(random_bytes(3*8)).$key, -32);
		$key = str_replace(array('+','/'), array('-','_'), $key);
		return $key;
	}
	// добавить токен и email для его отправки
	public function add($db, $type, $data){
		$id = $this->model()->id()->nextval('token', $db);
		$token = $this->create($id);
		$data = json_encode($data, JSON_UNESCAPED_UNICODE);
		$now = $this->now();

		$db->insert('token', [
			'id'     => $token,
			'type'   => $type,
			'status' => self::STATUS_NEW,
			'ctime'  => $now,
			'mtime'  => $now,
			'data'   => $data
		]);
		return $token;
	}

	// получение токена про ключу и его проверка 
	public function getToken($key){
		$token = $this->model()->token()->get($key);
		if(! $token)
			throw new Base_AuthException(L('auth-error-token'));
		if($token->status != TokenModel::STATUS_NEW)
			throw new Base_AuthException(L('auth-error-token'));
		return $token;
	}



	
	// извлечь токен
	public function get($id){
		$token = $this->db()
			->select()
			->from('token')
			->where('id=?', $id)
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
		if($token)
			$token->_data = json_decode($token->data);
		return $token;
	}
	// токен успешно обработан
	public function setCompleted($db, $id){
		$this->setStatus($db, $id, self::STATUS_OK, null);
	}
	// токен не может быть обработан
	public function setFailed($db, $id, $debug){
		$this->setStatus($db, $id, self::STATUS_FAIL, "$debug");
	}
	// обновить статус токена
	private function setStatus($db, $id, $status, $debug){
		$update = ['status' => $status, 'mtime'=> $this->now(), 'debug' => $debug];
		$db->update('token', $update, $db->quoteInto('id=?', $id));
	}


}
