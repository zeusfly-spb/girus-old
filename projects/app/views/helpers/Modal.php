<?php
class Base_View_Helper_Modal extends Zend_View_Helper_Abstract{

	public function modal(array $opt){
		foreach(['title', 'body', 'footer', 'id', 'class'] as $t)
			if(! isset($opt[$t]))
				$opt[$t] = '';
		$html = '<div class="modal fade '.$opt['class'].'" id="'.$opt['id'].'" tabindex="-1" role="dialog">';
		$html .= '<div class="modal-dialog" role="document">';
		$html .= '<div class="modal-content">';

		$html .= '<div class="modal-header">';
		$html .= '<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>';
		$html .= '<h4 class="modal-title">'.$opt['title'].'</h4>';
		$html .= '</div>';

		$html .= '<div class="modal-body">'.$opt['body'].'</div>';
		$html .= '<div class="modal-footer">'.$opt['footer'].'</div>';
		$html .= '</div></div></div>';
		return $html;
	}



}



