<?php
/** 
* API партнеров
*/

class ApiController extends Base_Controller{
    private $partner = null;
    private $service = null;

	public function preDispatch(){
		$this->disableCache();
		$this->setNoRender();
		$r = $this->_request;
		$this->partner = $r->getParam('partner');
		$this->service = $r->getParam('service');
	}

	public function formAction(){
		$opt = (object)[];
		$opt->sale = (object)[];
		$opt->sale->type = $this->service;
		$town = $this->model()->town()->getSiteList($opt);
		$target = $this->model()->target()->getSiteList($opt);
		$res = (object)[
			'target' => $this->prepareList($target), 
			'town'  => $this->prepareList($town)
		];
		echo $this->json($res);
	}

	public function townAction(){
		$target = $this->getIntParam('target');
		if(empty($target)) {
            $this->invalidRequest("Parameter required: target (integer)");
            return;
        }
		$opt = (object)[
			'type' => $this->service, 
			'target' => $target
		];
		$list = $this->model()->town()->getFilterTowns($opt);
		$res = (object)[
			'town'  => $this->prepareIds($list)
		];
		echo $this->json($res);
	}

	public function goAction(){
		$query = [];
		$val = $this->getIntParam('target');
		if($val) $query['target'] = $val;

		$val = $this->getIntParam('town');
		if($val) $query['town'] = $val;

		$sdate = $this->getDateParam('sdate');
		$edate = $this->getDateParam('edate');
		if(!(empty($sdate) || empty($edate)))
			$query['date'] =  $sdate.'_'.$edate;

        $val = $this->getIntParam('id');
        if($val){
            $url = $this->urlHelper()->url(['id' => $val], $this->service);
        }else {
            $url = $this->urlHelper()->url([], $this->service . 's');
        }
		if(! empty($query))
			$url .= '?'.http_build_query($query);
		$this->_redirect($url);
		/*
		http://getinruss2.rj.j-vista.ru/api/partner/v1/111/tour/go?target=3&town=3&sdate=2020-11-01&edate=2020-11-30
		*/
	}

	const WIDGET_MAX_SERVICE = 100;
	public function widgetAction(){
        $type        = $this->_request->getParam('type');
        $target      = $this->_request->getParam('target');
        $block_count = $this->_request->getParam('block_count');
	    $callback    = $this->_request->getParam('callback');
	    if(! $callback) {
	        return;
        }
        $opt = (object)[
            'type'   => $type,
            'sale'   => (object)[],
            'limit'  => self::WIDGET_MAX_SERVICE,
            'offset' => 0,
            'target' => explode(',', $target),
        ];
        $list = $this->model()->service()->getSaleList($type, $opt);
        shuffle($list);
        $list = array_slice($list, 0, $block_count);
        $items = [];
        foreach ($list as $t) {
            $duration = (string)$t->_duration;
            $items[] = (object)[
                'img'         => $this->config()->site . $t->_img,
                'target'      => $t->_target->_name->{TextModel::DEFAULT_LANG},
                'duration'    => $duration,
                'description' => $t->_teaser->{TextModel::DEFAULT_LANG},
                'price'       => $t->price,
                'href'        => $this->config()->site . $this->urlHelper()->url([
                    'partner' => $this->partner,
                    'service' => $t->type
                ], 'api_go') . '?id=' . $t->id,
            ];
        }
        $res = (object)[
	        'widget' => (object)[
	            'more_href' => $this->config()->site . ($type == ServiceModel::ANY || count($target) > 1 ?
                        $this->urlHelper()->url([], 'start') :
                        $this->urlHelper()->url([], $type . 's') . '?target=' . $target[0]
                    ),
	            'items' => $items,
            ],
        ];
	    echo $callback . '(' . $this->json($res) . ');';
    }

	private function getIntParam($name){
		$val = $this->_request->getParam($name);
		if(! preg_match('/^[0-9]+$/', $val)) return null;
		$val = intval($val);
		return $val > 0  ? $val : null;
	}

	private function getDateParam($name){
		$val = $this->_request->getParam($name);
		$valid = preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $val);
		return $valid  ? $val : null;
	}

	private function invalidRequest($msg){
		$this->getResponse()->setHttpResponseCode(400);
		echo $msg;
	}

	private function prepareList($list){
		$res = [];
		foreach ($list as $l)
			$res[] = (object)[
				'id'=> intval($l->id), 
				'name'=>$l->name
			];
		return $res;
	}

	private function prepareIds($list){
		$res = [];
		foreach ($list as $l)
			$res[] = intval($l);
		return $res;
	}

}