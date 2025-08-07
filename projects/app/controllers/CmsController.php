<?php
/** 
* Админка - тексты
*/
class CmsController extends Base_AdminController{

	public function preDispatch(){
		parent::preDispatch();
		if(! $this->checkAuth())
			return;
		$this->view->selectMenu = 'admin_cms';
	}

	public function indexAction(){
		$this->view->section = $this->model()->section()->getNameMap();
		$this->view->list = $this->model()->cms()->getList();
	}

    protected function redirectToList(){
		$this->redirectTo('admin_cms');
	}

	public function addAction(){
		$form = $this->form(true);	
		$this->view->form = $form;
		$r = $this->_request;
		if($r->isPost() && $form->isValid($r->getParams())){
			try{
				$this->model()->cms()->add($form->getValues());
				$this->redirectToList();
			}catch(Base_ModelException $ex){
				$form->addError($ex->getMessage());
			}
		}
	}
	
	public function editAction(){
		$r = $this->_request;
		$id = $r->getParam('id');
		if(empty($id))
			return $this->redirectToList();
		$db = $this->model()->cms();
		$item = $db->get($id);
		if(empty($item))
			return $this->redirectToList();

		$form = $this->form(false);	
		if($r->isPost() && $form->isValid($r->getParams())){
			try{
				$db->set($id, $form->getValues());
				$this->redirectToList();
			}catch(Base_ModelException $ex){
				$form->addError($ex->getMessage());
			}
		}else{
			$form->populateObject($item);
			$form->date->setValue($item->_date);
		}
		$this->view->form = $form;
		$this->view->item = $item;


	}

	private function form($isAdd){
		$form = new Base_Form();
		$form->setMethod("post");
		

		$sections = $this->model()->section()->getNameMap();
		$form->addSelect('section', 'Подраздел', $sections);

		$form->addSelect('status', 'Статус', CmsModel::$STATUS);
		$form->addDateField('date', 'Дата');
		$form->addTextField('header', 'Заголовок');
		
		$e = $form->addTextAreaField('teaser','Краткое содержание');
		$e->setAttrib('rows', 3);
		$e->setRequired(false); 

		$e = $form->addTextAreaField('content','Полный текст');
		$e->addFilter(new Base_Filter_CleanMultiline());
		$e->setAttrib('data-htmledit', '{"links":true}');
		$e->setAttrib('rows', 20);


		$e = $form->addStaticField('gallery',  L('my-services-form-gallery'));
		$e->setAttrib('data-medialist', $this->json(['size' => 200]));
		$e->setRequired(false); 


		$form->addSubmitButton('OK', 'Сохранить');

		$this->view->headScript()->appendFile("/js/ckeditor/ckeditor.js");
		$this->view->headLink()->appendStylesheet("/css/media.css".'?t='.time());
		$this->view->headScript()->appendFile("/js/jquery-ui.min.js");
		$this->view->headScript()->appendFile("/js/media.js");

		return $form;
	}

}
