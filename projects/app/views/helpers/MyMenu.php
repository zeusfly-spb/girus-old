<?php

class Base_View_Helper_MyMenu extends Zend_View_Helper_Abstract{

	public function myMenu($type, $selected = 'my'){
		L('my');

		switch($type){
			case UserModel::CLIENT:
				$title = L('my-header-client');
				$menu = [
					'client_my'  => LS('my-orders-header') ,
					'client_msg'  =>  LS('my-msg-header'),
					'client_profile'  => LS('my-profile-header'),
					'client_logout'  => LS('my-logout') ,
				]; 
				break;
			case UserModel::PARTNER:
				$title = L('my-header-partner');
				$menu = [
					'partner_my'  => LS('my-orders-header') ,
                    'partner_widget'   => LS('my-widget-header'),
					'partner_msg'  =>  LS('my-msg-header'),
					'partner_profile'  => LS('my-profile-header'),
					'partner_logout'  => LS('my-logout') ,
				]; 
				break;
			case UserModel::SELLER:
				$title = L('my-header-seller');
				$menu = [
					'seller_my' => LS('my-home'),
					'seller_services' => LS('my-services-header'),
					'seller_orders' => LS('my-orders-header'),
					'seller_report' => LS('my-report-header'),
					'seller_msg' =>  LS('my-msg-header'),
					'seller_profile' => LS('my-profile-header'),
					'seller_logout' => LS('my-logout'),
				];
				break;
			
			default:
				throw new Exception("Unreachable statement");
				
		}
		$html = '<div class="my-header">';
		$html .= '<h2>'.$title.'</h2>';
		$html .= $this->view->pills(array_flip($menu), $selected, 'nav-my');
		$html .= '<style>';
		$html .= '.nav-my.nav-pills>li>a {border-radius: 22px;}';
		$html .= '</style>';
		$html .= '</div>';
		return $html;
	}
}



