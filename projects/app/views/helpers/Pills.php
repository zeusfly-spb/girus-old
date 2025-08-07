<?php

class Base_View_Helper_Pills extends Zend_View_Helper_Abstract{

	public function pills($menu, $selected,  $class=''){
		$html = '<ul class="nav nav-pills '.$class.'">';
		$view = $this->view;
		foreach($menu as $name => $route){
			$url =  $view->url(array(), $route);
			$html .= '<li role="presentation"';
			if($route == $selected)
				$html .=  ' class="active"';
			$html .= '><a href="'.$url.'">'.$name.'</a></li>';
		}
		$html .= '</ul>';
		return $html;
	}
}



