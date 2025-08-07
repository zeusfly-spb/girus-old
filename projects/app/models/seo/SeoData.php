<?php

class SeoData {
	public $title = '';
	public $description = '';

	protected $substitutions = [];
	static $fields = ['title', 'description', 'text_1', 'text_2', 'header'];

	protected static function getCommonSubstitutions(): array
	{
		$month = date("m") * 1;
		$year = date("Y") * 1;
		$smartYear = $year.($month >= 11 ? "-".($year+1) : "");
		return [
			"year" => $smartYear,
			"phone" => LS("layout-contacts-phone")
		];
	}

	public static function fieldsFromEntry($obj, $lang): array
	{
		$fields = [];
		foreach (SeoData::$fields as $f) {
			$fields[$f] = LF($obj, $f, $lang);
		}
		return $fields;
	}

	public static function fieldsFromEntries($items, $lang): array {
		$fields = [];
		foreach (self::$fields as $f) {
			foreach ($items as $item) {
				$v = LF($item, $f, $lang);
				$fields[$f] = $v;
				if (!empty($v)) {
					break;
				}
			}
		}
		return $fields;
	}

	public function __construct($fields = [], $substitutions = [])
	{
		$this->substitutions = array_merge($substitutions, self::getCommonSubstitutions());
		foreach (self::$fields as $f) {
			$this->setField($f, $fields[$f] ?? "");
		}
	}

	public function setField($key, $value)
	{
		$subs = $this->substitutions;
		$this->$key = preg_replace_callback(
			"~%([a-z0-9_]+)%~im",
			function ($matches) use ($subs, $value) {
				$key = strtolower($matches[1]);
				return $subs[$key] ?? '';
			},
			$value
		);
	}
}
