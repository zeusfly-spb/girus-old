<?php

class Base_View_Helper_CounterButtons extends Zend_View_Helper_Abstract{

	

	public function counterButtons(array $list, $icon, $title, $empty){
		$total = 0;
		foreach($list as $l)
			$total += $l[0];

		$html = '<div class="nav-btn nav-msg dropdown pull-right">';
		if($total){
			$html .= '<a data-toggle="dropdown" class="dropdown-toggle" title="'.$title.'">';
			$html .= $icon;
			$html .= '<span class="count sup">'.$total.'</span>';
			$html .= '</a>';
			$html .= '<ul class="dropdown-menu">';
			$html .= '<li class="dropdown-header">'.$title.'</li>';
			foreach($list as $l){
				list($count, $name, $url) = $l;
				$html .= '<li><a href="'.$url.'">';
				$html .= '<span class="count count-'.$count.'">'.$count.'</span> ';
				$html .= $name;
				$html .= '</a></li>';
			}
			$html .= '</ul>';
		}else{
			$html .= '<a data-toggle="dropdown" class="dropdown-toggle" title="'.$empty.'">';
			$html .= $icon;
			$html .= '</a>';
			
		}
		$html .= '</div>';

		return $html;
	}	


}



