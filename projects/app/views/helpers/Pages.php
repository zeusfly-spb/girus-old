<?php

class Base_View_Helper_Pages extends Zend_View_Helper_Abstract{

	public function pages($pages){
		if(empty($pages) || ! isset($pages->buttons))
			return '';
		$html = '<nav aria-label="Page navigation" class="page-navigation"><ul class="pagination">';
		if(isset($pages->prevUrl))
			$html .= '<li><a href="'.$pages->prevUrl.'" aria-label="Previous"><span aria-hidden="true">&laquo;</span></a></li>';
		foreach($pages->buttons as $num => $url)
	  		$html .= '<li '.($num == $pages->page ? 'class="active"':'').'><a href="'.$url.'">'.$num.'</a></li>';
		if(isset($pages->nextUrl))
			$html .= '<li><a href="'.$pages->nextUrl.'" aria-label="Next"><span aria-hidden="true">&raquo;</span></a></li>';
	  	$html .= '</ul></nav>';
	  	return $html;

	}
}
