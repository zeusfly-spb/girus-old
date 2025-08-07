<?php

class Base_View_Helper_JsEnd extends Zend_View_Helper_Abstract{

	public function jsEnd(){
		$this->view->headScript()->captureEnd(); 
	}
}


