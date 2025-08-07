<?php
/** 
* Картинки и прочие файлы
* 
Нужно подумать, как ограничить права на загрузку
С удалением не старшно, т.к. просто делается touch файла, посто лишняя работа для бота
С добавлением хуже, т.к. может нагрузиь левых файлалов, хотя в конце концов они тоже будут уджалены
Можно вместе с формой давать какой-то временный токен для рпаботы с картинками.
*/
class MediaController extends Base_AdminController{
	public function preDispatch(){
		parent::preDispatch();
		//	$user = $this->auth->seller->user;
		//if(! $this->checkAuth())
		//	throw new Exception();
	}
	public function addAction(){
		$this->addMedia('jpg,jpeg,png,gif,svg');
	}
	public function addfileAction(){
		$this->addMedia('pdf');
	}


	private function addMedia($ext){
		$this->setNoRender();
		$r = $this->_request;
		if(! $r->isPost())
			throw new Exception("Invalid Request");

		try{
			$info = $this->model()->media()->upload('file', $ext);
			unset($info->path);
			echo json_encode($info);
		}catch(Base_ModelException $ex){
			echo json_encode([
				'error' => $ex->getMessage()
			]);
		}
	}



	public function deleteAction(){
		$this->_helper->layout->disableLayout();
		$this->_helper->viewRenderer->setNoRender(true);
		$r = $this->_request;
		$name = $r->getParam('name');
		if(! preg_match('/^[0-9a-f]{6}\.[a-z]+/', $name))
			throw new Exception("Invalid request");
		//$this->model()->media()->touch($name);
		echo '{"result":"ok"}';
	}

	public function fckAction(){
		$this->_helper->layout->disableLayout();
		$this->_helper->viewRenderer->setNoRender(true);
		$r = $this->_request;
		$callback =  $r->getParam('CKEditorFuncNum');
		$error  = '';
		$url = '';
		try{
			$name = $this->upload('upload');
			$url = $this->model()->media()->getInfo($name)->url;
		}catch(Exception $ex){
			$error = $ex->getMessage();
			$error = '"'.preg_replace('/\n/', '\\n', $error).'"';
		}
		echo '<script type="text/javascript">';
		echo 'window.parent.CKEDITOR.tools.callFunction';
		echo '('.$callback.',"'.$url.'",'.$error.');';
		echo '</script>';

	}
}
