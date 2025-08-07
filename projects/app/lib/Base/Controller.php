<?php

/**
* Базовый контроллер приложения.
* Неправильно, но удобнее, чем помощники действий.
*/
class Base_Controller extends Zend_Controller_Action{


    /**
     * @return Model
     * @throws Zend_Exception
     */
    protected function model(){
		return Zend_Registry::get('model');
	}


	protected function isTest(){
		return $this->config()->isTest;
	}

	protected function setNoRender(){
		$this->_helper->layout()->disableLayout();
		$this->_helper->viewRenderer->setNoRender(true);
	}
	protected function disableLayout(){
		$this->_helper->layout()->disableLayout();
	}


	protected function json($data){
		return json_encode($data, JSON_UNESCAPED_UNICODE);
	}


	protected function writeLog($exception = null){
		$str = $this->getRequestInfo();
		if($exception)
			$str .= "\n".$exception."\n";
		$path = Zend_Registry::get('config')->path->logs;
		$file = $exception ? '500' : '404';
		$log = new Zend_Log(new Zend_Log_Writer_Stream($path . $file));
		$log->debug($str);
	}

	private function getRequestInfo(){
		$r = $this->_request;
		$ip1 = $r->getServer('REMOTE_ADDR');
		$ip2 = $r->getServer('HTTP_CLIENT_IP');
		$ip3  = $r->getServer('HTTP_X_FORWARDED_FOR');
		if($ip3 == $ip1 || $ip3 == $ip2)
			$ip3 = '';
		if($ip2 == $ip1)
			$ip3 = '';
		$ip  = "$ip1,$ip2,$ip3";
		$req = $r->getMethod().' '.$r->getScheme().'://'.$r->getHttpHost().$r->getRequestUri();
		$len = $r->isPost() ? $r->getHeader('Content-Lengt') : '-';
		$ref = $r->getHeader('Referer');
		$agent = $r->getHeader('User-Agent');
		//$s = $this->currentSession();
		$session = "";
		return $ip.' "' .$req.'" '.$len.' "'.$agent.'" REF "'.$ref.'" UID '. $session;
	}

	protected function config(){
		return Zend_Registry::get('config');
	}


	protected function logger(): \Monolog\Logger {
		return Zend_Registry::get('logger');
	}

	protected function disableCache(){
		header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
		header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
	}

	static $TEN_YEARS = 60*60*24*365*10;
	protected function setCookie($domain, $name, $value, $forever = false){
		$time = $forever ? time() + self::$TEN_YEARS : 0;
		setcookie($name,  $value, $time, '/', $domain);
	}
	protected function unsetCookie($domain, $name){
		setcookie($name, "", 0, '/', $domain);
	}

	protected function getProtocol(){
		if(isset($_SERVER['HTTP_X_FORWARDED_PROTO']))
			return $_SERVER['HTTP_X_FORWARDED_PROTO'];
		else
			return $_SERVER['REQUEST_SCHEME'];
	}

	protected function getDomain(){
		return $_SERVER['HTTP_HOST'];
	}

	protected function getSiteUrl(){
		return $this->getProtocol().'://'.$this->getDomain();
	}


	private $datetime;
	protected function datetime(){
		if(! $this->datetime)
			$this->datetime = new Base_Datetime();
		return $this->datetime;
	}

	/** Помощник для формирования url */
	private $urlHelper;
	protected final function urlHelper(){
		if(! $this->urlHelper)
			$this->urlHelper = new Zend_View_Helper_Url();
		return $this->urlHelper;
	}

	protected function redirectTo($route = 'default', $params = []){
		$url = $this->urlHelper()->url($params, $route);
		$this->_redirect($url, array('exit' => true));
	}

	protected function goLocation($route, $params = [], $query = []){
		$url = $this->createUrl($route, $params, $query);
		$this->setNoRender();
		header('Location: '.$url);
	}

	protected function goLocationByUrl($url) {
		$this->setNoRender();
		header('Location: '.$url);
	}

	protected function createUrl($route, $params = [], $query = []){
		$url = $this->urlHelper()->url($params, $route);
		if(! empty($query)) $url.= '?'.http_build_query($query);
		return $url;
	}


	/** Помощник для формирования парамеров url
	private $hrefHelper;
	protected final function href($url, $params){
		if(! $this->hrefHelper)
			$this->hrefHelper = new Base_View_Helper_Href();
		return $this->hrefHelper->href($url, $params);
	}
	*/




}
