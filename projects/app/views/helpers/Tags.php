<?php

class Base_View_Helper_Tags extends Zend_View_Helper_Abstract{

	public function tags($list){
		if(empty($list))
			return '';
		$html = '<ul class="tags  list-inline">';
		foreach($list as $tag){
			$href = $this->view->url(array('tag' => $tag), 'tag');
			$html .= '<li><a class="label label-primary" href="'.$href.'">#'.$tag.'</a></li>';
		}
		$html .= '</ul>';
		return $html;
	}
}



