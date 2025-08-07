<?php

use JetBrains\PhpStorm\NoReturn;
use \League\Uri\Components\Query;

class SeoMiddleware extends Zend_Controller_Plugin_Abstract {

	protected function getModel(): SeoDataModel {
		return Zend_Registry::get('model')->seoData();
	}

	public function routeStartup(Zend_Controller_Request_Abstract $request) {
		if (!($request instanceof Zend_Controller_Request_Http)) {
			return;
		}
		$url = $request->getRequestUri();
		$matched = preg_match("~^/[a-z]{2}/(excursion|tour)/([^?]+)~", $url, $urlParts);
		if (!$matched) {
			return;
		}
		list($all, $type, $shortLink) = $urlParts;

		// /ru/tour/1234
		if (preg_match("~^[0-9/]+$~", $shortLink)) {
			return;
		}
		if (!str_contains($url, "?") && !str_ends_with($url,"/")) {
			$this->redirect($url."/");
		}
		$request->setRequestUri(self::getRealUrl($type));
		$shortLinkEncoded = trim($shortLink, "/");
		$shortLink = urldecode($shortLinkEncoded);
		if ($shortLink === 'search') {
			if (count($request->getParams()) > 0) {
				$canonicalUrl = $this->buildServiceListUrl($type, $request->getParams());
				// редирект на seo-url, e.g.
				// /ru/tour/search?target[]=23 => /ru/tour/baikal
				if (!str_contains($canonicalUrl, "?")) {
					$this->redirect($canonicalUrl);
				}
			}
			return;
		}
		$params = $this->resolveParams($type, $shortLink);
		// seo-url contains query string => redirect to /search/?...
		if (str_contains($url, "?")) {
			$rawUrl = $this->buildServiceListUrl($type, $request->getParams() + $params);
			$this->redirect($rawUrl);
		}
		foreach ($params as $pn => $pv) {
			$request->setParam($pn, $pv);
		}
	}

	private function resolveParams($type, $shortLink): ?array {
		$m = $this->getModel();
		$sdi = $m->getByManualUrl($type.'s', $shortLink);
		if ($sdi) {
			foreach (SeoDataModel::getClassifierNames() as $cn) {
				if ($sdi->$cn > 0) {
					$res[$cn] = [$sdi->$cn];
				}
			}
			return $res;
		}
		$parts = explode("/", $shortLink);
		$map = $m->getClassifiersMap();
		foreach ($parts as $part) {
			$item = $map[$part] ?? null;
			if (!$item) {
				return null;
			}
			$res[$item->classifier] = [$item->value];
		}
		return $res;
	}

	private function redirect(string $to) {
		header("Location: ".$to, true, 301);
		die();
	}

	private static function getRealUrl($type) {
		$router = Zend_Controller_Front::getInstance()->getRouter();
		return $router->assemble([], $type.'s').'/';
	}

	public function buildServiceListUrl(string $type, array $params): string
	{
		$keys = array_keys($params);
		foreach ($keys as $pk) {
			$pv = $params[$pk];
			if (is_array($pv)) {
				if (count($pv) === 0) {
					unset($params[$pk]);
				} else {
					$params[$pk] = array_values($pv);
				}
			}
		}
		$base = self::getRealUrl($type);
		if (!$this->isIndexable($type, $params)) {
			return $base.$this->buildQueryServiceListUrl($params);
		}
		if (($manual = $this->getManualSeoUrl($type, $params))) {
			return $base.$manual;
		}
		if (($chunked = $this->buildSeoServiceListUrl($type, $params))) {
			return $base.$chunked;
		}
		return $base.$this->buildQueryServiceListUrl($params);
	}

	protected function getClassifierItemKeyword(string $type, int $id): ?string {
		$kws = $this->getModel()->getClassifierKeywords();
		$sd = $kws[$type][$id] ?? null;
		if (!$sd) {
			return null;
		}
		return $sd->keyword;

	}

	protected function buildQueryServiceListUrl(array $params): string {
		$q = Query::createFromParams($params)->withoutNumericIndices()->getContent();
		$q = str_replace("%5B%5D=", "[]=", $q);
		return ($q ? "search/?".$q : "");
	}

	private function getClassifierNames(?string $type = null): array {
		$m = Zend_Registry::get('model')->classifier();
		return $m->getNames($type);
	}

	/**
	 * Пробуем составить "красивый" урл:
	 * - все параметры - классификаторы
	 * - у каждого параметра не более одного значения
	 */
	protected function buildSeoServiceListUrl(string $type, array $params): ?string {
		$classifiers = $this->getClassifierNames($type);
		$parts = [];
		foreach ($classifiers as $c) {
			$v = $params[$c] ?? null;
			if ($v && count($v) > 0) {
				$kw = $this->getClassifierItemKeyword($c, $v[array_key_first($v)]);
				if (!$kw) {
					return null;
				}
				$parts []= $kw;
			}
		}
		return join("/", $parts).'/';
	}

	protected function isIndexable(string $type, array $params): bool {
		$classifiers = $this->getClassifierNames($type);
		foreach ($params as $pn => $pv) {
			if (!in_array($pn, $classifiers)) {
				return false;
			}
			if (is_array($pv) && count($pv) > 1) {
				return false;
			}
		}
		return $this->getModel()->isIndexabale($type, array_keys($params));
	}
	/**
	 * Возвращает URL, заданный вручную для указанного набора параметров
	 * @param string $type
	 * @param array $params
	 * @return string|null
	 */
	protected function getManualSeoUrl(string $type, array $params): ?string {
		return self::withTrailingSlash($this->getModel()->getManualLink($type.'s', $params));
	}

	protected static function withTrailingSlash(?string $url): ?string {
		if (!$url) {
			return null;
		}
		return preg_replace("~/$~", "", $url)."/";
	}
}
