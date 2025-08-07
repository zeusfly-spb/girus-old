<?php
/*
Cтрока из составныз частей
*/

class LJoin{
	private $delim;
	private $list;
	public function __construct($delim = ' ', ... $args){
		$this->delim = $delim;
		$this->list = $args;
	}
	public function add(... $args){
		$this->list = array_merge($this->list, $args);
		return $this;
	}
	public function number($num, $key){
		$this->list[] = new LNumber($num, $key);
		return $this;
	}
	public function __toString(){
		return implode($this->delim, $this->list);
	}
}