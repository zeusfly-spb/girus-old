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

class Base_AdminController extends Base_Controller{


	public function preDispatch(){
		$this->disableCache();
		$this->_helper->layout->setLayout('admin');
		$auth = new Base_AuthSession($this->model()->admin(), 'UIDA', $this->config()->salt);
		$auth->init($this->_request);
		$this->auth = $this->view->auth = $auth;
		
		// настраиваем роуты
		$router = $this->getFrontController()->getRouter();
		$router->setGlobalParam('lang', 'ru');
		// настраиваем тексты
		LCache::getInstance()->setLang('ru');

	}

	public function postDispatch(){
		$this->auth->keep();
	}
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
	public function notfoundAction(){
	}



}



/*

	
    protected function createMultilangForm($isAdd){
        $form = new Base_Form();
        $form->setMethod("post");
        $multilang = json_encode(['langs' => TextModel::$LANG]);
		$form->setAttrib('data-ml', $multilang);
		$e = $form->addStaticField('name', 'Название');
		$e->setAttrib('data-ml', '{"type":"text"}');
        $form->addSubmitButton('OK', $isAdd ? 'Добавить' : 'Сохранить');

        $this->view->headScript()->appendFile("/js/ml.js?t=".time());
        return $form;
    }

    protected function redirectToList(){}



    protected function formMultilang($isAdd){
        $form = new Base_Form();
        $form->setMethod("post");
        $optional = false;
        foreach (TextModel::$LANG as $lang) {
            $form->addTextField($lang, "Название {$lang}")->setRequired(!$optional); // первый язык ru и он обязательный
            $optional = $optional ?: true;
        }
        if($isAdd){
            $form->addSubmitButton('OK', 'Добавить');
        }else{
            $form->addSubmitButton('OK', 'Сохранить');
        }
        return $form;
    }
    protected function processForm($r, $form, $item, $db, $id) {
        if($r->isPost() && $form->isValid($r->getParams())){
            try{
                $db->set($id, $form->getValues());
                $this->redirectToList();
            }catch(Base_ModelException $ex){
                $form->addError($ex->getMessage());
            }
        }else{
            $form->populateObject($item);
        }
    }
*/