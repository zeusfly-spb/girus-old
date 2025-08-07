<?php
/*
Регистрация и авторизация поставщика
*/

	
class AuthSellerModel extends AuthModel{
	public function __construct(){
		parent::__construct(self::SELLER);
	}
}


