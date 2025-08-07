<?php
/**
* Апи кабинета поставщика
*

TODO

getService везде проверять тип!!!!


- в экскурсиях food задается на уровне услуги
- в экскурсиях timetable не обязательный

+ food для отелей unset($food[7]); unset($food[8]);
- food для отелей : remove magic numbers!


- загрузка картинок проверить доп опции для чистки !!!



при проверке int обрабатывать null

при выборе активного тура СЛОЖНОТЬ обязательна!
Языки в спискых уен и текстов - проверить наличие и уникальность!
прверять даты овверов, чтобы не было конфликта
в программе обязательны и назщвания и тектс!!!
типы питаниы для эксукурсий?
размеры группы  для эксукурсий?

переделоать список цен в апи


передавать null вместо объектов пустышек
обновлять офер не сразу, ка толькго после сорхранения
копировать данные офера в стейт формы,
при отсуствии данных инициализирвоать на месте
сабмит разрешать только с необх данными
при сабмите проверять очищать данные
после сохранения ообновлять событием сам офер

*/

use Laminas\HttpHandlerRunner\Emitter\SapiEmitter;
use OAuth\ResourceServerWrapper;

class SellerApiController extends Base_SiteController{

	public function preDispatch(){
		parent::preDispatch();
		$this->authSession = $this->getAuthSession(UserModel::SELLER);
	}

	protected function sendUnauthorized()
	{
		CorsMiddleware::apply(
			$this->getRequest(),
			$this->getResponse()
				->clearHeaders()
				->setHttpResponseCode(401)
				->setBody("Unauthorized")
		);
		return null;
	}
	// проверка авторизации
	protected function checkAuth(){
		$rs = new ResourceServerWrapper();
		$userId = $rs->getUserId();
		$user = null;
		if ($userId && $rs->hasScope('seller')) {
			/* @var $model AuthSellerModel */
			$model = $this->model()->authSeller();
			$user = $model->getAuthUser($userId);
		}

		// old-style cookie based authorization
		if (!$user) {
			$user = $this->authSession->user;
		}
		if ($user && $user->status !== UserModel::CHECK) {
			return $user;
		}
		return $this->sendUnauthorized();
	}

	// обработчик запросов апи
	public function indexAction(): void
    {
        $this->setNoRender();
        $user = $this->checkAuth();
        if(! $user) return;
        $this->seller = $user;
        /**
         * @var Zend_Controller_Request_Http $r
         */
        $r = $this->_request;
        if(in_array($r->getMethod(),['OPTIONS'])) {
            $psr17Factory = new \Nyholm\Psr7\Factory\Psr17Factory();
            $psrResponse = $psr17Factory
                ->createResponse(200)
                ->withAddedHeader('Content-type', 'application/json')
                ->withAddedHeader('Access-Control-Allow-Origin','*')
                ->withAddedHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS')
                ->withAddedHeader('Access-Control-Allow-Headers', 'X-Requested-With');
            $this->emit($psrResponse);
            exit;
        }

        if( in_array($r->getMethod(),['POST']) ){
            $req = file_get_contents('php://input');
            $api = new ApiSeller();
			$api->setHandler($this);
			$res = $api->rpc($req);
			if (is_object($res)) {
				if (isset($res->error)) {
					$this->getResponse()->setHttpResponseCode(400);
				}
				echo json_encode($res, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
			} else if (is_string($res)) {
				echo $res;
			}
		}
	}

    /**
     * Кастомный ответ
     * @param $response
     * @return void
     */
    private function emit($response) {
        $this->setNoRender();
        (new SapiEmitter())->emit($response);
    }

    /**
     * документация API
     * @return void
     */
	public function docAction(): void
    {
		$user = $this->checkAuth();
		if(! $user) return;
		$this->_helper->layout()->setLayout('empty');
	}
	// схема апи
	public function schemaAction(){
		$this->setNoRender();
		// $user = $this->checkAuth();
		// if(! $user) return;
		$api = new ApiSeller();
		$schema = $api->getSchema();
		$json = json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
		$this->getResponse()
			->setHeader('Content-Type', 'application/json')
			->setBody($json);
	}

	public function testAction(){
		$user = $this->checkAuth();
		if(! $user) return;

		$this->_helper->layout()->setLayout('empty');
	}
	public function test2Action(){
		$user = $this->checkAuth();
		if(! $user) return;
		$this->_helper->layout()->setLayout('empty');
	}
	public function test3Action(){
		$user = $this->checkAuth();
		if(! $user) return;
		$this->_helper->layout()->setLayout('empty');
	}

	// обработка вызовров апи
	public function api(
        $method,
        $params
    ) {
		$call = $method;
		$call = preg_replace('/[^0-9A-Za-z]/', ' ', $call);
		$call = ucwords($call);
		$call = 'api'.preg_replace('/ /', '', $call);
		return $this->$call($params);
	}






	/****************** СПРАВОЧНИКИ ******************/

	private function langName($name, $lang){
		if(empty($name))
			return null;
		$name = json_decode($name);
		if(empty($name))
			return null;
		foreach([$lang, 'ru', 'en'] as $l)
			if(isset($name->$l))
				return  $name->$l;
		if(! is_array($name)){
			if(is_string($name))
				return $name;
			return '';
		}
		foreach($name as $l => $n)
			return $n;
		return '';
	}
	private function list2idname($list, $lang){
		$res = [];
		foreach($list as $l){
			$name = $this->langName($l->name, $lang);
			$res[] = (object)['id'=>intval($l->id), 'name' => $name];
		}
		return $res;
	}
	private function apiLangList($params){
		$lang = $params->lang;
		$list = $this->model()->lang()->getList();
		$res = [];
		foreach($list as $l){
			$name = $this->langName($l->name, $lang);
			$res[] = (object)['id'=>strtolower($l->code), 'name' => $name];
		}
		return $res;
	}
	private function apiTargetList($params){
		$list = $this->model()->target()->getList();
		return $this->list2idname($list, $params->lang);
	}
	private function apiTownList($params){
		$list = $this->model()->town()->getList();
		return $this->list2idname($list, $params->lang);
	}
	private function apiStarList($params){
		$list = $this->model()->star()->getList();
		return $this->list2idname($list, $params->lang);
	}
	private function apiSightList($params){
		$list = $this->model()->sight()->getList();
		return $this->list2idname($list, $params->lang);
	}
	private function apiFoodList($params){
		$list = $this->model()->food()->getList();
		if($params->service_type == 'tour'){
			$res = [];
			foreach($list as $l)
				if(! in_array($l->id, [7,8]))
					$res[] = $l;
			$list = $res;
		}
		return $this->list2idname($list, $params->lang);
	}
	private function apiDifficultyList($params){
		$list = $this->model()->difficulty()->getList();
		return $this->list2idname($list, $params->lang);
	}
	private function apiCollectionList($params){
		$list = $this->model()->collection()->getList();
		return $this->list2idname($list, $params->lang);
	}
	private function apiCategoryList($params){
		$type = $params->service_type;
		$lang = $params->lang;

		$db = $this->model()->db();
		$category = $db->select()
			->from('category', ['id' => '(id << 16)', 'name'])
			->where('service_type=?', $type);
		$tematic = $db->select()
			->from(
				['t'=>'tematics'],
				['id' => '((ct.category << 16)|t.id)', 't.name']
			)
			->join(
				['ct'=>'category_tematics'],
				'ct.tematics = t.id and ct.service_type = t.service_type',
				[]
			)
			->where('t.service_type=?', $type);
		$query = "($category) union ($tematic) order by id";

		$db->setFetchMode(Zend_Db::FETCH_OBJ);
		$list = $this->list2idname($db->fetchAll($query), $lang);
		// в категории "активные туры" (код 2) доступен выбор сложности
		if($type == 'tour'){
			$active = 2;
			foreach($list as $l)
				$l->difficulty = (($l->id >> 16) == $active);
		}
		return $list;
	}
	private function apiPartCountList($params){
		$list = $this->model()->partcount()->getList($params);
		return $this->list2idname($list, $params->lang);
	}
	private function apiTransferList($params){
		$keys = [
			'tour-transfer-included' => TourModel::TRANSFER_INCLUDED ,
			'tour-transfer-self' => TourModel::TRANSFER_SELF,
		];
		$list = $this->model()->db()
			->select()
			->from('txt', ['id','name' => 'txt'])
			->where('lang = ?', $params->lang)
			->where('id in (?)', array_keys($keys))
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);
		foreach($list as $l)
			$l->id = intval($keys[$l->id]);
		return $list;
	}




	/****************** ОТЕЛИ ******************/


	private function getHotelList($serviceId, $langs) {
		$select = $this->model()->db()
			->select()
			->from('hotel', ['id','name', 'info', 'food', 'star'])
			->where('tour=?', $serviceId)
			->order('name asc');
		$list = $select->query()->fetchAll(Zend_Db::FETCH_OBJ);
		$items = [];
		foreach($list as $l){
			$r = (object)[];
			$r->id = intval($l->id);
			$r->food = intval($l->food);
			$r->star = intval($l->star);
			$r->description = $this->getHotelDescriptions($l, $langs);
			$items[] = $r;
		}
		return $items;
	}
	private function getHotelDescriptions($h, $langs) {
		$res = [];
		$keys = ['name', 'info'];
		foreach($keys as $key) {
			$h->$key = json_decode($h->$key);
		}
		foreach($langs as $l){
			$d = (object)['lang' => $l];
			foreach($keys as $key) {
				if (isset($h->$key)) {
					$d->$key = $h->$key->$l;
				}
			}
			$res []= $d;
		}
		return $res;
	}
	public function apiHotelGet($params){
		$id = $params->id;
		$h = $this->model()->hotel()->get($id);
		if(empty($h))
			throw new RpcException("Отель не найден", 1);
		$r = $this->getService($h->tour);
		$langs = $this->getLangMap($this->intarray($r->langs));
		$langs = array_values($langs);
		$data = (object)[];
		foreach(['id', 'food', 'star'] as $key) {
			$data->$key = intval($h->$key);
		}
		$data->description = $this->getHotelDescriptions($h, $langs);
		return $data;
	}
	private function apiHotelAdd($params){
		$service = $params->service;
		$r = $this->getService($service);
		if(! ServiceModel::isTour($r->type))
			throw new RpcException("У данной услуги не может быть отелей", 1);
		$this->checkFullEdit($r);
		$langs = $this->getLangMap($this->intarray($r->langs));
		$data = $this->prepareHotel($params, $langs, true);
		$id = $this->model()->hotel()->addHotel($service, $data);
		return (object)['id' => $id];
	}

	private function apiHotelSet($params){
		return $this->updateHotel($params, true);
	}
	private function apiHotelUpdate($params){
		return $this->updateHotel($params, false);
	}

	private function updateHotel($params, $isFullEdit){
		$id = $params->id;
		$h = $this->model()->hotel()->get($id);
		if(empty($h))
			throw new RpcException("Отель не найден", 1);
		$r = $this->getService($h->tour);
		if($isFullEdit)
			$this->checkFullEdit($r);
		else
			$this->checkLimitEdit($r);
		if(! ServiceModel::isTour($r->type))
			throw new RpcException("Для данной услуги невозможно добавить отель", 2);
		$langs = $this->getLangMap($this->intarray($r->langs));
		$data = $this->prepareHotel($params, $langs, $isFullEdit);
		$this->model()->hotel()->updateHotel($id, $data);
		return 'ok';
	}


	private function prepareHotel($params, $langs, $isFullEdit){
		$desc = $params->description;
		$this->checkLangs($desc, $langs);
		$data = [];
		foreach(['name','info'] as $key){
			$data[$key] = (object)[];
			foreach($desc as $d){
				$lang = $d->lang;
				$data[$key]->$lang = $d->$key;
			}
			$data[$key] = json_encode($data[$key], JSON_UNESCAPED_UNICODE);
		}
		if($isFullEdit)
			foreach(['star', 'food'] as $key)
				$data[$key] = $params->$key;
		return $data;
	}




	/****************** УСЛУГИ ******************/

	private function apiTourList($params){
		return $this->apiServiceList('tour', $params);
	}
	private function apiExcursionList($params){
		return $this->apiServiceList('excursion', $params);
	}

	private function apiServiceList($type, $params){
		$seller =  $this->seller->id;
		$lang = $params->lang;
		$select = $this->model()->db()->select()
			->from('service',
				['id', 'status', 'type', 'town', 'name',
				'pay_days', 'stop_days', 'isstop' =>'(stop_date <= now())']
			)
			->join('tour', "service.id = tour.service", ['target', 'duration', 'img'])
			->where('service.seller = ?', $seller)
			->where('service.type = ?', $type)
			->order('id desc');
		$limit = 100;
		$offset = 0;
		if(! empty($params->query)){
			$q = $params->query;
			if(! empty($q->status)){
				$this->filterServiceStatus($select, $q->status);
			}
			if(! empty($q->target))
				$select->where('tour.target = ?', $q->target);
			if(! empty($q->limit) && 0 < $q->limit && $q->limit <= $limit)
				$limit = $q->limit;
			if(! empty($q->offset) && 0 < $q->offset)
				$offset = $q->offset;
			if (!empty($q->search))
				$select->where('service.name like ?', '%'.$q->search.'%');
		}
		$select->limit($limit + 1, $offset);
		$list = $select->query()->fetchAll(Zend_Db::FETCH_OBJ);
		$next = false;
		if(count($list) > $limit){
			array_pop($list);
			$next = true;
		}
		foreach($list as $l){
			foreach(['id','town','target', 'duration', 'pay_days', 'stop_days'] as $key)
				$l->$key = intval($l->$key);
			$l->name = $this->langName($l->name, $lang);

			if($l->isstop && $l->status != 'create')
				$l->status = 'stop';

		}
		return (object)['items'=>$list, 'next'=>$next];
	}
	private function filterServiceStatus($select, $status){
		if($status == ServiceModel::STOP){
			$select->where(
				"(service.status = 'stop' or service.status <> 'create' and service.stop_date <= now())"
			);
		}else{
			$select->where('service.status = ?', $status);
			if($status != ServiceModel::CREATE)
				$select->where('service.stop_date > now()');
		}
	}
	private function getService($id, array $filter = []){
		// извлоекает услугу текущего поставщика,
		// при отстутствии бросает исключение
		$seller = $this->seller->id;
		$select = $this->model()->db()
			->select()
			->from('service', [
				'id', 'status','type', 'town',
				'pay_days', 'stop_days', 'terms',
				'name', 'teaser', 'info', // lang
				'langs', // json int array
			])
			->where('service.seller = ?', $seller)
			->where('service.id = ?', $id);
		foreach($filter as $key => $val)
			$select->where('service.'.$key.' = ?', $val);
		$r = $select->query()->fetch(Zend_Db::FETCH_OBJ);
		if(empty($r))
			throw new RpcException("Услуга не найдена", 1);
		return $r;
	}
	// извлекает данные услуги из таблицы tour
	private function getTrip($id){
		return $this->model()->db()
		->select()
		->from('tour', [
			'target', 'duration',
			'difficulty', 'partcount', 'transfer',
			'collections', 'targets', 'sights', //json arrays
			'categories', 'tematics', // tree
			'program', // complex json
			'img', // str
			'gallery', // complex json
			'timetable',
			'food'
		])
		->where('service = ?', $id)
		->query()
		->fetch(Zend_Db::FETCH_OBJ);
	}

	private function checkFullEdit($service){
		/*
		$mode = $this->getEditMode($service->status);
		if($mode != 'full')
			throw new RpcException("Изменение услуги недоступно", 2);
		*/
		return true;
	}
	private function checkLimitEdit($service){
		/*
		$mode = $this->getEditMode($service->status);
		if($mode != 'limited')
			throw new RpcException("Изменение услуги недоступно", 2);
		*/
		return true;
	}


	private function apiTourGet($params){
		return $this->apiServiceGet('tour', $params);
	}
	private function apiExcursionGet($params){
		return $this->apiServiceGet('excursion', $params);
	}
	private function apiTourStatusGet($params){
		return $this->apiServiceStatusGet('tour', $params);
	}
	private function apiExcursionStatusGet($params){
		return $this->apiServiceStatusGet('excursion', $params);
	}
	private function getEditMode($status){
		switch($status){
			case TourModel::CREATE:
			case TourModel::BACK:
				return 'full';
			case TourModel::ACTIVE:
			case TourModel::STOP:
				return 'limited';
			case TourModel::CHECK:
			case TourModel::SLOCK:
			case TourModel::ALOCK:
				return 'readonly';
		}
		throw new Exception("Unexpected status: $status");
	}
	private function apiServiceStatusGet($type, $params){
		$id = $params->id;
		$lang = $params->lang;

		$r = $this->getService($id);
		if($r->type != $type)
			throw new RpcException("Услуга не найдена: ".$r->type, 1);

		if(ServiceModel::isTrip($r->type)){
			$t = $this->getTrip($id);
			foreach(((array)$t) as $key => $val)
				$r->$key = $t->$key;
		}
		LCache::getInstance()->setLang($lang);

		$status = (object)[
			'id' => $r->status,
			'edit' => $this->getEditMode($r->status),
		];
		$actions = [];
		switch($r->status){
			case TourModel::CREATE:
				$required = ServiceModel::validateService($r);
				if(empty($required)){
					$status->info = "".L('my-services-statusinfo-create');
					$actions[] = [
						'id' => 'check',
						'name' => "".L('my-services-action-check')
					];
				}else{
					$status->info = "".L('my-services-statusinfo-init');
					$status->required = [];
					foreach($required as $field)
						$status->required[] = ''.$field;
				}
				break;
			case TourModel::CHECK:
				$status->info = "".L('my-services-statusinfo-check');
				break;
			case TourModel::BACK:
				$status->info = "".L('my-services-statusinfo-back');
				$actions[] = [
					'id' => 'check',
					'name' => "".L('my-services-action-check')
				];
				break;
			case TourModel::ACTIVE:
				$status->info =  "".L('my-services-statusinfo-active');
				$actions[] = [
					'id' => 'lock',
					'name' => "".L('my-services-action-lock')
				];
				break;
			case TourModel::SLOCK:
				$status->info = "".L('my-services-statusinfo-slock');
				$actions[] = [
					'id' => 'unlock',
					'name' => "".L('my-services-action-unlock')
				];
				break;
			case TourModel::ALOCK:
				$status->info = "".L('my-services-statusinfo-alock');
				break;
			case TourModel::STOP:
				$status->info = "".L('my-services-statusinfo-stop');
				break;
		}
		$result = (object)[
			'status'=>$status,
			'actions'=>$actions
		];
		return $result;
	}
	private function apiTourStatusSet($params){
		return $this->apiServiceStatusSet('tour', $params);
	}
	private function apiExcursionStatusSet($params){
		return $this->apiServiceStatusSet('excursion', $params);
	}
	private function apiServiceStatusSet($type, $params){
		$action_status = [
			'check' => TourModel::CHECK,
			'lock' => TourModel::SLOCK,
			'unlock' => TourModel::ACTIVE,
		];
		$id = $params->id;
		$status = $action_status[$params->action];
		try{
			$this->model()->tour()->changeStatusSeller($id, $status, $this->seller->id);
		}catch(Base_ModelException $ex){
			throw new RpcException($ex->getMessage(), 2);
		}
		return $this->apiServiceStatusGet($type, $params);
	}
	private function apiServiceGet($type, $params){
		$id = $params->id;
		$lang = $params->lang;
		$isTrip = ServiceModel::isTrip($type);
		$isTour = ServiceModel::isTour($type);
		// извлекаем service
		$r = $this->getService($id);
		if($r->type != $type)
			throw new RpcException("Услуга не найдена: ".$r->type, 1);
		// добавляем в него данные из tour
		if($isTrip){
			$t = $this->getTrip($id);
			foreach(((array)$t) as $key => $val)
				$r->$key = $t->$key;
		}
		$res = (object)[];
		$res->id = intval($r->id);
		$res->type = $r->type;
		$res->status = $r->status;

		$langs = $this->getLangMap($this->intarray($r->langs));
		$res->lang = array_values($langs);

		// осн информация
		$info = $res->info = (object)[];
		$intkeys = ['target', 'town', 'duration', 'pay_days', 'stop_days', 'partcount'];
		$listKeys = ['targets', 'sights'];
		if($isTour){
			$intkeys = array_merge($intkeys, ['transfer','difficulty']);
			$listKeys = array_merge($listKeys, ['collections']);
		}else{
			$intkeys[] = 'food';
		}
		foreach($intkeys as $key)
			$info->$key = $r->$key === null ? null : intval($r->$key);
		foreach($listKeys as $key)
			$info->$key = $this->intarray($r->$key);

		$info->terms = (object)['fine0' => null,'fine20' => null,'fine50' => null,];
		if(! empty($r->terms)){
			foreach(json_decode($r->terms) as $t){
				list($fine, $days) = $t;
				$key = 'fine'.$fine;
				$info->terms->$key = $days;
			}
		}
		$info->categories = $this->prepareCategoryTematic($r->categories, $r->tematics);
		if(! $isTour){
			$t = json_decode($r->timetable);
			$info->timetable = empty($t) ? [] : $t;
		}

		// описание
		$keys = ['name', 'info', 'teaser'];
		foreach($keys as $key)
			$r->$key = empty($r->$key) ? (object)[] :  json_decode($r->$key);
		$desc = [];
		foreach($res->lang as $l){
			$d = (object)[];
			$d->lang = $l;
			foreach($keys as $key)
				$d->$key = isset($r->$key->$l) ? $r->$key->$l : null;
			$d->program = [];
			$desc[$l] = $d;
		}
		$program = json_decode($r->program);
		if(! empty($program))
			foreach($program as $p)
				foreach($desc as $l => $d){
					$v = (object)[];
					$v->img = $p->img ?: null;
					foreach(['title', 'text'] as $key)
						$v->$key = empty($p->$key->$l) ? null: $p->$key->$l;
					$d->program[] = $v;
				}
		$res->description = array_values($desc);

		//картинки
		$img = $res->images = (object)[];
		$img->cover = $r->img;
		$img->gallery = empty($r->gallery) ? [] : json_decode($r->gallery);
		foreach ($img->gallery as $cImg) {
			if (!isset($cImg->text)) {
				$cImg->text = null;
			}
		}

		// офферы
		$res->offers = $this->getOffers($type, $id, $langs);
		return $res;
	}

    /**
     * Формирует предложения по датам указанным в заявках
     * @param $type
     * @param $service_id
     * @param $langs
     * @return array
     */
	private function getOffers(
        $type,
        $service_id,
        $langs
    ) {
		$offers = $this->selectOffers($type, $service_id);
		// схлопываем мапы, убираем ненужные id, проставляем языки
		$offers = array_values($offers);
		foreach($offers as $hoffer) {
			$hoffer->offers = array_values($hoffer->offers);
			foreach($hoffer->offers as $doffer){
				unset($doffer->id); // offer.off
				$doffer->prices = array_values($doffer->prices);
				foreach($doffer->prices as $offer){
					unset($offer->id); // offer.id
					$offer->lang = $langs[$offer->lang];
				}
			}
		}
		$isTour = ServiceModel::isTour($type);
		if(!$isTour) {
			$offers = $offers[0]->offers;
		} else {
			$hotels = $this->getHotelList($service_id, $langs);
			$hotelsById = [];
			foreach ($hotels as $h) {
				$hotelsById[$h->id] = $h;
			}
			foreach ($offers as $offer) {
				$offer->hotel = $hotelsById[$offer->hotel];
			}
		}
		return $offers;
	}
	private function selectOffers($type, $service_id, $hotel_id = null){
		// получаем список оферов
		$select = $this->model()->db()
			->select()->from('offer')->where('service = ?', $service_id);
		if($hotel_id)
			$select->where('hotel = ?', $hotel_id);
		$list = $select->query()->fetchAll(Zend_Db::FETCH_OBJ);
		if(empty($list))
			return [];
		// получаем даты этих- оферов
		$select = $this->model()->db()->select()
			->from('offer_date', ['offer', 'date', 'stock', 'stock1', 'stock2'])
			->where('service = ?', $service_id)
			->order('date asc');
		if($hotel_id){
			$ids = [];
			foreach($list as $l)
				$ids[$l->id]= 1;
			$select->where('offer in (?)', array_keys($ids));
		}

		$dlist = $select->query()->fetchAll(Zend_Db::FETCH_OBJ);
		$dates = [];
		$isTour = ServiceModel::isTour($type);
		foreach($dlist as $l){
			if(empty($dates[$l->offer]))
				$dates[$l->offer] = [];
			$dates[$l->offer][] = (object) array_merge(
				['date' => $l->date],
				$isTour ? [
					'stock1' => (int)$l->stock1,
					'stock2' => (int)$l->stock2,
				] : ['stock' => (int)$l->stock]
			);
		}
		// группируем по отелю (в экскурсиях "отель" один == 0)
		// затем группируем по off (даты  + цены по языкам)
		$offers = [];
		foreach($list as $l){
			// оффер отеля (для экскурсий = 0) и его оферы
			$h = strval($l->hotel*1);
			if(! isset($offers[$h]))
				$offers[$h] = (object)[
					'hotel' => intval($h),
					'offers' => []
				];
			$hotel = $offers[$h];
			// оффер для дат
			$key = $l->off;
			if(! isset($hotel->offers[$key]))
				$hotel->offers[$key]= (object)[
					'id' => $key,
					'dates' => $dates[$l->id],
					'prices' => []
				];
			// для всех языков будут ОДИНАКОВЫЕ ДАТЫ!
			// todo добавиьт assert
			$offer = $hotel->offers[$key];
			// оффер для языка
			$o = (object)[];
			$offer->prices[$l->lang] = $o;

			$o->id = $l->id;
			$o->lang = $l->lang;
			if($isTour){
				$o->quota1 = intval($l->quota1);
				$o->quota2 = intval($l->quota2);
				// tour: quota == quota1 + quota2
			}else{
				$o->quota = intval($l->quota);
				// ex: quota1 == 0, quota2 = 0
			}
			$o->prices = [];
			foreach(json_decode($l->prices) as $p){
				$price = null;
				if(! empty($p)) {
					$price = (object)[
						'price' => intval($p[0]),
						'fee' => $p[1],
						'feeunit' => $p[2],
					];
				}
				$o->prices[] = $price;
			}
		}
		return $offers;
	}

	private function apiTourDeleteOffers($params){
		$service_id = $params->id;
		// извлекаем service
		$r = $this->getService($service_id);
		$this->checkFullEdit($r);
		if(! ServiceModel::isTour($r->type))
			throw new RpcException("Услуга не найдена", 1);

		$db = $this->model()->db();
		$select = $db->select()
			->from('offer', ['id'])
			->where('service = ?', $service_id)
			->where('hotel = ?', $params->hotel);
		$old_offers = $db->fetchCol($select);

		$db->beginTransaction();
		try{
			// удаляем старый вариант цен
			$db->delete('offer_date', $db->quoteInto('offer in(?)', $old_offers));
			$db->delete('offer', $db->quoteInto('id in(?)', $old_offers));
			$this->model()->offer()->updateXDate($db, $service_id);
			$db->rollBack();
			//$db->commit();
		}catch(Exception $ex){
			try{
				$db->rollBack();
			}catch(Exception $ignore){
			}
			throw $ex;
		}
		return 'ok';

	}


	private function apiTourSetOffers($params){
		return $this->apiServiceSetOffers('tour', $params);
	}
	private function apiExcursionSetOffers($params){
		return $this->apiServiceSetOffers('excursion', $params);
	}
	private function dump($data){
		echo json_encode($data, JSON_PRETTY_PRINT);
	}

    /**
     * @throws Zend_Exception
     * @throws RpcException
     * @throws Exception
     */
    private function apiServiceSetOffers(
        string $type,
        $params
    ) {
		$service_id = $params->id;
		// извлекаем service
		$r = $this->getService($service_id);
		$this->checkFullEdit($r);
		if($r->type != $type) {
            $lock_transaction->removeLockFlag( $table_lock );
            throw new RpcException("Услуга не найдена", 1);
        }

		$isTrip = ServiceModel::isTrip($type);
		if(! $isTrip) {
            $lock_transaction->removeLockFlag( $table_lock );
            throw new Exception("Not implemented");
        }
		$isTour = ServiceModel::isTour($type);
		$hotel = $isTour ? $params->hotel : null;
		$hotel_id = null;
		if (!is_null($hotel)) {
			if ($hotel->id) {
				$hotel_id = $hotel->id;
				$this->updateHotel($hotel, true);
			} else {
				$hotel->service = $service_id;
				$hotel_id = $this->apiHotelAdd($hotel)->id;
			}
		}
		// языки услуги (язык -> код)
		$langs = $this->getLangMap($this->intarray($r->langs));
		$langs = array_flip($langs);

		// у отеля м.б несколько  off (разные наборы даты+цены)
		// у экскурсий был один off, сейчас тоже станет несколько
		// сейчас просто сносим старое, добавляем новое с новыми ключами
		// потом сверим старое с новым, и минимизируем обновления базы
		// идентификаторы оферов, которые уже есть в базе


		// новые оферы
		$offers = $params->offers;
		// проверяем и заменяем ключи языков
		$lang_error = 'Требуются языки: '.implode(', ',array_keys($langs));
		$dset = [];
		$dmin = date('Y-m-d');
		$dmax = date('Y-m-d', time() + 60*60*24*365);
		foreach($offers as $o){
			// проверяем даты
			foreach($o->dates as $date){
				$d = $date->date;
				if (strcmp($d, $dmin) < 0) {
					// throw new RpcException("Прошедшая дата: $d", 4);
				}
				if(strcmp($d, $dmax) > 0) {
					throw new RpcException("Слишком далекая дата: $d", 4);
				}
				if(isset($dset[$d]))
					throw new RpcException("Дубликат даты: $d", 4);
				$dset[$d] = true;
			}
			# кол-во языков в ценах не соответствует услуге
			if(count($langs) != count($o->prices))
				throw new RpcException($lang_error, 3);
			$lset = [];
			foreach($o->prices as $p){
				# дубликат языка в ценах
				if(isset($lset[$p->lang]))
					throw new RpcException($lang_error, 3);
				$lset[$p->lang] = true;
				# язык цены не соответствует услуге
				if(! isset($langs[$p->lang]))
					throw new RpcException($lang_error, 3);
				$p->lang = $langs[$p->lang];
				// see OfferModel->getDefaultPrice
				// GIRUS-189 базовая цена всегда из первой позиции
				$p->price = $p->prices[0]->price;
				// схлопываем цены
				$prices = [];
				foreach($p->prices as $v)
					if(empty($v))
						$prices[] = null;
					else
						$prices[] = [
							strval($v->price),
							strval($v->fee),
							$v->feeunit
						];
				$p->prices = json_encode($prices);
				# see OfferModel->preparePriceQuota
				if($isTour)
					$p->quota = $p->quota1 + $p->quota2;
				else
					$p->quota1 = $p->quota2 = 0;
			}
			//$this->dump($o->prices);
		}


        $table_lock = 'offer';
        $lock_transaction = new \TransactionController\LockTransaction() ;
        $has_lock_file = $lock_transaction->hasLockFlag( $table_lock );

        if ($has_lock_file) {
            $file_exist = $lock_transaction->waitQuery( $table_lock, 1 , 20);
            if ($file_exist)
                throw new RpcException("Услуга временно не доступна", 1);
        }
        $lock_transaction->setLockFlag( $table_lock );

		$now = date("Y-m-d H:i:s");
		$db = $this->model()->db();
		$db->beginTransaction();
		try{
			$select = $db->select()->from('offer', ['id']);
			$select->where('service = ?', $service_id);
			if($isTour)
				$select->where('hotel = ?', $hotel_id);
			$old = $db->fetchCol($select);
			// удаляем старый вариант цен
			if($old){
				$db->delete('offer_date', $db->quoteInto('offer in(?)', $old));
				$db->delete('offer', $db->quoteInto('id in(?)', $old));
			}
            $offer_id_model = $this
                ->model()
                ->id();
            /**
             * @var IdModel $offer_id_model
             */
            $offer_id = $offer_id_model
                ->getLastId($db, 'offer');
            $count_records = 0;

			foreach($offers as $o) {
				// набор дат + цены (по языкам)
				//$this->dump($o);
				$dates = $o->dates;
				$off = null;
				foreach($o->prices as $p){
					// цены для языка
                    $offer_id++;
					if(empty($off))
						$off = $offer_id;
					#$this->dump($p);
					$insert_offer = [
						'id' => $offer_id,
						'off' => $off,
						'type' => $type,
						'service' => $service_id,
						'ctime' => $now,
						'mtime' => $now,
						'lang' => $p->lang,
						'prices' => $p->prices,
						'price' => $p->price,
						'quota' => $p->quota,
						'quota1' => $p->quota1,
						'quota2' => $p->quota2,
					];
					if($isTour)
						$insert_offer['hotel'] = $hotel_id;

					// сохраняем офер
//                    var_dump($insert_offer);exit;
					$db->insert('offer', $insert_offer);
                    $count_records++;
					$this->logger()->debug('insert offer', $insert_offer);
					// для первого языка вставляем все даты
					if($offer_id == $off) {
						$insert_date = [
							'offer' => $offer_id,
							'service' => $service_id,
							'qty' => 0,
							'qty1' => 0,
							'qty2' => 0,
						];
						foreach ($dates as $date){
							$db->insert('offer_date', array_merge(
								$insert_date,
								['date' => $date->date],
								$isTour ? [
									'stock1' => $date->stock1,
									'stock2' => $date->stock2,
									'stock' => $date->stock1 + $date->stock2
								] : ['stock' => $date->stock]
							));
							$this->logger()->debug('insert offer date', (array)$date);
						}
					} else {
						// для остальных языков копируем вставленное
						$query = "insert into offer_date(".
							"offer, service, date, stock, ".
							"stock1, stock2, qty, qty1, qty2".
						") select ".
							"$offer_id, service, date, stock, ".
							"stock1, stock2, qty, qty1, qty2 ".
						"from offer_date where offer = $off";
						$db->query($query);
					}
				}
			}

            $offer_id_model->upToVal($db, 'offer', $count_records);
            $this->logger()->debug('total count offer insert', ['count_records'=>$count_records]);
			$this->model()->offer()->updateXDate($db, $service_id);
			//$db->rollBack();
			$db->commit();
		} catch(Exception $ex) {
			try{
				$db->rollBack();
			}catch(Exception $ignore){
			}
			throw $ex;
		} finally {
            $lock_transaction->removeLockFlag( $table_lock );
        }
		return 'ok';
	}





	// lang id -> code
	private function getLangMap($ids = null){
		$select = $this->model()->db()->select()->from('lang', ['id', 'code']);
		if(!empty($ids))
			$select->where('id in (?)', $ids);
		$list = $select->query()->fetchAll(Zend_Db::FETCH_OBJ);
		$res = [];
		foreach($list as $l)
			$res[$l->id] = strtolower($l->code);
		return $res;
	}

	private function prepareCategoryTematic($clist, $tlist){
		$res = [];
		if(! empty($clist))
			foreach(json_decode($clist) as $v)
				$res[] = intval($v) << 16;
		if(! empty($tlist))
			foreach(json_decode($tlist) as $v){
				list($c, $t) = explode('_', $v);
				$res[] = (intval($c) << 16) | intval($t);
			}
		return $res;
	}

	private function intarray($val){
		if(empty($val)) return [];
		$res = [];
		foreach(json_decode($val) as $v)
			$res[] = intval($v);
		return $res;
	}

	private function apiTourAdd($params){
		return $this->apiServiceAdd('tour', $params);
	}
	private function apiExcursionAdd($params){
		return $this->apiServiceAdd('excursion', $params);
	}
	private function apiServiceAdd($type, $params){
		$seller = $this->seller->id;
		$data = [
			'seller' => $seller,
			'type' => $type,
		];
		// языки передаютчся как json!
		$code2id = array_flip($this->getLangMap());
		$langs = [];
		foreach($params->lang as $code)
			$langs[] = strval($code2id[$code]);
		$data['langs'] = json_encode($langs);

		$info = $params->info;
		$this->prepareInfo($type, $info, $data);

		$id = $this->model()->service()->addService($seller, $data);
		return ['id' => $id];
	}




	private function apiTourSetInfo($params){
		return $this->apiServiceSetInfo('tour', $params, true);
	}
	private function apiExcursionSetInfo($params){
		return $this->apiServiceSetInfo('excursion', $params, true);
	}
	private function apiTourUpdateInfo($params){
		return $this->apiServiceSetInfo('tour', $params, false);
	}
	private function apiExcursionUpdateInfo($params){
		return $this->apiServiceSetInfo('excursion', $params, false);
	}

	private function apiServiceSetInfo($type, $params, $isFullEdit){
		$id = $params->id;
		$info = $params->info;
		$data = ['type' => $type];
		$r = $this->getService($id);
		if($isFullEdit){
			$this->checkFullEdit($r);
			$this->prepareInfo($type, $info, $data);
		}else{
			$this->checkLimitEdit($r);
			$this->prepareUpdateInfo($type, $info, $data);
		}
		if($r->stop_days == $data['stop_days']) unset($data['stop_days']);
		$this->model()->service()->updateService($id, $data);
		return 'ok';
	}
	private function prepareInfo($type, $info, &$data){
		// эти данные копируем как есть
		$keys = [
			'target', 'town', 'pay_days', 'stop_days',
			 'duration', 'partcount', 'sights', 'targets',
		];
		if(ServiceModel::isTour($type))
			$keys = array_merge($keys, ['transfer','difficulty', 'collections']);
		else
			$keys = array_merge($keys, ['food', 'timetable']);
		$this->copyByKeys($info, $data, $keys);
		if(! empty($info->categories)){
			$clist = [];
			$tlist = [];
			foreach($info->categories as $id){
				$c = $id >> 16;
				if(! $c) throw new Exception("Invalid category id: $id");
				if(! in_array($c, $clist))
					$clist[] = $c;
				$t = $id & 0xffff;
				if(! $t) continue;
				$t =  $c.'_'.$t;
				if(! in_array($t, $tlist))
					$tlist[] = $t;
			}
			$data['categories'] = json_encode($clist);
			if(! empty($tlist))
				$data['tematics'] = json_encode($tlist);
		}
		$terms = [];
		foreach([0, 20, 50] as $fine){
			$key = 'fine'.$fine;
			if(isset($info->terms->$key))
				$terms[] = [$fine, $info->terms->$key];
		}
		if($terms)
			$data['terms'] = json_encode($terms);
	}
	private function prepareUpdateInfo($type, $info, &$data){
		// эти данные копируем как есть
		$keys = [ 'pay_days', 'stop_days'];
		if(ServiceModel::isTour($type))
			$keys[] = 'collections';
		else
			$keys[] = 'timetable';
		$this->copyByKeys($info, $data, $keys);
	}
	private function copyByKeys($info, &$data, $keys){
		foreach($keys as $key){
			$val = $info->$key;
			if(is_array($val)){
				if(! empty($val))
					$data[$key] = json_encode($val);
			}else{
				if($val !== null)
					$data[$key] = $val;
			}
		}
	}


	// проверяет точное соответствие данных вида
	// [{lang:'ru', ...}, {lang:'en', ...}, ...]
	// указанному списку языков
	private function checkLangs($data, $langs){
		if(! $this->_checkLangs($data, $langs))
			throw new RpcException('Требуются языки: '.implode(', ',$langs), 3);
	}
	private function _checkLangs($data, $langs){
		$langs = array_values($langs);
		if(count($data) != count($langs))
			return false;
		$set = [];
		foreach($data as $d){
			$l = $d->lang;
			if(!in_array($l, $langs))
				return false;
			if(!empty($set[$l]))
				return false;
			$set[$l] = 1;
		}
		return true;
	}

	private function apiTourSetDescription($params){
		return $this->apiServiceSetDescription('tour', $params, true);
	}
	private function apiExcursionSetDescription($params){
		return $this->apiServiceSetDescription('excursion', $params, true);
	}
	private function apiTourUpdateDescription($params){
		return $this->apiServiceSetDescription('tour', $params, false);
	}
	private function apiExcursionUpdateDescription($params){
		return $this->apiServiceSetDescription('excursion', $params, false);
	}

	private function apiServiceSetDescription($type, $params, $isFullEdit){
		$id = $params->id;
		$r = $this->getService($id);
		if($isFullEdit){
			$this->checkFullEdit($r);
		}else{
			$this->checkLimitEdit($r);
		}

		$desc = $params->description;
		$langs = $this->getLangMap($this->intarray($r->langs));
		$this->checkLangs($desc, $langs);

		$data = [];

		$keys = ['name', 'info', 'teaser'];
		foreach($keys as $key)
			$data[$key] = (object)[];
		foreach($desc as $ld){
			$lang = $ld->lang;
			foreach($keys as $key)
				$data[$key]->$lang = $ld->$key;
		}
		if($isFullEdit){
			$program = [];
			foreach($desc[0]->program as $p)
				$program[] = (object)[
					'title' => (object)[],
					'text' => (object)[],
					'img' => $p->img ?: null
				];
			$pcount = count($program);
			foreach($desc as $ld){
				$lang = $ld->lang;
				// @todo перенести проверки в валидаторы параметров!
				if(count($ld->program) != $pcount)
					throw new RpcException('Не совпадает кол-во пунктов программы', -32602);
				for($i = 0; $i < $pcount; $i++){
					$p = $program[$i];
					$d = $ld->program[$i];
					$p->title->$lang = $d->title;
					$p->text->$lang = $d->text;
					// @todo перенести проверки в валидаторы параметров!
					if($d->img != $p->img)
						throw new RpcException('Не совпадают картинки программы', -32602);
				}
			}
			$data['program'] = $program;
		}
		foreach($data as $key => $val)
			$data[$key] = json_encode($data[$key], JSON_UNESCAPED_UNICODE);
		$data['type'] = $type;
		$this->model()->service()->updateService($id, $data);
		return 'ok';
	}


	private function apiTourSetImages($params){
		return $this->apiServiceSetImages('tour', $params);
	}
	private function apiExcursionSetImages($params){
		return $this->apiServiceSetImages('excursion', $params);
	}
	private function apiServiceSetImages($type, $params){
		$id = $params->id;
		$r = $this->getService($id);
		$this->checkFullEdit($r);
		$langs = $this->getLangMap($this->intarray($r->langs));
		$images = $params->images;
		$gallery = [];
		foreach($images->gallery as $g){
			if(isset($g->text))
				$this->checkLangs($g->text, $langs);
			$gallery[] = $g;
		}
		$data = [
			'type'=>$r->type,
			'img' => $images->cover,
			'gallery' => json_encode($gallery, JSON_UNESCAPED_UNICODE)
		];
		$this->model()->service()->updateService($id, $data);
		return 'ok';
	}


	private function apiUserGetProfile($params){
		$u = $this->seller;
		return (object)[
			'name' => $u->name,
			'phone' => $u->phone,
		];
		return 'ok';
	}
	private function apiUserSetProfile($params){
		$id = $this->seller->id;
		$data = ['name' => $params->name, 'phone' => $params->phone];
		$this->model()->user()->saveProfile($id, $data);
		return 'ok';
	}

	private function apiUserSetPassword($params){
		$id = $this->seller->id;
		$this->model()->user()->changePassword($id, $params->password);
		return 'ok';
	}
	private function apiFeedbackList($params){
		$user_id = $this->seller->id;
		$opt = (object)[
			'user' => $user_id,
			'sort'=>'ctime desc',
			'limit' => 1000,
		];
		$list =  $this->model()->msg()->getList($opt);
		$res = [];
		if(! empty($list)){
			$ids = [];
			foreach($list as $l){
				$res[] = (object)[
					'author' => $l->author,
					'time' => $l->ctime,
					'text' => $l->msg,
				];
				if($l->author == MsgModel::ADMIN && empty($l->rtime))
					$ids[] = $l->id;
			}
			if($ids)
				$this->model()->msg()->setUserRead($user_id, $ids);
		}
		return $res;
	}
	private function apiFeedbackSend($params){
		$user_id = $this->seller->id;
		$this->model()->msg()->addUserMessage($user_id, $params->text);
		return 'ok';
	}


	private function apiOrderReport($params){
		$date = $params->date;
		$vals = (object)[];
		$vals->seller = $this->seller->id;
		$vals->report = $params->report;
		$vals->group = $params->group;
		$vals->start_date = $date->min;
		$vals->end_date = $date->max;
		$vals->service_type = $params->service_type;

		$report = $this->model()->report()->_getSaleReport($vals, false);
		$data = [];
		foreach($report->data as $d)
			if(!$d->total)
				$data[] = (object)[
					'group' => strval($d->name),
					'count' => intval($d->count),
					'cost' => intval($d->cost),
				];
		$info = (object)[];
		$info->created = date("Y-m-d H:i:s");
		$info->timing = strval($report->info->timing);

		$dt = $this->datetime();
		$query = [
			'createreport'=>1,
			'format'=> 'xlsx',
			'report'=> $params->report,
			'group'=> $params->group,
			'sdate'=> $dt->date_ui2db($date->min),
			'edate'=> $dt->date_ui2db($date->max),
			'service_type' => $params->service_type,
		];
		$info->download = $this->createUrl('seller_report', [], $query);
		return (object)[
			'info' => $info,
			'data' => $data
		];
	}
	// todo разобраться с форматами данных, сейчас помойка
	private function apiOrderList($params){
		$seller_id = $this->seller->id;
		$opt = (object)['seller' => $seller_id];
		$list = $this->model()->order()->getList($opt);
		$res = [];
		$uh = $this->urlHelper();
		foreach($list as $l){
			$r = (object)[];
			$r->id = intval($l->id);
			$r->status = $l->status;
			$r->service = intval($l->service);
			$r->service_type = $l->service_type;
			$r->pay = intval($l->pay);
			$r->cost = intval($l->cost);
			$r->msg_count = intval($l->msg_user);

			$r->service_info = $l->_service_type.': '.$l->_service_info;
			$r->order_info = $l->_date.', '.implode(', ', $l->summary);
			$r->order_url = $uh->url(['id' => $l->id], 'seller_order');
			$srv_key = ['id' => $l->service, 'service'=> $l->service_type];
			$r->service_url = $uh->url($srv_key, 'seller_service_edit');
			$res[] = $r;
		}
		return $res;
	}

	private function getOrder($order_id){
		$order = $this->model()->order()->get($order_id);
		if(empty($order))
			throw new RpcException("Завяка не найдена", 1);
		if($order->seller != $this->seller->id)
			throw new RpcException("Завяка не найдена", 1);
		$this->logger()->debug('order', ['order' => $order]);
		return $order;
	}

	private function apiOrderGet($params){
		$order = $this->getOrder($params->id);
		if($order->status == OrderModel::COMPLETED){
			$u = $this->model()->user()->get($order->user);
			$order->_user = (object)[];
			$order->_user->name = $u->name;
			$order->_user->email = $u->email;
			$order->_user->phone = $u->phone;
		}

		$details = [];
		foreach($order->details as $pair)
			$details[] = [strval($pair[0]), strval($pair[1])];
		$order->details = $details;

		foreach(['id','cost','pay','back', 'fine', 'visa_fine'] as $key)
			$order->$key = $order->$key ? intval($order->$key) : null;

		$payments = $this->model()->payment()->getOrderPayments($order->id);
		$order->payments = [];
		foreach($payments as $p)
			if($p->status == PaymentModel::COMPLETED)
				$order->payments[] = $p;
		$order->service_info = $order->_service_type.': '.$order->_service_info;
		$order->order_info = $order->_date.', '.implode(', ', $order->summary);
		return $order;

	}


	private function apiOrderFeedbackList($params){
		$order_id = $params->id;
		$order = $this->getOrder($order_id);
		$list = $this->model()->orderMsg()->getOrderMessages($order_id);
		$res = [];
		if(! empty($list)){
			$ids = [];
			foreach($list as $l){
				$res[] = (object)[
					'author' => $l->author,
					'time' => $l->ctime,
					'text' => $l->msg,
				];
				if($l->author ==  OrderMsgModel::USER && empty($l->rtime))
					$ids[] = $l->id;
			}
			if($ids)
				$this->model()->orderMsg()->setRead(OrderMsgModel::SELLER, $order_id, $ids);
		}
		return $res;
	}

	private function apiOrderFeedbackSend($params){
		$order_id = $params->id;
		$order = $this->getOrder($order_id);
		$this->model()->orderMsg()
			->addMessage($order_id, $params->text, OrderMsgModel::SELLER);
		return 'ok';
	}

		private function apiOrderSummary($params){
		$seller = $this->seller;
		$report = $this->model()->order()
			->getUserStat($seller->type, $seller->id);
		if(empty($report))
			return [];

		foreach($report as $r){
			unset($r->_mintime);
			unset($r->_maxtime);
			$r->count = intval($r->count);
		}
		return $report;
	}


	private function apiServiceSummary($params){
		$seller = $this->seller->id;
		$status = "if(service.stop_date > now() or status = 'create', status, 'stop')";
		$cols = [
			'type' => 'type',
			'st' => $status,
			'count' => 'count(*)',
		];
		$list = $this->model()->db()
			->select()
			->from('service', $cols)
			->where('seller=?', $seller)
			->group(['st', 'type'])
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);
		foreach($list as $l){
			$l->status = $l->st;
			unset($l->st);
			$l->count = intval($l->count);
		}
		return $list;
	}



}
