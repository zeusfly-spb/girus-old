<?php

class Base_View_Helper_TalkTimeout extends Zend_View_Helper_Abstract{

	public function talkTimeout($v){
		$delta = [];
		$val = ($v % 60);
		$delta[] =  $val.' сек.';
		$v = ($v - $val)/60;
		if($v){
			$val = $v % 60;
			$delta[] =  $val.' мин.';
			$v = ($v - $val)/60;
			if($v){
				$val = $v % 24;
				$delta[] =  $val.' ч.';
				$v = ($v - $val)/24;
				if($v){
					if($v > 31)
						return 'более месяца';
					$delta[] =  $v.' сут.';
				}
			}
		}
		return implode(' ', array_reverse(array_slice($delta, -2)));
	}
}



