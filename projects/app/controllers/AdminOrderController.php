<?php
/** 
* Админка - туры
*/

class AdminOrderController extends Base_AdminController{

	public function preDispatch(){
		parent::preDispatch();
		if(! $this->checkAuth())
			return;
		$this->view->selectMenu = 'admin_orders';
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
		
		$model = $this->model()->order();
		$count = $model->getCount($opt);
		$list = $model->getList($opt);
		$model->joinKeys($list);
		
		$this->view->list = $list;
		$this->view->count = $count;
		$last = $opt->offset + count($list);
		if($last < $count){
			$query = $r->getQuery();
			$query['offset'] = $last;
			$this->view->urlNext = $this->createUrl('admin_orders',[], $query);
		}
	}

	private function formSearch(){
		$form = new Base_Form();
		$form->setMethod("get");

		$status = [''=>''] + OrderModel::getStatuses();
		$form->addSelect('status', 'Статус заявки', $status)->setRequired(false);

		
		
		// пока так
		$uid = $this->_request->getParam('user');
		if($uid){
			$user = $this->model()->user()->get($uid);
			if($user && $user->type != UserModel::SELLER){
				
				$users = [''=>'', $uid => $user->name];
				$form->addSelect('user', 'Покупатель', $users)->setRequired(false);
			}
		}

		$seller = [''=>''] + $this->model()->user()->getSellersNameMap();
		$form->addSelect('seller', 'Поставщик', $seller)->setRequired(false);

		$types = [''=>''];
		foreach(ServiceModel::getTypes() as $type =>$names)
		 	$types[$type] = $names[0];
		$form->addSelect('service_type', 'Тип услуги', $types)->setRequired(false);

		$form->addTextField('promo', 'Промокод')->setRequired(false);
		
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
			$this->view->id = $id;
		}
	}

	public function voucherAction(){
		$this->setNoRender();
		if(! $this->checkAuth()) return;

		$r = $this->_request;
		$id = $r->getParam('id'); 

		$order = $this->model()->order()->get($id);		
		if(empty($order)) return;
		if($order->status !=  OrderModel::COMPLETED) return;
		if(! ServiceModel::isTrip($order->service_type)) return;

		$service = $this->model()->service()->get($order->service);
        $user = $this->model()->user()->get($order->user);
		$pdf = PdfVaucher::create($order, $user, $service);
		$pdf->out('voucher-'.$order->id.'.pdf');

	}


	

}
