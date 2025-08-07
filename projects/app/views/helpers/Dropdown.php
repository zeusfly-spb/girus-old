<?php

class Base_View_Helper_Dropdown extends Zend_View_Helper_Abstract{

	public function dropdown($list, array $opt = array()){
		if(empty($list))
			return '';
		$class = isset($opt['class']) ? $opt['class'] : 'btn-default';
		$text = isset($opt['text']) ? $opt['text'] : 'Действие';
		$html  ='<div class="btn-group">';
		$html .= '<button type="button" class="btn '.$class.' dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">';
		$html .= $text;
		$html .= ' <span class="caret"></span>';
		$html .= '</button>';
		$html .= '<ul class="dropdown-menu">';
		foreach($list as $title => $url)
			if($url == 'separator')
				$html .= '<li role="separator" class="divider"></li>';	
			else
				$html .= '<li><a href="'.$url.'">'.$title.'</a></li>';
		
		
		$html .= '</ul></div>';
		return $html;
	}
}



