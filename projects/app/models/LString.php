<?php
/*
Локализованная строка
*/

class LString{
	private $key;
	public function __construct($key){
		$this->key = $key;
		self::cache()->subscribe($key);
	}
	public function __toString(){
		$val = $this->load();
		$lines = explode("\n", $val);
		if(count($lines) > 1)
			$val = ' <p> '.implode(' <p> ', $lines);
		return $val;
	}
	protected function load(){
		return self::cache()->get($this->key);
	}
	protected static function cache(){
		return LCache::getInstance();
	}
	public static function getSeasons(){
		$s = LS('calndar-seasons');
		return $s ? explode(' ', $s) : ['','','',''];
	}
	public static function getSeasonsInstr(){
		$s = LS('calndar-seasonsInstr');
		return $s ? explode(' ', $s) : ['','','',''];
	}
	public static function getMonths(){
		$s = LS('calndar-months');
		return $s ? explode(' ', $s) : ['','','','','','','','','','','',''];
	}
	public static function getMonthsPrep(){
		$s = LS('calndar-monthsPrep');
		return $s ? explode(' ', $s) : ['','','','','','','','','','','',''];
	}
	public static function getWeekDays(){
		$s = LS('calndar-wdays');
		return $s ? explode(' ', $s) : ['','','','','','',''];

	}

}

