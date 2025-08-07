<?php
/**
* Кабинет, базовый класс с набором общей функциональности
*/
class MyController extends Base_SiteController{

	private $lang;
	protected $userType;

	public function preDispatch(){
		parent::preDispatch();
		$this->authSession = $this->getAuthSession($this->userType);
		$this->view->selectMenu = 'my';
		$this->initLang();
	}

	private function initLang(){
		// определяем язык.из запроса, затем из кук, по умолчанию ru
		$lang = $this->_request->getParam('lang');
		if(empty($lang))
			$lang = $this->_request->getCookie('lang');
		if(empty($lang))
			$lang = 'ru';
		// запоминаем в контроллере
		$this->lang = $lang;
		// запоминаем в куках
		$this->setCookie($this->getDomain(), 'lang', $lang, true);
		// настраиваем роуты
		$router = $this->getFrontController()->getRouter();
		$router->setGlobalParam('lang', $lang);
		// настраиваем тексты
		LCache::getInstance()->setLang($lang);
	}

	protected function setUserType($type){
		$this->userType = $this->view->userType = $type;
		$this->route_my = $type.'_my';
	}

	// установить скрипт вида из папки my
	private function setViewScript($script){
		$this->_helper->viewRenderer('my/'.$script, null, true );
	}

	protected function checkAuth(){
		$user = $this->authSession->user;
		if(!$user){
			$this->_forward('auth');
			return null;
		}
		if($user->status == UserModel::CHECK){
			$this->_forward('wait');
			return null;
		}
		return $user;

	}

	protected function _waitAction(){
		$this->setViewScript('wait');
	}
	protected function _ordersAction(){
		$user = $this->checkAuth();
		if(! $user) return;
		$this->setViewScript('orders');
		$isSeller = ($this->userType == UserModel::SELLER);
		$orders_route = $isSeller ? 'seller_orders' : $user->type.'_my';
		$this->view->selectMenu = $orders_route;


		$opt = (object)[];
		if($isSeller)
			$opt->seller = $user->id;
		else
			$opt->user = $user->id;

		$orders = $this->model()->order()->getList($opt);
		$this->view->orders = $orders;
		$this->view->order_route = $this->userType.'_order';
	}

    protected function _widgetAction(){
        $user = $this->checkAuth();
        if(! $user) return;
        $this->setViewScript('widget');
        $this->view->selectMenu = 'partner_widget';
        $db_user = $this->model()->user()->get($user->id, 'partner');

        $form = new Form();
        $form->method('');
        $form->attr('id', 'form-widget');
        $targets = $this->model()->target()->getList();
        $list = [];
        foreach($targets as $t){
            $list[$t->id] = $t->_name->{TextModel::DEFAULT_LANG};
        }
        $form->hidden('partnerid', $db_user->code);
        $form->select('type', L('my-widget-type'),
            [
                ServiceModel::EXCURSION => L('my-widget-excursion'),
                ServiceModel::TOUR => L('my-widget-tour'),
                ServiceModel::ANY => L('my-widget-exctour')
            ],
            ServiceModel::TOUR);
        $form->select('target',  L('my-widget-target'), $list, array_keys($list)[4])->attr('multiple', true);
        $form->select('block_count',  L('my-widget-blockcount'),
            [1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5], 3);
        $form->text('img_width', L('my-widget-imgwidth'), '200');
        $form->text('info_width', L('my-widget-infowidth'), '300');
        $form->text('header_color', L('my-widget-headercolor'), '#D9001B')->attr('class', 'pick-a-color');
        $form->text('link_color', L('my-widget-linkcolor'), '#D9001B')->attr('class', 'pick-a-color');
        $form->text('button_color', L('my-widget-buttoncolor'), 'rgba(217, 0, 27, 1)')->attr('class', 'pick-a-color');
        $form->text('button_text_color', L('my-widget-buttontextcolor'), '#FFFFFF')->attr('class', 'pick-a-color');
        $form->select('layout',  L('my-widget-layout'),
            [
                'vertical' => L('my-widget-vertical'),
                'horizontal' => L('my-widget-horizontal')
            ], 'horizontal');
        $form->submit('generate', L('my-widget-generate'));
        $this->view->form = $form;
    }

	protected function _orderAction(){
		$user = $this->checkAuth();
		if(! $user) return;

		$this->setViewScript('order');
		$isSeller = ($this->userType == UserModel::SELLER);
		$this->view->isSeller  = $isSeller;

		$orders_route = $isSeller ? 'seller_orders' : $user->type.'_my';

		$this->view->selectMenu = $orders_route;
		$this->view->route_orders = $orders_route;

		$r = $this->_request;
		$id = $r->getParam('id');
		$order = $this->model()->order()->get($id);
		if(empty($order))
			return;
		$owner = $isSeller ? $order->seller : $order->user;
		if($user->id != $owner)
			return;




		// платежи
		$modelpay = $this->model()->payment();
		$payments = $modelpay->getOrderPayments($id);
		// есть незавершенные платежи?
		$noncomplete = false;
		foreach($payments as $p)
			if($p->status == PaymentModel::STARTED){
				$noncomplete = true;
				break;
			}
		// если есть, обновляем статусы
		if($noncomplete){
			$changed = $modelpay->checkPaymentsStatus($id);
			if($changed){
				$order = $this->model()->order()->get($id);
				$payments = $modelpay->getOrderPayments($id);
			}
		}
		$this->view->order = $order;
		$this->view->payments = $payments;

		// уведомления
		$ps = intval($r->getParam('ps'));
		$pf = intval($r->getParam('pf'));
		if($ps || $pf){
			$show = (object)['success'=> $ps ? true : false];
			$pid = $ps ? $ps : $pf;
			foreach($payments as $p)
				if($p->id == $pid){
					$show->pay = $p;
					$this->view->showpay = $show;
					break;
				}
		}





		// сколько можно заплатить: стоимость - оплачено - незавершенные
		$waitPay = 0;
		foreach($payments as $p)
			if($p->status == PaymentModel::STARTED)
				$waitPay += $p->value;
		$this->view->waitPay = $waitPay;





		$uh = $this->urlHelper();
		if($isSeller){
			// todo признак обработан ????
			if($order->status == OrderModel::COMPLETED){
				$order->_user = $this->model()->user()->get($order->user);
			}


		}else{

			$urlCancel = $uh->url(['id' => $id], $user->type.'_order_cancel');




			switch($order->status) {
				case OrderModel::BOOKED:
					$this->view->urlCancel = $urlCancel;
					$this->view->urlPayment = $uh->url(
						['id' => $id],
						$user->type.'_order_payment'
					);
					$this->view->formPromo = $this->createFormPromo($order);
					break;
				case OrderModel::COMPLETED:
					$this->view->urlCancel = $urlCancel;
					if(ServiceModel::isTrip($order->service_type))
						$this->view->urlVoucher = $uh->url(
							['id' => $id],
							$user->type.'_order_voucher'
						);
					break;
			}
			// виза есть или возможно оформление
			$this->view->visaPrice = $this->getVisaPrice();

		}

		// переписка по заказу
		$form = new Base_Form();
		$form->setMethod("post");
		$e = $form->addTextAreaField('msg', L('my-orders-messages-input'));
		$e->addFilter(new Base_Filter_CleanMultiline());
		$form->addSubmitButton('SEND', L('my-orders-messages-button'));
		// отправка сообщения
		if($r->isPost() && $r->getParam('SEND') && $form->isValid($r->getParams())){
			$msg = $form->msg->getValue();
			$author = $isSeller ? OrderMsgModel::SELLER : OrderMsgModel::USER;
			$id_sent = $this->model()->orderMsg()->addMessage($id, $msg, $author);
			$order_route = $user->type.'_order';
			$order_url = $uh->url(['id' => $id], $order_route);
			$this->_redirect($order_url.'#msg'.$id_sent, array('exit' => true));
			return;
		}
		$this->view->msgForm = $form;


		// список сообщений
		$list = $this->model()->orderMsg()->getOrderMessages($id);
		$unread = [];
		foreach($list as $l){
			if($l->author == OrderMsgModel::SELLER)
				$l->_author	= $isSeller ? 'me' : 'seller';
			else
				$l->_author	= $isSeller ? 'user' : 'me';
			$l->_unread = empty($l->rtime) && $l->_author != 'me';
			if($l->_unread)
				$unread[] = $l->id;
		}
		$this->view->msgList = $list;
		$visit_route = $user->type.'_order_visit';
		$visit_url = $uh->url(['id' => $id], $visit_route);
		$this->view->msgRead = $visit_url .'?read='.implode('-', $unread);

		return $order;

	}

	private function createFormPromo($order){
		if($order->status != OrderModel::BOOKED) return null;
		if($order->promo != null) return null;
		if($order->pay != 0) return null;

		$url = $this->urlHelper()->url(['id' => $order->id], $this->userType.'_order_promo');
		$code = $this->_request->getParam('promo');
		$code = htmlentities($code);
		$promo = '<form method="POST" class="promo-form" action="'.$url.'">';
		$promo .= '<div class="input-group">';
		$promo .= '<input type="text" name="promo" value="'.$code.'" class="form-control" ';
		$promo .= 'placeholder="'.LS('my-promo-code').'">';
		$promo .= '<span class="input-group-btn">';
		$promo .= '<button class="btn btn-primary">';
		$promo .= LS('form-button-apply');
		$promo .= '</button>';
		$promo .= '</span></div></form>';

		return $promo;
	}


	protected function _promoAction(){


		$user = $this->checkAuth();
		if(! $user) return;
		if($this->userType == UserModel::SELLER)
			return $this->redirectToOrder($id);
		$r = $this->_request;
		$id = $r->getParam('id');
		$order = $this->model()->order()->get($id);
		if(empty($order))
			return $this->redirectToOrder($id);
		if($user->id != $order->user)
			return $this->redirectToOrder($id);
		$form = $this->createFormPromo($order);
		if(empty($form))
			return $this->redirectToOrder($id);

		$this->setViewScript('promo');

		$promo = $r->getParam('promo');
		$promo = trim($promo);

		try{
			if(empty($promo))
				throw new Base_ModelException(L('my-promo-required'));
			$res = $this->model()->order()->applyPromo($id, $promo);
			$this->view->success = $res;
		}catch(Base_ModelException $ex){
			$this->view->error = $ex->getMessage();
			$this->view->formPromo = $this->createFormPromo($order);
		}
		$this->view->urlOrder = $this->urlHelper()
			->url(['id' => $id], $this->userType.'_order');
		$this->view->selectMenu =  $this->userType.'_my';;
	}


	public function _visitAction(){
		$this->setNoRender();
		$user = $this->checkAuth();
		if(! $user) return;
		$isSeller = ($this->userType == UserModel::SELLER);

		$r = $this->_request;
		$id = $r->getParam('id');

		$order = $this->model()->order()->get($id);
		if(empty($order))
			return;
		if($user->id != ($isSeller  ? $order->seller : $order->user))
			return;

		$read = $r->getParam('read');
		if(! preg_match('/^\d+(-\d+)*$/', $read))
			return;
		$read = explode('-', $read);
		$reader = $isSeller ? OrderMsgModel::SELLER : OrderMsgModel::USER;
		$this->model()->orderMsg()->setRead($reader, $id, $read);
		echo 'ok';

	}


	public function _cancelAction(){
		$user = $this->checkAuth();
		if(! $user) return;
		$r = $this->_request;
		$id = $r->getParam('id');
		$this->setNoRender();
		$this->model()->order()->cancelClient($id, $user->id);
		$this->redirectTo($user->type.'_order', ['id' => $id]);
	}

	protected function _voucherAction(){
		$this->setNoRender();
		$user = $this->checkAuth();
		if(! $user) return;
		if($this->userType == UserModel::SELLER) return;

		$r = $this->_request;
		$id = $r->getParam('id');

		$order = $this->model()->order()->get($id);
		if(empty($order)) return;
		if($user->id != $order->user) return;
		if($order->status !=  OrderModel::COMPLETED) return;
		if(! ServiceModel::isTrip($order->service_type)) return;
        $service = $this->model()->service()->get($order->service);



		$pdf = PdfVaucher::create($order, $user, $service);
		$pdf->out('voucher-'.$order->id.'.pdf');

	}


	private function getUserAndOrder(){
		$user = $this->checkAuth();
		if(! $user) return null;

		$r = $this->_request;
		$id = intval($r->getParam('id'));
		if(empty($id)){
			$this->redirectToOrders();
			return null;
		}
		$order = $this->model()->order()->get($id);
		if(empty($order) || $order->user != $user->id){
			$this->redirectToOrders();
			return null;
		}
		return [$user, $order];
	}



	public function _paymentAction(){
		$this->setNoRender();
		try{
			$result = $this->getUserAndOrder();
			if(empty($result)) throw new Exception();
			list($user, $order) = $result;
			$r = $this->_request;
			$sum = intval($r->getParam('sum'));
			if($sum <= 0) throw new Exception();

			$paymodel = $this->model()->payment();
			$site = $this->getSiteUrl();
			$uh = $this->urlHelper();

			$return_url = $site.$uh->url(['id' => $order->id],  $user->type.'_order');
			$notify_url = $site.$uh->url([], 'pay_pay');
			$res = $paymodel
				->startPaymentOrder($user, $order, $sum, $return_url, $notify_url);
		}catch(Exception $ex){
			$res = (object)['error'=>true, 'debug'=>"$ex"];
		}
		if(! $this->config()->isTest)
			unset($res->debug);
		echo json_encode($res);
	}

	public function _paybackAction(){
		$res = $this->getUserAndOrder();
		if(empty($res)) return;
		list($user, $order) = $res;
		$id = $order->id;
		$this->setNoRender();
		try{
			$this->model()->payment()->checkPaymentsStatus($id);
		}catch(Exception $ignore){
		}
		$this->redirectToOrder($id);

	}




	protected function _msgAction(){
		$user = $this->checkAuth();
		if(! $user) return;

		$this->setViewScript('msg');


		$r = $this->_request;
		$read = $r->getParam('read');
		if(preg_match('/^\d+(-\d+)*$/', $read)){
			$this->setNoRender();
			$ids = explode('-', $read);
			$this->model()->msg()->setUserRead($user->id, $ids);
			echo 'ok';
			return;
		}

		$url_msg = $this->urlHelper()->url([], $this->userType.'_msg');

		$form = new Form();
		$form->method("post");
		$form->textarea('msg',  L('my-msg-input'))->required();
		$form->submit('SEND', L('my-msg-button'));


		if($r->isPost() && $form->validate($r->getParams())){
			$msg = $form->get('msg')->value();

			$id_sent = $this->model()->msg()->addUserMessage($user->id, $msg);
			$this->_redirect($url_msg.'#'.$id_sent, array('exit' => true));
			return;
		}
		$this->view->form = $form;


		// получаем список сообщений до этого момента
		$opt = (object)[
			'user' => $user->id,
			'sort'=>'ctime desc',
			'limit' => 1000,
		];
		$list =  $this->model()->msg()->getList($opt);
		$this->view->list = $list;
		$unread = [];
		foreach($list as $l)
			if($l->author == MsgModel::ADMIN && empty($l->rtime))
				$unread[] = $l->id;
		if(! empty($unread))
			$this->view->msgRead = $url_msg.'?read='.implode('-', $unread);

	}


	// профиль
	protected function _profileAction(){
		$this->setViewScript('profile');
		$user = $this->checkAuth();
		if(! $user)
			return;
		$forms = (object)[
			'profile'=> AuthFormBuilder::profile(),
			'password' => AuthFormBuilder::password(),
		];

		$r = $this->_request;
		$model = $this->model()->user();

		if($r->isPost() && $r->getParam('PROFILE')){
			if($forms->profile->validate($r->getParams())){
				$data = $forms->profile->values();
				$model->saveProfile($user->id, $data);
				$this->auth->seller->user = $model->get($user->id);
			}
		}else{
			$forms->profile->values($user);
		}
		if($r->isPost() && $r->getParam('PASSWORD')){
			if($forms->password->validate($r->getParams())){
				$data = $forms->password->values();
				$password = $data['password'];
				if($data['password2'] === $password)
					$model->changePassword($user->id, $password);
				else
					$forms->password->error(L('auth-error-password2'));
			}
		}
		/*
		$forms->org= AuthFormBuilder::org();
		if($r->isPost() && $r->getParam('ORG')){
			if($forms->org->isValid($r->getParams())){
				$data = $forms->org->getValues();
				$model->saveOrg($user->type, $user->id, $data);
			}
		}else{
			$partner = $model->getPartner($user->id);
		}
		*/
		if($this->userType != UserModel::CLIENT)
			$this->view->org = $model->getPartner($user->id);

		$this->view->forms = $forms;
	}


	// логаут
	protected function _logoutAction(){
		$this->authSession->user = null;
		$this->setNoRender();
		$this->goLocation('default');
	}

	// вход, регистраиця, восстановление пароля
	public function authAction(){

		// авторизован - отправляем в личный кабинет
		if( $this->authSession->user){
			$this->_forward('index');
			return;
		}
		$this->setViewScript('auth');
		$r = $this->_request;


		$forms = AuthFormBuilder::auth($this->userType);

		if($this->userType != UserModel::SELLER){
			$order = $r->getParam('order');
			if(! empty($order)){
				$this->view->order = $order;
				$forms->login->get('order')->value($order);
				$forms->register->get('order')->value($order);
				$forms->restore->get('order')->value($order);
			}
		}
		$model = $this->authSession->model();

		if($r->isPost()){
			if($r->getParam('LOGIN')){
				if($forms->login->validate($r->getParams()))
					try{
						$data = $forms->login->values();
						// проверяем по базе
						$user = $model->login($data['email'], $data['password']);
						// начинаем сессию и редирект в кабинет
						$this->authSession->user = $user;
						$this->setNoRender();
						if ($r instanceof Zend_Controller_Request_Http) {
							$backUrl = $r->getQuery("back");
							if ($backUrl) {
								$this->goLocationByUrl($backUrl);
								return;
							}
						}
						$this->goLocation($this->route_my);
						return;
					}catch(Base_AuthException $ex){
						$forms->login->error($ex->getMessage());
					}
				$this->view->mode = 'LOGIN';

			}else if($r->getParam('REGISTER')){
				if($forms->register->validate($r->getParams()))
					try{
						$data = (object)$forms->register->values();
						$token = $model->registerStart($data);
						$email = $data->email;
						$this->view->message = L('auth-register-message');
						//$this->testShowToken($token);
						return;
					}catch(Base_AuthException $ex){
						$forms->register->error($ex->getMessage());
					}
				$this->view->mode = 'REGISTER';

			}else if($r->getParam('RESTORE')){
			 	if($forms->restore->validate($r->getParams()))
					try{
						$data = (object)$forms->restore->values();
						$token = $model->restoreStart($data);
						$email = $data->email;
						$this->view->message = L('auth-restore-message');
						//$this->testShowToken($token);
						return;
					}catch(Base_AuthException $ex){
						$forms->restore->error($ex->getMessage());
					}
				$this->view->mode = 'RESTORE';
			}
		}
		$this->view->authForms = $forms;
	}




	private function redirectToOrder($id){
		$route = $this->userType.'_order';
		$this->redirectTo($route, ['id' => $id]);
	}
	private function redirectToOrders(){
		$route = $isSeller ? 'seller_orders' : $user->type.'_my';
		$this->redirectTo($route, []);
	}



	private function getVisaPrice(){
		return (object)[
			'eur' => VisaModel::VISA_PRICE_EUR,
			'rub' => $this->model()->visa()->getVisaPrice()
		];
	}




	protected function _addvisaAction(){
		$this->setViewScript('addvisa');
		$user = $this->checkAuth();
		if(! $user)
			return;
		if($this->userType == UserModel::SELLER){
			$this->redirectToOrder($id);
			return;
		}

		$r = $this->_request;
		$id = $r->getParam('id');
		$order = $this->model()->order()->get($id);
		if(empty($order) || $user->id != $order->user || ! $order->isCanVisaOrder){
			$this->redirectToOrder($id);
			return;
		}
		if($r->isPost()){
			$vlist = json_decode($r->getParam('data'));
			if( ! empty($vlist) && is_array($vlist)){
				// todo проверить получше!
				// сохраняем данные и редирект на страницу заказа
				$this->model()->visa()->addVisa($order->id, $vlist);
				$this->redirectToOrder($id);
				return;
			}
		}
		$this->view->order = $order;
		$this->view->country = $this->model()->country()->getList();
		$this->view->visaPrice = $this->getVisaPrice();

	}

	// получить заказ текущего покупателя/партнера с оформленными визовыми анкетами
	// возвращает заказ или null
	private function getVisaOrder(){
		$user = $this->checkAuth();
		if(! $user)
			return null;
		if($this->userType == UserModel::SELLER){
			$this->redirectToOrder($id);
			return null;
		}
		$r = $this->_request;
		$id = $r->getParam('id');
		$order = $this->model()->order()->get($id);
		if(empty($order) || $user->id != $order->user || ! $order->visa){
			$this->redirectToOrder($id);
			return null;
		}
		return $order;
	}

	protected function _visaAction(){
		$this->setViewScript('visa');
		$order = $this->getVisaOrder();
		if($order){
			$this->view->order = $order;
			$this->view->visa = $this->model()->visa()->getVisaForms($order->id);
		}
	}

	protected function _cancelvisaAction(){
		$this->setNoRender();
		$order = $this->getVisaOrder();
		if($order && $order->visa && $order->visa->status == VisaModel::READY)
			try{
				$this->model()->visa()->removeVisa($order->id);
			}catch(Base_ModelException $ignore){
			}
		$this->redirectToOrder($order->id);

	}



}
