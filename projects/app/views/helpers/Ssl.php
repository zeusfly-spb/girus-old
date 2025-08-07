<?php
class Base_View_Helper_Ssl extends Zend_View_Helper_Abstract{

	public function ssl(){
		if(empty($_SERVER['HTTPS'])) 
			return false;
		return (strtolower($_SERVER['HTTPS']) !== 'off');
	}
}