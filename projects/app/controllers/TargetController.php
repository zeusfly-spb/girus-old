<?php
/**
* Админка - языки
*/
class TargetController extends Base_AdminDictController{

	protected function getDictRoute(){
		return 'admin_region';
	}
	protected function getDictModel(){
		return  $this->model()->target();
	}
	protected function getClassifierName()
	{
		return ClassifierModel::TARGET;
	}
	protected function getServiceType($item)
	{
		return ['tours', 'excursions'];
	}


	public function editAction(){
		parent::editAction();
		$opt = (object)[];
		$opt->region = $this->view->item->id;
		$this->view->targets = $this->model()->target()->getList($opt);
	}


	protected function createMultilangForm(){
    	$form = new Base_Form();
        $form->setMethod("post");
        $multilang = json_encode(['langs' => TextModel::$LANG]);
		$form->setAttrib('data-ml', $multilang);
		$this->view->headScript()->appendFile("/js/ml.js?t=".time());

		$opt = ['1' => 'Показывать', '0' => 'Скрыть'];
		$form->addSelect('top', 'Показывать на главной станице', $opt);


    	$list = $this->model()->region()->getList();
		$opt = ['' => 'Не указан'];
		foreach ($list as $l)
			$opt[$l->id] = $l->_name->default;
		$form->addSelect('region', 'Регион', $opt);


		$e = $form->addStaticField('name', 'Название');
		$e->setAttrib('data-ml', '{"type":"text"}');

		$e = $form->addStaticField('name_prep', 'Название: «где?» (с предлогом, например «на Чукотке»)');
		$e->setAttrib('data-ml', '{"type":"text"}');
		$e->setRequired(false);

		$e = $form->addStaticField('name_acc', 'Название: «куда?» (с предлогом, например «на Чукотку»)');
		$e->setAttrib('data-ml', '{"type":"text"}');
		$e->setRequired(false);


		$e = $form->addStaticField('info', 'Описание');
		$e->setAttrib('data-ml', '{"type":"textarea"}');
		$e->setRequired(false);


		$form->addTextField('link', 'Seo-ссылка');

		$e = $form->addStaticField('img', 'Обложка');
		$e->setAttrib('data-media', '{"size":200}');
		$e->setRequired(false);
		$this->view->headScript()->appendFile("/js/media.js");
		$this->view->headLink()->appendStylesheet("/css/media.css".'?t='.time());
		return $form;
	}





}
