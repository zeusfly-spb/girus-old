<?php

class ClassifierModel {

	public const COLLECTION = "collection";
	public const SIGHT = 'sight';
	public const CATEGORY = "category";
	public const TARGET = "target";
	public const TEMATICS = "tematics";
	public const QUARTER = 'quarter';
	public const MONTH = 'month';
	public const ACMD = 'acmd';
	public const TRANSFER = 'transfer';
	public const DIFFICULTY = 'difficulty';

	private array $classifiers;
	public function __construct() {
		$m = Zend_Registry::get('model');
		$forBoth = ['tour' => true, 'excursion' => true];
		$forTour = ['tour' => true];
		$classifiers = [
			[self::COLLECTION, $m->collection(), 'Коллекции', $forTour],
			[self::TARGET, $m->target(), 'Направления', $forBoth],
			[self::CATEGORY, $m->category(), 'Категории', $forBoth],
			[self::TEMATICS, $m->tematics(), 'Тематики', $forTour],
			[self::QUARTER, $m->quarter(), 'Сезоны', $forBoth],
			[self::MONTH, $m->month(), 'Месяцы', $forBoth],
			[self::SIGHT, $m->sight(), 'Достопримечательности', $forTour],
			[self::ACMD, $m->acmd(), 'Размещение', $forTour],
			[self::TRANSFER, $m->transfer(), 'Проезд', $forTour],
			[self::DIFFICULTY, $m->difficulty(), 'Сложность', $forTour]
		];
		$res = [];
		foreach ($classifiers as $props) {
			$cl = new ClassifierEntity(...$props);
			$res[$cl->keyword] = $cl;
		}
		$this->classifiers = $res;
	}

	public function getList(?string $type = null): array {
		if (!$type) {
			return array_values($this->classifiers);
		}
		if ($type === 'tours') {
			$type = 'tour';
		}
		if ($type === 'excursions') {
			$type = 'excursion';
		}
		$res = [];
		foreach ($this->classifiers as $cl) {
			if (isset($cl->availFor[$type])) {
				$res []= $cl;
			}
		}
		return $res;
	}

	public function getNames(?string $type = null): array {
		$items = $this->getList($type);
		$res = [];
		foreach ($items as $item) {
			$res []= $item->keyword;
		}
		return $res;
	}

	public function get($code): ClassifierEntity {
		return $this->classifiers[$code];
	}
}

class ClassifierEntity {

	public string $keywordMulti;
	public function __construct(
		public string $keyword,
		public $model,
		public string $name,
		public array $availFor
	) {
		$kw = $this->keyword;
		$this->keywordMulti = $kw === ClassifierModel::TEMATICS ? 'tematics' : (
			$kw === ClassifierModel::CATEGORY ? 'categories' : $this->keyword.'s'
		);
	}

	private function getListQueryOptions(?string $type) {
		if (!$type || $this->keyword !== ClassifierModel::CATEGORY) {
			return null;
		}
		return (object)['service_type' => $type];
	}
	public function getList(?string $type = null): array
	{
		return $this->model->getList($this->getListQueryOptions($type));
	}

	public function get($id) {
		return $this->model->get($id);
	}

	public function isAvailFor($type): bool {
		return isset($this->availFor[$type]);
	}

	public function getNameMap(?string $type = null) {
		return $this->model->getNameMap($this->getListQueryOptions($type));
	}
}
