<?php

class Base_View_Helper_CurrentRoute extends Zend_View_Helper_Abstract {

	public function currentRoute()  {
		return Zend_Controller_Front::getInstance()->getRouter()->getCurrentRouteName();
	}

}
