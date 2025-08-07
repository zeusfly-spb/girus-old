<?php
/*
Регистрация и авторизация клиента
*/

	
class AuthClientModel extends AuthModel{
	public function __construct(){
		parent::__construct(self::CLIENT);
	}
}


