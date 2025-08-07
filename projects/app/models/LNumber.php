<?php
// Единица измерения для орределенного числа
class LNumber extends LString{
	private $delim = ' ';
	private $number;
	private $shownum;
	public function __construct($number, $key, $shownum=true){
		parent::__construct($key);
		$this->number = intval($number);
		$this->shownum = $shownum;
	}
	public function __toString(){
		$num = $this->number;
		$str = $this->load();
		$words = explode('/', $str);
		$unit = count($words) < 3 ? $str : self::unit($num, ...$words);
		return $this->shownum ?  $num.$this->delim.$unit : $unit;
	}

	public static function talk($number, $key, $lang){
		$langs =[$lang];
		if(! in_array($lang, ['en', 'ru']))
			$langs[] = 'en';
		$model = Model::getInstance()->text();
		$res = $model->getTexts([$key], $langs);
		if(empty($res) || empty($res[$key])) return null;
		$words = null;
		foreach ($langs as $l)
			if(! empty($res[$key][$l])){
				$words = $res[$key][$l];
				break;
			}
		if(empty($words)) return null;
		$words = explode('/', $words);
		$unit = count($words) < 3 ? $words[0] : self::unit($number, ...$words);
		return $number.' '.$unit;

	}

	private static function unit($n, $w1, $w2, $w5){
		switch($n % 10){
			case 1: 
				return ($n % 100) == 11 ?  $w5 : $w1;
			case 2: 
			case 3: 
			case 4: 
				$d = ($n  % 100);
				return ($d > 10 && $d < 20) ? $w5 : $w2;
			default:
				return $w5;
		}
	}
}
