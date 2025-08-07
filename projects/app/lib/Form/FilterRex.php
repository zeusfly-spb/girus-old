<?php

class Form_FilterRex extends Form_Filter{
	public $repl;
	public function __construct(array $repl){
		$this->repl = $repl;
	}
	public function filter($val){
		return preg_replace(
			array_keys($this->repl), 
			array_values($this->repl), 
			$val
		);
	}
	public static function whitespace(){
		return new Form_FilterRex([
			'/^\s+/u' => '', 
			'/\s+$/u' => '', 
			'/\s+/u' => ' ', 
		]);
	}
	public static function whitespaceLines(){
		return new Form_FilterRex([
			'/^\s+/u' => '', 
			'/\s+$/u' => '', 
			'/\s*[\r\n]\s*/u' => "\n", 
			'/[^\S\n]+/u' => ' ', 
		]);
	}
}


