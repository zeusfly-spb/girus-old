<?php
/**
* Кабинет поставщика - услуги
*/

class SellerServiceController extends Base_SiteController{

	public function preDispatch(){
		parent::preDispatch();
		$this->initLang();
		$this->view->selectMenu = 'my';
		L('my');
	}
	private function checkAuth(){
		$user = $this->auth->seller->user;
		if(!$user){
			$this->_forward('auth', 'seller');
			return null;
		}
		if($user->status == UserModel::CHECK){
			$this->_forward('wait', 'seller');
			return null;
		}
		return $user;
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


	public function listAction(){
		$user = $this->checkAuth();
		if(! $user) return;

		$r = $this->_request;
		$service = $r->getParam('service');
		$this->view->service = $service;

		$form = $this->formSearch($service);
		$this->view->form = $form;

		$this->view->showForm = $r->getParam('SEARCH');

		$opt = (object)[
			'seller' => $user->id,
			'type' => $service,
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


		$model = $this->model()->service()->getServiceModel($service);
		$count = $model->getCount($opt);
		$list = $model->getList($opt);
		$model->joinKeys($list);

		$langs = [];
		foreach($this->getLangs() as $l)
			$langs[$l->id] = strtolower($l->code);

		foreach ($list as $l)
			foreach ($l->_offers as $o)
				$o->_lang = $langs[$o->lang];



		$this->view->list = $list;
		$this->view->count = $count;
		$last = $opt->offset + count($list);
		if($last < $count){
			$query = $r->getQuery();
			$query['offset'] = $last;
			$this->view->urlNext = $this->createUrl(
				'seller_service_list',
				['service'=>$service],
				$query
			);
		}

	}

	private function formSearch($type){

		$form = new Base_Form();
		$form->setMethod("get");

		$status = [''=>''];
		foreach (ServiceModel::getStatuses() as $k=>$v)
			 $status[$k] = L('my-services-status-'.$k);
		$target = [''=>''] + $this->model()->target()->getNameMap();
		$food = [''=>''] + $this->model()->food()->getNameMap();

		$town = [''=>''] + $this->model()->town()->getNameMap();
		$sort = array(
			'ctime desc' => L('my-services-form-sortvars-ctimedesc'),
			'ctime asc'  => L('my-services-form-sortvars-ctimeasc'),
			'price asc'  => L('my-services-form-sortvars-priceasc'),
			'price desc' => L('my-services-form-sortvars-pricedesc'),
		);
		$form->addSelect('status', L('my-services-form-status'), $status)
			->setRequired(false);
		$form->addSelect('target', L('my-services-form-target'), $target)
			->setRequired(false);
		$form->addSelect('town', L('my-services-form-town'), $town)
			->setRequired(false);
		$form->addSelect('food', L('my-services-form-food'), $food)
			->setRequired(false);
		/*
		if (ServiceModel::isTour($type)) {
			$star = [''=>''] + $this->model()->star()->getNameMap();
			$form->addSelect('star', L('my-services-form-star'), $star)
				->setRequired(false);
		}
		*/
		$form->addSelect('sort', L('my-services-form-sort'), $sort)
			->setRequired(false);
		$form->addSubmitButton('SEARCH', L('form-button-search'));
		$form->addSubmitButton('RESET', L('form-button-reset'), 'btn-default');
		return $form;
	}


	private function validateService($vals){
		if($vals['pay_days'] <= $vals['stop_days'])
			throw new Base_ModelException(L('my-services-msg-paydays'));
	}


	private function validateOffer($vals){
		if(empty($vals['dates']))
			throw new Base_ModelException(
				new LJoin(
					': ',
					L('my-services-msg-required'),
					L('my-services-form-dates')
				)
			);
	}

	// отделяем поля отеля и офера из общей формы
	private function prepareInnerForms($vals){
		$hotel = [];
		$offer = [];
		foreach($vals as $key => $val){
			if($key == 'dates'){
				unset($vals[$key]);
				$offer[$key] = json_decode($val);
				continue;
			}
			if($key == 'prices'){ // 'quota','quota1','quota2',
				unset($vals[$key]);
				$val = json_decode($val, true);
				// добавляем к разным ценам коды языков
				$lmap = [];
				foreach($this->getLangs() as $l)
					$lmap[strtolower($l->code)] = $l->id;
				foreach($val as $lang => $ldata)
					$val[$lang]['lang_id'] = $lmap[$lang];
				$offer[$key] = $val;
				continue;
			}
			$hkey = preg_replace('/^hotel_/', '', $key);
			if($hkey != $key){
				unset($vals[$key]);
				$hotel[$hkey] = $val;
			}
		}
		if(! empty($hotel))
			$vals['hotel'] = $hotel;
		if(! empty($offer))
			$vals['offer'] = $offer;
		return $vals;
	}

	// создание услуги
	public function addAction(){
		$user = $this->checkAuth();
		if(! $user) return;
		$r = $this->_request;
		$type = $r->getParam('service');
		$this->view->service = $type;



		// сначала выбираем языки
		$langlist = $this->model()->lang()->getList();
		$langs = $r->getParam('langs');
		if(! empty($langs))
			$langs = json_decode($langs);
		if(empty($langs)){
			$this->view->langs = $langlist;
			return;
		}
		$lcodes = [];
		foreach ($langlist as $l)
			if(in_array($l->id, $langs))
				$lcodes[] = strtolower($l->code);

		// далее форма  создания (зависит от языка)
		$form = $this->createAddForm($type, $lcodes);
		$form->addHiddenField('langs', json_encode($langs));
		$form->addSubmitButton('OK', L('form-button-add'));

		if($r->isPost() && $r->getParam('OK') && $form->isValid($r->getParams()))
			try{
				$vals = $form->getValues();
				$vals['type'] = $type;

				$this->validateService($vals);
				$this->validateOffer($vals);
				#echo "<pre>";print_r($vals);;
				$vals = $this->prepareInnerForms($vals);
				#echo "<pre>";print_r($vals);die();
				$id = $this->model()->service()->addService($user->id, $vals);
				return $this->redirectToService($id, $type);
			}catch(Base_ModelException $ex){
				$form->addErrorMessage($ex->getMessage());
			}

		$this->view->form = $form;
	}



	private function redirectToService($id, $type){
		$this->redirectTo('seller_service_edit', ['id'=>$id, 'service'=>$type]);
		return null;
	}


	// получить услугу (авторизация, выборка, роверка принадлежности поставщику)
	private function getSellerService(){
		$user = $this->checkAuth();
		if(! $user) return null;

		$r = $this->_request;
		$type = $r->getParam('service');
		$this->view->service = $type;
		$model = $this->model()->service()->getServiceModel($type);
		$id = $r->getParam('id');
		$srv = $model->get($id);
		if(empty($srv) || $srv->seller != $user->id){
			$this->redirectTo('seller_service_list',  ['service'=>$type]);
			return null;
		}
		$this->view->srv = $srv;
		$srv->isEditable = in_array($srv->status, [ServiceModel::CREATE, ServiceModel::BACK]);
		return $srv;
	}
	// получить редактируемую  услугу
	private function getEditableSellerTour(){
		$srv = $this->getSellerService();
		if(empty($srv)) return;
		$isTour = ServiceModel::isTour($srv->type);
		if(! ($isTour && $srv->isEditable)){
			$this->redirectToService($srv->id, $srv->type);
			return null;
		}
		$this->model()->service()->getServiceModel($srv->type)->joinKeys([$srv]);
		return $srv;
	}

	// редактирование услуги

	public function editAction(){
		$srv = $this->getSellerService();
		if(empty($srv)) return;

		$r = $this->_request;
		$id = $srv->id;
		$type = $srv->type;
		$model = $this->model()->service()->getServiceModel($type);

		if(! $srv->isEditable){
			$model->joinKeys([$srv]);
			$langs = [];
			foreach($this->model()->lang()->getList() as $l)
				$langs[$l->id] = strtolower($l->code);

			foreach ($srv->_offers as $o)
				$o->_lang = $langs[$o->lang];
			$this->view->srv = $srv;
			return;
		}
		$this->view->isEditable = true;
		$changed = false;


		# todo отдельная форма настройки языка


		// основная инфомация
		$form = $this->createEditForm($type);
		$form->addSubmitButton('SAVE', L('form-button-save'));
		if($r->isPost() && $r->getParam('SAVE')){
			if($form->isValid($r->getParams()))
				try{
					$vals = $form->getValues();
					$vals['type'] = $type;
					$this->validateService($vals);
					$this->model()->service()->updateService($id, $vals);
					$changed = true;
				}catch(Base_ModelException $ex){
					$form->addErrorMessage($ex->getMessage());
				}
		}else{
			$form->populateObject($srv);
		}
		$this->view->form = $form;

		// параметры тура (не мультиязычные)
		$form = $this->createParamsForm($type);
		$form->addSubmitButton('PARAMS', L('form-button-save'));
		if($r->isPost() && $r->getParam('PARAMS')){
			if($form->isValid($r->getParams())){
				$vals = $form->getValues();
				$vals['type'] = $type;
				$valid = true;

				if(ServiceModel::isTrip($type)){
					// разделяем категории и тематики
					$categories = [];
					$tematics = [];
					foreach(json_decode($vals['categorytematic']) as $ct)
						if(preg_match('/_/', $ct))
							$tematics[] = $ct;
						else
							$categories[] = $ct;
					$vals['categories'] = json_encode($categories);
					$vals['tematics'] = json_encode($tematics);
					if (!in_array("2", $categories)) {
                        // для других категорий трудность не нужна.
                        $vals['difficulty'] = '';
                    } else if (empty($vals['difficulty'])) {
                        // для особой категории "активные туры" трудность должна быть обязательно установлена.
                        $form->getelement('difficulty')->setErrors(['Поле обязательно для заполнения']);
                        $valid = false;
                    }
				}
				if ($valid) {
                    $this->model()->service()->updateService($id, $vals);
                    $changed = true;
                }
			}
		}else{
			$form->populateObject($srv);
			if(ServiceModel::isTrip($type)){
				// объекдиняем категории/тематики в один список
				$c = json_decode($srv->categories);
				$t = json_decode($srv->tematics);
				$ct = json_encode(array_merge($c, $t));
				$form->categorytematic->setValue($ct);
			}

		}
		$this->view->formParams = $form;





		$langs = $this->getServiceLangs($srv);

		// описание тура (мультиязычные)
		$form = $this->createInfoForm($type, $langs);
		$form->addSubmitButton('INFO', L('form-button-save'));
		if($r->isPost() && $r->getParam('INFO')){
			if($form->isValid($r->getParams())){
				$vals = $form->getValues();
				$vals['type'] = $type;
				$valid = true;
				if ($valid) {
                    $this->model()->service()->updateService($id, $vals);
                    $changed = true;
                }
			}
		}else{
			$form->populateObject($srv);
		}
		$this->view->formInfo = $form;


		// отели и оферы (цены, даты, квоты),:
		// один вариант отеля/офера редактируется прямо здесь
		// много вариантов показываем таблицей, редактируем в отдельных action
		$offers = $this->model()->offer()->getServiceMlOffers($id);
		$this->view->offers = $offers;
		if(count($offers) == 1){
			// офер
			$offer = $offers[0];

			//echo '<pre>';print_r($offer); die();
			$form = $this->createOfferForm($type, $langs);
			$form->addSubmitButton('OFFER', L('form-button-save'));
			if($r->isPost() && $r->getParam('OFFER')){
				if($form->isValid($r->getParams()))
					try{
						$vals = $form->getValues();
						$vals = $this->prepareInnerForms($vals);
						$vals = $vals['offer'];
						$this->validateOffer($vals);
						$this->model()->offer()->updateOffer($srv->id, $type, $offer['off'], $vals);
						$changed = true;
					}catch(Base_ModelException $ex){
						$form->addErrorMessage($ex->getMessage());
					}
			}else{
				$prices = [];
				$dates = null;
				foreach($offer['langs'] as $lang => $o){
					$p = $prices[$lang] = (object)[];
					foreach(['prices','quota', 'quota1', 'quota2'] as $key)
						$p->$key  = json_decode($o->$key);
					$dates = array_keys($o->_dates);
				}
				$form->prices->setValue( $this->json($prices));
				$form->dates->setValue( $this->json($dates));
			}
			$this->view->formOffer = $form;
		}else{
			$langs = [];
			foreach($this->getLangs() as $l)
				$langs[$l->id] = strtolower($l->code);
			foreach($offers  as $o)
				foreach($o['langs']  as $l)
					$l->_lang_code = $langs[$l->lang];



		}
		// отели
		if(ServiceModel::isTour($type)){
			$hotels = $this->model()->hotel()->getTourHotels($id);
			$this->model()->hotel()->joinKeys($hotels);
			$this->view->hotels = $hotels;
			if(count($hotels) == 1){
				$hotel = $hotels[0];
				$form = $this->createHotelForm($langs);

				$form->addSubmitButton('HOTEL', L('form-button-save'));
				if($r->isPost() && $r->getParam('HOTEL')){
					if($form->isValid($r->getParams()))
						try{
							$vals = $form->getValues();
							$this->model()->hotel()->updateHotel($hotel->id, $vals);
							$changed = true;
						}catch(Base_ModelException $ex){
							$form->addErrorMessage($ex->getMessage());
						}
				}else{
					$form->populateObject($hotel);
				}
				$this->view->formHotel = $form;

			}
		}


		// картинки
		$isTrip = ServiceModel::isTrip($type);
		if($isTrip){
			$form = $this->createImagesForm($type);
			$form->addSubmitButton('IMGS', L('form-button-save'));
			if($r->isPost() && $r->getParam('IMGS')){
				if($form->isValid($r->getParams())){
					$vals = $form->getValues();
					$vals['type'] = $type;
					$this->model()->service()->updateService($id, $vals);
					$changed = true;
				}
			}else{
				$form->populateObject($srv);
			}
			$this->view->formImgs = $form;
		}
		if($changed)
			$srv = $model->get($id);
		$this->view->validationResult = ServiceModel::validateService($srv);
		$this->view->srv = $srv;


	}





	// добавить

	public function addhotelAction(){
		$srv = $this->getEditableSellerTour();
		if(! $srv) return;

		$r = $this->_request;

		$langs = $this->getServiceLangs($srv);
		$form = $this->createAddHotelOfferForm($langs);
		$form->addSubmitButton('ADD', L('form-button-add'));
		if($r->isPost() && $form->isValid($r->getParams()))
			try{
				$vals = $form->getValues();
				$this->validateOffer($vals);
				$vals = $this->prepareInnerForms($vals);
				$hotel = $vals['hotel'];
				$offer = $vals['offer'];
				$this->validateOffer($offer);
				$this->model()->hotel()->addHotelAndOffer($srv->id, $hotel, $offer);
				return $this->redirectToService($srv->id, $srv->type);
			}catch(Base_ModelException $ex){
				$form->addErrorMessage($ex->getMessage());
			}

		$this->view->form = $form;
	}

	public function hotelAction(){
		$srv = $this->getEditableSellerTour();
		if(! $srv) return;

		$r = $this->_request;
		$id = $r->getParam('hid');

		$hotel = $this->model()->hotel()->get($id);
		if(empty($hotel) ||$hotel->tour != $srv->id)
			return $this->redirectToService($srv->id, $srv->type);

		// пока отелей больше одного, из можно удалять
		$canDelete = $this->model()->hotel()->getHotelCount($srv->id) > 1;

		if($canDelete  && $r->isPost() && $r->getParam('REMOVE')){
			$this->model()->hotel()->deleteHotel($hotel->id);
			return $this->redirectToService($srv->id, $srv->type);
		}


		$langs = $this->getServiceLangs($srv);
		$form = $this->createHotelForm($langs);
		$form->addSubmitButton('SAVE', L('form-button-save'));
		if($canDelete)
			$form->addSubmitButton('REMOVE', L('form-button-delete'), 'btn-default')
				->setAttrib('data-confirm', L('form-confirmdelete'));

		if($r->isPost() && $r->getParam('SAVE')){
			if($form->isValid($r->getParams()))
				try{
					$vals = $form->getValues();
					$this->model()->hotel()->updateHotel($hotel->id, $vals);
					$hotel = $this->model()->hotel()->get($id);
				}catch(Base_ModelException $ex){
					$form->addErrorMessage($ex->getMessage());
				}


		}else{
			$form->populateObject($hotel);
		}
		$this->view->form = $form;

		$this->model()->hotel()->joinKeys([$hotel]);
		$this->view->hotel = $hotel;
	}


	public function addofferAction(){
		$srv = $this->getEditableSellerTour();
		if(! $srv) return;

		$langs = $this->getServiceLangs($srv);
		$this->view->langs = $langs;

		$r = $this->_request;
		$hotel_id = $r->getParam('hid');

		$hotel = $this->model()->hotel()->get($hotel_id);
		if(empty($hotel) || $hotel->tour != $srv->id)
			return $this->redirectToService($srv->id, $srv->type);
		$this->model()->hotel()->joinKeys([$hotel]);
		$this->view->hotel = $hotel;

		$form = $this->createOfferForm($srv->type, $langs);
		$form->addSubmitButton('ADD', L('form-button-add'));

		if($r->isPost() && $form->isValid($r->getParams()))
			try{
				$vals = $form->getValues();
				$vals = $this->prepareInnerForms($vals);
				$vals = $vals['offer'];
				$this->validateOffer($vals);
				$vals['type'] = $srv->type;
				$vals['hotel'] = $hotel->id;
				$this->model()->offer()->addOffer($srv->id, $vals);
				return $this->redirectToService($srv->id, $srv->type);
			}catch(Base_ModelException $ex){
				$form->addErrorMessage($ex->getMessage());
			}

		$this->view->form = $form;

	}


	public function offerAction(){
		$srv = $this->getEditableSellerTour();
		if(! $srv) return;

		$langs = $this->getServiceLangs($srv);
		$this->view->langs = $langs;

		$r = $this->_request;
		$id = $r->getParam('oid');



		$offer = $this->model()->offer()->getMlOffer($srv->id, $id);
		if(empty($offer))
			return $this->redirectToService($srv->id, $srv->type);

		$canDelete = false;
		if(ServiceModel::isTour($srv->type)){
			$hotel_id = null;
			foreach ($offer['langs'] as $l){
				$hotel_id = $l->hotel;
				break;
			}

			$hotel = $this->model()->hotel()->get($hotel_id);
			$this->model()->hotel()->joinKeys([$hotel]);
			$this->view->hotel = $hotel;
			$canDelete = $this->model()->offer()->getHotelMlOffersCount($hotel->id) > 1;
		}

		if($canDelete && $r->isPost() && $r->getParam('REMOVE')){
			$this->model()->offer()->deleteMlOffer($srv->id, $id);
			return $this->redirectToService($srv->id, $srv->type);
		}

		$form = $this->createOfferForm($srv->type, $langs);
		$form->addSubmitButton('SAVE', L('form-button-save'));
		if($canDelete){
			$form->addSubmitButton('REMOVE', L('form-button-delete'), 'btn-default')
				->setAttrib('data-confirm', L('form-confirmdelete'));
		}


		if($r->isPost() && $form->isValid($r->getParams())){
			try{
				$vals = $form->getValues();
				$vals = $this->prepareInnerForms($vals);
				$vals = $vals['offer'];
				$this->validateOffer($vals);
				$this->model()->offer()->updateOffer($srv->id, $srv->type, $id, $vals);
			}catch(Base_ModelException $ex){
				$form->addErrorMessage($ex->getMessage());
			}
		}else{
			$prices = [];
			$dates = null;
			foreach($offer['langs'] as $lang => $o){
				$p = $prices[$lang] = (object)[];
				foreach(['prices','quota', 'quota1', 'quota2'] as $key)
					$p->$key  = json_decode($o->$key);
				$dates = array_keys($o->_dates);
			}
			$form->prices->setValue( $this->json($prices));
			$form->dates->setValue( $this->json($dates));
		}
		$this->view->form = $form;
	}


	public function statusAction(){
		$srv = $this->getSellerService();
		if(empty($srv)) return;

		$r = $this->_request;
		$status = $r->getParam('status');
		try{
			$this->model()->tour()->changeStatusSeller($srv->id, $status, $srv->seller);
			$this->redirectToService($srv->id, $srv->type);
		}catch(Base_ModelException $ex){
			$this->view->id = $srv->id;
			$this->view->service = $srv->type;
		}
	}




	// создание услуги
	private function createAddForm($type, $langs){
		$form = new Base_Form();
		$form->setMethod("post");
		$this->addMainFields($form, $type);
		if(ServiceModel::isTour($type))
			$this->addStarFoodFields($form, "hotel_");
		$this->addOfferFields($form, $type,  $langs);
		return $form;
	}

	// редактирование главных параметров услуги
	private function createEditForm($type){
		$form = new Base_Form();
		$form->setMethod("post");
		$this->addMainFields($form, $type);
		return $form;
	}

	// редактирование офера
	private function createOfferForm($type, $langs){
		$form = new Base_Form();
		$form->setMethod("post");
		$this->addOfferFields($form, $type, $langs);
		return $form;
	}


	// редактирование отеля
	private function createHotelForm($langs){
		$form = new Base_Form();
		$form->setMethod("post");
		$multilang = json_encode(['langs' => $langs]);
		$form->setAttrib('data-ml', $multilang);
		$this->addHotelFields($form, "");
		return $form;
	}

	// создания отеля вместе с офером
	private function createAddHotelOfferForm($langs){

		$form = new Base_Form();
		$form->setMethod("post");
		$multilang = json_encode(['langs' => $langs]);
		$form->setAttrib('data-ml', $multilang);
		$this->addHotelFields($form, "hotel_");
		$this->addOfferFields($form, ServiceModel::TOUR,  $langs);
		return $form;
	}



	private function addStarFoodFields($form, $prefix = ""){
		$star = $this->model()->star()->getNameMap();
		$form->addSelect($prefix.'star', L('my-services-form-star'), $star);

		$food = $this->model()->food()->getNameMap();
		// TODO: remove magic numbers!
		unset($food[7]);
		unset($food[8]);
		$form->addSelect($prefix.'food', L('my-services-form-food'), $food);
	}


	// добавить в форму поля для описания отеля
	// @param string $prefix  добавить префикс к именам полей
	// @param boolean $info добавить поле описания отеля
	private function addHotelFields($form, $prefix = ""){
		$this->addStarFoodFields($form, $prefix);
		$e = $form->addStaticField($prefix.'name', LS('my-services-form-hotelname'));
		$e->setAttrib('data-ml', '{"type":"text"}');
		$e = $form->addStaticField($prefix.'info', L('my-services-form-hotelinfo'));
		$e->setAttrib('data-ml', '{"type":"textarea"}');
	}


    /**
     * @param Base_Form $form
     * @param string $service
     * @return mixed
     * @throws Exception
     */
	private function addMainFields($form, $service){

		$isTrip = ServiceModel::isTrip($service);
		$isTour = ($service == ServiceModel::TOUR);
		$isExcursion = ($service == ServiceModel::EXCURSION);



		if($isTrip){
			$target = $this->model()->target()->getNameMap();
			$form->addSelect('target',L('my-services-form-target'), $target);
		}
		$town = $this->model()->town()->getNameMap();
		$form->addSelect('town', $isTrip ? L('my-services-form-town') : L('my-services-form-city'), $town);
		if($isTour){
			$form->addIntField('duration', L('my-services-form-nights'), ['min'=>1]);
		}else if($isTrip){
			$e = $form->addIntField('duration', L('my-services-form-duration'), ['min'=>1]);
			$e->setAttrib('data-duration', '{}');
			$e->setValue(60);
		}

		/*
		$langlist = $this->model()->lang()->getList();
		$e = $form->addStaticField('langs', L('my-services-form-langs'));
		$e->setAttrib('data-list', $this->json(['values'=>$langlist]));
		$e->addValidator(new Base_Validator_Regexp(
				'/\["\d+"(,"\d+")*\]/',
				L('my-services-msg-required')
		));
		if($isTrip)
			$e->setValue('["1"]');
		*/

		$form->addIntField('pay_days', L('my-services-form-paydays'), ['min'=>1]);
		$form->addIntField('stop_days', L('my-services-form-stopdays'), ['min'=>1]);


		if($isExcursion){
			$food = $this->model()->food()->getNameMap();
			$form->addSelect('food', L('my-services-form-food'), $food);
		}


		$e = $form->addStaticField('terms',L('my-services-form-terms'));
		$e->setAttrib('data-terms', '{}');
		$e->addValidator(new TermsValidator());
		$e->setRequired(false);

		if($isTrip && ! $isTour){
			$e = $form->addStaticField('timetable',L('my-services-form-timetable'));
			$e->setRequired(false);
			$e->setAttrib('data-timetable', '{}');
		}

		return $form;

	}


	private function addOfferFields($form, $type, $langs){
		$isTrip = ServiceModel::isTrip($type);
		$isTour = ServiceModel::isTour($type);
		$isExcursion = ServiceModel::isExcursion($type);

		$prices = [
			'type' => 'default',
			'list' =>[L('my-services-form-price')]
		];
		if($isTour){
			$prices = [
				'type' => 'tour',
				'list'=>[
					0 => LS('my-services-form-price0'),
					1 => LS('my-services-form-price1'),
					2 => LS('my-services-form-price2'),
					3 => LS('my-services-form-price3'),
					4 => LS('my-services-form-price4'),
					5 => LS('my-services-form-price5'),
				],

			];
		}else if ($isExcursion){
			$prices = [
				'type' => 'excursion',
				'list'=>[
					0 => LS('my-services-form-xprice0'),
					1 => LS('my-services-form-xprice1'),
					2 => LS('my-services-form-xprice2'),
					3 => LS('my-services-form-xprice3'),
					4 => LS('my-services-form-xprice4'),
					5 => LS('my-services-form-xprice5'),
					6 => LS('my-services-form-xprice6'),
					7 => LS('my-services-form-xprice7'),
					8 => LS('my-services-form-xprice8'),
				]
			];
		}
		$prices['langs'] = $langs;

		$prices = $this->json($prices);
		$e = $form->addStaticField('prices', L('my-services-form-prices'));
		$e->setAttrib('data-price', $prices);

		$form->addStaticField('dates', L('my-services-form-dates'))->setAttrib('data-dates', '{}');



		return $form;

	}


	// картинки
	private function createImagesForm($service){
		$form = new Base_Form();
		$form->setMethod("post");
		$e = $form->addStaticField('img', L('my-services-form-img'));
		$e->setAttrib('data-media', $this->json(['size' => 200]));
		$e->setRequired(false);

		$e = $form->addStaticField('gallery',  L('my-services-form-gallery'));
		$e->setAttrib('data-medialist', $this->json(['size' => 200]));
		$e->setRequired(false);


		return $form;
	}

	private function mlPrepareList($list){
		foreach($list as $l)
			$l->name = $l->name_ru;
	}

	// параметры (НЕ мультиязычные)
	private function createParamsForm($type){
		$form = new Base_Form();
		$form->setMethod("post");

		if(ServiceModel::isTrip($type)){

			// категории/тематики
			$list = $this->model()->category()->getCategoryTematicsList($type);
			$e = $form->addStaticField('categorytematic',  L('my-services-form-categorytematic'), 'empty_list');
			$e->setAttrib('data-list', $this->json(['values' => $list]));

			if(ServiceModel::isTour($type)){

				$list = $this->model()->collection()->getList();
				$this->mlPrepareList($list);
				$e = $form->addStaticField('collections',  L('my-services-form-collections'));
				$e->setAttrib('data-list', $this->json(['values'=>$list]));

				$list = ['' => ''] + $this->model()->difficulty()->getNameMap();
				$e = $form->addSelect('difficulty', L('my-services-form-difficulty'), $list);
				$e->setRequired(false);

			}

			$list = $this->model()->target()->getList();
			$this->mlPrepareList($list);
			$e = $form->addStaticField('targets',  L('my-services-form-addtarget'));
			$e->setAttrib('data-list', $this->json(['values'=>$list]));

			$list = $this->model()->sight()->getList();
			$this->mlPrepareList($list);
			$e = $form->addStaticField('sights',  L('my-services-form-sights'));
			$e->setAttrib('data-list', $this->json(['values'=>$list]));


			$opt = (object)['service_type' => $type];
			$list = ['' => ''] + $this->model()->partcount()->getNameMap($opt);
			$form->addSelect('partcount', L('my-services-form-partcount'), $list);

			if(ServiceModel::isTour($type)){

				$list = ['' => ''] + TourModel::getTransferTypes();
				$form->addSelect('transfer', L('tour-transfer-header'), $list);
			}
		}
		return $form;
	}


	// описание (мультиязычное)
	private function createInfoForm($type, $langs){

		$form = new Base_Form();
		$form->setMethod("post");
		$multilang = json_encode(['langs' => $langs]);
		$form->setAttrib('data-ml', $multilang);



		$e = $form->addStaticField('name', L('my-services-form-name'));
		$e->setAttrib('data-ml', '{"type":"text"}');


		$e = $form->addStaticField('teaser', L('my-services-form-teaser'));
		$e->setAttrib('data-ml', '{"type":"teaser"}');
		$e->setDescription( L('my-services-form-teaserhelp'));

		$e = $form->addStaticField('info',  L('my-services-form-info'));
		$e->setAttrib('data-ml', '{"type":"html"}');

		if(ServiceModel::isTrip($type)){
			$e = $form->addStaticField('program', L('my-services-form-program'));
			$e->setAttrib('data-ml', '{"type":"program"}');
			$e->setDescription( L('my-services-form-programhelp'));
		}

		return $form;
	}


	private $langs;

	private function getLangs(){
		if(empty($this->langs)){
			$this->langs = $this->model()->lang()->getList();
			#echo '<pre>';print_r($this->langs);
			usort($this->langs, function($al, $bl){
				$a = $al->code;
				$b = $bl->code;
				if($a == $b) return 0;
				if($a == 'RU') return -1;
				if($b == 'RU') return +1;
				if($a == 'EN') return -1;
				if($b == 'EN') return +1;
				return strcmp($a, $b);
			});
			#print_r($this->langs);
		}
		return $this->langs;
	}



	private function getServiceLangs($srv){
		$sl = json_decode($srv->langs);
		$langs = [];
		foreach($this->getLangs() as $l)
			if(in_array($l->id, $sl))
				$langs[] = strtolower($l->code);
		#var_dump($langs); die();
		return $langs;
	}





}



class TermsValidator extends Zend_Validate_Abstract{
	const INVALID = 'invalid';
	public function __construct(){
		$this->_messageTemplates[self::INVALID] = L('my-services-msg-invalid');
	}
	public function isValid($value){
		$this->_setValue($value);
		if($this->check($value))
			return true;

		$this->_error(self::INVALID);
		return false;
	}
	private function check($val){
		$val = json_decode($val);
		if(! is_array($val))
			return false;
		$fines = [0, 20, 50];
		$pf = null;
		$pd = null;
		for($i = 0; $i < count($val); $i++){
			$v = $val[$i];

			if(! (is_array($v) && count($v) == 2))
				return false;
			list($f, $d) = $v;
			if(! (is_int($f) && is_int($d)))
				return false;
			if(! (in_array($f, $fines) && $d > 0))
				return false;
			if($i > 0 && ! ($f > $pf &&  $d < $pd))
				return false;
			list($pf, $pd) = $v;
		}
		return true;
	}
}



