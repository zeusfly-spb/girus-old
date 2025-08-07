<?php

# базовый класс ошикби rpc
class RpcException extends Exception{
	public function __construct($message, $code){
		parent::__construct($message, $code);
	}
}
# базовый класс для всех объектов схемы  апи
abstract class RpcBase{

	// возврает объект схемы
	public function getSchema(){
		$res = (object)[];
		foreach($this->get_schema_props() as $key){
			$val = $this->$key;
			if(is_array($val)){
				$list = [];
				foreach($val as $k => $v){
					if($this->hasSchema($v))
						$v = $v->getSchema();
					$list[$k] = $v;
				}
				$res->$key = $list;
			}elseif($this->hasSchema($val)){
				$res->$key = $val->getSchema();
			}elseif($val !== null){
				$res->$key = $val;
			}
		}
		return $res;
	}
	// проеверяет, имеет ли объект $val схему
	private function hasSchema($val){
		return is_object($val) && ($val instanceof RpcBase);
	}

	// возвращает список public свойств объекта,
	// упорядоченный по иерархии классов
	private function get_schema_props(){
		$chain = [];
		foreach(array_reverse(class_parents($this, true)) as $cls)
			$chain[$cls] = [];
		$chain[get_class($this)] = [];
		$reflect = new ReflectionObject($this);
		$props = $reflect->getProperties(ReflectionProperty::IS_PUBLIC);
		foreach($props as $prop){
			$cls = $prop->getDeclaringClass()->getName();
			$chain[$cls][] = $prop->getName();
		}
		return array_merge(...array_values($chain));
	}

}

# описание ошибки (для схемы)
class RpcError extends RpcBase{
	public $code;
	public $message;
	public $description;
	public function __construct($code, $message, $description = null){
		$this->code = $code;
		$this->message = $message;
		$this->description = $description;
	}
}

# описание метода
class RpcMethod extends RpcBase{
	public $name;
	public $params;
	public $result;
	public $errors;
	public $description;
	public function __construct(
		$name,
		$params = [],
		$result=null,
		$errors = [],
		$description=null
	){
		$this->name = $name;
		$this->params = [];
		$this->result = $result;
		$this->errors = $errors;
		$this->addParams($params);
		if($result)
			$result->name = 'result';
	}
	public function addParams(array $params){
		foreach($params as $name => $value)
			$this->addParam($name, $value);
		return $this;
	}
	public function addParam($name, $value){
		$value->name = $name;
		$this->params[] = $value;
		return $this;
	}
	public function addErrors($error){
		$this->errors[] = $error;
		return $this;
	}
	public function addError(array $errors){
		foreach($errors as $error)
			$this->addError($error);
		return $this;
	}


	public function validateParams($values){
		if(is_object($values)){
			$visit = [];
			foreach($this->params as $param){
				$name = $param->name;
				if(property_exists($values, $name))
					$param->validate($values->$name);
				else
					$this->check(! $param->required, "required param '$name'");
				$visit[$name] = true;
			}
			$all = array_keys((array)$values);
			if(count($all) != count($visit))
				foreach($all as $name)
					$this->check(isset($visit[$name]), "unexpected param '$name'");
			return $values;
		}
		if(is_array($values)){
			$count = count($this->params);
			$this->check(count($values) == $count, "params count != $count");
			$params = [];
			for($i = 0; $i < $count; $i++){
				$param = $this->params[$i];
				$value = $values[$i];
				$param->validate($value);
				$params[$param->name] = $value;
			}
			return (object)$params;
		}
		$this->check(false, "must be an object or array");
	}

	private function check($expr, $msg){
		if(! $expr)
			throw new RpcException("invalid rpc params: $msg", -32600);
	}

}

# описание сервера
class RpcEndpoint extends RpcBase{
	public $methods;
	public $errors; # общие ошибки апи
	public $description;
	private $handler;
	private $debug = true;

	public function __construct(array $methods = [], array $errors = []){
		$this->methods = $methods;
		$this->errors = $errors;
	}

	public function addMethod($method){
		$this->methods[$method->name] = $method;
		return $this;
	}
	public function addMethods(array $methods){
		foreach($methods as $method)
			$this->addMethod($method);
	}

	public function setHandler($handler){
		$this->handler = $handler;
	}


	private function logRequest($json){
		# todo
		//echo "REQUEST: $json\n";
	}

	private function logResponse($json){
		# todo
		//echo "RESPONSE: $json\n";
	}

	private function logException($exception){
		# todo
		//echo "ERROR >>>\n$exception\n<<<\n";
	}


	/**
	 * Обработка запроса RPC
	 * @param string $request запрос json rpc
	 * @return string|object|null ответ json rpc или null, если ответ не требуется
	 */
	public function rpc($request){
		if(! is_string($request))
			throw new Exception("Illegal argument, required: string");
		if(empty($this->handler))
			throw new Exception("Illegal state, handler is empty");

		$this->logRequest($request);
		try{
			$req = json_decode($request);
			if($req === null)
				throw new RpcException("invalid rpc request: invalid json", -32700);
			if(is_object($req)){
				// одиночный запрос
				$response = $this->execute($req);
			}elseif(is_array($req)){
				// пакетный запрос
				if(empty($req))
					throw new RpcException(
						"invalid rpc request: empty batch",
						-32600
					);
				$list = [];
				foreach($req as $r){
					$res = $this->execute($r);
					if($res != null)
						$list[] = $res;
				}
				$response = empty($list) ? null : $list;
			}else{
				throw new RpcException(
					"invalid rpc request: must be an object or array",
					-32600
				);
			}
		}catch(Exception $ex){
			echo "GOT EX";
			// ошибка всего запроса в целом:
			$this->logException($ex);
			return $this->errorResponse($ex, null);
		}
		$this->logResponse(json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		return $response;

	}

	private function check_exists($req, $name){
		$this->check(property_exists($req, $name), "property '$name' is required");
	}
	private function check_type($req, $name, ...$type){
		$this->check(
			in_array(gettype($req->$name), $type),
			"property '$name' must be an ".implode(' or ', $type)
		);
	}
	private function check_property($req, $name, ...$type){
		$this->check_exists($req, $name);
		$this->check_type($req, $name, ...$type);
	}

	/**
	 * Вызов одного метода
	 * @param mixed $request вызов метода (должен быть объект)
	 * @return object объект ответа или null для уведомлений
	 */
	private function execute($req){
		$request_id = null;
		$notification = false;
		try{
			$this->check(is_object($req), "must be an object");

			$this->check_property($req, 'jsonrpc', 'string');
			$this->check($req->jsonrpc == "2.0", "'jsonrpc' must be exactly '2.0'");
			$this->check_property($req, 'method', 'string');
			if(property_exists($req, 'params')){
				$this->check_type($req, 'params', 'object', 'array');
				$params = $req->params;
			}else{
				$params = (object)[];
			}
			if(property_exists($req, 'id')){
				$this->check_type($req, 'id', 'string', 'integer', 'double', 'NULL');
				$request_id = $req->id;
			}else{
				$notification = true;
			}
			$method_name = $req->method;
			if(! isset($this->methods[$method_name]))
				throw new RpcException("method '$method_name' not found", -32601);
			$method = $this->methods[$method_name];
			$params = $method->validateParams($params);
			$result = $this->handler->api($method->name, $params);
			return $notification ? null : $this->resultResponse($result, $request_id);
		}catch(Exception $ex){
			$this->logException($ex);
			return $notification ? null : $this->errorResponse($ex, $request_id);
		}
	}

	private function check($expr, $msg){
		if(! $expr)
			throw new RpcException("invalid rpc request: $msg", -32600);
	}

	private function response($id, $param, $value){
		return (object)["jsonrpc" => "2.0", $param => $value, "id" => $id];
	}

	private function resultResponse($result, $id){
		return $this->response($id, "result", $result);
	}

	private function errorResponse($ex, $id = null){
		$code = $ex->getCode();
		$message = $ex->getMessage();
		if(!($ex instanceof RpcException)){
		 	$code = -32603;
			$message = "server error: $message";
		}
		$error = (object)["code" => $code, "message" => $message];
		if($this->debug)
			$error->debug = "$ex";
		return $this->response($id, "error", $error);
	}
}

# описание абстрактного параметра
abstract class RpcValue extends RpcBase{
	public $name;
	public $type;
	public $required = true;
	public $nullable = false;
	public $description = null;
	public $example = null;
	public function __construct($type, array $args = []){
		$this->type = $type;
		foreach($args as $name => $value)
			$this->set($name, $value);
	}
	protected function set($name, $value){
		#if(! isset($this->$name))
		#	throw new Exception("Unexpected property: $name");
		$this->$name = $value;
		return $this;
	}

	protected abstract function validate($val);

	protected function _validate($val, $type){
		if($val === null){
			$this->check($this->nullable, "can't be null");
		}else{
			if(! is_array($type)) $type = [$type];
			$this->check(in_array(gettype($val), $type), "must be an ".$this->type.", got ".gettype($val));
		}
	}

	protected function check($expr, $msg){
		if($expr) return;
		throw new RpcException("invalid parameter '".$this->name.": ".$msg, -32602);
	}
}

# описание параметра boolean
class RpcBoolean extends RpcValue{
	public function __construct(array $args = []){
		parent::__construct('boolean', $args);
	}
	public function validate($val){
		$this->_validate($val, 'boolean');
	}
}

# описание абстрактного числового параметра
abstract class RpcNumber extends RpcValue{
	public $min = null;
	public $max = null;
	public function __construct($type, array $args = []){
		parent::__construct($type, $args);
	}
	public function _validate($val, $type){
		parent::_validate($val, $type);
		if($val === null) return;
		$num = $val * 1;
		if($this->min !== null)
			$this->check($num >= $this->min, 'value < '.$this->min.' ('.json_encode($this->name).')');
		if($this->max !== null)
			$this->check($num <= $this->max, 'value > '.$this->max);
	}
}

# описание целочисленного параметра
class RpcInt extends RpcNumber{
	public function __construct(array $args = []){
		parent::__construct('integer', $args);
	}
	public function validate($val){
		$this->_validate($val, 'integer');
	}
}

# описание числового параметра с плавающей точкой
class RpcDouble extends RpcNumber{
	public function __construct(array $args = []){
		parent::__construct('double', $args);
	}
	public function validate($val){
		$this->_validate($val, ['double', 'integer']);
	}
}

# описание числового параметра фиксированной точности (строка)
class RpcDecimal extends RpcNumber{
	public $precision = null;
	public function __construct(array $args = []){
		parent::__construct('decimal', $args);
	}
	public function validate($val){
		$this->_validate($val, 'string');
		if($val === null) return;
		$p = intval($this->precision);
		$p = $p > 1 ? '{1,'.$p.'}' : '+';
		$regex = '/^[0-9]+(\.[0-9]'.$p.')?$/';
		$this->check(preg_match($regex, $val), 'required '.$regex);
	}
}
# описание параметра - строки
class RpcString extends RpcValue{
	public $regex = null;
	public $minlen = null;
	public $maxlen = null;
	public function __construct(array $args = []){
		parent::__construct('string', $args);
	}
	public function validate($val){
		$this->_validate($val, 'string');
		if($val === null) return;
		$len = mb_strlen($val);
		if($this->minlen !== null)
			$this->check($len >= $this->minlen, 'length < '.$this->minlen);
		if($this->maxlen !== null)
			$this->check($len <= $this->maxlen, 'length > '.$this->maxlen);
		if($this->regex !== null)
			$this->check(preg_match($this->regex, $val), 'required '.$this->regex);
	}
}

# описание абстрактного параметра - строки с форматом
abstract class RpcFormatString extends RpcString{
	public function __construct($type, $regex, array $args = []){
		$args['regex'] = $regex;
		parent::__construct($args);
		$this->type = $type;
	}
}
# описание параметра - строки с датой ISO
class RpcDate extends RpcFormatString{
	public function __construct(array $args = []){
		parent::__construct('date', '/^\d{4}-\d{2}-\d{2}$/', $args);
	}
}
# описание параметра - строки с датой-временем ISO
class RpcDatetime extends RpcFormatString{
	public function __construct(array $args = []){
		parent::__construct('datetime', '/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $args);
	}
}

# описание параметра - перечисления
class RpcStringEnum extends RpcValue{
	public $enum = null;
	public function __construct($enum, array $args = []){
		parent::__construct('string', $args);
		$this->enum = $enum;
	}
	public function validate($val){
		$this->_validate($val, 'string');
		if($val === null) return;
		$this->check(
			in_array($val, $this->enum, true),
			'not in "'.implode('", "', $this->enum).'"'
		);
	}
}


# описание параметра - массива
class RpcArray extends RpcValue{
	public $item;
	public $uniq = false;
	public $minlen = null;
	public $maxlen = null;
	public function __construct($item, array $args = []){
		parent::__construct('array', $args);
		$this->item = $item;
	}
	public function validate($val){
		$this->_validate($val, 'array');
		if($val === null) return;
		$len = count($val);
		if($this->minlen !== null)
			$this->check($len >= $this->minlen, 'length < '.$this->minlen);
		if($this->maxlen !== null)
			$this->check($len <= $this->maxlen, 'length > '.$this->maxlen);
		foreach($val as $v)
			$this->item->validate($v);
		if($this->uniq){
			$uniq = [];
			foreach($val as $v){
				$key = json_encode($v);
				$this->check(! isset($uniq[$key]), 'non-unique values');
				$uniq[$key] = true;
			}
		}
	}
}

abstract class RpcValidator extends RpcBase{
	public abstract function validate($val);

}

# описание параметра - объекта
class RpcObject extends RpcValue{
	public $props;
	public $validators = [];
	public function __construct(array $props = [], array $args = []){
		parent::__construct('object', $args);
		$this->props = [];
		foreach($props as $name => $prop){
			$prop->name = $name;
			$this->props[] = $prop;
		}

	}
	public function addProps(array $props){
		foreach($props as $name => $value)
			$this->addProp($name, $value);
		return $this;
	}
	public function addProp($name, $value){
		$value->name = $name;
		$this->props[] = $value;
		return $this;
	}

	public function validate($val){
		$this->_validate($val, 'object');
		if($val === null) return;
		$visit = [];
		foreach($this->props as $prop){
			$name = $prop->name;
			if(property_exists($val, $name))
				$prop->validate($val->$name);
			else
				$this->check(!$prop->required, "required property '$name'");
			$visit[$name] = true;
		}
		foreach(array_keys((array)$val) as $name)
			$this->check(isset($visit[$name]), "unexpected property '$name'");
		if($this->validators)
			foreach($this->validators as $v)
				$this->check($v->validate($val), $v->description);
	}
}

# описание параметра - мультиязычного объекта
class RpcLang extends RpcValue{
	public $langs = ['ru', 'en'];
	public $item;

	public function __construct($item, array $args = []){
		parent::__construct('object_lang', $args);
		$this->item = $item;
	}
	public function validate($val){
		$this->_validate($val, 'object');
		if($val === null) return;
		foreach((array)$val as $lang => $item){
			$this->check(is_string($lang), "invalid lang key");
			$this->check(in_array($lang, $this->langs), "invalid lang key");
			$this->item->validate($item);
		}
	}
}

# описание параметра - мультиязычной строки
class RpcLangString extends RpcLang{
	public function __construct(array $args = []){
		parent::__construct(new RpcString(), $args);
	}
}
