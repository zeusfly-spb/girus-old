<?php

class Base_View_Helper_TalkNumber extends Zend_View_Helper_Abstract{

	public function talkNumber($num, $w1, $w2, $w5){
		return Base_Talk::talkNumber($num, $w1, $w2, $w5);
	}
}



