<?php
/**
* Главный контроллер сайта.
*/

class IndexController extends Base_SiteController{

	private $lang;
	private $filterKeys = ['quarter','month','target','acmd','transfer','category','tematics','difficulty','collection', 'sight'];
	private $filterRangeKeys = ['datemin','datemax','durationmin','durationmax','pricemin','pricemax'];

	public function preDispatch(){
		parent::preDispatch();
		$this->isPartner = ! empty($this->auth->partner->user);
		$this->view->isPartner = $this->isPartner;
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

	// настройки поиска
	private function initSearch($service_type){
		$search  = (object)[];
		$search->type = $service_type;
		$r = $this->_request;

		foreach(array_merge($this->filterRangeKeys, $this->filterKeys) as $key)
		{
			if(in_array($key, ['datemin','datemax']))
			{
				$val = $r->getParam($key);

				if(preg_match('/^\d{4}-\d{2}-\d{2}$/', $val))
					$search->$key = $val;
			}
			else
			{
				if(in_array($key, $this->filterRangeKeys))
				{
					$val = intval($r->getParam($key));

					if($val > 0)
						$search->$key = $val;
				}
				else if($r->getParam($key))
					{
                        $val = $r->getParam($key);

						if(count($val) > 0)
							$search->$key = $val;
					}
			}
		}

		$this->view->search = $search;
		return $search;
	}

	public function startAction(){
		$this->setNoRender();
		$this->redirectTo('default');
	}



	public function robotsAction(){
		$this->setNoRender();
		header('Content-Type: text/plain');
		echo "User-agent: *\n";
        echo "Sitemap: " . Zend_Registry::get('config')->site . "/sitemap/IndexSiteMap.xml\n";
		if($this->isTest()) {
			echo "Disallow: /\n";
		}
		echo "Disallow: /ru/tour/search\n";
		echo "Disallow: /ru/excursion/search\n";
		echo "Disallow: /ru/seller\n";
		echo "Disallow: /ru/my\n";
		echo "Disallow: /ru/token\n";
	}





	public function indexAction(){
		$this->initSearch(ServiceModel::TOUR);

		$opt = (object)[];
		$opt->sale = (object)[];
		$opt->sale->type = ServiceModel::TOUR;
		$opt->lang = ML::getServiceLangIds($this->lang);
		$opt->limit = 1000;
		$this->view->sights = $this->model()->search()->getSaleSitghts($opt)->list;
		# todo  убрать после выкладки GIRUS-223 и переиндексации через 10 мин
		try{
			$opt->target_top = 1;
			$this->view->targets = $this->model()->search()->getSaleTargets($opt)->list;
		}catch(Exception $ex){
			$this->view->targets = [];
		}
		$this->view->collections = $this->model()->search()->getSaleCollections($opt)->list;



		$opt = (object)[];
		$opt->type = ServiceModel::TOUR;
		$opt->lang = ML::getServiceLangIds($this->lang);
		$opt->limit = 100;
		$opt->sort = 'rating desc';
		$opt->ratingmin = 1;
		# todo GIRUS-252 после выкладки и реиндекса убрать try-catch
		try{
			$result = $this->model()->search()->getSaleList($opt);
			$this->view->tours = $result->list;
		}catch(Exception $ignore){}

		# todo GIRUS-245 после выкладки и реиндекса убрать try-catch
		try{
			$total = $this->model()->search()->getTotal();
			$res = (object)[];
			foreach(['tour', 'excursion', 'seller', 'target'] as $key){
				$count = $total->$key;
				$r = $res->$key = (object)[];
				$r->count = $count;
				$r->unit = new LNumber($count, 'number-'.$key, false);
			}



			$this->view->total = $res;
		}catch(Exception $ignore){}

	}


	public function targetsAction(){
		$this->initSearch(ServiceModel::TOUR);
		$limit = 6;

		$r = $this->_request;

		$opt = (object)[];
		$opt->sale = (object)[];
		$opt->sale->type = ServiceModel::TOUR;
		$opt->lang = ML::getServiceLangIds($this->lang);

		//$opt->sort = 'tour_count desc';
		$opt->limit = $limit+1;
		$opt->offset = intval($r->getParam('offset'));
		//$list =  $this->model()->target()->getSiteList($opt);
		$list = $this->model()->search()->getSaleTargets($opt)->list;
		$hasNext = count($list) > $limit;
		if($hasNext)
			array_pop($list);
		$this->view->list = $list;
		if($hasNext){
			$query = $r->getQuery();
			$query['offset'] = $opt->offset + $limit;
			$this->view->next = $this->createUrl('targets', [], $query);
		}

	}



	public function toursAction(){
		$this->serviceList(ServiceModel::TOUR);
	}
	public function excursionsAction(){
		$this->serviceList(ServiceModel::EXCURSION);
	}
	public function guidesAction(){
		$this->serviceList(ServiceModel::GUIDE);
	}
	public function translatorsAction(){
		$this->serviceList(ServiceModel::TRANSLATOR);
	}



	const LIMIT = 10;

	private function getLimits(){
		return [10 => '10', 50 => '50', 100 => '100'];
	}
	private function getSorts(){
		return [
			'date asc' => L('search-result-sort-date'),
			'price asc' => L('search-result-sort-priceasc'),
			'price desc' => L('search-result-sort-pricedesc')
		];
	}
	private function buildSorts($type) {
		$sorts = $this->getSorts();
		$builder = Zend_Registry::get('seo');
		$params = $this->getSearchParams();
		unset($params['offset']);
		$req = $this->getRequest();
		$res = [];
		$curr = $req->getParam('sort');
		$isFirst = true;
		foreach ($sorts as $sortKey => $sortName) {
			if ($isFirst) {
				unset($params['sort']);
			} else {
				$params['sort'] = $sortKey;
			}
			$res []= (object)[
				'name' => $sortName,
				'href' => $builder->buildServiceListUrl($type, $params),
				'active' => $sortKey === $curr || ($isFirst && !$curr),
			];
			$isFirst = false;
		}
		return $res;
	}
	private function buildLimits($type) {
		$limits = $this->getLimits();
		$builder = Zend_Registry::get('seo');
		$params = $this->getSearchParams();
		unset($params['offset']);
		$req = $this->getRequest();
		$res = [];
		$curr = $req->getParam('limit');
		$isFirst = true;
		foreach ($limits as $limit) {
			if ($isFirst) {
				unset($params['limit']);
			} else {
				$params['limit'] = $limit;
			}
			$res []= (object)[
				'name' => $limit,
				'href' => $builder->buildServiceListUrl($type, $params),
				'active' => $limit === $curr || ($isFirst && !$curr),
			];
			$isFirst = false;
		}
		return $res;
	}
	private function _getSearchParam($name, $vals){
		$val = $this->_request->getParam($name);
		return isset($vals[$val]) ? $val : array_keys($vals)[0];
	}
	private function getLimit(){
		return $this->_getSearchParam('limit', $this->getLimits());
	}
	private function getSort(){
		return $this->_getSearchParam('sort', $this->getSorts(null));
	}

	private function getOffset(){
		$offset = intval($this->_request->getParam('offset'));
		return max($offset, 0);
	}

	private static function toDateString(null | int | string $v): ?string {
		if (!$v) {
			return null;
		}
		if (str_contains($v, "-")) {
			$parts = explode("-", $v);
			list($year, $month, $day) = $parts;
			return join('.', [$day, $month, $year]);
		}
		$matched = preg_match("~(\d{4})(\d{2})(\d{2})~", $v."", $parts);
		if (!$matched) {
			return null;
		}
		list($all, $year, $month, $day) = $parts;
		return join('.', [$day, $month, $year]);
	}
	private function buildRangeFilter(
		string $name,
		string $keyword,
		$min,
		$max,
		$inputType,
		string | array | null $unit = null
	): array {
		$minval = $this->getRequest()->getParam($keyword.'min');
		$maxval = $this->getRequest()->getParam($keyword.'max');

		$res = [
			'type' => 'range',
			'inputType' => $inputType,
			'name' => $name,
			'keyword' => $keyword,
			'min' => $min,
			'max' => $max,
			'minval' => $inputType === 'number' ? ($minval ? $minval * 1 : null) : $minval,
			'maxval' =>  $inputType === 'number' ? ($maxval ? $maxval * 1 : null) : $maxval,
			'unit' => $unit
		];
		if ($inputType === 'date') {
			foreach (['min', 'max', 'minval', 'maxval'] as $p) {
				$res[$p] = self::toDateString($res[$p]);
			}
		}
		return $res;
	}
	private function buildMultiFilter(
		string $type,
		string $name,
		string $keyword,
		array $dict,
		object $visible,
		array $avail,
		bool $isAjax,
	): array
	{
		$params = $this->getSearchParams();
		unset($params['offset']);
		$allChecked = $params[$keyword] ?? [];
		$items = ['checked' => [], 'available' => [], 'disabled' => []];
		$builder = Zend_Registry::get('seo');
		foreach ($dict as $item) {
			$id = $item->id;
			$index = array_search($id, $allChecked);
			$checked = $index !== false;
			if (!isset($visible->$id) && !$checked) {
				continue;
			}
			$itemParams = $params;
			if ($checked) {
				unset($itemParams[$keyword][$index]);
			} else {
				$itemParams[$keyword][]= $id;
			}
			$fi = [
				'id' => $id,
				'checked' => $checked,
				'available' => isset($avail[$id]),
				'href' => ''
			];
			if (!$isAjax || true) {
				$fi['name'] = $item->name;
			}
			if ($fi['available'] || $fi['checked']) {
				$fi['href'] = $builder->buildServiceListUrl($type, $itemParams);
			}
			$items [$checked ? 'checked' : ($fi['available'] ? 'available' : 'disabled')][]= (object) $fi;
		}
		$sorted = $items['checked'];
		$added = count($sorted);
		$others = array_merge($items['available'], $items['disabled']);
		$needToggle = count($sorted) + count($others) > 10;
		foreach ($others as $item) {
			if ($added >= 5 && $needToggle) {
				$sorted []= (object)['toggle' => true];
				$needToggle = false;
			}
			$sorted []= $item;
			$added++;
		}
		$res = [
			'keyword' => $keyword,
			'type' => 'multi',
			'items' => $sorted,
		];
		if (!$isAjax) {
			$res['name'] = $name;
		}
		return $res;
	}
	protected function getSearchParams() {
		$params = $this->getRequest()->getParams();
		unset($params['controller']);
		unset($params['action']);
		unset($params['lang']);
		return $params;
	}
	private function buildFilters(string $type, array $facets, bool $isAjax): array {
		$model = $this->model()->search();
		$dicts = $model->getFiltersDicts($this->lang);
		$visible = $this->model()->search()->getFiltersVisible($type, $this->lang);
		$fPrice = $facets['price'];
		$fDate = (object) $facets['date'];
		$fDur = $facets['duration'];
		$mf = function (string $name, string $kw) use ($type, $dicts, $visible, $facets, $isAjax) {
			$vis = ((object) $visible)->$kw;
			return $this->buildMultiFilter(
				$type,
				$name,
				$kw,
				$dicts->$kw,
				(object) $vis,
				$facets[$kw],
				$isAjax,
			);
		};
		$isTour = $type === 'tour';
		$res = [
			$this->buildRangeFilter(
				$isTour ? 'Бюджет (на двоих)' : 'Бюджет',
				'price',
				$fPrice->min ?? 0,
				$fPrice->max ?? 0,
				'number',
				'₽',
			),
			$this->buildRangeFilter(
				'Дата начала путешествия',
				'date',
				$fDate->min ?? 0,
				$fDate->max ?? 0,
				'date'
			),
			$mf('Сезон', 'quarter'),
			$mf('Месяц', 'month'),
			$this->buildRangeFilter(
				'Продолжительность',
				'duration',
				$fDur->min ?? 0,
				$fDur->max ?? 0,
				'number',
				$isTour ? ['день', 'дня', 'дней'] : ['минута', 'минуты', 'минут']
			),
			$mf('Направление', 'target'),
		];
		if ($isTour) {
			$res []= $mf('Размещение', 'acmd');
			$res []= $mf('Проезд к месту начала тура', 'transfer');
		}
		$res []= $mf('Категория', 'category');
		if($isTour){
			$res []= $mf('Тематика', 'tematics');
			$res []= $mf('Уровень сложности', 'difficulty');
			$res []= $mf('Коллекция', 'collection');
		}
		return $res;
	}

	public function serviceList($type){
		# ajax подгрузка внутрь страницы ?
		$r = $this->_request;
		$isAjax = $r->getHeader('X-Requested-With') == 'XMLHttpRequest';
		# идет загрузка страницы целиком
		# либо это новый поиск, либо переход по ссылкам пагинации
		$search = $this->initSearch($type);
		$urlBuilder = Zend_Registry::get('seo');
		$this->view->resetUrl = $urlBuilder->buildServiceListUrl($type, []);
		$this->view->limits = $this->buildLimits($type);
		$this->view->sorts = $this->buildSorts($type);


		$sort = $this->getSort();
		$limit = $this->getLimit();
		$offset = $this->getOffset();

		$opt = (object)[
			'type' => $type,
			'lang' => ML::getServiceLangIds($this->lang),
			'partner' => $this->isPartner,
			'sort' => $sort,
			'limit' => $limit,
			'offset' => $offset,
			'facet' => '*'
		];

		# инициализируем параметры поиска из формы
		foreach (array_merge($this->filterRangeKeys, $this->filterKeys) as $key) {
			if(! empty($search->$key)) {
				$opt->$key = $search->$key;
			}
		}

		$this->view->listHeader = ServiceModel::getTypeNames($type);
		# выполняем  поиск
		$result = $this->model()->search()->getSaleList($opt);
		$this->view->filters = $this->buildFilters($type, $result->facet, $isAjax);
		$this->view->seo = $this->seoDataProvider()->getForSearch($type.'s', $this->getSearchParams());
		if($this->isTest()){
			echo "\n\n<!--\n";
			echo $this->json($opt)."\n\n";
			echo $result->sql."\n";
			if(isset($result->facet['category']))
				echo $this->json($result->facet['category']);
			echo "-->";
		}
		# что-то найдено
		$facet = (object)[];
		if(! empty($result)){
			$p = $offset / $limit + 1;
			$total = $result->total;
			$this->view->list = array_slice($result->list, 0, $limit);
			$this->view->total = $total;
            $this->view->page = $p;
            $this->view->limit = $limit;
			# ссылка на след страницу результатов
			$nextOffset = $offset + $limit;
			$hasNext = $result->total > $nextOffset;
            $hasPrev = $offset != 0;

			$q = $this->getSearchParams();

            if($hasPrev)
            {
				$nq = $q;
				unset($nq['offset']);
				if ($offset - $limit > 0) {
					$nq['offset'] = $offset - $limit;
				}
				$this->view->prev = $urlBuilder->buildServiceListUrl($type, $nq);
            }

			if($hasNext){
				$this->view->next = $urlBuilder->buildServiceListUrl($type, array_merge($q, ['offset' => $nextOffset]));
			}
			$pageNum = ceil($total / $limit);
			$firstIndex = $p > 3 ? $p + 2 > $pageNum ? $pageNum > 4 ? $pageNum - 4 : $pageNum - 3 : $p - 2 : 1;
			$lastIndex = min($pageNum, $firstIndex + 4);
			$this->view->pages = [];
			for ($i = $firstIndex; $i <= $lastIndex; $i++) {
				$pageOffset = $limit * ($i - 1);
				$nq = $q;
				unset($nq['offset']);
				if ($pageOffset > 0) {
					$nq['offset'] = $pageOffset;
				}
				$this->view->pages []= (object)[
					'name' => $i,
					'href' => $urlBuilder->buildServiceListUrl($type, $nq)
				];
 			}
			# для первой страницы выдачи передаем в фильтр состояние фасета
			$facet = $result->facet;
		}
		$this->view->filterConfig = $this->prepareFilterConfig($type, $opt, $facet);
		if ($isAjax) {
			$this->disableLayout();
			$this->_helper->viewRenderer('list');
			$this->view->isAjax  = true;
			$this->view->sort = $sort;
		} else {
			$this->_helper->viewRenderer('service-list');
		}
		$this->initBookingContext($opt);
	}


	// формирует настройки фильтров для текущего поиска
	private function prepareFilterConfig($type, $opt, $enable){
		$state = (object)[];
		foreach(['type', 'sort', 'limit', 'offset'] as $key)
			$state->$key = $opt->$key;

		$state->date = (object)[];
		$state->date->min = date("Y-m-d", time() + 24 * 60 * 60 );
		if(! empty($opt->datemin)) $state->date->min = $opt->datemin;
		if(! empty($opt->datemax)) $state->date->max = $opt->datemax;

		if(!empty($opt->durationmin) or ! empty($opt->durationmax))
		{
			$state->duration = (object)[];

			if(! empty($opt->durationmin))
			{
				$state->duration->min = 1;
				$state->duration->min = $opt->durationmin;
			}

			if(! empty($opt->durationmax))
			{
				$state->duration->max = 1;
				$state->duration->max = $opt->durationmax;
			}
		}

		if(! empty($opt->pricemin) or ! empty($opt->pricemax))
		{
			$state->price = (object)[];

			if(! empty($opt->pricemin))
			{
				$state->price->min = 1;
				$state->price->min = $opt->pricemin;
			}

			if(! empty($opt->pricemax))
			{
				$state->price->max = 1;
				$state->price->max = $opt->pricemax;
			}
		}

		foreach($this->filterKeys as $key)
			if(! empty($opt->$key)){
				$state->$key = $opt->$key;
				unset($enable[$key]);
			}
		return [
			'type'=>$type,
			'enable' => $enable,
			'state' => $state
		];
	}

	// формирует данные для формы бронирования
	// чтобы установить мин дату и т.п. с учетом текущего поиска
	// добавляются как хеш к ссылкам на страницы услуг
	// там обрабатываюьтся js формы бронирования
	private function initBookingContext($opt){
		$hash = [];
		foreach($this->filterRangeKeys as $key)
			if(! empty($opt->$key))
				$hash[$key] = $opt->$key;
		$this->view->bookingContext = http_build_query($hash);
	}

	# подгрузка списка внутрь страницы
	public function serviceListAjax($type){
		$r = $this->_request;
		// смещение

		$sort = $this->getSort();
		$limit = $this->getLimit();
		$offset = $this->getOffset();

		$opt = (object)[
			'type' => $type,
			'lang' => ML::getServiceLangIds($this->lang),
			'partner' => $this->isPartner,
			'sort' => $sort,
			'limit' => $limit,
			'offset' => $offset,
		];
		if($offset == 0)
			$opt->facet = '*';

		foreach($this->filterKeys as $key){
			$val = $r->getParam($key);
			if($val == '') continue;
			$list = [];
			foreach(explode('-',$val) as $v)
				if(preg_match('/^\d+$/', $v))
					$list[]  = $v;
			if(! empty($list))
				$opt->$key = $list;
		}
		foreach(['price', 'date', 'duration'] as $key)
			foreach(['min', 'max'] as $ext){
				$name = $key.$ext;
				$val = $r->getParam($name);
				$rex = $key == 'date' ? '/^\d{4}-\d{2}-\d{2}$/' : '/^\d+$/';
				if(preg_match($rex, $val))
					$opt->$name = $val;
			}



		# выполняем  поиск
		$result = $this->model()->search()->getSaleList($opt);
		if($this->isTest()){
			echo "\n\n<!--\n";
			echo $this->json($opt)."\n\n";
			echo $result->sql."\n";
			if(isset($result->facet['category']))
				echo $this->json($result->facet['category']);
			echo "-->";

		}
		# что-то найдено
		if(! empty($result)){
            $this->view->list = array_slice($result->list, 0, $limit);
            $this->view->total = $result->total;
            $this->view->page = $offset / $limit + 1;
            $this->view->limit = $limit;
			# ссылка на след страницу результатов
			$nextOffset = $offset + $limit;
			$hasNext = $result->total > $nextOffset;
            $hasPrev = $offset != 0;

            if($hasPrev)
            {
                $query = $r->getQuery();
                $query['offset'] = $offset - $limit;
                $route = $type.'s';
                $this->view->prev = $this->createUrl($route, [], $query);
            }

			if($hasNext){
				$query = $r->getQuery();
				$query['offset'] = $nextOffset;
				$route = $type.'s';
				$this->view->next = $this->createUrl($route, [], $query);
			}

			# для первой страницы выдачи передаем в фильтр состояние фасетоа
			if($offset == 0)
				$this->view->filterData = (object)[
					'facet' =>  $result->facet,
					'total' =>  $result->total,
				];
		}
		// на подгружаемой странице рендерим токлько список туров
		// и передаем состояние фасета (если первая страница поиска)
		$this->disableLayout();
		$this->_helper->viewRenderer('list');
		$this->initBookingContext($opt);
		$this->view->isAjax  = true;
        $this->view->sort = $sort;

	}


	public function searchjsAction(){
		$this->disableLayout();
		$this->setNoRender();
		$this->lang;
		$model = $this->model()->search();
		$data = [];
		$data['dicts'] = $model->getFiltersDicts($this->lang);
		$types = [ServiceModel::TOUR, ServiceModel::EXCURSION];
		foreach($types as $type)
			$data[$type] = $model->getFiltersVisible($type, $this->lang);
		echo 'var gir = {}; gir.search='.$this->json($data);
	}


	private function seo_search($type, $link){
		$seo = $this->model()->seoSearch()->getByLink($type, $link);
		if(empty($seo)){
			$this->_forward('notfound');
			return;
		}
		$r = $this->_request;
		foreach($seo->_filter as $key => $val)
			$r->setParam($key, $val);
		$this->serviceList($type);

		$lang = $this->lang;
		$data = (object)[];
		$texts = ['title', 'description', 'header', 'text1', 'text2'];
		$year = date('Y');
		foreach($texts as $key){
			$_key = "_$key";
			if(empty($seo->$_key->$lang))
				continue;
			$text = $seo->$_key->$lang;
			$text = preg_replace('/%YEAR%/', $year, $text);
			$data->$key = $text;
		}
		$this->view->seo = $data;
	}

	public function tourAction(){
		$this->servicePage(ServiceModel::TOUR);
	}

	public function excursionAction(){
		$this->servicePage(ServiceModel::EXCURSION);
	}

	public function guideAction(){
		$this->servicePage(ServiceModel::GUIDE);
	}

	public function translatorAction(){
		$this->servicePage(ServiceModel::TRANSLATOR);
	}



	public function servicePage($type){
		$this->_helper->viewRenderer('service-page');
		$r = $this->_request;
		$id = $r->getParam('id');
		if(empty($id)){
			$this->_forward('notfound');
			return;
		}
		$srv = $this->model()->service()->getSaleService($id, $type, $this->lang);
		if(empty($srv)){
			$this->_forward('notfound');
			return;
		}
		$this->view->srv = $srv;
		$opt = (object)[];
		$opt->join_user = true;
		$opt->service = $id;
		$opt->status = FeedbackModel::ACTIVE;
		$opt->sort = 'ctime desc';

		$list = $this->model()->feedback()->getList($opt);
		$fake = $this->model()->fakeback()->getList($opt);
		if(! empty($fake))
			$list = array_merge($list,$fake);
		usort($list, function($a, $b){
			return -strcmp($a->date, $b->date);
		});
		$this->view->reviews = $list;
		$this->view->seo = $this->seoDataProvider()->getForService($srv, $type);
	}

	protected function seoDataProvider(): SeoDataProvider {
		return $this->model()->seoData()->createDataProvider($this->lang);
	}

	/** Партнерам */
	public function partnerAction(){
		if($this->auth->partner->user)
			$this->view->authComplete = true;
		else
			$this->view->authForms = AuthFormBuilder::auth(UserModel::PARTNER);
	}
	/** Постащикам */
	public function sellerAction(){
		if($this->auth->seller->user)
			$this->view->authComplete = true;
		else
			$this->view->authForms = AuthFormBuilder::auth(UserModel::SELLER);
	}

	/** Контакты */
	public function contactAction(){}

    /** Политика обработки персданых */
	public function privacyAction(){}

    /** Условия оплаты */
    public function conditionsAction(){}

    /** Пользовательское соглашение */
    public function termsofuseAction(){}

    /** Как это работает */
    public function howitworksAction(){}

	/** ЖД Билеты */
	public function railwayAction(){}
	public function aviaAction(){}

	/** Список услуг */
	public function servicesAction(){
		$this->initSearch(ServiceModel::TOUR);
	}

	/** Виза - описание услуги */
	public function visaAction(){}

	/** Стороние апи */
	public function extapiAction(){}

	/** Не найдено */
	public function notfoundAction(){}

	public function apidocAction(){}


	public function articlesAction(){
		$sid = $this->_request->getParam('section');
		$sections = $this->model()->section()->getSiteList();
		$this->view->sections = $sections;
		$section = $sections[0];

		if($sid)
			foreach ($sections as $s)
				if($s->id == $sid){
					$section = $s;
					break;
				}
		$this->view->section = $section;

		$opt = (object)[];
		$opt->sale = (object)[];
		$opt->type = CmsModel::EVENTS;
		$opt->status = CmsModel::PUBLIC;
		$opt->sort = 'date desc';
		$opt->section = $section->id;
		$list = $this->model()->cms()->getList($opt);

		if(count($list) == 1){
			 $this->_helper->viewRenderer('article');
			 $item = $list[0];
			 $item->header = null;
			 $this->view->item = $item;
		}else{
			$this->view->list = $list;
		}
	}

	public function articleAction(){
		$r = $this->_request;
		$id = $r->getParam('id');
		$item =  $this->model()->cms()->get($id);
		$this->view->item = $item;
		$sections = $this->model()->section()->getSiteList();
		$this->view->sections = $sections;
		$this->view->section = $sections[0];
		foreach ($sections as $s)
			if($s->id == $item->section){
				$this->view->section = $s;
				break;
			}
	}



	/**
	Заказ
	*/
	public function bookingAction(){
		$r = $this->_request;
		$order = $r->getParam('order');
		if(! empty($order)){
			$order = base64_decode($order);
			$order = json_decode($order);
		}else if($r->getParam('booking')){
			$order = (object)[
				'id' => $r->getParam('id'),
				'date' => $r->getParam('date'),
				'info' => $r->getParam('order_info')
			];
		}else{
			$this->_forward('notfound');
			return;
		}
		$auth = $this->auth;
		try{
			// заказ авторизованного партнера
			if(! empty($auth->partner->user)){
				$user = $auth->partner->user;
				$id = $this->model()->order()->create($order, $user->id);
				$this->redirectTo('partner_order', ['id'=>$id]);
				return;
			}
			// заказ авторизованного клиента
			if(! empty($auth->client->user)){
				$user = $auth->client->user;
				$id = $this->model()->order()->create($order, $user->id);
				$this->redirectTo('client_order', ['id'=>$id]);
				return;
			}
			// заказ без авторизации
			$order = base64_encode(json_encode($order));
			$r->setParam('order', $order);
			$this->_forward('auth', 'client');
		}catch(QuotaException $ex){
			$this->view->error = L('orderform-error-noquota');
		}catch(Base_AuthException $ex){
			$this->view->error = $ex->getMessage();
		}
	}
	public function noquotaAction(){

		$r = $this->_request;
		if($r->isPost()){
			$email = $r->getParam('email');
			$text = $r->getParam('text');
			$body = "Клиент через форму на сайте направил администратору сообщение:\n";
			$body .= "------------\n$text\n------------\n";
			$body .= "Email клиента: $email\n";

			$conf = Zend_Registry::get('config');
			$msg = (object)[
				'from' => $conf->email->from,
				'to' => $conf->email->admin,
				'subject' => 'Сообщение клиента',
				'text' => $body,
			];
			$this->model()->email()->add($msg);
			$this->redirectTo('noquota');
		}else{
			$this->view->message = L('orderform-noqouta-complete');
		}
	}


	// обработка токена в ссылке из письма
	public function tokenAction(){
		// todo  - сбросить авторизацию только для своего типа пользователя, других не трогать!
		$this->auth->client->user = null;
		$this->auth->partner->user = null;
		$this->auth->seller->user = null;

		$r = $this->_request;
		$key = $r->getParam('token');
		try{
			$token = $this->model()->token()->getToken($key);
			$data = $token->_data;
			$order = $data->order;

			// регистрация
			if($token->type == AuthModel::TOKEN_REGISTER){
				$auth = $this->getAuthSession($data->type);
			 	$res = $auth->model()->registerComplete($token);
				$auth->user = $res->user;

			// восстановление пароля
			}else if($token->type == AuthModel::TOKEN_RESTORE){
				$form = AuthFormBuilder::password();
				if($r->isPost() && $form->validate($r->getParams())){
					$vals = $form->values();
					$password = $vals['password'];
					if($vals['password2'] === $password){
						$auth = $this->getAuthSession($data->type);
						$res = $auth->model()->restoreComplete($token, $password);
						$auth->user = $res->user;
					}else{
						$form->error(L('auth-error-password2'));
						$this->view->form = $form;
						return;
					}
				}else{
					$this->view->form = $form;
					return;
				}
			}else{
				throw Exception("Unexpected token type: ".$token->type);
			}
			// для обычного покупателя возможен также заказ!!!
			if($order && $res->user->type == UserModel::CLIENT){
				$this->goLocation('booking',[],  ['order'=> $order]);
			}else{
				$route = $this->getMyRoute($auth->user->type);
				$this->goLocation($route);
			}

		}catch(Base_AuthException $ex){
			/* ошибка:
			- токен невалидный или использован
			- регистрация - email уже зарегистирован
			- восстановление пароля - пользователь не найден или заблокирован
			*/
			$this->view->error = $ex->getMessage();
		}

	}

	/* подписка */
	public function subscribeAction(){
		$this->setNoRender();
		$r = $this->_request;
		if($r->isPost()){
			$name = $r->getParam('name');
			$email = $r->getParam('email');
			$name = preg_replace('/\s+/', ' ', $name);
			$email = preg_replace('/\s/', '', $email);
			$email = mb_convert_case($email, MB_CASE_LOWER);
			$this->model()->subscribe()->add($email, $name);
			echo "OK";
		}
	}


}
