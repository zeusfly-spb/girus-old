<?php

class Base_View_Helper_Js extends Zend_View_Helper_Abstract{

	public function js(){
		return $this;
	}
	public function start(){
		$this->view->headScript()->captureStart(); 
	}
	public function end(){
		$this->view->headScript()->captureEnd(); 
	}
}


