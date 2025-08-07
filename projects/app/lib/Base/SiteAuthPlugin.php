<?php

class Base_SiteAuthPlugin extends Zend_Controller_Plugin_Abstract{

	private $auth;

	public function dispatchLoopStartup(Zend_Controller_Request_Abstract $request){
		
		$this->auth = [];
		$model = Model::getInstance();
		$salt = Zend_Registry::get('config')->salt;
		$this->initAuth('SID', $model->authSeller(), $salt);
		$this->initAuth('CID', $model->authClient(), $salt);
		$this->initAuth('PID', $model->authPartner(), $salt);
	}
	private function initAuth($cookie, $model, $salt){
		$auth = new Base_AuthSession($model, $cookie, $salt);
		$auth->init($this->_request);
		$this->auth[$model->getUserType()] = $auth;
	}
	public function getAuth(){
		return $this->auth;
	}
 
	public function dispatchLoopShutdown(){
		foreach ($this->auth as $key => $auth)
			$auth->keep();
	}


	public function preDispatch(Zend_Controller_Request_Abstract $request){
	}
 
	public function postDispatch(Zend_Controller_Request_Abstract $request){
	}

	public function routeStartup(Zend_Controller_Request_Abstract $request){
	}
 
	public function routeShutdown(Zend_Controller_Request_Abstract $request){
	}
 



}
 