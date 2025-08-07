<?php
/** 
* Админка - туры
*/

class AdminServiceController extends Base_AdminController{

	public function preDispatch(){
		parent::preDispatch();
		if(! $this->checkAuth())
			return;
		$this->view->selectMenu = 'admin_service';
	}

	public function indexAction(){
		$user = $this->checkAuth();
		if(! $user) return;

		$form = $this->formSearch();
		$this->view->form = $form;

		$r = $this->_request;
		$service = $r->getParam('service');
		$this->view->service = $service;

		$this->view->showForm = $r->getParam('SEARCH');

		$opt = (object)[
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
		foreach($this->model()->lang()->getList() as $l)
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
			$this->view->urlNext = $this->createUrl('admin_service',['service'=>$service], $query);
		}
	}

	private function formSearch(){
		$form = new Base_Form();
		$form->setMethod("get");

		
		$seller = [''=>''] + $this->model()->user()->getSellersNameMap();
		$status = [''=>''] + TourModel::getStatuses();
		$town = [''=>''] + $this->model()->town()->getNameMap();
		$target = [''=>''] + $this->model()->target()->getNameMap();
		$food = [''=>''] + $this->model()->food()->getNameMap();
		$star = [''=>''] + $this->model()->star()->getNameMap();
		$sort = array(
			'ctime desc' => 'добавленные недавно', 
			'ctime asc'  => 'добавленные давно', 
			'price asc'  => 'по убыванию цены', 
			'price desc' => 'по возрастанию цены', 
			
		);

		$form->addSelect('status', 'Статус', $status)->setRequired(false);
		$form->addSelect('seller', 'Поставщик', $seller)->setRequired(false);
		$form->addSelect('target', 'Направление', $target)->setRequired(false);
		$form->addSelect('town', 'Откуда', $town)->setRequired(false);

		//$form->addSelect('food', 'Тип питания', $food)->setRequired(false);
		//$form->addSelect('star', 'Категория отеля', $star)->setRequired(false);
		$form->addSelect('sort', 'Сортировка', $sort)->setRequired(false);
		

		$form->addSubmitButton('SEARCH', 'Поиск');
		$form->addSubmitButton('RESET', 'Сброс', 'btn-default');
		return $form;
	}
	


	private function createPriceForms($srv){
		$pricevars = Placement::getPriceVariants($srv->type);
		$pricevars = $this->json($pricevars);

		$opt = ['service' =>[$srv->id], 'join_date'=> true, 'sale'=>true];
		$offers = $this->model()->offer()->getOffers((object)$opt);
		echo "\n<!-- offers1 (".count($offers).")\n";echo "\n-->\n";

		$opt = ['service' =>[$srv->id], 'join_date'=> true];
		$offers = $this->model()->offer()->getOffers((object)$opt);
		echo "\n<!-- offers2 (".count($offers).")\n";echo "\n-->\n";

		$opt = ['service' =>[$srv->id], 'sale'=>true];
		$offers = $this->model()->offer()->getOffers((object)$opt);
		echo "\n<!-- offers3 (".count($offers).")\n";echo "\n-->\n";

		$opt = ['service' =>[$srv->id]];
		$offers = $this->model()->offer()->getOffers((object)$opt);
		echo "\n<!-- offers4 (".count($offers).")\n";echo "\n-->\n";




		#echo "<!-- offers (".count($srv->_offers_all).")\n";
		#echo json_encode($srv->_offers_all, JSON_PRETTY_PRINT| JSON_UNESCAPED_UNICODE);
		#echo "\n-->";

		$forms = [];
		$offers = $srv->_offers;
		echo "\n<!-- offersN (".count($offers).")\n";echo "\n-->\n";
		$n = 0;
		
		

		foreach ($offers as $offer){
			$n++;
			$title = "Вариант $n: Язык ".strtoupper($offer->_lang) .', ';
			# todo название отеля
			if(isset($srv->_hotels)){
				$h = $srv->_hotels[0];
				$title .= 'Отель «'.$h->_name->default.'»‎';
				if(! (empty($h->_star))) $title .= ' '.$h->_star->name;
				if(! (empty($h->_food))) $title .= ', '.$h->_food->code;
				$title .= ', ';
			}
			$title .= $this->getDateInfo(array_keys($offer->_dates));

			$form = new Base_Form();
			$form->setMethod("post");
			$form->addHiddenField('offer', $offer->id);
			$e = $form->addStaticField('prices', '');
			$e->setAttrib('data-price-admin', $pricevars);
			$e->setAttrib('data-price-seller', $offer->prices);
			$e->setValue($offer->prices_partner);
			$form->addSubmitButton('SAVE', 'Сохранить');
			$forms[(string)$offer->id] = [$title, $form, $offer];
		}
		return $forms;
	}


	public function editAction(){
		$user = $this->checkAuth();
		if(! $user) return;


		$r = $this->_request;
		$service = $r->getParam('service');
		$this->view->service = $service;

		$id = $r->getParam('id');

		$model = $this->model()->service()->getServiceModel($service);
		$srv =  $model->get($id);
		if(empty($srv)){
			$this->redirectTo('admin_service', ['service'=>$service]);
			return;
		}
		$model->joinKeys([$srv]);

		$langs = [];
		foreach($this->model()->lang()->getList() as $l)
			$langs[$l->id] = strtolower($l->code);
		foreach ($srv->_offers as $o)
			$o->_lang = $langs[$o->lang];
	



		if($srv->status == TourModel::CHECK){

			$offerModel = $this->model()->offer();

			$forms = $this->createPriceForms($srv);
	
			if($r->isPost() && $r->getParam('SAVE')){
				$offer_id = $r->getParam('offer');
				$form = $forms[$offer_id][1];

				if($form->isValid($r->getParams())){
					$prices = $form->prices->getValue();
					$offerModel->setPartnerPrices($offer_id, $prices);
					$srv =  $model->get($id);
					$model->joinKeys([$srv]);
					foreach ($srv->_offers as $o)
						$o->_lang = $langs[$o->lang];

					$forms = $this->createPriceForms($srv);
				}
			}
			$this->view->forms = $forms;
			$this->view->isPricesComplete = $offerModel->isPartnerPricesComplete($id);

		}
		if($srv->status == TourModel::ACTIVE){
			if($r->isPost() && $r->getParam('RATING')){
				$rating = $r->getParam('rating');
				$rating = intval($rating);
				if($rating < 0) $rating = 0;
				if($rating > 5) $rating = 5;
				$this->model()->service()->setRating($id, $rating);
				$srv->rating = $rating;
			}

		}
		
		$this->view->srv = $srv; 
	}



	private function getDateInfo($dates){
		$count = count($dates);
		if($count == 0) return '';
		sort($dates);
		$min = $this->fmtDate($dates[0]); 
		$max = $this->fmtDate($dates[$count-1]);
		if($count == 1)
			return $min;
		if($count == 2)
			return "$min, $max";
		#$count = Base_Talk::talkNumber($count,'дата', 'даты', 'дат');
		return "с $min по $max";

	}
	private function fmtDate($date){
		return preg_replace('/(\d+)-(\d+)-(\d+)/', '$3.$2.$1', $date);
	}


	public function statusAction(){
		$user = $this->checkAuth();
		if(! $user) return;

		$r = $this->_request;
		$id = $r->getParam('id');
		$service = $r->getParam('service');
		$status = $r->getParam('status');
		try{
			$this->model()->service()->changeStatusAdmin($id, $status);	
			$this->redirectTo('admin_service_edit', ['id'=>$id, 'service'=> $service]);
		}catch(Base_ModelException $ex){
			$this->view->service = $service;
			$this->view->id = $id;
		}
	}

	

}
