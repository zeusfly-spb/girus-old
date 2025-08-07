<?php

class Report_Dimension{
	public $name;
	public function _construct(){
		$this->list = [];
	}
	public function getList($nonempty = false){
		if($nonempty){
			$list = [];
			foreach($this->list as $l)
				if(! empty($l->data))
					$list[] = $l;
			return $list;
		}else{
			return $this->list;
		}
	}

	public function add($key, $name){
		$this->list[$key] = (object)[
			'key'=> $key, 
			'name' => $name,
			'data'=>[],
		];
	}
	public function get($key){
		if(empty($this->list[$key]))
			throw new Exception("Key not found: $key");
		return $this->list[$key];
	}

}