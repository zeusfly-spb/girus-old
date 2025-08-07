<?php
/** 
Обработка ошибок 
*/
class ErrorController extends Base_Controller{

	// редирект старых ссылок
	private function moved(){
		$redirect = [		
			'partner', 'seller', 
			'services', 'visa', 'railway', 'avia', 'extapi', 
			'targets', 'tour', 'excursion', 'guide', 'translator', 
			'booking', 'noquota', 'token', 
		];
		$path = $this->_request->getPathInfo();
		$parts = explode('/', $path);
		if(in_array($parts[1], $redirect)){
			$lang = $this->_request->getParam('lang');
			if(empty($lang))
				$lang = $this->_request->getCookie('lang');
			if(empty($lang))
				$lang = 'ru';
			$this->setNoRender();
			$url = '/'.$lang. $this->_request->getRequestUri();
			$this->_redirect($url, array('exit' => true));
			return true;
		}else{
			return false;
		}
	}


	public function errorAction(){
		$this->_helper->layout->setLayout("empty");
		
		$errors = $this->_getParam('error_handler');
		switch ($errors->type){
			// Ошибка 404, не найден контроллер или действие
			case Zend_Controller_Plugin_ErrorHandler::EXCEPTION_NO_ROUTE:
				if($this->moved())
					return;

				// fall throw
			case Zend_Controller_Plugin_ErrorHandler::EXCEPTION_NO_CONTROLLER:
			case Zend_Controller_Plugin_ErrorHandler::EXCEPTION_NO_ACTION:

				$this->getResponse()->clearBody();
				$this->getResponse()->setHttpResponseCode(404);
				$this->_helper->viewRenderer('404');
				try{
					$this->writeLog();;
				}catch(Exception $ignore){
				}
				break;
			// Ошибка приложения
			default:
				$exception = $errors->exception;
				$this->_helper->layout->disableLayout();
				$this->getResponse()->clearBody();
				$this->getResponse()->setHttpResponseCode(500);
				if($exception == '')
					$exception = 'Unexpected error';
                Base_SentryLog::log($exception);
				// пишем в лог
				try{
					$this->writeLog($exception);
				}catch(Exception $ignore){
				}
				if($this->isTest()){
					echo '<pre>';
					echo "$exception";
					echo '</pre>';
				}
				break;
		}
		

	}
			
}
			
