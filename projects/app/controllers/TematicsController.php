<?php
/**
* Админка - тематики
*/
class TematicsController extends Base_AdminController{

	public function preDispatch(){
		parent::preDispatch();
		if(! $this->checkAuth())
			return;
		$this->view->selectMenu = 'admin_tematics';
	}

	public function indexAction(){
		$type = $this->_request->getParam('type');
		if(! TematicsModel::isValidType($type))
			$type = TematicsModel::TOUR;

		$this->view->type = $type;
		$this->view->types = TematicsModel::getTypes();

		$model = $this->model()->tematics();
		$opt = (object)['service_type' => $type];
		$list = $model->getList($opt);
		$model->joinCategory($list);
		$this->view->list = $list;


	}

	protected function redirectToList($type = TematicsModel::TOUR){
		$this->redirectTo('admin_tematics_type', ['type'=> $type]);
	}

	public function addAction(){
		$r = $this->_request;
		$type = $r->getParam('type');
		$this->view->type = $type;
		$this->view->type_name = TematicsModel::getTypeName($type);


		$form = $this->form(true, $type);
		$this->view->form = $form;

		if($r->isPost() && $form->isValid($r->getParams())){
			try{
				$vals = $form->getValues();
				$vals['service_type'] = $type;
				$this->model()->tematics()->addTematics($vals);
				$this->redirectToList($type);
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
		$db = $this->model()->tematics();
		$item = $db->get($id);
		if(empty($item))
			return $this->redirectToList();
		$db->joinCategory([$item]);

		$this->view->type = $item->service_type;
		$this->view->type_name = $item->_service_type;



		$form = $this->form(false, $item->service_type);
		if($r->isPost() && $form->isValid($r->getParams())){
			try{
				$vals = $form->getValues();

				$db->upadateTematics($id, $vals);
				$item = $db->get($id);
				$db->joinCategory([$item]);
			}catch(Base_ModelException $ex){
				$form->addError($ex->getMessage());
			}
		}else{
			$form->populateObject($item);
			$ids = [];
			foreach($item->_category as $c)
				$ids[] = $c->id;
			$form->category->setValue(json_encode($ids));
		}

		$this->view->form = $form;
		$this->view->item = $item;
		$this->view->seoDataLinks = AdminSeoDataController::getSeoClassifierLinks(
			ClassifierModel::TEMATICS,
			$item->service_type.'s',
			$item->id,
		);
	}

	private function form($isAdd, $service_type){
		$form = new Base_Form();
		$form->setMethod("post");

        $multilang = json_encode(['langs' => TextModel::$LANG]);
		$form->setAttrib('data-ml', $multilang);
		$this->view->headScript()->appendFile("/js/ml.js?t=".time());


		$e = $form->addStaticField('name', 'Название');
		$e->setAttrib('data-ml', '{"type":"text"}');

		$opt = (object)['service_type' => $service_type];
		$list = $this->model()->category()->getList($opt);
		//echo "<pre>";print_r($list); die();
		$cats = [];
		foreach ($list as $l){
			$cats[] =(object)['id' => $l->id, 'name' => $l->_name->default];
		}


		$e = $form->addStaticField('category', 'В категориях:');
		$e->setAttrib('data-list', $this->json(['values'=>$cats]));
		$form->addSubmitButton('OK', $isAdd ? 'Добавить' : 'Сохранить');
		return $form;
	}

}
