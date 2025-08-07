<?php

class Base_View_Helper_EventFilter extends Zend_View_Helper_Abstract{

	public function eventFilter($years, $speciality){

		$html = '<div class="event-filters clearfix">';
		$html .= '<div>';
		$html .= '<select class="form-control filter-year">';
		$html .= '<option value="">Все года</option>';
		foreach ($years as $key => $value)
			$html .=  '<option value="'.$key.'">'.$value.'</option>';
		$html .= '</select>';
		$html .= '</div> <div>';
		$html .= '<select class="form-control filter-spec">';
		$html .= '<option value="">Все специальности</option>';
		foreach ($speciality as $key => $value)
			$html .= '<option value="'.$key.'">'.$value.'</option>';
		$html .= '</select>';
		$html .= '</div>';
		$html .= '</div>';


		return $html;
	}
}

