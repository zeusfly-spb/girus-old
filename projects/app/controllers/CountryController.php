<?php
/** 
* Админка - страны
*/
class CountryController extends Base_AdminDictController{

	protected function getDictRoute(){
		return 'admin_country';
	}
	protected function getDictModel(){
		return  $this->model()->country();
	}
	protected function createMultilangForm(){
    	$form = parent::createMultilangForm();
    	$form->addCheckbox('visa','Оформление визы разрешено');
    	$form->visa->setChecked(true);
    	return $form;
    }
  


	/*

	public function preDispatch(){
		parent::preDispatch();
		if(! $this->checkAuth())
			return;
		$this->view->selectMenu = 'admin_country';
	}

	public function indexAction(){
		$this->view->list = $this->model()->country()->getList();
	}

    protected function redirectToList(){
		$this->redirectTo('admin_country');
	}

	public function addAction(){
		$form = $this->form(true);	
		$this->view->form = $form;
		$r = $this->_request;
		if($r->isPost() && $form->isValid($r->getParams())){
			try{
				$this->model()->country()->add($form->getValues());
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
		$db = $this->model()->country();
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
		}
		$this->view->form = $form;
		$this->view->item = $item;


	}

	private function form($isAdd){
		$form = new Base_Form();
		$form->setMethod("post");
		
		$form->addTextField('name', 'Название');
		$form->addCheckbox('visa','Оформление визы разрешено');
		if($isAdd){
			$form->addSubmitButton('OK', 'Добавить');
			$form->visa->setChecked(true);
		}else{
			$form->addSubmitButton('OK', 'Сохранить');
		}
		return $form;
	}
	*/

}
