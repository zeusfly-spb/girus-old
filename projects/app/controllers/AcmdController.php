<?php
/** 
* Админка - размещение
*/
class AcmdController extends Base_AdminDictController{

	protected function getDictRoute(){
		return 'admin_acmd';
	}
    protected function getDictModel(){
    	return  $this->model()->acmd();
    }

	public function indexAction(){
		$this->view->list = $this->model()->acmd()->getList();
		$this->view->stars = $this->model()->star()->getList();
	}



	public function editAction(){
		parent::editAction();
		$acmd = $this->_request->getParam('id');
		$opt = (object)['acmd'=>$acmd];
		$this->view->stars = $this->model()->star()->getList($opt);
	}


}
