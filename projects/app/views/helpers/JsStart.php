<?php

class Base_View_Helper_JsStart extends Zend_View_Helper_Abstract{

	public function jsStart(){
		$this->view->headScript()->captureStart(); 
	}
}


