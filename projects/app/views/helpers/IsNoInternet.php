<?php

/**
 * Помощник удаленной работы в поезде, когда нет интернета и невозможно подгрузить шрифты или что-то еще с Гугла.
 */
class Base_View_Helper_IsNoInternet extends Zend_View_Helper_Abstract{

	public function isNoInternet(){
		return $this->view->config()->isNoInternet;
	}
}



