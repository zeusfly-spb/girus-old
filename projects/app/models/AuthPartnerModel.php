<?php
/*
Регистрация и авторизация партнера
*/

	
class AuthPartnerModel extends AuthModel{
	public function __construct(){
		parent::__construct(self::PARTNER);
	}
}


