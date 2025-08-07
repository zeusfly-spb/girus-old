<?php
class Base_View_Helper_ServiceHelper extends Zend_View_Helper_Abstract{

	public function serviceHelper(){
		L('my');
		return $this;
	}

	function getType($type){
		return L('my-services-type-'.$type);
	}
	//function getStatus($status){
	//	return L('my-services-status-'.$status);
	//}

	function getStatus($status){
		$name = L('my-services-status-'.$status);
		switch($status) {
			case TourModel::CREATE:
				return (object)[
					'name' =>$name,
					'icon' =>'far fa-clock',
					'class' => 'text-info',
				];
			case TourModel::BACK:
				return (object)[
					'name' =>$name,
					'icon' =>'far fa-question-circle',
					'class' => 'text-info',
				];
			case TourModel::CHECK:
				return (object)[
					'name' =>$name,
					'icon' =>'far fa-check-circle',
					'class' => 'text-warning',
				];
			
			case TourModel::ACTIVE:
				return (object)[
					'name' =>$name,
					'icon' =>'far fa-play-circle',
					'class' => 'text-success',
				];
			case TourModel::ALOCK:
				return (object)[
					'name' =>$name, 
					'icon' =>'far fa-pause-circle',
					'class' => 'text-muted',
				];
			case TourModel::SLOCK:
				return (object)[
					'name' =>$name, 
					'icon' =>'far fa-pause-circle',
					'class' => 'text-muted',
				];
			case TourModel::STOP:
				return (object)[
					'name' =>$name,
					'icon' =>'fas fa-ban',
					'class' => 'text-muted',
				];

			default:
				throw new Exception('Invalid status');
		}
	}
}



