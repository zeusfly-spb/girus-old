<?php
// исключение, связанное с ошибкой пользователя 
// или нарушением ограничений модели
// сообщение из исключения  нужно показать пользователю
class Base_ModelException extends Exception{

	public function __construct($message, $code = 0, Exception $previous = null) {
		parent::__construct($message, $code, $previous);
	}
}
