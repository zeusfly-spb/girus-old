<?php
require "SeoData.php";
require "SeoDataProvider.php";

class SeoDataModel extends Base_SimpleModel {
	public function __construct(){
		$this->table = 'seodata';
	}

	public function getByType($type){
		$obj = $this->db()
			->select()
			->from($this->table)
			->where('type=?', $type)
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
		return $this->prepare($obj);
	}

	public function createDataProvider($lang): SeoDataProvider
	{
		return new SeoDataProvider($lang, $this, Zend_Registry::get('model')->classifier());
	}

	public function listForClassifier(string $classifier, ?string $serviceType) {
		$type = $serviceType ?? 'classifier';
		$q = $this->db()
			->select()
			->from($this->table)
			->where($classifier.' > 0')
			->where('type = ?', $type);
		if ($type !== 'classifier') {
			$cNames = self::getClassifierNames();
			foreach ($cNames as $cName) {
				if ($cName !== $classifier) {
					$q->where($cName . ' = 0');
				}
			}
		}
		$items = $q
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);
		$res = [];
		foreach ($items as $item) {
			$res[$item->$classifier] = $item;
		}
		return $res;
	}

	public function listComboItems($masks): array {
		$condParts = [];
		$classifiers = self::getClassifierNames();
		foreach ($classifiers as $classifierKeyword) {
			$ck = "`".$classifierKeyword."`";
			if ($masks === true) {
				$condParts [] = "if(" . $ck . " < 0, 2, 0)";
			} else if ($masks === false) {
				$condParts []= "if($ck > 0, 1, 0)";
			} else {
				$condParts [] = "if(" . $ck . " < 0, 2, if($ck > 0, 1, 0))";
			}
		}
		$cond = "(".join("+", $condParts).") > 1";
		$q = $this->db()
			->select()
			->from($this->table)
			->where($cond);
		return $q->query()->fetchAll(Zend_Db::FETCH_OBJ);
	}
	public function listMaskItems(): array {
		$condParts = [];
		foreach ($this->getClassifierKeywords() as $classifierKeyword) {
			$condParts []= "if(`".$classifierKeyword."` > 0, 1, 0)";
		}
		$cond = "(".join("+", $condParts).") > 1";
		return $this->db()
			->select()
			->from($this->table)
			->where($cond)
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);
	}
	private static $configName = 'seo_data_index_config';
	private $config;
	public function getConfig() {
		if (isset($this->config)) {
			return $this->config;
		}
		$cfg = $this->db()
			->select()
			->from('config')
			->where('name = ?', self::$configName)
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
		if (!$cfg) {
			$cfg = (object)[
				'tour' => [],
				'excursion' => []
			];
		} else {
			$cfg = json_decode($cfg->value);
		}
		$this->config = $cfg;
		return $cfg;
	}

	private array $ruleMap;
	private function getRuleMap(): array {
		if (!isset($this->ruleMap)) {
			$this->ruleMap = [];
			$config = $this->getConfig();
			foreach ($config as $type => $rules) {
				$this->ruleMap[$type] = [];
				foreach ($rules as $r) {
					$cr = (object)[];
					foreach ($r as $cl) {
						$cr->$cl = true;
					}
					$len = count($r);
					if (!isset($this->ruleMap[$type][$len])) {
						$this->ruleMap[$type][$len] = [];
					}
					$this->ruleMap[$type][$len][]= $cr;
				}
			}
		}
		return $this->ruleMap;
	}
	public function isIndexabale(string $type, array $params): bool {
		$rules = $this->getRuleMap()[$type][count($params)] ?? null;
		if (!$rules) {
			return false;
		}
		foreach ($rules as $cr) {
			$ok = true;
			foreach ($params as $cp) {
				if (!isset($cr->$cp)) {
					$ok = false;
					break;
				}
			}
			if ($ok) {
				return true;
			}
		}
		return false;
	}

	public function saveConfig($config) {
		$db = $this->db();
		$name = $db->quote(self::$configName);
		$value = $db->quote(json_encode($config));
		$db->query("replace into config(name,value,mtime)values($name,$value,now())");
	}

	private $allByType = [];
	protected function getAllByType(string $type): array {
		if (!isset($this->allByType[$type])) {
			$cNames = self::getClassifierNames();
			$items = $this->db()
				->select()
				->from(
					$this->table,
					array_merge(['link', 'id'], $cNames)
				)
				->where('type = ?', $type)
				->query()
				->fetchAll(Zend_Db::FETCH_OBJ);
			$this->allByType[$type] = $items;
		}
		return $this->allByType[$type];
	}

	private $manualLinksMaps = [];
	protected function getManualLinksMap(string $type): array {
		if (!isset($this->manualLinksMaps[$type])) {
			$cNames = self::getClassifierNames();
			$items = $this->getAllByType($type);
			$map = [];
			foreach ($items as $item) {
				$count = 0;
				foreach ($cNames as $cn) {
					if ($item->$cn > 0) {
						$count++;
					}
				}
				if (!isset($map[$count])) {
					$map[$count] = [];
				}
				$map[$count] []= $item;
			}
			$this->manualLinksMaps[$type] = $map;
		}
		return $this->manualLinksMaps[$type];
	}
	public function getManualLink($type, $params): ?string{
		$map = $this->getManualLinksMap($type)[count($params)] ?? [];
		foreach ($map as $item) {
			$ok = true;
			foreach ($params as $pn => $pvs) {
				if (count($pvs) === 0 || $item->$pn != $pvs[array_key_first($pvs)]) {
					$ok = false;
					break;
				}
			}
			if ($ok) {
				return $item->link;
			}
		}
		return null;
	}
	static ?array $classifierNames;
	public static function getClassifierNames(): array
	{
		if (!isset(self::$classifierNames)) {
			$res = [];
			$classifiers = Zend_Registry::get('model')->classifier()->getList();
			foreach ($classifiers as $cl) {
				$res [] = $cl->keyword;
			}
			self::$classifierNames = $res;
		}
		return self::$classifierNames;
	}

	protected array $classifierItems;
	protected function getClassifierItems()
	{
		$cNames = self::getClassifierNames();
		if (!isset($this->classifierItems)) {
			$this->classifierItems = $this->db()
				->select()
				->from(
					$this->table,
					array_merge(['link', 'id'], $cNames)
				)
				->where('type = ?', 'classifier')
				->query()
				->fetchAll(Zend_Db::FETCH_OBJ);
		}
		return $this->classifierItems;
	}

	public function getClassifierKeywords()
	{
		$items = $this->getClassifierItems();
		$cNames = self::getClassifierNames();
		$res = [];
		foreach ($items as $item) {
			foreach ($cNames as $cn) {
				if (isset($item->$cn) && $item->$cn) {
					if (!isset($res[$cn])) {
						$res[$cn] = [];
					}
					$res[$cn][$item->$cn]= (object)[
						'keyword' => $item->link,
						'id' => $item->id
					];
					break;
				}
			}
		}
		return $res;
	}

	public function getClassifiersMap()
	{
		$items = $this->getClassifierItems();
		$cNames = self::getClassifierNames();
		$res = [];
		foreach ($items as $item) {
			foreach ($cNames as $cn) {
				if (isset($item->$cn) && $item->$cn) {
					$res[$item->link] = (object)[
						'classifier' => $cn,
						'value' => $item->$cn,
						'id' => $item->id
					];
					break;
				}
			}
		}
		return $res;
	}

	private array $manualLinksByUrlMap = [];
	protected function getManualUrlMap($type) {
		if (!isset($this->manualLinksByUrlMap[$type])) {
			$items = $this->getAllByType($type);
			$map = [];
			foreach ($items as $item) {
				$map[$item->link] = $item;
			}
			$this->manualLinksByUrlMap[$type] = $map;
		}
		return $this->manualLinksByUrlMap[$type];
	}
	public function getByManualUrl($type, $url) {
		$map = $this->getManualUrlMap($type);
		if (!$map) {
			return null;
		}
		return $map[$url] ?? null;
	}

	public function getByParams($type, $params) {
		$q = $this->db()
			->select()
			->from($this->table)
			->where('type = ?', $type);
		$cNames = self::getClassifierNames();
		foreach ($cNames as $cn) {
			if (!isset($params[$cn]) || !is_array($params[$cn]) || count($params[$cn]) !== 1) {
				$q->where("`".$cn."` = 0");
			} else {
				$pv = $params[$cn][array_key_first($params[$cn])];
				$q->where("(`" . $cn . "` = ? or `" . $cn . "` = -1)", $pv);
			}
		}
		$items = $q->query()->fetchAll(Zend_Db::FETCH_OBJ);
		if (count($items) === 0) {
			return null;
		}
		foreach ($items as $item) {
			$countAny = 0;
			foreach ($cNames as $pn) {
				if ($item->$pn === -1) {
					$countAny++;
				}
			}
			$item->_countAny = $countAny;
		}
		usort($items, function ($a, $b) {
			return $a->_countAny - $b->_countAny;
		});
		return $items;
	}
}
