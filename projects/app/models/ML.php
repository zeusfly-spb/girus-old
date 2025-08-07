<?php
/*
Вспомогательный класс для обработки мультиязычности усуг.
Сделано отдельно от TextModel и справочников, т.к эта история немного другоая  
В старых данных превращает немультиязычные строки в {ru: строка}
Разворачивает поле json в _поле объекта
Добавляет в поле язык по умочланию для админки "default"


*/
class ML{

	// отображение на сайте
	// возвращает текст на языке сайте
	// если отсутствует - английский текст
	// если отсутствует - любой 
	public static function showText($ml, $lang){
		foreach ([$lang, 'en'] as $l)
			if(! empty($ml->$l))
				return $ml->$l;
		foreach(get_object_vars($ml) as $lang =>$text) 
			if(! empty($text))
				return $text;
		
		return '';
	}



	// текст для отображения в админке - русский, или английский, или любой
	private static function getDefaultText($ml){
		foreach(['ru', 'en'] as $lang) 
			if(! empty($ml->$lang))
				return $ml->$lang;
		foreach(get_object_vars($ml) as $lang => $text) 
			if(! empty($text))
				return $text;
		return '';
	}
	private static function addDefaultText($ml){
		$ml->default = self::getDefaultText($ml);
	}



	private static function isJsonObject($val){
		return preg_match('/^\{.*\}$/', $val);
	}

	public static function prepareField($obj, $key){
		$val = $obj->$key;
		if(empty($val) || $val == '{}'){
			$ml = (object)[];
		}elseif(self::isJsonObject($val)){
			$ml = json_decode($val);
		}else{
			$ml = (object)['ru'=>$val];
			$obj->$key = self::json($ml);
		}
		self::addDefaultText($ml);
		$_key = "_$key"; 
		$obj->$_key  = $ml;

	}
	public static function prepareFields($obj, array $keys){
		foreach($keys as $key)
			self::prepareField($obj, $key);
	}
	private static function json($val){
		return  json_encode($val, JSON_UNESCAPED_UNICODE);
	}


	public static function prepareProgram($obj){
		$program = $obj->program;
		if(empty($program) || $program == '[]'){
			$obj->_program = [];
			return;
		}
		$list = json_decode($program);
		if(empty($list)){
			$obj->_program = [];
			return;
		}
		$fix = false; 
		foreach ($list as $day)
			foreach(['title', 'text']as $key){
				$val = $day->$key;
				if(! is_object($val)){
					$val = (object)['ru'=>$val];	
					$day->$key = $val;
					$fix = true;
				}
				self::addDefaultText($val);
			}
		$obj->_program = $list;

		if($fix)
			$obj->program = self::json($list);
	}

	static private function check($val){
		if(! $val) throw new Exception("ML check failed");
	}

	const ru = 'ru';
	const en = 'en';


	/**
	* возвращает язык, на котором показывать услугу
	* выбирает язык услуги, совпадающий с языком сайта
	* иначе, если язык сайта иностранный, а услуга есть на EN, показываем EN 
	* иначе возвращает null - услугу показывтаь нельзя
	* @param stdobject $srv объект услуги с проинициализированными _langs
	* @param string $lang язык сайта 
	*/ 
	public static function getShowLang($srv, $lang){
		$langs = [];
		foreach($srv->_langs as $l){
			$code = strtolower($l->code);
			$langs[$code] = $l;
		}
		if(isset($langs[$lang]))
			return $langs[$lang];
		if($lang != self::ru && isset($langs[self::en]))
			return $langs[self::en];
		return null;
	}



	public static function getServiceLangs($site_lang){
		switch ($site_lang) {
			case self::ru:
			case self::en:
				return [$site_lang];
			default:
				return [$site_lang, self::en];
		}
	}
	public static function getServiceLangIds($site_lang){
		$langs = self::getServiceLangs($site_lang);
		$ids = [];
		$list = Model::getInstance()->lang()->getList();
		foreach($list as $l)
			if(in_array(strtolower($l->code), $langs))
				$ids[] = $l->id;
		return $ids;
	}



}
