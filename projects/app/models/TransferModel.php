<?php

class TransferModel extends Base_HardcodedModel {
	public function getList($opt = null, $lang = null) {
		return [
			(object)['id' => 0, 'name' => L('tour-transfer-self')],
			(object)['id' => 1, 'name' => L('tour-transfer-included')],
		];
	}
}
