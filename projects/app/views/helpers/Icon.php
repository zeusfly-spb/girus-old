<?php

class Base_View_Helper_Icon extends Zend_View_Helper_Abstract{

	public function icon($icon, $opt = array()){
		$class = $icon;
		if(! empty($opt['class']))
			$class .= ' '.$opt['class'];
		
		$html = '<span  aria-hidden="true" class="glyphicon glyphicon-'.$class.'"';
		if(! empty($opt['title']))
			$html .= ' title="'.$opt['title'].'"';
		$html.= '></span>';
		if(! empty($opt['label']))
			$html .= '&nbsp;'.$opt['label'];
		
		return $html;
	}
}



