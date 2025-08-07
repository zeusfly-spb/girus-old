<?php

// базовый класс для формы и элементов
abstract class Form_Element{
	public $attrs;
	public $error;
	public function __construct(){
		$this->attrs = [];
		$this->error = null;
	}
	public function attr(... $arg){
		if(count($arg) == 0)
			return $this->attrs;
		if(count($arg) == 1){
			$arg = $arg[0];
			if(is_string($arg))
				return $this->attrs[$arg];	
			if(is_array($arg)){
				$this->attrs = array_merge($this->attrs, $arg);
				return $this;
			}
			$this->_check();
		}
		if(count($arg) == 2){
			list($name, $value) = $arg;
			$this->_check(is_string($name));
			if($value === null){
				unset($this->attrs[$name]);
			}else{
				$this->attrs[$name] = $value;
			}
			return $this;
		}
		$this->_check();
	}

	public function error(...$arg){
		return $this->prop('error', ...$arg);
	}

	protected function prop($name, ...$arg){
		if(count($arg) == 0)
			return $this->$name;
		if(count($arg) == 1){
			$this->$name = $arg[0];
			return $this;
		}
		$this->_check();
	}



	protected function _check($value = false, $error = 'Error'){
		if(! $value) throw new Exception($error);
	}
	public abstract function render();


	protected function renderTag($tag, array $attrs = [], $content  = null){
		$html = '<'.$tag.$this->renderAttrs($attrs).'>';
		if($content == null) return $html;
		return $html.$content.'</'.$tag.'>';
	}
	protected function renderAttrs(array $attrs){
		$html = '';
		foreach($attrs as $key => $val)
			$html .=  $this->renderAttr($key, $val);
		return $html;
	}
	protected function renderAttr($name, $val){
		if($val === null)
			return '';
		return ' '.htmlentities($name).'="'.htmlentities($val).'"';
	}

}
