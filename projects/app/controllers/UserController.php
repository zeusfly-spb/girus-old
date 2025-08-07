<?php

/**
* Управление пользователями.
*/
class UserController extends Base_AdminController{

	public function preDispatch(){
		parent::preDispatch();
		if(! $this->checkAuth())
			return;

		$type = $this->_request->getParam('type');
		$title = [
			UserModel::CLIENT  => 'Покупатели',
			UserModel::PARTNER => 'Партнеры',
			UserModel::SELLER  => 'Поставщики',
		];
		if(! isset($title[$type]))
			throw new Exeption();

		$this->user_type  = $type;
		$this->route_list = 'admin_'.$type;
		$this->route_user = 'admin_'.$type.'_view';
		$this->route_status = 'admin_'.$type.'_status';

		$this->view->type = $type;
		$this->view->title = $title[$type];
		$this->view->selectMenu = $this->route_list;
		$this->view->route_list = $this->route_list;
		$this->view->route_user = $this->route_user;
		$this->view->route_status = $this->route_status;

	}

	public function indexAction(){
		$type = $this->user_type;

		$form = $this->formSearch();
		$this->view->form = $form;
		$r = $this->_request;
		$this->view->showForm = $r->getParam('SEARCH');

		$opt = (object)[
			'type' => $type,
			'sort'=>'ctime desc',
			'limit' => 100,
			'offset' => intval($r->getParam('offset')),
		];
		if($type ==  UserModel::SELLER){
			$opt->join_seller = true;
			$opt->join_service_stat = true;
		}
		if($type ==  UserModel::PARTNER)
			$opt->join_partner = true;

		if(! $r->getParam('RESET') && $form->isValid($r->getParams())){
			$vals = $form->getValues();
			foreach($vals as $k => $v){
				$v = trim($v);
				if($v != '')
					$opt->$k = $v;
			}
		}

		$model =  $this->model()->user();
		$list = $model->getList($opt);
		$count = $model->getCount($opt);
		$this->view->list = $list;
		$this->view->count = $count;
		$last = $opt->offset + count($list);
		if($last < $count){
			$query = $r->getQuery();
			$query['offset'] = $last;
			$this->view->urlNext = $this->createUrl($this->route_list ,[], $query);
		}
	}

	private function formSearch(){
		$model = $this->model();

		$sort = array(
			'ctime desc' => 'Недавно зарегистрированные',
			'ctime asc'  => 'Давно зарегистрированные',
			'name asc' => 'ФИО',
			'email asc' => 'email',
		);
		$msg = array(
			'' => '',
			'unread' => 'Есть непрочитанные',
			'any'    => 'Есть переписка',
		);
		$form = new Base_Form();
		$form->setMethod("get");
		$list = [''=>''] + UserModel::getStatuses($this->user_type);
		$form->addSelect('status', 'Статус', $list)->setRequired(false);
		$form->addSelect('msg', 'Сообщения', $msg)->setRequired(false);
		$form->addTextField('search', 'Имя, email или телефон (первые символы)')->setRequired(false);

		$form->addSelect('sort', 'Сортировка', $sort)->setRequired(false);
		$form->addSubmitButton('SEARCH', 'Поиск');
		$form->addSubmitButton('RESET', 'Сброс', 'btn-default');

		return $form;
	}

    protected  function redirectToList(){
		return $this->redirectTo($this->route_list);
	}

	public function viewAction(){
		$r = $this->_request;
		// извлекаем юзера
		$user_id = $r->getParam('id');
		if(empty($user_id))
			return $this->redirectToList();
		$user = $this->model()->user()->get($user_id, $this->user_type);
		if(empty($user))
			return $this->redirectToList();
		$this->view->obj = $user;
		$this->messages($user_id);

		// статистика
		// заказы по статусам
		$this->view->orders = $this->model()->order()->getUserStat($user->type, $user->id);
		if($user->type == UserModel::SELLER) {
			$this->view->services = $this->model()->tour()->getSellerStat($user->id);
			if ($this->config()->allowSellerMutants) {
				$this->view->mutantLink = $this->config()->sellerAdmin . "?mutateInto=".$user->id;
			}
		}
	}

	/*** переписка ***/
	private function messages($user_id){
		$r = $this->_request;
		$admin_id = $this->auth->user->id;

		// обрабатываем нажатие кнопки "Прочитано"
		$read = $r->getParam('read');
		if(preg_match('/^\d+(-\d+)*$/', $read)){
			$ids = explode('-', $read);
			$this->model()->msg()->setAdminRead($user_id, $admin_id, $ids);
			$this->redirectTo($this->route_user, ['id'=>$user_id]);
			return;
		}
		$form = new Base_Form();
		$form->setMethod("post");
		$form->addHiddenField('last', '');
		$e = $form->addTextAreaField('msg', 'Текст сообщения');
		$e->addFilter(new Base_Filter_CleanMultiline());
		$form->addSubmitButton('SEND', 'Отправить');


		if($r->isPost() && $form->isValid($r->getParams())){
			$msg = $form->msg->getValue();
			$read = $form->last->getValue();
			$ids = preg_match('/^\d+(-\d+)*$/', $read) ? explode('-', $read) : [];
			$id_sent = $this->model()->msg()->addAdminMessage($admin_id, $user_id, $msg, $ids);
			$url = $this->urlHelper()->url(['id'=> $user_id], $this->route_user).'#'.$id_sent;
			$this->_redirect($url, array('exit' => true));
			return;
		}
		// получаем список сообщений
		$opt = (object)[
			'user' => $user_id,
			'sort'=>'ctime desc',
			'join_admin' => true,
			'limit' => 1000,
		];
		$list = $this->model()->msg()->getList($opt);
		$this->view->msgList = $list;
		// определяем непрочитанные
		$unread = [];
		foreach($list as $l)
			if($l->author == MsgModel::USER && empty($l->rtime))
				$unread[] = $l->id;
		if(! empty($unread)){
			$unread = implode('-', $unread);
			$this->view->msgRead = $unread;
			$form->last->setValue($unread);
		}
		$this->view->msgForm = $form;
	}

	public function statusAction(){
		$r = $this->_request;
		$id = $r->getParam('id');
		if(empty($id))
			return $this->redirectToList();
		$status = $r->getParam('status');
		$this->model()->user()->setStatus($id, $status);
		$this->setNoRender();
		$this->redirectTo($this->route_user, ['id'=>$id]);
	}

}
