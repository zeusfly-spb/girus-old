<?php

class Base_View_Helper_SeoUrl extends Zend_View_Helper_Abstract{

	public function seoUrl(array $params, string $type = 'tour'): string
	{
		$mw = Zend_Registry::get('seo');
		foreach ($params as $pn => $pv) {
			if (!is_array($pv)) {
				$params[$pn] = [$pv];
			}
		}
		return $mw->buildServiceListUrl($type, $params);
	}
}
