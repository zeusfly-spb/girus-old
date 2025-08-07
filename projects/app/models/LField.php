<?php
/*
Локализованное поле объекта
*/

class LField{
	private $obj;
	private $key;
	private $lang;
	public function __construct($obj, $key = 'name', $lang = null){
		$this->obj = $obj;
		$this->key = $key;
		$this->lang = $lang;
		
	}
	public function __toString(){
		$obj = $this->obj;
		$key = $this->key;
		if(empty($obj->$key)) return '';

		
		$_key = "_$key";
		if(empty($obj->$_key) || is_object($obj->$_key))
			ML::prepareField($obj, $key);
		$ml = $obj->$_key;

		$lang = $this->lang;
		if(empty($lang))
			$lang = LCache::getInstance()->getLang();
		foreach ([$lang, 'en'] as $l)
			if(! empty($ml->$l))
				return $ml->$l;
		foreach(get_object_vars($ml) as $l =>$text) 
			if(! empty($text))
				return $text;
		return '';
	}

}

