<?php
class SeoDataProvider {
	public function __construct(
		public string $lang,
		public SeoDataModel $seoDataModel,
		public ClassifierModel $classifierModel
	) {}

	public function getForService($service, $type): SeoData
	{
		$l = $this->lang;
		$data = $this->seoDataModel->getByType($type);
		if (!$data || !$service) {
			return new SeoData();
		}

		return new SeoData(
			SeoData::fieldsFromEntry($data, $l),
			[
				'name' => LF($service, "name", $l),
				'target' => LF($service->_target, "name", $l)
			]
		);
	}

	public function getForSearch($type, $params): ?SeoData
	{
		if (count($params) === 0) {
			return null;
		}
		$items = $this->seoDataModel->getByParams($type, $params);
		if (!$items) {
			return null;
		}
		$subs = [];
		$clNames = $this->classifierModel->getNames($type);
		$extraNames = [
			ClassifierModel::TARGET => ['name_prep' => 'target_prep', 'name_acc' => 'target_acc'],
			ClassifierModel::MONTH => ['name_prep' => 'month_prep'],
			ClassifierModel::QUARTER => ['name_instr' => 'quarter_instr'],
		];
		foreach ($params as $pk => $pv) {
			if (!in_array($pk, $clNames)) {
				continue;
			}
			if (!is_array($pv) || count($pv) !== 1) {
				continue;
			}
			$pv = $pv[array_key_first($pv)];
			$cl = $this->classifierModel->get($pk);
			$item = $cl->get($pv);
			if ($item) {
				$subs[$pk] = LF($item);
				if (isset($extraNames[$pk])) {
					foreach ($extraNames[$pk] as $sourceProp => $subName) {
						$subs[$subName] = LF($item, $sourceProp);
					}
				}
			}
		}
		return new SeoData(
			SeoData::fieldsFromEntries($items, $this->lang),
			$subs
		);
	}
}
