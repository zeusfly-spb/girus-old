<?php

class Base_View_Helper_SellerHeader extends Zend_View_Helper_Abstract{

	public function sellerHeader($list){
		$html = '<ul class="seller-header">';
		foreach($list as $name => $url){
			if($url)
				$name = '<a href="'.$url.'">'.$name.'</a>';
			$html .='<li>'.$name.'</li>';
		}
		$html .='</ul>';
		return $html;
	}	

}



