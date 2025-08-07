<?php
/**
* Админка - туры
*/


class AdminSeosearchController extends Base_AdminController{

	public function preDispatch(){
		parent::preDispatch();
		if(! $this->checkAuth())
			return;
		//$this->view->selectMenu = 'admin_payments';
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
		"tour" => "Шаблон для туров",
		"excursion" => "Шаблон для экскурсий",
	];

	public function serviceAction() {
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

	public function editAction(){
		$user = $this->checkAuth();
		if(! $user) return;
		$r = $this->_request;
		$id = $r->getParam('id');
		$item = $this->model()->seoSearch()->get($id);
		if(empty($item)){
			$this->redirectTo('admin_seosearch');
			return;
		}
		$form = $this->createForm($item->type);
		$form->addSubmitButton('OK', 'Сохранить');

		if($r->isPost() && $form->isValid($r->getParams())){
			$data = $this->getValues($form, $item->type);
			if(! empty($data))
				try{
					$this->model()->seoSearch()->set($item->id, $data);
					$item = $this->model()->seoSearch()->get($id);
				}catch(Base_ModelException $ex){
					$form->addErrorMessage($ex->getMessage());
				}
		}else{
			$form->populateObject($item);
			$filter = json_decode($item->filter);
			if(! empty($filter))
				foreach($filter as $key => $val)
					$form->$key->setValue("$val");

		}

		$this->view->form = $form;
		$this->view->item = $item;
	}

	public function addAction(){
		$user = $this->checkAuth();
		if(! $user) return;
		$r = $this->_request;
		$type = $r->getParam('type');
		$this->view->type = $type;
		$form = $this->createForm($type);
		$form->addSubmitButton('OK', 'Добавить');

		if($r->isPost() && $form->isValid($r->getParams())){
			$data = $this->getValues($form, $type);
			$data['type'] = $type;
			if(! empty($data))
				try{
					$id = $this->model()->seoSearch()->add($data);
					$this->redirectTo('admin_seosearch_edit', ['id'=>$id]);
					return;
				}catch(Base_ModelException $ex){
					$form->addErrorMessage($ex->getMessage());
				}
		}
		$this->view->form = $form;
	}

	private function getValues($form, $type){
		$vals = $form->getValues();
		$link = preg_replace('/\s/', '', $vals['link']);
		$rex = '/^[a-zA-Z0-9_-]+(\/[a-zA-Z0-9_-]+){0,2}$/';
		if(! preg_match($rex, $link)){
			$form->addErrorMessage('Поле "Seo-ссылка" заполнено неверно');
			return null;
		}
		$data = ['link' => $link];

		$filter = [];
		$fields = ['target', 'category'];
		if($type == ServiceModel::TOUR)
			$fields[] = 'collection';
		foreach($fields as $field)
			if(! empty($vals[$field]))
				$filter[$field] = $vals[$field];
		if(empty($filter)){
			$form->addErrorMessage('Необходимо выбрать направление и/или категорию и/или коллекцию');
			return null;
		}
		$data['filter'] = json_encode($filter);


		$fields = ['title', 'description', 'header', 'text1', 'text2'];
		foreach($fields as $field){
			$value = $vals[$field];
			if(preg_match_all('/%[a-zA-Z0-9-_]+%/', $value, $matches)){
				foreach($matches[0] as $m)
					if($m != '%YEAR%'){
						$form->addErrorMessage('Ошибочный шаблон '.$m.', доступный шаблон: %YEAR%');
						return;
					}
			}
			$data[$field] = $value;
		}

		return $data;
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

	private function createForm($type){
    	$form = new Base_Form();
        $form->setMethod("post");
        $multilang = json_encode(['langs' => TextModel::$LANG]);
		$form->setAttrib('data-ml', $multilang);
		$this->view->headScript()->appendFile("/js/ml.js?t=".time());

		$form->addTextField('link', 'Seo-ссылка');

		$targets = $this->model()->target()->getNameMap();

		$e = $form->addSelect('target', 'Направление', [''=>''] + $targets);
		$e->setRequired(false);


		$categories = $this->getCategories($type);
		$e = $form->addSelect('category', 'Категория', [''=>''] +  $categories);
		$e->setRequired(false);

		if($type == ServiceModel::TOUR){
			$collections = $this->model()->collection()->getNameMap();
			$e = $form->addSelect('collection', 'Коллекция', [''=>''] + $collections);
			$e->setRequired(false);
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

		$e = $form->addStaticField('text1', 'Текст вверху');
		$e->setAttrib('data-ml', '{"type":"html"}');
		$e->setRequired(false);

		$e = $form->addStaticField('text2', 'Текст внизу');
		$e->setAttrib('data-ml', '{"type":"html"}');
		$e->setRequired(false);

		$this->view->headScript()->appendFile("/js/ckeditor/ckeditor.js");

		return $form;
	}

	private function getCategories($type){
		$map = [];
		$list = $this->model()->category()->getList();
		foreach($list as $l)
			if($l->service_type == $type)
				$map[$l->id] = $l->name_ru;
		return $map;

	}

}
