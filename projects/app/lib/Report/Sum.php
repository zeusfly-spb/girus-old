<?php

class Report_Sum extends Report_Value{
	public function agg($prev, $val){
		return $prev + $val;
	}
}
