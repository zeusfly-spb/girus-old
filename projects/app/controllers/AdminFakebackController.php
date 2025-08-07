<?php
/** 
* Админка - туры
*/

class AdminFakebackController extends Base_AdminController{

	public function preDispatch(){
		parent::preDispatch();
		if(! $this->checkAuth())
			return;
		$this->view->selectMenu = 'admin_fakeback';
	}

	public function indexAction(){
		
		$user = $this->checkAuth();
		if(! $user) return;
		$r = $this->_request;
		$delete = intval($r->getParam('delete'));
		if($delete)
			$this->model()->fakeback()->drop($delete);
		$opt = (object)[];
		$opt->join = 'tour';
		$this->view->list= $this->model()->fakeback()->getList($opt);

	}

	public function editAction(){
		$user = $this->checkAuth();
		if(! $user) return;
		$this->_helper->viewRenderer('admin-fakeback/index', null, true );

		
		$r = $this->_request;

		$delete = intval($r->getParam('delete'));
		if($delete)
			$this->model()->fakeback()->drop($delete);


		$sid = $r->getParam('id');

		$form = $this->form();	
		
		$r = $this->_request;
		if($r->isPost() && $form->isValid($r->getParams())){
			try{
				$vals = $form->getValues();
				$vals['service'] = $sid;
				$this->model()->fakeback()->add($vals);
				$this->redirectTo('admin_fakeback_edit', ['id'=>$sid]);
				return;
			}catch(Base_ModelException $ex){
				$form->addError($ex->getMessage());
			}
		}
		$this->view->form = $form;





		$model = $this->model()->tour();
		$service = $model->get($sid);
		$model->joinKeys([$service]);
		$this->view->service  = $service;

		


		$opt = (object)['service'=>$sid];
		$this->view->list = $this->model()->fakeback()->getList($opt);

		
	}
	private function form(){
		$form = new Base_Form();
		$form->setMethod("post");

		$max_rating = 5;
		$ratings = [];
		for($i = 1; $i <= $max_rating; $i++)
			$ratings["$i"] =  Base_Talk::talkNumber($i, 'балл', 'балла', 'баллов', null, null, ' ').' из '.$max_rating;
		
		$form->addDateField('date', 'Дата');
		$form->addSelect('rating', 'Оценка', $ratings);
		$form->addTextAreaField('msg','Отзыв');
		$form->addTextField('name', 'ФИО пользователя');
		$form->addSubmitButton('OK', 'Добавить');

		return $form;
	}


}
