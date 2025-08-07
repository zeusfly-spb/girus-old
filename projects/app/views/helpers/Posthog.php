<?php

class Base_View_Helper_Posthog extends Zend_View_Helper_Abstract{
	public function posthog($params) {
		$res = "";
		foreach ($params as $att => $value) {
			$res .= "data-ph-capture-attribute-".$att.'="'.$value.'" ';
		}
		return $res;
	}
}
