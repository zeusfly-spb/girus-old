<?php


class Base_Datetime{
	const DB_DATE = 'yyyy-MM-dd';
	const UI_DATE = 'dd.MM.yyyy';
	const DB_DATETIME = 'yyyy-MM-dd HH:mm:ss';
	const UI_DATETIME = 'dd.MM.yyyy HH:mm:ss';


	public function create($str, $format){
		if($str == null)
			return null;
		return new Zend_Date($str, $format);
	}

	public function createUiDate($str){
		try{
			return $this->create($str, self::UI_DATE);
		}catch(Exception $ex){
			return null;
		}
	}



	public function format($obj, $format){
		if($obj == null)
			return null;
		return  $obj->toString($format);
	}
	public function formatDbDate($obj){
		return  $this->format($obj, self::DB_DATE);
	}
	public function formatUiDate($obj){
		return  $this->format($obj, self::UI_DATE);
	}



	public function convert($str, $format1, $format2){
		return $this->format($this->create($str, $format1), $format2);
	}


	public function ui2db($val){
		if($val == null) return null;
		return preg_replace('/(\d+)\.(\d+)\.(\d+)/', '$3-$2-$1', $val);
		//return $this->convert($val, self::UI_DATETIME, self::DB_DATETIME);
	}
	public function db2ui($val){
		if($val == null) return null;
		return preg_replace('/(\d+)-(\d+)-(\d+)/', '$3.$2.$1', $val);
		//return $this->convert($val, self::DB_DATETIME, self::UI_DATETIME);
	}
	public function date_ui2db($val){
		if($val == null) return null;
		return preg_replace('/(\d+)\.(\d+)\.(\d+)( .*)?/', '$3-$2-$1', $val);
		//return $this->convert($val, self::UI_DATE, self::DB_DATE);
	}
	public function date_db2ui($val){
		if($val == null) return null;
		return preg_replace('/(\d+)-(\d+)-(\d+)( .*)?/', '$3.$2.$1', $val);
		//return $this->convert($val, self::DB_DATE, self::UI_DATE);
	}





	public function db2unix($val){
		if($val == null)
			return null;
		return $this->create($val, self::DB_DATETIME)->get(Zend_Date::TIMESTAMP);
	}
	public function date_db2unix($val){
		if($val == null)
			return null;
		return $this->create($val, self::DB_DATE)->get(Zend_Date::TIMESTAMP);
	}
	
	public function ui2unix($val){
		if($val == null)
			return null;
		return $this->create($val, self::UI_DATETIME)->get(Zend_Date::TIMESTAMP);
	}

	public function unix2db($val){
		return $this->convert($val, Zend_Date::TIMESTAMP, self::DB_DATETIME);
	}
	
	public function unix2ui($val){
		return $this->convert($val, Zend_Date::TIMESTAMP, self::UI_DATETIME);
	}

	

	// текущая дата-время , сейчас
	public function now($format = null){
		$date = new Zend_Date();
		return $format == null ? $date : $date->toString($format);
	}	
	public function now2db(){
		return $this->now(self::DB_DATETIME);
	}	

	// текущая дата, полночь
	public function today($format = null){
		$date = new Zend_Date();
		$date->set('00:00:00', Zend_Date::TIMES);
		return $format == null ? $date : $date->toString($format);
	}
	
	// вчерашняя дата, полночь
	public function yesterday($format = null){
		$date = self::today();
		$date->add(-1, Zend_Date::DAY);
		return $format == null ? $date : $date->toString($format);
	}
	// запвтрашняя дата, полночь
	public function tomorrow($format = null){
		$date = self::today();
		$date->add(+1, Zend_Date::DAY);
		return $format == null ? $date : $date->toString($format);
	}





}

