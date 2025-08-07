<?php

class QuarterModel extends Base_HardcodedModel {
	public function getList($opt = null, $lang = null) {
		$quarter = LString::getSeasons();
		$quarterInstr = LString::getSeasonsInstr();
		$res = [];
		for($i = 1; $i <=4; $i++) {
			$res[] = (object)[
				'id' => $i,
				'name' => $quarter[$i - 1],
				'name_instr' => $quarterInstr[$i - 1]
			];
		}
		return $res;
	}
}
