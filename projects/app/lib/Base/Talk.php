<?php


class Base_Talk{
	

	public static function talkNumber($num, $w1, $w2, $w5, $pre1 = null, $pre2 = null, $space = '&nbsp;', $thousands = true){
		$num = intval($num);
		
		if($pre1 != null)
			$pre1.= $space;
		if($pre2 != null)
			$pre2.= $space;
		
		$nm = $num;
		if($thousands)
			$nm = self::thousands($nm);
		
		
		if(! $num)
			return 'нет'.$space.$w5;
		switch($num % 10){
			case 1: 
				if(($num % 100) == 11){
					return  $pre2.$nm .$space.$w5;
				}else{
					return  $pre1.$nm .$space.$w1;
				}
			case 2: 
			case 3: 
			case 4: 
				$d = ($num  % 100);
				return $pre2. $nm .$space.($d > 10 && $d < 20 ? $w5 : $w2);
			default:
				return $pre2. $nm .$space.$w5;
		}
	}
	
	
	public static function rur($value){
		$value = Zend_Locale_Math::round($value * 1, 2);
		$value = (string)$value;
		$pos = mb_strpos($value, '.');
		if($pos === false)
			return $value .'.00';
		$len = mb_strlen($value);
		if($pos + 3 == $len)
			return $value;
		if($pos + 2 == $len)
			return $value .'0';
		if($pos + 1 == $len)
			return $value .'00';
		assert(false);
		return null;
	}
	
	public static function truncate($text, $maxlen){
		$len = mb_strlen($text);
		if($len <= $maxlen)
			return $text;
		// обрезаем текст
		$text = mb_substr($text, 0, $maxlen);
		// удаляем обрезанное начало слова вместе с предшествующим пробелом
		$text = preg_replace('/\s*[a-zа-яё1-9]+$/ui','', $text, 1);
		// удаляем слишком короткое слово в конце
		$text = preg_replace('/([^a-zа-яё1-9])[a-zа-яё1-9]{1,3}$/ui','$1', $text, 1);
		// заменяем знаки препинания и проблелы в конце на троеточие 
		$text = preg_replace('/[^a-zа-яё1-9]*$/ui',' ...', $text, 1);
		return $text;
	}
	public static function phone($value){
		return preg_replace('/(\d\d\d)(\d\d\d)(\d\d)(\d\d)/','+7 ($1) $2-$3-$4', $value);
	}
	
	// долбавляет разделители, отбаивая тысячи, миллионы и т.д.  
	public static function thousands($number, $delim = '&nbsp;'){
		return preg_replace('/(\d)(?=((\d{3})+)(\D|$))/', '$1'.$delim , $number);
	}

	/**
	* Сумма прописью
	* @author runcore
	* http://habrahabr.ru/blogs/php/53210/
	*/
	public static function num2str($inn, $stripkop=false) {
		$nol = 'ноль';
		$str[100]= array('','сто','двести','триста','четыреста','пятьсот','шестьсот', 'семьсот', 'восемьсот','девятьсот');
		$str[11] = array('','десять','одиннадцать','двенадцать','тринадцать', 'четырнадцать','пятнадцать','шестнадцать','семнадцать', 'восемнадцать','девятнадцать','двадцать');
		$str[10] = array('','десять','двадцать','тридцать','сорок','пятьдесят', 'шестьдесят','семьдесят','восемьдесят','девяносто');
		$sex = array(
			array('','один','два','три','четыре','пять','шесть','семь', 'восемь','девять'),// m
			array('','одна','две','три','четыре','пять','шесть','семь', 'восемь','девять') // f
		);
		$forms = array(
			array('копейка', 'копейки', 'копеек', 1), // 10^-2
			array('рубль', 'рубля', 'рублей',  0), // 10^ 0
			array('тысяча', 'тысячи', 'тысяч', 1), // 10^ 3
			array('миллион', 'миллиона', 'миллионов',  0), // 10^ 6
			array('миллиард', 'миллиарда', 'миллиардов',  0), // 10^ 9
			array('триллион', 'триллиона', 'триллионов',  0), // 10^12
		);
		$out = $tmp = array();
		// Поехали!
		$tmp = explode('.', str_replace(',','.', $inn));
		$rub = number_format($tmp[ 0], 0,'','-');
		if ($rub== 0) $out[] = $nol;
		// нормализация копеек
		$kop = isset($tmp[1]) ? substr(str_pad($tmp[1], 2, '0', STR_PAD_RIGHT), 0,2) : '00';
		$segments = explode('-', $rub);
		$offset = sizeof($segments);
		if ((int)$rub== 0) { // если 0 рублей
			$o[] = $nol;
			$o[] = self::morph( 0, $forms[1][ 0],$forms[1][1],$forms[1][2]);
		}
		else {
			foreach (array_values($segments) as $lev) {
				$sexi= (int) $forms[$offset][3]; // определяем род
				$ri = (int) $lev; // текущий сегмент
				if ($ri== 0 && $offset>1) {// если сегмент==0 & не последний уровень(там Units)
					$offset--;
					continue;
				}
				// нормализация
				$ri = str_pad($ri, 3, '0', STR_PAD_LEFT);
				// получаем циферки для анализа
				$r1 = (int)substr($ri, 0,1); //первая цифра
				$r2 = (int)substr($ri,1,1); //вторая
				$r3 = (int)substr($ri,2,1); //третья
				$r22= (int)$r2.$r3; //вторая и третья
				// разгребаем порядки
				if ($ri>99) $o[] = $str[100][$r1]; // Сотни
				if ($r22>20) {// >20
					$o[] = $str[10][$r2];
					$o[] = $sex[ $sexi ][$r3];
				}
				else { // <=20
					if ($r22>9) $o[] = $str[11][$r22-9]; // 10-20
					elseif($r22> 0) $o[] = $sex[ $sexi ][$r3]; // 1-9
				}
				// Рубли
				$o[] = self::morph($ri, $forms[$offset][ 0],$forms[$offset][1],$forms[$offset][2]);
				$offset--;
			}
		}
		// Копейки
		if (!$stripkop) {
			$o[] = $kop;
			$o[] = self::morph($kop,$forms[ 0][ 0],$forms[ 0][1],$forms[ 0][2]);
		}
		return preg_replace("/\s{2,}/",' ',implode(' ',$o));
	}
    
	/**
	* Склоняем словоформу
	*/
	private static function morph($n, $f1, $f2, $f5) {
		$n = abs($n) % 100;
		$n1= $n % 10;
		if ($n>10 && $n<20) return $f5;
		if ($n1>1 && $n1<5) return $f2;
		if ($n1==1) return $f1;
		return $f5;
	}

	// форматирование денежной суммы
	// 2 знака точности, разделитель целых - точка, разделитель тысяч - пробел.
	public static function formatMoney($val){
		return number_format(($val === null) ? 0. : $val, 2, '.', ' ');
	}
	
	
	// форматирование денежной суммы с округлением
	// 2 знака точности, разделитель целых по-умолчанию - точка, разделитель тысяч - отсутствует.
	public static function money($val, $sep = '.'){
		return number_format(round(($val === null ? 0.0 : $val), 2), 2, $sep, '');
	}
	
	
	public static function chars($str){
		return preg_split('//u', $str, -1, PREG_SPLIT_NO_EMPTY);
	}
	private static $lat2rus;
	private static $rus2lat;
	
	
	public static function keyboardVariants($word){
		if(self::$lat2rus == null){
			$lat = self::chars("`QWERTYUIOP[]ASDFGHJKL;'ZXCVBNM,.");
			$rus = self::chars("ЁЙЦУКЕНГШЩЗХЪФЫВАПРОЛДЖЭЯЧСМИТЬБЮ");
			self::$lat2rus = array();
			self::$rus2lat = array();
			for($i = 0; $i < count($lat); $i++){
				$l = $lat[$i];
				$r = $rus[$i];
				self::$lat2rus[$l] = $r;
				self::$rus2lat[$r] = $l;
			}
		}
		$word = mb_strtoupper($word);
		$chars = self::chars($word);
		$len = count($chars);
		$lat = "";
		$rus = "";
		for($i = 0; $i < $len; $i++){
			$c = $chars[$i];
			$r = isset(self::$lat2rus[$c]) ? self::$lat2rus[$c] : $c;
			$l = isset(self::$rus2lat[$c]) ? self::$rus2lat[$c] : $c;
			$rus .=  $r;
			$lat .=  $l;
		}
		return array($rus, $lat);
	}
		
	public static function isTestServer(){
		return Zend_Registry::get('config')->isTest;
	}

	public static function extractContacts($contacts, $type){
		$res = array();
		if(! empty($contacts))
			foreach($contacts as $val => $t)
				if($t == $type)
					$res[] = ($type == 'phone') ? self::phone($val) : $val;

		return $res;
	}

	private static $encoding = array(
		'1251'	=> array(
			'yml'	=> 'windows-1251',
			'iconv'	=> 'WINDOWS-1251//TRANSLIT//IGNORE',
		),
		'UTF8'	=> array(
			'yml'	=> 'utf-8',
			'iconv'	=> 'UTF-8',
		),
	);

	public static function getEncoding($codepage){
		if(! isset(self::$encoding[$codepage]))
			return null;
		else
			return (object)self::$encoding[$codepage];
	}

	/**
	* перекодирует тексты
	* @param $type string 'yml' or 'csv'
	* @param $val mixed object, array or simple type variable
	* @param $encoding output charset in ICONV format
	* @return mixed encoded value for XML or CSV
	*/
	public static function encode($type, $val, $encoding){
		// для объекта - пробежимся по свойствам
		if(is_object($val)){
			$ret = (object)array();
			foreach($val as $key => $value){
				$retKey = self::encode($type, $key, $encoding);
				$ret->$retKey = self::encode($type, $value, $encoding);
			}
			return $ret;
		}

		// для массива - пробежимся по элементам
		if(is_array($val)){
			$ret = array();
			foreach($val as $key => $value){
				$retKey = self::encode($type, $key, $encoding);
				$ret[$retKey] = self::encode($type, $value, $encoding);
			}
			return $ret;
		}

		// переменную любого другого типа перекодируем
		// исходная кодировка - utf8, поэтому, если выходная кодировка тоже utf8 - перекодировать не будем.
		if($encoding !== 'UTF-8'){
			try{
				$val = iconv('UTF-8', $encoding, $val);
			}catch(Exception $ex){
				throw new Exception('VAL='.$val);
			}
		}

		// выполним специфичную для каждого типа экспорта замену символов
		if($type == 'yml')
			return self::xmlEncode($val);
		else
			return self::csvEncode($val);
	}

	// таблица замены спецсимволов XML
	public static $XML_SPECIAL = array(
		'from'	=> array(     '"',      "'",    '<',    '>'),
		'to'	=> array('&quot;', '&apos;', '&lt;', '&gt;'),
	);

	// замена символов на примитивы по стандарту XML
	public static function xmlEncode($val){
		if($val === null)
			return null;
		$val = str_replace(self::$XML_SPECIAL['from'], self::$XML_SPECIAL['to'], $val);
		return preg_replace('/&(?!quot;|apos;|lt;|gt;|amp;)/', '&amp;', $val);
	}

	// таблица замены символов для выгрузки CSV
	public static $CSV_SPECIAL = array(
		'from'	=> array( '"', "\n", "\r"),
		'to'	=> array('""',  '|',  '|'),
	);

	// замена символов для выгрузки в CSV
	public static function csvEncode($val){
		if($val === null)
			return null;
		$val = str_replace(self::$CSV_SPECIAL['from'], self::$CSV_SPECIAL['to'], $val);
		if(strpos($val, '"') === false && strpos($val, ',') === false)
			return $val;
		else
			return '"'.$val.'"';
	}

	public static function hideUserPassword($val, $key = ''){
		// для объекта - пробежимся по свойствам
		if(is_object($val)){
			$ret = (object)array();
			foreach($val as $key => $value){
				$retKey = $key;
				$ret->$retKey = self::hideUserPassword($value, $retKey);
			}
			return $ret;
		}

		// для массива - пробежимся по элементам
		if(is_array($val)){
			$ret = array();
			foreach($val as $key => $value){
				$retKey = $key;
				$ret[$retKey] = self::hideUserPassword($value, $retKey);
			}
			return $ret;
		}

		if(strtolower($key) == 'password')
			return '******';
		else
			return $val;

	}

	public static function rurPaySum($val){
		return str_replace('.', ' руб. ', (string)$val) . ' коп.';
	}

	public static function buildPath(){
		$args = func_get_args();
		return implode(DIRECTORY_SEPARATOR, $args);
	}

	public static function getFileExt($name){
		return strtolower(pathinfo($name, PATHINFO_EXTENSION));
	}

    public static function getVariantCount($count){
        return self::talkNumber($count, 'вариант', 'варианта', 'вариантов');
    }

}
