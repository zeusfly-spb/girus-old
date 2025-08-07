<?php
/**
* Админка - коллекции
*/
class CollectionController extends Base_AdminDictController{

	protected function getDictRoute(){
		return 'admin_collection';
	}
    protected function getDictModel(){
    	return  $this->model()->collection();
    }
	protected function getClassifierName()
	{
		return ClassifierModel::COLLECTION;
	}
	protected function getServiceType($item)
	{
		return 'tours';
	}

	protected function createMultilangForm(){
    	$form = new Base_Form();
        $form->setMethod("post");
        $multilang = json_encode(['langs' => TextModel::$LANG]);
		$form->setAttrib('data-ml', $multilang);
		$this->view->headScript()->appendFile("/js/ml.js?t=".time());

		$opt = ['1' => 'Показывать', '0' => 'Скрыть'];
		$form->addSelect('top', 'Показывать на главной станице', $opt);


		$e = $form->addStaticField('name', 'Название');
		$e->setAttrib('data-ml', '{"type":"text"}');


		$form->addTextField('link', 'Seo-ссылка');

		$e = $form->addStaticField('img', 'Обложка');
		$e->setAttrib('data-media', '{"size":200}');
		$e->setRequired(false);
		$this->view->headScript()->appendFile("/js/media.js");
		$this->view->headLink()->appendStylesheet("/css/media.css".'?t='.time());
		return $form;
	}




}
