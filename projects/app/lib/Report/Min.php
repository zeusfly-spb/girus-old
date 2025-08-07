<?php

class Report_Min extends Report_Value{
	public function agg($prev, $val){
		return $prev < $val ? $prev : $val; 
	}
}
