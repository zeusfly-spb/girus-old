<?php
/**
* Админка - туры
*/


class AdminSeoDataController extends Base_AdminController{

	public function preDispatch(){
		parent::preDispatch();
		if(! $this->checkAuth())
			return;
	}

	public function classifiersAction() {
		$type = $this->getParam('type');
		$isCommon = $type === 'classifier';
		$this->view->isCommon = $isCommon;
		$classifiers = $this->model()->classifier()->getList();
		$this->view->classifiers = [];
		$cl = $this->model()->classifier()->get($this->getParam('classifier'));
		$clCode = $cl->keyword;
		foreach ($classifiers as $c) {
			$this->view->classifiers []= (object)[
				'href' => $this->urlHelper()->url(
					['classifier' => $c->keyword],
					'admin_seodata_classifiers_cl'
				),
				'name' => $c->name,
				'active' => $clCode === $c->keyword
			];
		}
		$this->view->types = [];
		$types = [
			'classifier' => ['Общие настройки', null],
			'tours' => ['Для туров', 'tour'],
			'excursions' => ['Для экскурсий', 'excursion'],
		];
		$typeSingle = $types[$type][1];
		foreach ($types as $tk => list($tn, $tType)) {
			if ($tType && !$cl->isAvailFor($tType)) {
				continue;
			}
			$this->view->types []= (object)[
				'href' => $this->urlHelper()->url(
					['classifier' => $clCode, 'type' => $tk],
					'admin_seodata_classifiers_'.($tType ? 'type' : 'cl')
				),
				'name' => $tn,
				'active' => $tk === $type,
			];
		}
		$items = $cl->getList($typeSingle);
		$seoDataItems = $this->model()->seoData()->listForClassifier($cl->keyword, $type);
		$allItems = [];
		foreach ($items as $item) {
			$ci = [
				'id' => $item->id,
				'name' => $item->name
			];
			$sdItem = $seoDataItems[$item->id] ?? null;
			if ($sdItem) {
				if (!$isCommon) {
					$ci['url'] = $this->urlHelper()->url(
						['id' => $sdItem->id],
						'admin_seodata_classifiers_form'
					);
				}
				$ci['title'] = $sdItem->title;
				$ci['description'] = $sdItem->description;
				$ci['link'] = $sdItem->link;
			}
			if (!isset($ci['link'])) {
				$ci['link'] = Base_Translit::seolink(LF($item));
			}
			$allItems []= (object)$ci;
		}
		$req = $this->getRequest();
		if ($req instanceof Zend_Controller_Request_Http && $req->isPost()) {
			$data = $req->getParams();
			foreach ($items as $item) {
				$seoDataItem = [
					'type' => $type,
					$clCode => $item->id,
					'title' => $data['title'][$item->id] ?? '',
					'description' => $data['description'][$item->id] ?? '',
				];
				$link = $data['link'][$item->id];
				if ($link) {
					$seoDataItem['link'] = $link;
				}
				try {
					if (isset($seoDataItems[$item->id])) {
						$this->model()->seoData()->set($seoDataItems[$item->id]->id, $seoDataItem);
					} else {
						$this->model()->seoData()->add($seoDataItem);
					}
				} catch (Exception $e) {
					printValues($seoDataItem, $e->getMessage());
				}
			}
			$this->refresh();
		}
		$this->view->items = $allItems;
		$this->view->classifierName = $cl->name;
		$this->view->selectMenu = 'admin_seodata_classifiers';
	}

	private function refresh() {
		$rn = Zend_Controller_Front::getInstance()->getRouter()->getCurrentRouteName();
		$this->redirectTo($rn, $this->getRequest()->getParams());
		die();
	}

	public function masksAction()
	{
		$this->view->selectMenu = 'admin_seodata_masks';
	}

	public function combosAction() {
		$isMasks = $this->getParam('masks');
		$this->view->masks = $isMasks;
		$this->view->selectMenu = 'admin_seodata_'. ($isMasks ? 'masks' : 'combos');
		$items = $this->model()->seoData()->listComboItems($isMasks);
		$classifiers = $this->model()->classifier()->getList();
		foreach ($items as $item) {
			$cls = ['Тип' => $item->type === 'tours' ? 'Туры' : 'Экскурсии'];
			foreach ($classifiers as $cl) {
				$clk = $cl->keyword;
				$cv = $item->$clk;
				if ($cv === 0) {
					continue;
				}
				if ($cv > 0) {
					$clItem = $cl->get($cv);
					$cls[$cl->name] = $clItem->name;
				} else {
					$cls[$cl->name] = '*';
				}
			}
			foreach ($cls as $clk => $clv) {
				$cls[$clk] = (object)['name' => $clv];
			}
			$item->classifiers = $cls;
		}
		$this->view->items = $items;
	}

	public function combodeleteAction() {
		$this->setNoRender();
		$this->getResponse()->setHeader('Content-Type', 'application/json');
		$r = $this->_request;
		if(! $r->isPost()) {
			return;
		}
		$id = $this->getParam('id');
		$item = $this->model()->seoData()->get($id);
		if (!$item) {
			echo $this->json(["error" => "фильтр не найден"]);
			die();
		}
		try {
			$this->model()->seoData()->drop($id);
			echo $this->json(["id" => $id]);
		} catch (Exception $e) {
			echo $this->json(["error" => $e->getMessage()]);
		}
		die();
	}
	private function getOriginalUrl($classifier, $id) {
		$patterns = [
			ClassifierModel::TARGET => "/admin/target/%d",
			ClassifierModel::SIGHT => "/admin/sight/%d",
			ClassifierModel::COLLECTION => "/admin/collection/%d",
			ClassifierModel::CATEGORY => "/admin/category/%d",
			ClassifierModel::TEMATICS => "/admin/tematics/%d"
		];
		if (isset($patterns[$classifier])) {
			return str_replace("%d", $id, $patterns[$classifier]);
		}
		return null;
	}
	public static function getSeoClassifierLinks($classifier, $type, $id) {
		$types = is_array($type) ? $type : [$type];
		$links = [];
		foreach ($types as $type) {
			$sd = Zend_Registry::get('model')->seoData()->getByParams($type, [$classifier => [$id]]);
			if ($sd && count($sd) > 0) {
				$links []= [
					'url' => "/admin/seo/classifiers/" . $sd[0]->id,
					'title' => 'Настройки SEO' .(count($types) > 1 ? ' для '.($type === 'tours' ? 'туров' : 'экскурсий') : '')
				];
			}
		}
		$res = array_map(
			function ($link) {
				return '<a href="'.$link['url'].'">'.$link['title'].'</a>';
			},
			$links
		);
		return join("&nbsp;&nbsp;", $res);
	}
	public function comboformAction() {
		$id = $this->getParam('id');
		$type = $this->getParam('type') ?? 'tours';
		$isMasks = $this->getParam('masks');
		$isComboMode = $this->getParam('mode', 'combo') === 'combo';
		$this->view->masks = $isMasks;
		$this->view->selectMenu = 'admin_seodata_'. ($isMasks ? 'masks' : ($isComboMode ? 'combos' : 'classifiers'));
		$item = $id === 'new' ? null : $this->model()->seoData()->get($id);
		$this->view->id = $id;
		$classifiers = $this->model()->classifier()->getList();
		if (!$isComboMode && $item) {
			foreach ($classifiers as $cl) {
				$kw = $cl->keyword;
				if ($item && $item->$kw !== 0) {
					$this->view->mainClassifier = (object)[
						'name' => $cl->name,
						'keyword' => $cl->keyword,
						'itemName' => LF($cl->get($item->$kw)),
						'originalUrl' => $this->getOriginalUrl($kw, $item->$kw),
						'url' => $this->urlHelper()->url(
							['type' => $type, 'classifier' => $cl->keyword],
							'admin_seodata_classifiers_type'
						)
					];
					break;
				}
			}
		}
		$form = $this->createForm($type, $isComboMode, $isMasks);
		if ($item) {
			$item = $this->model()->seoData()->get($id);
			$form->populateObject($item);
			$type = $item->type;
		}

		$this->view->form = $form;
		$this->view->type = $type;
		$req = $this->getRequest();
		if ($req instanceof Zend_Controller_Request_Http && $req->isPost()) {
			if ($form->isValid($req->getParams())){
				$data = $form->getValues();
				$hasWildcard = false;
				$countFilled = 0;
				foreach ($classifiers as $cl) {
					if (isset($data[$cl->keyword])) {
						$v = $data[$cl->keyword] * 1;
						if ($v === -1) {
							$hasWildcard = true;
							$countFilled += 1; // считаем "любой" за два =)
						}
						if ($v !== 0) {
							$countFilled += 1;
						}
					}
				}
				if ($hasWildcard) {
					unset($data['link']);
				}
				if (!$hasWildcard && !$data['link']) {
					$form->addError('Seo-ссылка - обязательное поле');
				}
				if (!$isMasks && $isComboMode && $countFilled < 2) {
					$form->addError('Нужно заполнить минимум 2 фильтра');
				}
				if (!$form->hasErrors()) {
					$data['type'] = $type;
					try {
						if ($id !== 'new') {
							$this->model()->seoData()->set($id, $data);
						} else {
							$this->model()->seoData()->add($data);
						}
						if ($isMasks) {
							$this->redirectTo('admin_seodata_masks');
						} elseif ($isComboMode) {
							$this->redirectTo('admin_seodata_combos');
						} else {
							$this->redirect($this->view->mainClassifier->url);
						}
					} catch (Exception $e) {
						$form->addError($e->getMessage());
					}
				}
			}
		}
	}

	public function configAction() {
		$this->view->selectMenu = 'admin_seodata_config';
		$values = $this->model()->seoData()->getConfig();
		$types = [
			'tour' => ['label' => 'для туров'],
			'excursion' => ['label' => 'для экскурсий'],
		];
		foreach ($types as $tk => $td) {
			$val = $values->$tk ?? [];
			$types[$tk]['classifiers'] = $this->model()->classifier()->getList($tk);
			$types[$tk]['values'] = $val;
		}
		$req = $this->getRequest();
		if ($req instanceof Zend_Controller_Request_Http && $req->isPost()) {
			$data = $req->getParams();
			$res = (object)[];
			foreach ($types as $tk => $type) {
				if (!isset($data[$tk])){
					continue;
				}
				$val = [];
				foreach ($data[$tk] as $cv) {
					$val []= array_keys($cv);
				}
				$res->$tk = $val;
			}
			$this->model()->seoData()->saveConfig($res);
			$this->refresh();
		}
		$this->view->types = $types;
	}

	public function indexAction(){
		$user = $this->checkAuth();
		if(! $user) return;

		$targets = $this->model()->target()->getNameMap();
		$collections = $this->model()->collection()->getNameMap();
		$category_list = $this->model()->category()->getList();
		$categories = ['tour'=>[], 'excursion' => []];
		foreach($category_list as $l)
			$categories[$l->service_type][$l->id] = $l->name_ru;
		$list = $this->model()->seoSearch()->getList();
		foreach($list as $l){
			$filter = json_decode($l->filter);
			$l->_filter = [];
			if(! empty($filter))
				foreach($filter as $key => $val){
					switch($key){
						case 'target':
							$key = 'Куда';
							if(isset($targets[$val]))
								$val = $targets[$val];
							break;
						case 'collection':
							$key = 'Коллекция';
							if( isset($collections[$val]))
								$val = $collections[$val];
							break;
						case 'category':
							$key = 'Категория';
							if(isset($categories[$l->type][$val]))
								$val = $categories[$l->type][$val];
							break;
					}
					$l->_filter[$key] = $val;
				}
		}
		$this->view->list = $list;
	}

	static $actionNamesByServiceType = [
		"tour" => "Маска для страницы тура",
		"excursion" => "Маска для страницы экскурсии",
	];

	public function serviceAction() {
		$this->view->selectMenu = 'admin_seodata_masks';
		$r = $this->_request;
		$type = $r->getParam('type');
		$this->view->type = $type;
		$data = $this->model()->seoData()->getByType($type);
		$form = $this->createServiceForm();
		if ($r->isPost() && $form->isValid($r->getParams())) {
			$formData = $form->getValues();
			$formData["type"] = $type;
			if (!$data) {
				$this->model()->seoData()->add($formData);
			} else {
				$this->model()->seoData()->set($data->id, $formData);
			}
		} else if ($data) {
			$form->populateObject($data);
		}
		$this->view->form = $form;
	}

	private function createServiceForm() {
		$form = new Base_Form();
		$form->setMethod("post");
		$multilang = json_encode(['langs' => TextModel::$LANG]);
		$form->setAttrib('data-ml', $multilang);
		$this->view->headScript()->appendFile("/js/ml.js?t=".time());

		$e = $form->addStaticField('title', 'Title');
		$e->setAttrib('data-ml', '{"type":"text"}');
		$e->setRequired(false);

		$e = $form->addStaticField('description', 'Description');
		$e->setAttrib('data-ml', '{"type":"text"}');
		$e->setRequired(false);

		$form->addSubmitButton('OK', 'Сохранить');
		return $form;
	}

	private function createForm($type, $isComboMode, $isMask){
    	$form = new Base_Form();
        $form->setMethod("post");
        $multilang = json_encode(['langs' => TextModel::$LANG]);
		$form->setAttrib('data-ml', $multilang);
		$this->view->headScript()->appendFile("/js/ml.js?t=".time());

		if (!$isMask) {
			$form->addTextField('link', 'Seo-ссылка')->setRequired(false);
		}

		$classifiers = $this->model()->classifier()->getList($type);

		if ($isComboMode || $isMask) {
			foreach ($classifiers as $cl) {
				$items = ($isMask ? [0 => '', '-1' => '<любой>'] : [0 => '']) + $cl->model->getNameMap($type);
				$e = $form->addSelect($cl->keyword, $cl->name, $items);
				$e->setRequired(false);
			}
		}

		$e = $form->addStaticField('title', 'Title');
		$e->setAttrib('data-ml', '{"type":"text"}');
		$e->setRequired(false);

		$e = $form->addStaticField('description', 'Description');
		$e->setAttrib('data-ml', '{"type":"textarea"}');
		$e->setRequired(false);

		$e = $form->addStaticField('header', 'Заголовок');
		$e->setAttrib('data-ml', '{"type":"text"}');
		$e->setRequired(false);

		$e = $form->addStaticField('text_1', 'Текст вверху');
		$e->setAttrib('data-ml', '{"type":"html"}');
		$e->setRequired(false);

		$e = $form->addStaticField('text_2', 'Текст внизу');
		$e->setAttrib('data-ml', '{"type":"html"}');
		$e->setRequired(false);

		$this->view->headScript()->appendFile("/js/ckeditor/ckeditor.js");

		$form->addSubmitButton('OK', 'Сохранить');

		return $form;
	}

	public function migrateAction() {
		$req = $this->getRequest();
		if ($req instanceof Zend_Controller_Request_Http && $req->isPost()) {
			$ssModel = $this->model()->seoSearch();
			$sdModel = $this->model()->seoData();

			$oldLinks = $ssModel->getList();
			foreach ($oldLinks as $oldLink) {
				$filter = json_decode($oldLink->filter);
				if (!$filter) {
					continue;
				}
				$data = [
					'type' => $oldLink->type === 'tour' ? 'tours' : 'excursions',
					'link' => $oldLink->link,
					'title' => $oldLink->title,
					'description' => $oldLink->description,
					'header' => $oldLink->header,
					'text_1'=> $oldLink->text1,
					'text_2'=> $oldLink->text2
				];
				foreach ($filter as $fk => $fv) {
					$data[$fk] = $fv;
				}
				try {
					$newId = $sdModel->add($data);
				} catch (Exception $e) {
					printValues($e->getMessage(), $oldLink, $data);
				}
			}
		}
	}
}
