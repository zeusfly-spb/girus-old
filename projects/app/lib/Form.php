<?php



class Form extends Form_Element{
	
	/** @var Form_Field[] */
    public $fields;
	public $validated;
	public $valid;
	public $renderer;
	
	public function __construct(){
		parent::__construct();
		$this->fields = [];
		$this->validated = false;
		$this->valid = false;
		$this->renderer = new Form_Renderer();
		
		$this->method('get');
	}
	public function renderer(...$arg){
		return $this->prop('renderer', ...$arg);
	}

	public function method(...$arg){
		return $this->attr('method', ...$arg);
	}
	public function action(...$arg){
		return $this->attr('action', ...$arg);
	}

	public function get($name){
		return $this->fields[$name];
	}

	public function _add($field){
		$this->_check(! isset($this->fields[$field->name]));
		$this->fields[$field->name] = $field;
		return $field;
	}
	public function hidden($name, $value = ''){
		return $this->_add(new FormHidden($name, $value));
	}
	public function text($name, $label = '', $value = ''){
		return $this->_add(new FormText($name, $label, $value));
	}
	public function password($name, $label = '', $value = ''){
		return $this->_add(new FormPassword($name, $label, $value));
	}
	public function textarea($name, $label = '', $value = ''){
		return $this->_add(new FormTextArea($name, $label, $value));
	}
	public function checkbox($name, $label = '', $isChecked=false, $checked = '1', $unchecked = '0', $isSafe=false){
		return $this->_add(new FormCheckbox($name, $label, $isChecked, $checked, $unchecked, $isSafe));
	}
	public function select($name, $label = '', array $list = [], $value=null){
		return $this->_add(new FormSelect($name, $label, $list, $value));
	}

	public function submit($name, $label = 'Submit', $value = '1'){
		return $this->_add(new FormSubmit($name, $label, $value));
	}
	// static int email list datetime date time html MultiCheckbox MultiRadio file

	// Получить или установить значения
	public function values(... $vals){
		if(count($vals) == 0){
			$vals = [];
			foreach($this->fields as $name => $field)
				$vals[$name] = $field->value();
			return $vals;
		}
		if(count($vals) == 1){
			$vals = $vals[0];
			if(is_object($vals))
				$vals = (array)$vals;
			else if(! is_array($vals))
				$this->_check();
			foreach($this->fields as $name => $f){
				if($f->type == 'submit')
					continue;
				$val = isset($vals[$name]) ? $vals[$name] : '';
				$f->value($val);
			}
			$this->validated = false;
			return $this;
		}
		$this->_check();
	}
	// отфильтровать и проверить значения
	public function validate(... $vals){
		if(count($vals) == 1)
			$this->values($vals[0]);
		else 
			$this->_check(count($vals) != 0);
		if($this->validated)
			return $this->valid;
		$this->valid = empty($this->erros);
		foreach($this->fields as $name => $field){
			$field->filterValue();
			if(! $field->validateValue())
				$this->valid = false;
		}
		$this->validated = true;
		return $this->valid;
	}
	public function renderForm(){
		return $this->renderTag('form',  $this->attrs);	
	}
	
	public function render(){
		return $this->renderer->render($this);
	}
	public function __toString(){
		try{
			return $this->render();
		}catch(Exception $ex){
			return "$ex";
		}
	}
	
}


class FormHidden extends Form_Field{
	public function __construct($name, $value = ''){
		parent::__construct('hidden', $name, null, $value);
	}
	public function render($attrs = []){
		return $this->renderInput('hidden', $attrs);
	}
}

class FormText extends Form_Field{
	public function __construct($name, $label, $value = ''){
		parent::__construct('text', $name, $label, $value);
		$this->filter(Form_FilterRex::whitespace());
	}
	public function render($attrs = []){
		return $this->renderInput('text', $attrs);
	}
}
class FormPassword extends Form_Field{
	public function __construct($name, $label, $value = ''){
		parent::__construct('password', $name, $label, $value);
		$this->filter(Form_FilterRex::whitespace());
	}
	public function render($attrs = []){
		return $this->renderInput('password', $attrs);
	}

}
class FormTextArea extends Form_Field{
	public function __construct($name, $label, $value = ''){
		parent::__construct('textarea', $name, $label, $value);
		$this->filter(Form_FilterRex::whitespaceLines());
	}
	public function render($attrs = []){
		return $this->renderElement('textarea', $attrs).
			htmlentities($this->value()).
			'</textarea>';
	}
}

class FormSubmit extends Form_Field{
	public function __construct($name, $label, $value = null){
		parent::__construct('submit', $name, $label, $value);
	}
	public function render($attrs = []){
		$attrs['type'] = 'submit';
		$attrs['value'] = $this->value();
		return $this->renderElement('button', $attrs).
			htmlentities($this->label).
			'</button>';
	}

}


class FormCheckbox extends Form_Field{
	public $checked = '1';
	public $unchecked = '0' ;
	public function __construct($name, $label, $isChecked = false, $checked = '1', $unchecked = '0', $isSafe=false){
		$this->checked = (string)$checked;
		$this->unchecked = (string)$unchecked;
		$this->_check($this->checked != $this->unchecked);
		$value = $isChecked ? $this->checked : $this->unchecked;
		parent::__construct('checkbox', $name, $label, $value, $isSafe);
	}
	public function setCheckedValue($value){
		$this->checked = (string)$value;
	}
	public function setUncheckedValue($value){
		$this->unchecked = (string)$value;
	}

	public function isChecked(){
		return $this->value === $this->checked;
	}
	public function setChecked($value){
		$this->value = $value ? $this->checked : $this->unchecked;
		return $this;
	}

	protected function setValue($value){
		$this->setChecked($this->checked === (string)$value);
	}

	public function render($attrs = []){
		$attrs['type'] = 'checkbox';
		$attrs['value'] = $this->checked;
		if($this->isChecked())
			$attrs['checked'] = 'checked';
		return $this->renderElement('input', $attrs);
	}

    public function required($msg = 'form-error-required'){
        return $this->validate(Form_Validator::requiredCheckbox($msg));
    }

}
class FormSelect extends Form_Field{
	public $list;
	public function __construct($name, $label, $list,  $value = null){
		parent::__construct('select', $name, $label, $value);
		$this->list = $list;
		$this->validate(Form_Validator::inarray(array_keys($list)));
	}

	public function render($attrs = []){
		$value = $this->value();
		$opts = '';
		foreach($this->list as $val => $text){
			$atr = ['value' => $val];
			if($val == $value) $atr['selected'] = 'selected';
			$opts .= $this->renderTag('option', $atr, htmlentities($text));
		}
		return $this->renderElement('select', $attrs).$opts.'</select>';
	}
}


