<?php
/**
* Валидатор с регулярным выражением
*/
class Base_Validator_Regexp extends Zend_Validate_Abstract{
	
	const INVALID = 'invalid';

	/** 
	*  регулярное выражение для проверки значения
	*/
	private $regexp;

	/** 
	* Конструктор
	* @param string $regexp регулярное выражение
	* @param string $message сообщение об ошибке
	*/
	public function __construct($regexp, $message){
		$this->regexp = $regexp;
		$this->_messageTemplates[self::INVALID] = $message;
	}
	

	/** Проверка значения */	
	public function isValid($value){
		$this->_setValue($value);
		if(! preg_match($this->regexp, $value)){
			$this->_error(self::INVALID);
			return false;
		}
		return true;
	}
	
	/** Кэш стандартных валидаторов */
	private static $cache = array(
		'money'   => array(
			'/^\d+(\.\d{0,2}0*)?$/u', 
			'Требуется десятичное число, разделитель дробной части - точка, не более двух цифр после точки'
		),
		'decimal' => array(
			'/^\d+(\.\d*)?$/u', 
			'Требуется десятичное число, разделитель дробной части - точка'
		),
		'signeddecimal' => array(
			'/^[\+\-]?\d+(\.\d*)?$/u', 
			'Требуется десятичное число, разделитель дробной части - точка'
		),
		'int'     => array('/^-?[1-9]\d{0,9}|0$/u', 'Требуется целое десятичное число'),
		'alpha'   => array('/^[\x{0400}-\x{04ff}A-Z -\.!\?]+$/iu', 'Поле содержит недопустимые символы'),
		'alnum'   => array('/^[\x{0400}-\x{04ff}A-Z0-9 -\.!\?]+$/iu', 'поле содержит недопустимые символы'),
		'text'    => array('/^[\x{0400}-\x{04ff}A-Z0-9 -\.!\?"\'\(\)\,;:%\/]+$/iu', 'поле содержит недопустимые символы'),
		'norussian' => array('/^[^\x{0400}-\x{04ff}]+$/iu', 'поле содержит недопустимые символы'),
		'phone'   => array('/^[\d\+\-\(\) ]+$/u', 'Номер телефона может содержать только цифры от 0 до 9 и символы ( ) + - пробел'),
		'email'   => array(
			'/^[-a-z0-9\!\#\$%&\'\*\+\/\=\?\^_\`\{\|\}\~]+(\.[-a-z0-9\!\#\$%&\'\*\+\/\=\?\^_\`\{\|\}\~]+)*@[-a-z0-9\.]+\.[a-z0-9]+$/i', 
			'Неверный адрес электронной почты'
		),

		'password'   => array(
			'/^[~!@#\\$%\\^&\\*\\(\\)\\-_\\+=\\\\\/\\{\\}\\[\\].,\\?<>:;a-z0-9]{6,}$/i',
			'Разрешены латинские буквы, цифры, и знаки препинания, не менее 6  символов'
		),
		'login'   => array(
			'/^[a-z0-9_\.\-@]{3,}$/i',
			'Разрешены латинские буквы, цифры, и знаки препинания, не менее 3  символов'
		),


		'mkb' => array('/^[A-Z]\d\d\.\d$/', 'Поле заполнено неверно'),
		'NN'  => array('/^\d\d$/', 'Поле заполнено неверно'),
		'age'  => array('/^1?\d?\d$/', 'Поле заполнено неверно'),
		'nar' => array('/^\d{1,10}$/', 'Требуется целое десятичное число'),
		'fio' => array('/^[\x{0400}-\x{04ff}]+$/u', 'Поле заполнено неверно'),

		'discount' => ['/^([0-9]?[0-9]\.[0-9][0-9]%|0₽|[1-9][0-9]*₽)$/', 'Поле заполнено с ошибками'],

        'empty_list' => ['/^\[.+\]$/', 'Поле обязательно для заполнения'], // для валидации скрытых полей формы с data-list
		
	);
	/** 
	* Создать и закэшировать стандартный валидатор 
	* @param string $name имя валидатора выражение
	* @return Base_Validator_Regexp
	*/
	public static function getValidator($name){
		if(! array_key_exists($name, self::$cache))
			throw new Exception("Invalid validator name: $name");
		$v = self::$cache[$name];
		if(is_array($v))
			$v = self::$cache[$name] = new Base_Validator_Regexp($v[0], $v[1]);
		return $v;
	}

	
	
}
