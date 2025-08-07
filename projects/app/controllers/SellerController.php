<?php
/** 
* Кабинет поставщика
*/

class SellerController  extends MyController{

	public function init(){
		$this->setUserType(UserModel::SELLER);
	}


	public function indexAction(){
		$user = $this->checkAuth();
		if(! $user) return;
		$this->view->orders = $this->model()->order()->getUserStat($user->type, $user->id);
		$this->view->services = $this->model()->tour()->getSellerStat($user->id);
	}

	public function servicesAction(){
		$user = $this->checkAuth();
		if(! $user) return;
			$this->view->services = $this->model()->tour()->getSellerStat($user->id);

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

	public function reportsAction(){
		if(! $this->checkAuth()) return;
	}

	public function ordersAction(){
		$this->_ordersAction();
	}
	public function orderAction(){
		$this->_orderAction();
	}
	public function visitAction(){
		$this->_visitAction();
	}
	


}
