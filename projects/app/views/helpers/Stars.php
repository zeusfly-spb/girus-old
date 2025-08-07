<?php

class Base_View_Helper_Stars extends Zend_View_Helper_Abstract{

	public function stars($max, $value){
		$html = '<div class="stars">';
		for($i = 1; $i <= $max; $i++){ 
			$cls = $i <= $value ? 'fas': 'far';
			$html .= '<i class="'.$cls.' fa-star"></i>';
		}
		$html .= '</div>';
		return $html;
	}	

}



