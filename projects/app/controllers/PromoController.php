<?php
/** 
* Админка - страны
*/
class PromoController extends Base_AdminController{

	public function preDispatch(){
		parent::preDispatch();
		if(! $this->checkAuth())
			return;
		$this->view->selectMenu = 'admin_promo';
	}

	public function indexAction(){
		$this->view->list = $this->model()->promo()->getList();
	}

    protected function redirectToList(){
		$this->redirectTo('admin_promo');
	}

	public function addAction(){
		$form = $this->form(true);	
		$this->view->form = $form;
		$r = $this->_request;
		if($r->isPost() && $form->isValid($r->getParams())){
			try{
				$vals = $form->getValues();
				$this->model()->promo()->add($vals);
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
		$db = $this->model()->promo();
		$item = $db->get($id);
		if(empty($item))
			return $this->redirectToList();

		$form = $this->form(false);	
		if($r->isPost() && $form->isValid($r->getParams())){
			try{
				$vals = $form->getValues();
				$db->set($id, $vals);
				$this->redirectToList();
			}catch(Base_ModelException $ex){
				$form->addError($ex->getMessage());
			}
		}else{
			$form->populateObject($item);
			if($item->count ==  PromoModel::UNLIMITED)
				$form->count->setValue('');
			if(! empty($item->expired))
				$form->expired->setValue($this->datetime()->date_db2ui($item->expired));
			$form->value->setValue($item->_value);
		}
		$this->view->form = $form;
		$this->view->item = $item;


	}

	private function form($isAdd){
		$form = new Base_Form();
		$form->setMethod("post");
		
		if($isAdd)
			$form->addTextField('id', 'Код');
		$form->addSelect('status', 'Статус', PromoModel::$STATUS);

		$percent = ['0'=>'фиксированная сумма, ₽', '1'=>'процент от общей суммы'];


		$form->addSelect('percent', 'Тип скидки', $percent);
		$form->addTextField('value', 'Величина скидки');

		$form->addSelect('service_type', 'Действует на', PromoModel::$SERVICE);

		$e = $form->addDateField('expired', 'Срок действия');
		$e->setDescription('Если срок не ограничен, оставьте это поле пустым');
		$e->setRequired(false);

		$e = $form->addTextField('count', 'Лимит (сколько раз может быть использован)');
		$e->setDescription('Если это количество не ограничено, оставьте это поле пустым');
		$e->setRequired(false);		


		
		if($isAdd){
			$form->addSubmitButton('OK', 'Добавить');
		}else{
			$form->addSubmitButton('OK', 'Сохранить');
		}
		return $form;
	}

}
