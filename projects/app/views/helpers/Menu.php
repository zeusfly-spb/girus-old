<?php

class Base_View_Helper_Menu extends Zend_View_Helper_Abstract{

	public function menu($menu, $selected){
		$html = '';
		$view = $this->view;
		foreach($menu as $name => $route){
			if(is_array($route)){
				$html .=  '<li class="dropdown">';
				$html .= '<a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button">';
				$html .=  $name. ' <span class="caret"></span></a>';
				$html .=  '<ul class="dropdown-menu">';
				$html .= $this->menu($route, $selected);
				$html .=  '</ul></li>';
			}else{
				$url =  $view->url(array(), $route);
				$html .= '<li';
				if($route == $selected)
					$html .=  ' class="active"';
				$html .= '><a href="'.$url.'">'.$name.'</a></li>';
			}
		}
		return $html;
	}
}



