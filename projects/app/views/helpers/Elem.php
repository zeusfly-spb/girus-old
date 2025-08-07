<?php

class Base_View_Helper_Elem extends Zend_View_Helper_Abstract{

	public function elem($elem, $groupClass = null){
		if(! $elem)
			return '';
		if(is_array($elem)){
			$html = '';
			foreach($elem as $e)
				$html .= $this->elem($e, $groupClass);
			return $html;
		}
		if($elem->getType() == 'Zend_Form_Element_Submit')
			return $elem->renderViewHelper();
		$class = 'form-group';
		if($elem->hasErrors())
			$class .= ' has-error';
		if($groupClass)
			$class .= ' '.$groupClass;
		
		$html = '<div class="'.$class.'">';
		if($elem->getDecorator('Label'))
			$html .= $elem->renderLabel(); 
		$html .= $elem->renderViewHelper();
		if($elem->getDecorator('Errors'))
			$html .= $elem->renderErrors();
		$html .='</div>';
		return $html;
	}
}



