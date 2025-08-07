<?php

class MonthModel extends Base_HardcodedModel {
	public function getList($opt = null, $lang = null) {
		$month = LString::getMonths();
		$monthPrep = LString::getMonthsPrep();
		$res = [];
		for($i = 1; $i <=12; $i++) {
			$res[] = (object)[
				'id' => $i,
				'name' => $month[$i - 1],
				'name_prep' => $monthPrep[$i - 1]
			];
		}
		return $res;
	}
}
