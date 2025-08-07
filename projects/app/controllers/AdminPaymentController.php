<?php
/** 
* Админка - туры
*/

class AdminPaymentController extends Base_AdminController{

	public function preDispatch(){
		parent::preDispatch();
		if(! $this->checkAuth())
			return;
		$this->view->selectMenu = 'admin_payments';
	}

	public function indexAction(){
		$user = $this->checkAuth();
		if(! $user) return;

		$form = $this->formSearch();
		$this->view->form = $form;

		$r = $this->_request;
		$this->view->showForm = $r->getParam('SEARCH');

		$opt = (object)[
			'join_order'=>true,
			'join_user' => true,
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
		
		$model = $this->model()->payment();
		$count = $model->getCount($opt);
		$list = $model->getList($opt);
		//$model->joinKeys($list);
		
		$this->view->list = $list;
		$this->view->count = $count;
		$last = $opt->offset + count($list);
		if($last < $count){
			$query = $r->getQuery();
			$query['offset'] = $last;
			$this->view->urlNext = $this->createUrl('admin_payments',[], $query);
		}
	}

	private function formSearch(){
		$form = new Base_Form();
		$form->setMethod("get");

		$status = [''=>'(все статусы)'] + PaymentModel::getStatuses();
		$form->addSelect('status', 'Статус заявки', $status)->setRequired(false);
		/*
		// пока так
		$uid = $this->_request->getParam('user');
		if($uid){
			$user = $this->model()->user()->get($uid);
			if($user && $user->type != UserModel::SELLER){
				
				$users = [''=>'(все покупатели)', $uid => $user->name];
				$form->addSelect('user', 'Покупатель', $users)->setRequired(false);
			}
		}


		$seller = [''=>'(все поставщики)'] + $this->model()->user()->getSellersNameMap();
		$form->addSelect('seller', 'Поставщик', $seller)->setRequired(false);
		*/
		$sort = array(
			'ctime desc' => 'созданные недавно', 
			'ctime asc'  => 'созданные давно', 
		);
		
		$form->addSelect('sort', 'Сортировка', $sort)->setRequired(false);
		
		$form->addSubmitButton('SEARCH', 'Поиск');
		$form->addSubmitButton('RESET', 'Сброс', 'btn-default');
		return $form;
	}




	public function editAction(){
		$user = $this->checkAuth();
		if(! $user) return;


		$r = $this->_request;
		$id = $r->getParam('id');
		$order = $this->model()->order()->get($id);		
		if(empty($order))
			return;
		$this->view->order = $order;
		$this->view->payments = $this->model()->payment()->getOrderPayments($id);
	}

	public function backAction(){
		$user = $this->checkAuth();
		if(! $user) return;

		$r = $this->_request;
		$id = $r->getParam('id');
		try{
			$this->model()->order()->setBackComplete($id);	
			$this->redirectTo('admin_order', ['id'=>$id]);
		}catch(Base_ModelException $ex){
			$this->view->tour_id = $id;
		}
	}

	

}
