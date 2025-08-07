<?php
/** 
* Админка - категория отеля
*/
class StarController extends Base_AdminDictController{

	/*
	public function preDispatch(){
		parent::preDispatch();
		if(! $this->checkAuth())
			return;
	}

    protected function redirectToList(){
		$this->redirectTo('admin_acmd');
	}
	*/


	protected function getDictRoute(){
		return 'admin_acmd';
	}
    protected function getDictModel(){
    	return  $this->model()->star();
    }



	public function addAction(){
		$r = $this->_request;
		$id = $r->getParam('id');
		if(empty($id))
			return $this->redirectToList();

		$acmd = $this->model()->acmd()->get($id);
		if(empty($acmd))
			return $this->redirectToList();
		$this->view->acmd = $acmd;

		$form = $this->createMultilangForm();
        $form->addSubmitButton('OK', 'Добавить');

		$this->view->form = $form;
		 $r = $this->_request;
        if($r->isPost() && $form->isValid($r->getParams())){
            try{
                $vals = $form->getValues();
				$vals['acmd'] = $acmd->id;

                $this->getDictModel()->add($vals);
                $this->redirectToList();
            }catch(Base_ModelException $ex){
                $form->addError($ex->getMessage());
            }
        }
	}
	/*
	public function editAction(){
		$r = $this->_request;
		$id = $r->getParam('id');
		if(empty($id))
			return $this->redirectToList();

		$db = $this->model()->star();
		$item = $db->get($id);
		if(empty($item))
			return $this->redirectToList();

		$this->view->acmd =  $this->model()->acmd()->get($item->acmd);

		$form = $this->formMultilang(false);
        $this->processForm($r, $form, $item->name, $db, $id);
		$this->view->form = $form;
		$this->view->item = $item;
	}
	*/

	public function editAction(){
		parent::editAction();
		$id = $this->_request->getParam('id');
		$star = $this->model()->star()->get($id);
		$this->view->acmd =  $this->model()->acmd()->get($star->acmd);
	}


}
