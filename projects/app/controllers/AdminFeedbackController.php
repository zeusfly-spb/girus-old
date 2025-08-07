<?php
/** 
* Админка - туры
*/

class AdminFeedbackController extends Base_AdminController{

	public function preDispatch(){
		parent::preDispatch();
		if(! $this->checkAuth())
			return;
		$this->view->selectMenu = 'admin_feedback';
	}

	public function indexAction(){
		$user = $this->checkAuth();
		if(! $user) return;

		$form = $this->formSearch();
		$this->view->form = $form;

		$r = $this->_request;
		$this->view->showForm = $r->getParam('SEARCH');

		$opt = (object)[
			'join_user' => true,
			'join_order' => true,
			'sort'=>'id asc', 
			'limit' => 10,
			'offset' => intval($r->getParam('offset')),
		];

		if(! $r->getParam('RESET') && $form->isValid($r->getParams())){
			$vals = $form->getValues();
			foreach($vals as $k => $v){
				if($v != '')
					$opt->$k = $v;
			}
		}
		
		$model = $this->model()->feedback();
		$count = $model->getCount($opt);
		$list = $model->getList($opt);
		
		$this->view->list = $list;
		$this->view->count = $count;
		$last = $opt->offset + count($list);
		if($last < $count){
			$query = $r->getQuery();
			$query['offset'] = $last;
			$this->view->urlNext = $this->createUrl('admin_feedback',[], $query);
		}
	}

	private function formSearch(){
		$form = new Base_Form();
		$form->setMethod("get");

		
		//$seller = [''=>''] + $this->model()->user()->getSellersNameMap();
		//$target = [''=>''] + $this->model()->target()->getNameMap();
		//$food = [''=>''] + $this->model()->food()->getNameMap();
		//$star = [''=>''] + $this->model()->star()->getNameMap();

		$status = [''=>''] + FeedbackModel::getStatuses();

		$form->addSelect('status', 'Статус', $status)->setRequired(false);
		/*
		$form->addSelect('seller', 'Поставщик', $seller)->setRequired(false);
		*/
		$sort = array(
			'id desc' => 'добавленные недавно', 
			'id asc'  => 'добавленные давно', 
		);

		$form->addSelect('sort', 'Сортировка', $sort)->setRequired(false);
		
		//$form->addSelect('target', 'Направление', $target)->setRequired(false);
		//$form->addSelect('food', 'Тип питания', $food)->setRequired(false);
		//$form->addSelect('star', 'Категория отеля', $star)->setRequired(false);

		$form->addSubmitButton('SEARCH', 'Поиск');
		$form->addSubmitButton('RESET', 'Сброс', 'btn-default');
		return $form;
	}




	public function statusAction(){
		$user = $this->checkAuth();
		if(! $user) return;

		$r = $this->_request;
		$id = $r->getParam('id');
		$status = $r->getParam('status');
		try{
			$this->model()->feedback()->setStatus($id, $status);	
			$this->redirectTo('admin_feedback', ['id'=>$id]);
		}catch(Base_ModelException $ex){
			$this->view->id = $id;
		}
	}

	public function fakebackAction(){
		echo 'fakelist';
		die('qqqqq');
		$this->setNoRender();
		#$user = $this->checkAuth();
		#if(! $user) return;
		
	}

	public function fakeeditAction(){
		echo 'fakeedit';
		die('qqqqq');
	
		$this->setNoRender();
		#$user = $this->checkAuth();
		#if(! $user) return;
		$r = $this->_request;
		$service = $r->getParam('id');
	}


}
