<?php

class Base_View_Helper_Breadcrumbs extends Zend_View_Helper_Abstract{

	public function breadcrumbs($links){
		$html = '<ul class="breadcrumb">';
		foreach ($links as $name => $url) 
			if(empty($url))
				$html .='<li>'.$name.'</li>';
			else	
				$html .='<li><a href="'.$url.'">'.$name.'</a></li>';
		$html .= '</ul>';
		return $html;
	}
}



