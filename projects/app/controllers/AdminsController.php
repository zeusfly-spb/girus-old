<?php
/** 
* Админка - администраторы
*/
class AdminsController extends Base_AdminController{


	public function preDispatch(){
		parent::preDispatch();
		if(! $this->checkAuth())
			return;
		if($this->view->auth->user->role == 0){
			$this->_forward('notfound', 'admin');
			return;
		}
		$this->view->selectMenu = 'admin_admin';
	}

	public function indexAction(){
		$this->view->list = $this->model()->admin()->getList();
	}

	protected function redirectToList(){
		$url = $this->urlHelper()->url([], 'admin_admin');
		$this->_redirect($url);
	}

	public function addAction(){
		$form = $this->form(true);	
		$this->view->form = $form;
		
		$r = $this->_request;
		if($r->isPost() && $form->isValid($r->getParams())){
			$id = $this->model()->admin()->add($form->getValues());
			$url = $this->urlHelper()->url(['id' => $id], 'admin_admin_edit');
			$this->_redirect($url);
		}
	}

	public function editAction(){
		$r = $this->_request;
		$id = $r->getParam('id');
		if(empty($id))
			return $this->redirectToList();
		$db = $this->model()->admin();
		$item = $db->get($id);
		if(empty($item))
			return $this->redirectToList();


		$form = $this->form(false);	
		
		if($r->isPost() && $form->isValid($r->getParams())){
			$db->set($id, $form->getValues());
			$item = $db->get($id);
		}else{
			$form->populateObject($item);
		}
		$this->view->form = $form;
		$this->view->item = $item;
	}

	public function resetAction(){
		$r = $this->_request;
		$id = $r->getParam('id');
		if(empty($id))
			return;
		$db = $this->model()->admin();
		$item = $db->get($id);
		if(empty($item))
			return;
		$db->resetPassword($id);
		$url = $this->urlHelper()->url(['id' => $id], 'admin_admin_edit');
		$this->_redirect($url);
			
	}

	private function form($isAdd){
		$form = new Base_Form();
		$form->setMethod("post");
		$form->addCheckbox('status','Включить доступ');
		$form->addCheckbox('role','Управление администраторами');
		$form->addTextField('login', 'Логин для входа');
		$form->addTextField('name', 'Фамилия, имя');
		
		if($isAdd){
			$form->addSubmitButton('OK', 'Добавить');
			$form->status->setChecked(true);
		}else{
			$form->addSubmitButton('OK', 'Сохранить');
			//$form->addSubmitButton('DROP', 'Удалить', '');
		}
		$this->view->headScript()->appendFile("/js/media.js");
		return $form;
	}

}
