<?php
/**
* Админка - языки
*/
class RegionController extends Base_AdminDictController{


	protected function getDictRoute(){
		return 'admin_region';
	}
	protected function getDictModel(){
		return  $this->model()->region();
	}



	public function indexAction(){
		$list = $this->model()->region()->getList();
		$this->view->list = $list;
		$idx = [];
		foreach ($list as $l){
			$idx[$l->id] = $l;
			$l->targets = [];
		}
		$noregion = [];
		$targets = $this->model()->target()->getList();
		foreach($targets as $t)
			if(empty($t->region))
				$noregion[] = $t;
			else
				$idx[$t->region]->targets[] = $t;
		$this->view->noregion = $noregion;

	}


	public function editAction(){
		parent::editAction();
		$opt = (object)[];
		$opt->region = $this->view->item->id;
		$this->view->targets = $this->model()->target()->getList($opt);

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
		return $form;
	}

}
