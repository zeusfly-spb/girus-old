<?php
/** 
* Админка - туры
*/

class AdminTextController extends Base_AdminController{

	public function preDispatch(){
		parent::preDispatch();
		if(! $this->checkAuth())
			return;
		//$this->view->selectMenu = 'admin_payments';
	}

	public function indexAction(){
		$user = $this->checkAuth();
		if(! $user) return;

		$model = $this->model()->text();
		$index = $model->getIndex();
		$model->updateIndexStat($index);
		$this->view->index = $index;
		//$this->view->list = $this->model()->text()->getStat();
		//$this->view->langs = TextModel::$LANG;
	}
	public function editAction(){
		$user = $this->checkAuth();
		if(! $user) return;
		$r = $this->_request;
		$id = $r->getParam('id');
		$model = $this->model()->text();
		$index = $model->getIndex();
		$node = $index[$id];
		if(empty($node))
			return;
		$this->view->node = $node;

		$type = $node->type;
		

		$form = new Base_Form();
		$form->setMethod("post");
		foreach(TextModel::$LANG as $l){
			$label = 'Текст '.mb_strtoupper($l);
			switch($type){
				case 'number':
					$e = $form->addStaticField($l, $label);	
					$e->setAttrib('data-number', '{}');
					break;
				case 'text':
					$e = $form->addTextAreaField($l, $label);	
					break;
				default:
					$e = $form->addTextField($l, $label, null, ['StringTrim']);
					$e->setAttrib('data-type', $type);

			}
			$e->setRequired($l == 'ru');
		}
		$form->addSubmitButton('OK', 'Сохранить');


		
		if($r->isPost() && $form->isValid($r->getParams())){
			$vals = $form->getValues();
			$res = [];

			foreach($vals as $k => $v){
				$v = $this->clearText($v, $type);			
				if($v == '') continue;
				$res[$k] = $v;
			}	
			$model->save($id, $res, $user);
		}else{
			$form->populateObject($model->get($id));
		}

		$this->view->form = $form;
	}
	private function clearText($v, $type){
		$v =  preg_replace('/^\s+/', '', $v);
		$v =  preg_replace('/\s+$/', '', $v);
		if($type == 'text'){
			$v =  preg_replace('/\s*[\r\n]\s*/', "\n", $v);
			$v =  preg_replace('/ +/', ' ', $v);
		}else{
			$v =  preg_replace('/\s+/', ' ', $v);
		}
		return $v;
	}
	
	public function deployAction(){
		if(! $this->config()->isTest) die("not test");
		$this->setNoRender();
		echo "<pre>Deploy...\n";
		$sql = "insert ignore into getinruss.txt select * from  getinruss2.txt where lang='ru'";

		//$this->model()->db()->query('delete from getinruss.txt');
		//$sql = "replace into getinruss.txt select * from  getinruss2.txt where lang='ru'";
		echo "$sql\n";
		try{
			$r = $this->model()->db()->query($sql);
			echo "RowCount: ".$r->rowCount()."\n";
		}catch(Exception $ex){
			echo $ex; 
		}
	}

	public function autoAction(){
		//if(! $this->config()->isTest) die("not test");
		$this->setNoRender();
		echo "<pre>Auto...\n";
		$this->model()->text()->autoInit();
		echo "<br>Auto OK\n";
	}


}
