<?php
/**
* Админка - категории
*/
class CategoryController extends Base_AdminDictController{

	protected function getDictRoute(){
		return 'admin_category';
	}
    protected function getDictModel(){
    	return  $this->model()->category();
    }
	protected function getClassifierName()
	{
		return ClassifierModel::CATEGORY;
	}
	protected function getServiceType($item)
	{
		return $item->service_type."s";
	}

    protected function createMultilangForm(){
    	$form = parent::createMultilangForm();
    	$form->addSelect('service_type', 'Тип услуги', ['tour' => 'Тур', 'excursion' => 'Экскурсия']);
    	return $form;
    }
}
