<?php
class Base_View_Helper_Media extends Zend_View_Helper_Abstract{

	public function media($name){
		return Model::getInstance()->media()->getInfo($name)->url;
	}
}



