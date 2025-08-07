<?php
/**
* Админка - достопримечательности
*/
class SightController extends Base_AdminDictController{
	protected function getDictRoute(){
		return 'admin_sight';
	}
	protected function getDictModel(){
		return  $this->model()->sight();
	}
	protected function getClassifierName()
	{
		return ClassifierModel::SIGHT;
	}
	protected function getServiceType($item)
	{
		return 'tours';
	}

	protected function createMultilangForm(){
    	$form = parent::createMultilangForm();

		$e = $form->addStaticField('info', 'Описание');
		$e->setAttrib('data-ml', '{"type":"textarea"}');
		$e->setRequired(false);


		$e = $form->addStaticField('img', 'Обложка');
		$e->setAttrib('data-media', '{"size":200}');
		$e->setRequired(false);
		$this->view->headScript()->appendFile("/js/media.js");
        $this->view->headLink()->appendStylesheet("/css/media.css".'?t='.time());



		$e = $form->addTextField('geo', 'Координаты');
		$e->setAttrib('data-map', '{}');
		$e->setRequired(true);
		$apikey='cd500dd8-7570-409e-a9e0-eba2d078a0bb';
		$this->view->headScript()->appendFile("//api-maps.yandex.ru/2.1.53/?apikey=$apikey&lang=ru_RU");
		$this->view->headScript()->appendFile("/js/geo.js");

		return $form;
	}


}
