<?php
class Base_HardcodedModel extends Base_SimpleModel {
	public function get($id) {
		$items = $this->getList();
		foreach ($items as $item) {
			if ($item->id == $id) {
				return $item;
			}
		}
		return null;
	}
}
