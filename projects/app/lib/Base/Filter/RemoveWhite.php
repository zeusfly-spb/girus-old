<?php
class Base_Filter_RemoveWhite implements Zend_Filter_Interface{
	public function filter($value){
		if($value === null || $value === '')
			return $value;
		if(is_array($value)){
			$res = array();
			foreach ($value as $v)
				$res[] = $this->filter($v);
			return $res;
		}
		return preg_replace('/\s+/', '', $value);
	}
}