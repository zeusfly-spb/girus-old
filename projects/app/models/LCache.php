<?php
/*
Кеш локализованных строк для текузих настроек языка
*/
class LCache{
	
	private static $instance = null;
	
	public static function getInstance(){
		if(! isset(self::$instance))
			self::$instance = new LCache();
		return self::$instance;
	} 
	

	

	private $keys;
	private $load;
	private $cache;
	private $langs;
	private $lang;
	private $isTest;

	private function __construct(){
		$this->keys = [];
		$this->cache = [];
		$this->load = false;
		$this->langs = ['ru', 'en'];
		$this->lang = 'ru';
		$this->isTest = Zend_Registry::get('config')->isTest;
	}

	public function setLang($lang){
		$this->lang = $lang;
	}
	public function getLang(){
		return $this->lang;
	}
	
	public function subscribe($key){
		$key = explode('-', $key);
		$key = $key[0];
		if(isset($this->keys[$key]))
			return;
		$this->keys[$key] = 0;
	 	$this->load =  false;
	}
	public function get($key){
		$this->load();

		if(empty($this->keys[$key])){
			$this->subscribe($key);
			$this->load();
		}
		if(isset($this->cache[$key])){
			$vars = $this->cache[$key];
			//echo  '['.$this->lang."/".$this->altLang().']'; print_r($vars);
			$l = $this->lang;
			if(isset($vars[$l]))
				return $vars[$l];
			if($this->isTest)
				return "[$key]";
			$l = $this->altLang();
			if(isset($vars[$l]))
				return $vars[$l];
		}
		if($this->isTest)
			return "[$key]";
		else
			return '';
	}


	private function altLang(){
		//return 'en';
		foreach($this->langs as $lang)
			if($lang != $this->lang)
				return $lang;

		return $this->lang;
	}
	
	// загрузка данных  - пока из базы
	private function load(){
		if($this->load)
			return;
		$keys = [];
		foreach($this->keys as $key => $state)
			if($state == 0)
				$keys[] = $key;
		if(empty($keys)){
			$this->load = true;
			return;
		}
		
		$langs =[$this->lang,  $this->altLang()];
		$model = Model::getInstance()->text();
		$res = $model->getTexts($keys, $langs);
		$this->cache = array_merge($this->cache , $res);
		foreach($keys as $key)
			$this->keys[$key] = 1;
		$this->load = true;
	}


}