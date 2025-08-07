<?php
class Base_View_Helper_IsTest extends Zend_View_Helper_Abstract{

	public function isTest(){
		return $this->view->config()->isTest;
	}
}



