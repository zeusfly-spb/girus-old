<?php
/** 
* Админка - разделы текстов
*/
class SectionController extends Base_AdminDictController{

	protected function getDictRoute(){
		return 'admin_section';
	}
	protected function getDictModel(){
		return  $this->model()->section();
	}
}
