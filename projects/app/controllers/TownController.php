<?php
/** 
* Админка - страны
*/
class TownController extends Base_AdminDictController{


	protected function getDictRoute(){
		return 'admin_town';
	}
    protected function getDictModel(){
    	return  $this->model()->town();
    }

  

}
