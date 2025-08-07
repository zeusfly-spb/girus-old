<?php
// обработка значений скидки в целых рублях или дробных поцентах (2 знака) 
class Base_Filter_CleanMultiline implements Zend_Filter_Interface{
	public function filter($value){
		if($value === null || $value === '')
			return null;
		$v = $value;
		$v = preg_replace('/^\s+/u', '', $v);
		$v = preg_replace('/\s+$/u', '', $v);
		$v = preg_replace('/\s*[\r\n]\s*/u', "\n", $v);
		return $v;
	}
}
