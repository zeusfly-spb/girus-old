<?php
/** 
* Админка - языки
*/
class LangController extends Base_AdminDictController{


	protected function getDictRoute(){
		return 'admin_lang';
	}
	protected function getDictModel(){
		return  $this->model()->lang();
	}
	protected function createMultilangForm(){
    	$form = parent::createMultilangForm();
    	$form->addTextField('code', 'Сокращение');
    	return $form;
    }


}
