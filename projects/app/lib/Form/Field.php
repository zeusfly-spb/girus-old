<?php

abstract class Form_Field extends Form_Element{
	public $type;
	public $name;
	public $label;
	public $value;
	public $filters;
	public $validators;
	public $isSafe;
	public function __construct($type, $name, $label, $value, $isSafe=false){
		parent::__construct();
		$this->type = $type;
		$this->name = $name;
		$this->label = $label;
		$this->value = $value;
		$this->filters = [];
		$this->validators = [];
		$this->isSafe = $isSafe;
	}
	public function name(){
		return $this->name;
	}
	public function type(){
		return $this->type;
	}
	public function label(...$arg){
		return $this->prop('label', ...$arg);
	}

	public function autocomplete(...$arg){
		return $this->attr('autocomplete', ...$arg);
	}
	public function placeholder(...$arg){
		return $this->attr('placeholder', ...$arg);
	}
	public function disabled(...$arg){
		return $this->attr('disabled', ...$arg);
	}

	


	// Form_Filter или callback 
	public function filter($filter){
		if($filter  instanceof Form_Filter){
			$this->filters[] = $filter;
		}else{
			$this->_check(false);
		}
		return $this;
	}
	
	// Form_Validator или сообщение + callback 
	public function validate(... $args){
		if(count($args) == 1){
			$validator = $args[0];
			$this->_check($validator instanceof Form_Validator);	
			$this->validators[] = $validator;
			return $this;
		}
		if(count($args) == 2){
			list($msg, $call) = $args;
			$this->_check(is_scalar($msg) || is_object($msg));	
			$this->_check(is_callable($call));
			$this->validators[] = new Form_Validator($msg, $call);
			return $this;
		}
		$this->_check(false);
	}
	// обязательное поле
	public function required($msg = 'form-error-required'){
		return $this->validate(Form_Validator::required($msg));
	}
	public function inarray(array $list, $msg = 'form-error-invalid'){
		return $this->validate(Form_Validator::inarray($list, $msg));
	}
	public function minlen($minlen, $msg = 'form-error-invalid'){
		return $this->validate(Form_Validator::minlen($minlen, $msg));
	}
	public function matches($rex, $msg = 'form-error-invalid'){
		return $this->validate(Form_Validator::rex($rex, $msg));
	}
	public function password($msg = 'form-error-invalid'){
		return $this->validate(Form_Validator::password($msg));
	}

	
	public function filterValue(){
		$val =  $this->getValue();
		foreach($this->filters as $filter)
			$val = $filter->filter($val);
		$this->setValue($val);
		return $this;
	}
	public function validateValue(){
		$val = $this->getValue();
		foreach($this->validators as $validator){
			$error = $validator->validate($val);
			if($error !== null){
				$this->error($error);
				return false;
			}
		}
		return true;
	}

	public function value(... $val){
		if(count($val) == 0)
			return $this->getValue();
		if(count($val) == 1){
			$this->setValue($val[0]);
			return $this;
		}
		$this->_check();	
	}

	protected function getValue(){
		return $this->value;
	}
	protected function setValue($value){
		$this->value = $value;
	}


	protected function renderElement($tag, $attrs){
	    // Склейка одинаковых атрибутов, например, class.
        foreach ($attrs as $k => &$v) {
            if (array_key_exists($k, $this->attrs)) {
                $v = implode(' ', [$v, $this->attrs[$k]]);
            }
        }
		$attrs = array_merge($this->attrs, $attrs);
		$attrs['id'] = $attrs['name'] = $this->name;
		return $this->renderTag($tag, $attrs);
	}
	protected function renderInput($type, $attrs){
		$attrs['type'] = $type;
		$attrs['value'] = $this->value();
		return $this->renderElement('input', $attrs);
	}
	
}
