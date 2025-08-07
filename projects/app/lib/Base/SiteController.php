<?php
/*
 с закрытых страниц неваторизованного пользователя 
 редиректим на форму входа внутренним редиректом (роута снаружи нет)
 по сути вместор контена показываем форму входа
 в preDispatch или внутри action вызываем 
 	 if(! $this->auth->isLogin()) return;
 с закрытых вызовов апи  не редиректим, просто возвращзаем ошибку
	 if(! $this->auth->user) echo '{error:auth}'; && redirect
 
 текущий пользвоатель в контроллере
 $this->auth->user
 текущий пользвоатель во view контроллере
 $this->auth->user
 
 на странице логина 
 if($this->auth->user) forward(index)
 попытка авторизации, если успешно
 $this->auth->user = $user
 на странице выхода
 $this->auth->user = null; forward(index)

*/

class Base_SiteController extends Base_Controller{


	public function preDispatch(){
		$this->disableCache();
		$this->_helper->layout->setLayout('layout');
		$plugin = Zend_Controller_Front::getInstance()->getPlugin('Base_SiteAuthPlugin');
		$this->auth = $this->view->auth = (object)$plugin->getAuth();
		/*
		foreach(['authSeller', 'authClient', 'authPartner'] as $key)
			$this->$key = $this->view->$key  = $auth->$key;
		
		$model = $this->model();
		$this->initAuth('authSeller', 'SID', $model->authSeller());
		$this->initAuth('authClient', 'CID', $model->authClient());
		$this->initAuth('authPartner', 'PID', $model->authPartner());
		*/
	}
	/*
	private function initAuth($key, $cookie, $model){
		$auth = new Base_AuthSession($model, $cookie, $this->config()->salt);
		$auth->init($this->_request);
		$this->$key = $this->view->$key = $auth;	
	}
	*/
	/*
	public function postDispatch(){
		$this->authSeller->keep();
		$this->authClient->keep();
		$this->authPartner->keep();
	}
	*/

	// получить модель, сессию, скрипт вида страницы авторизации
	protected function getAuthSession($userType){
		return $this->auth->$userType;
		/*
		switch($userType){
			case UserModel::CLIENT:	return $this->authClient;
			case UserModel::SELLER: return $this->authSeller;
			case UserModel::PARTNER: return $this->authPartner;
			default: throw new Exception("Invalid type '$type'");
		}
		*/
	}
	// получить модель, сессию, скрипт вида страницы авторизации
	protected function getAuthModel($userType){
		return $this->getAuthSession($userType)->model();
	}
	// получить route личного кабинета
	protected function getMyRoute($userType){
		switch($userType){
			case UserModel::CLIENT:	return 'client_my';
			case UserModel::SELLER: return 'seller_my';
			case UserModel::PARTNER: return 'partner_my';
			default: throw new Exception("Invalid type '$userType'");
		}
	}


	/*
	// поверить сессию, при отсутствии редирект на форму логина
	public function checkAuth(){
		if($this->auth->user)
			return true;
		$r = $this->_request;
		$fwd = $r->getParam('forward');
		if(empty($fwd))
			$r->setParam('forward', $r->getRequestUri());
		$this->_forward('login', 'admin');
		return false;
	}
	*/
}
