<?php
/*
Локализованная строка
*/

class LFormat{
	private $list;
	public function __construct($format = '', ... $args){
		$this->format = $format;
		$this->args = $args;
	}
	public function add($format, ... $args){
		$this->format .= $format;
		$this->args = array_merge($this->args, $args);
	}
	public function __toString(){
		return sprintf($this->format, ...$this->args);
	}
}

class LJoin{
	private $delim;
	private $list;
	public function __construct($delim = ' ', ... $args){
		$this->delim = $delim;
		$this->list = $args;
	}
	public function add(... $args){
		$this->list = array_merge($this->list, $args);
	}
	public function __toString(){
		return implode($this->delim, $this->list);
	}
}