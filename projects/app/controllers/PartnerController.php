<?php
/** 
* Кабинет партнера
*/

class PartnerController extends MyController{

	public function init(){
		$this->setUserType(UserModel::PARTNER);
	}

	public function indexAction(){
		$this->_ordersAction();
	}
	public function orderAction(){
		$this->_orderAction();
	}
    public function widgetAction(){
	    $this->_widgetAction();
    }
	public function visitAction(){
		$this->_visitAction();
	}
	public function cancelAction(){
		$this->_cancelAction();
	}
	public function promoAction(){
		$this->_promoAction();
	}
	public function paymentAction(){
		$this->_paymentAction();
	}
	public function voucherAction(){
		$this->_voucherAction();
	}
	public function paybackAction(){
		$this->_paybackAction();	
	}
	public function visaAction(){
		$this->_visaAction();
	}
	public function addvisaAction(){
		$this->_addvisaAction();
	}
	public function cancelvisaAction(){
		$this->_cancelvisaAction();
	}


	public function profileAction(){
		$this->_profileAction();
	}
	public function msgAction(){
		$this->_msgAction();
	}
	public function logoutAction(){
		$this->_logoutAction();
	}
	public function waitAction(){
		$this->_waitAction();
	}

	

}