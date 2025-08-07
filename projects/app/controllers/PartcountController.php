<?php
/** 
* Админка - продолжительность
*/
class PartcountController extends Base_AdminDictController{


	protected function getDictRoute(){
		return 'admin_partcount';
	}
    protected function getDictModel(){
    	return  $this->model()->partcount();
    }
    protected function createMultilangForm(){
    	$form = parent::createMultilangForm();
    	$options = ['tour' => 'Тур', 'excursion' => 'Экскурсия'];
		$form->addMultiCheckbox('service_type','Применяется к услугам:', $options);
    	return $form;
    }
    protected function initMultilangForm($form, $item){
        $form->populateObject($item);
        $types = array_keys($item->_service_type);
		$form->service_type->setValue($types);
    }    

}
