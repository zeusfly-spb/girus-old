<?php

class Base_View_Helper_DatetimePicker extends Zend_View_Helper_Abstract{

	// формат "L" дата, "LT" время, "L LT" дата + время 
	public function datetimePicker($selector, $format= 'L'){
		$view = $this->view;
		$libs = array(
			'/lib/moment-with-locales.min.js',
			'/lib/bootstrap/js/transition.js',
			'/lib/bootstrap/js/collapse.js',
			'/lib/datetimepicker/js/bootstrap-datetimepicker.min.js',
		);
		$helper = $view->headScript();
		foreach ($libs as $js)
			$helper->appendFile($js, 'text/javascript');

		$helper = $view->headLink();
		$helper->appendStylesheet('/lib/datetimepicker/css/bootstrap-datetimepicker.min.css');

		// формат: L дата LT время 
		return '<script>
		$(function(){
			$("'.$selector.'").datetimepicker({
				locale: "ru",
				format:"'.$format.'"
			});
		})
		</script>';
	}
}



