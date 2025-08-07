<?php
/** 
* Админка - туры
*/

class AdminVisaController extends Base_AdminController{

	public function preDispatch(){
		parent::preDispatch();
		if(! $this->checkAuth())
			return;
		$this->view->selectMenu = 'admin_visa';
	}

	public function indexAction(){
		$user = $this->checkAuth();
		if(! $user) return;


		$form = $this->formSearch();
		$this->view->form = $form;

		$r = $this->_request;
		$this->view->showForm = $r->getParam('SEARCH');

		$opt = (object)[
			'sort'=>'ctime desc', 
			'limit' => 50,
			'offset' => intval($r->getParam('offset')),
		];

		if(! $r->getParam('RESET') && $form->isValid($r->getParams())){
			$vals = $form->getValues();
			foreach($vals as $k => $v){
				if($v != '')
					$opt->$k = $v;
			}
		}
		
		$model = $this->model()->visa();
		$count = $model->getCount($opt);
		$list = $model->getList($opt);
		$model->joinKeys($list);
		
		$this->view->list = $list;
		$this->view->count = $count;
		$this->view->visaPrice = $this->model()->visa()->getVisaPrice();
		$last = $opt->offset + count($list);
		if($last < $count){
			$query = $r->getQuery();
			$query['offset'] = $last;
			$this->view->urlNext = $this->createUrl('admin_visas',[], $query);
		}
	}

	private function formSearch(){
		$form = new Base_Form();
		$form->setMethod("get");
		$status = [''=>''] + VisaModel::getStatuses();
		$form->addSelect('status', 'Статус заявки', $status)->setRequired(false);
		$sort = array(
			'ctime desc' => 'созданные недавно', 
			'ctime asc'  => 'созданные давно', 
		);
		$form->addSelect('sort', 'Сортировка', $sort)->setRequired(false);
		
		$form->addSubmitButton('SEARCH', 'Поиск');
		$form->addSubmitButton('RESET', 'Сброс', 'btn-default');
		return $form;
	}




	public function viewAction(){
		$user = $this->checkAuth();
		if(! $user) return;


		$r = $this->_request;
		$id = $r->getParam('id');
		$visa = $this->model()->visa()->get($id);		
		if(empty($visa))
			return;
		$this->view->visa = $visa;
		$this->view->forms = $this->model()->visa()->getVisaForms($id);
		$this->view->order = $this->model()->order()->get($id);		
	}

	public function completeAction(){
		$user = $this->checkAuth();
		if(! $user) return;

		$r = $this->_request;
		$id = $r->getParam('id');
		try{
			$this->model()->visa()->setComplete($id);	
			$this->redirectTo('admin_visa', ['id'=>$id]);
		}catch(Base_ModelException $ex){
			$this->view->id = $id;
		}
	}

	

}
