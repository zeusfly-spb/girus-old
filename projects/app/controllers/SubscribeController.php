<?php

/** 
* Управление пользователями.
*/
class SubscribeController extends Base_AdminController{

	public function preDispatch(){
		parent::preDispatch();
		if(! $this->checkAuth())
			return;
		$this->view->selectMenu = 'admin_subscribe';
	}

	public function indexAction(){
		//$this->setNoRender();
		$this->view->list = $this->model()->subscribe()->getList();
	}

	
}
