<?php

class Base_View_Helper_Tabs extends Zend_View_Helper_Abstract{

	public function tabs($list, $active = null){
		if(empty($list))
			return '';
		$html = '<ul class="nav nav-tabs" role="tablist">';
		$num = 0;
		foreach($list as $name => $url){
			$html .= '<li role="presentation"';
			if($url == $active)
				$html .= ' class="active"';
			$html .= '><a href="'.$url.'">'.$name.'</a></li>';
		}
		$html .= '</ul>';
		return $html;
	}
}

