<?php
/*
Регистрация и авторизация - базовый классс.
*/

	
abstract class AuthModel extends UserModel{

	protected $type;
	protected function __construct($type){
		$this->type = $type;
	}

	public function getUserType(){
		return $this->type;
	}

	private function prepareEmail($email){
		$email = preg_replace('/\s/u', '', $email);
		return mb_strtolower($email);
	}


	// проверка пользователя при авторизации по куке
	public function getAuthUser($id){
		$user = $this->get($id);
		if(! $user)
			return null;
		if($user->type != $this->type)
			return null;
		if($user->status == UserModel::LOCKED)
			return null;
		return $this->prepare($user);
	}
	
	// вход по email и паролю
	public function login($email, $password){
		$email = $this->prepareEmail($email);
		$user = $this->getByEmail($this->type, $email);
		if(empty($user))
			throw new Base_AuthException(L('auth-error-notfound'));
		if($user->status == UserModel::LOCKED)
			throw new Base_AuthException(L('auth-error-locked'));
		if($user->ecount > 3){
			$last = $this->datetime()->db2unix($user->ltime);
			$next = $last + ($user->ecount -3) * 10;
			$time = time();
			if($next > $time)
				throw new Base_AuthException(L('auth-error-delay'));
				//throw new Base_AuthException("Слишком много ошибок. Пожалуйста, подождите ".($next - $time)." сек.");
		}
		if($this->pwd($password, $user->salt) != $user->passwd){
			$this->setLoginFailed($user->id);
			throw new Base_AuthException(L('auth-error-auth'));
		}
		// успешная авторизация
		$this->setLoginComplete($user->id);
		return $user;
	}
	// токен регистрации
	const TOKEN_REGISTER = 1;
	// токен восстановления пароля
	const TOKEN_RESTORE  = 2;

	
	/* Регистрация, первый шаг 
	-  генерим уникальный токен
	-  записываем с ним профиль и заказ, если есть
	-  выбираем шаблон письма, заполняем , добавляем ссылку с токеном
	-  все в одной транзакции
	Для клинета данныме могут содержать заказ
	Для партнера и поставщика данные содержат информацию о кампании
	*/
	public function registerStart($data){
		$data->type  =  $this->type;
		$data->email = $this->prepareEmail($data->email);
		$user = $this->getByEmail($data->type, $data->email);
		if($user)
			throw new Base_AuthException( L('auth-error-exists'));
		// хешируем и солим пароль
		$data->salt = $this->genSalt();
		$data->passwd = $this->pwd($data->password, $data->salt);
		unset($data->password);
		$db = $this->db();
		$db->beginTransaction();
		try{
			// гереним токен и добавляем триггер
			$token = $this->model()->token()->add($db, self::TOKEN_REGISTER, $data);
			$this->model()->event()->onUserRegister($db, $token,  $data->name, $data->email, ! empty($data->order));
			$db->commit();
			// todo только для тестирования, потом убрать!

			return $token;
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		} 
	}

	/* Восстановление пароля, первый шаг */
	public function restoreStart($data){
		$data->type  =  $this->type;
		$data->email = $this->prepareEmail($data->email);
		// извлекаем пользователя по email
		$user = $this->getByEmail($data->type, $data->email);
		if(! $user)	throw new Base_AuthException(L('auth-error-notfound'));
		if(! $user->status)	throw new Base_AuthException( L('auth-error-locked'));
		$data->user = $user->id;
		$db = $this->db();
		$db->beginTransaction();
		try{
			// генерим токен и добавляем триггер
			$token = $this->model()->token()->add($db, self::TOKEN_RESTORE, $data);
			$this->model()->event()->onUserRestore($db, $token, $user->name, $user->email);
			$db->commit();
			// TODO: только для тестирования, потом убрать!
			return $token;
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		} 
	}

	
	/** 
		Завершение смены пароля, обработка токена
	*/
	public function restoreComplete($token, $password){
		// извлекаем и проверяем юзера
		$data = $token->_data;
		$user_id = $data->user;
		$user = $this->get($user_id);
		// вообще-то этого быть не должно!
		if(! $user)
			throw new Base_AuthException(L('auth-error-notfound'));
		if($user->type != $this->type)
			throw new Base_AuthException(L('auth-error-locked'));
		
		// а такое вполне возможно
		if(! $user->status)
			throw new Base_AuthException( L('auth-error-locked'));
		// ставим новый пароль в учетке и меняем статус токена
		$db = $this->db();
		$db->beginTransaction();
		try{
			$this->changePassword($user_id, $password, $db);
			$this->model()->token()->setCompleted($db, $token->id);
			$db->commit();
			return (object)[
				'user' => $this->get($user_id), 
				'token' => $data
			];
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		} 
	}

	/* 
	завершение регистрации, обработка токена
	возвращает зарегистрированного польвзоателоя 
	или бросает исключение
	*/
	public function registerComplete($token){
		// создаем пользователя и помечаем токен
		$data = $token->_data;
		$user = $this->getByEmail($data->type, $data->email);
		if($user)
			throw new Base_AuthException( L('auth-error-exists'));
		$db = $this->db();
		$db->beginTransaction();
		try{
			$uid = $this->add($data, $db);
			$this->model()->token()->setCompleted($db, $token->id);
			$db->commit();
			return (object)[
				'user' => $this->get($uid), 
				'token' => $data
			];
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		} 
	}

}

