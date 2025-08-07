<?php
class Base_View_Helper_Config extends Zend_View_Helper_Abstract{

	public function config(){
		return Zend_Registry::get('config');
	}
}



