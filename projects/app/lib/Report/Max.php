<?php
class Report_Max extends Report_Value{
	public function agg($prev, $val){
		return $prev > $val ? $prev : $val; 
	}
}