<?php
/*
* Перехват всех предупреждений и генерация исчключения.
* Чтобы обрабатывать все ошибки единообразным способом.
* Инициализируется вызовом UncaughtException::initErrorHandler();
* После этого все ошибки, в том числе E_NOTICE и E_STRICT порождают исколючения UncaughtException
*/
class Base_UncaughtException extends Exception{

	public static function initErrorHandler(){
		set_error_handler(array("Base_UncaughtException", "errorHandler"), error_reporting());
	}

	public static function errorHandler($errno, $errstr, $errfile, $errline){
		if(error_reporting())
			throw new Base_UncaughtException($errno, $errstr, $errfile, $errline);
		else
			; // ignore exception. call with '@' operator
	}


	public function __construct($errno, $errstr, $errfile, $errline){

		switch($errno){
			case E_ERROR:             $type = "ERROR"; break;
			case E_WARNING:           $type = "WARNING"; break;
			case E_PARSE:             $type = "PARSER"; break;
			case E_NOTICE:            $type = "NOTICE"; break;
			case E_STRICT:            $type = "STRICT"; break;
			case E_CORE_ERROR:        $type = "CORE_ERROR"; break;
			case E_CORE_WARNING:      $type = "CORE_WARNING"; break;
			case E_COMPILE_ERROR:     $type = "COMPILE_ERROR"; break;
			case E_COMPILE_WARNING:   $type = "COMPILE_WARNING"; break;
			case E_USER_ERROR:        $type = "USER_ERROR"; break;
			case E_USER_WARNING:      $type = "USER_WARNING"; break;
			case E_USER_NOTICE:       $type = "USER_NOTICE"; break;
			// case E_RECOVERABLE_ERRROR:$type = 'RECOVERABLE'; break;
			case E_DEPRECATED:        $type = "DEPRECATED"; break;
			default: $type = "UNKNOWN($errno)"; break;
		}
		parent::__construct($type . ': ' . $errstr, $errno);
		$this->file = $errfile;
		$this->line = $errline;
	}

}


