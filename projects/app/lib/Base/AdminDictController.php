<?php
/*
 Базовый админский контроллер для редактирования мультиязычных справочников]
*/

abstract class Base_AdminDictController extends Base_AdminController{


    abstract protected function getDictRoute();
    abstract protected function getDictModel();

	protected function getClassifierName() {
		return '';
	}
	protected function getServiceType($item) {
		return '';
	}
    public function preDispatch(){
        parent::preDispatch();
        if(! $this->checkAuth())
            return;
        $this->view->selectMenu = $this->getDictRoute();
    }

    protected function redirectToList(){
        $this->redirectTo($this->getDictRoute());
    }

    public function indexAction(){
        $this->view->list = $this->getDictModel()->getListMultilang();
    }

    public function addAction(){
        $form = $this->createMultilangForm();
        $form->addSubmitButton('OK', 'Добавить');
        $this->view->form = $form;
        $r = $this->_request;
        if($r->isPost() && $form->isValid($r->getParams())){
            try{
                $this->getDictModel()->add($form->getValues());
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
        $db = $this->getDictModel();
        $item = $db->get($id);
        if(empty($item))
            return $this->redirectToList();
        $form = $this->createMultilangForm();
        $form->addSubmitButton('OK', 'Сохранить');
        $r = $this->_request;
        if($r->isPost()){
            if($form->isValid($r->getParams())){
                $db->set($id, $form->getValues());
                $item = $db->get($id);
            }
        }else{
            $this->initMultilangForm($form, $item);
        }
        $this->view->form = $form;
        $this->view->item = $item;
		$cl = $this->getClassifierName();
		if ($cl) {
			$this->view->seoDataLinks = AdminSeoDataController::getSeoClassifierLinks($cl, $this->getServiceType($item), $item->id);
		}
    }

    protected function initMultilangForm($form, $item){
        $form->populateObject($item);
    }


    protected function createMultilangForm(){
        $form = new Base_Form();
        $form->setMethod("post");
        $multilang = json_encode(['langs' => TextModel::$LANG]);
		$form->setAttrib('data-ml', $multilang);
		$e = $form->addStaticField('name', 'Название');
		$e->setAttrib('data-ml', '{"type":"text"}');
        $this->view->headScript()->appendFile("/js/ml.js?t=".time());
        return $form;
    }

}
