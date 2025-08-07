<?php
/** 
* Админка - сложность
*/
class DifficultyController extends Base_AdminDictController{

	protected function getDictRoute(){
		return 'admin_difficulty';
	}
    protected function getDictModel(){
    	return  $this->model()->difficulty();
    }



}
