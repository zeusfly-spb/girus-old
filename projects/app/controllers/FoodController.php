<?php
/** 
* Админка - питание
*/
class FoodController extends Base_AdminDictController{
	protected function getDictRoute(){
		return 'admin_food';
	}
    protected function getDictModel(){
    	return  $this->model()->food();
    }
    protected function createMultilangForm(){
    	$form = parent::createMultilangForm();
    	$form->addTextField('code', 'Сокращение');
    	return $form;
    }
  

/*

	public function preDispatch(){
		parent::preDispatch();
		if(! $this->checkAuth())
			return;
		$this->view->selectMenu = 'admin_food';
	}

	public function indexAction(){
		$this->view->list = $this->model()->food()->getListMultilang();
	}

	protected function redirectToList(){
		$this->redirectTo('admin_food');
	}

	public function addAction(){
		$form = $this->form(true);	
		$this->view->form = $form;
		$r = $this->_request;
		if($r->isPost() && $form->isValid($r->getParams())){
			try{
				$this->model()->food()->add($form->getValues());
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
		$db = $this->model()->food();
		$item = $db->get($id);
		if(empty($item))
			return $this->redirectToList();

		$form = $this->form(false);
        $item->name->code = $item->code;
        $this->processForm($r, $form, $item->name, $db, $id);
		$this->view->form = $form;
		$this->view->item = $item;
	}

	private function form($isAdd){
		$form = new Base_Form();
		$form->setMethod("post");
		$form->addTextField('code', 'Сокращение');
        $optional = false;
        foreach (TextModel::$LANG as $lang) {
            $form->addTextField($lang, "Название {$lang}")->setRequired(!$optional);
            $optional = $optional ?: true;
        }
		if($isAdd){
			$form->addSubmitButton('OK', 'Добавить');
		}else{
			$form->addSubmitButton('OK', 'Сохранить');
		}
		return $form;
	}
*/
}



