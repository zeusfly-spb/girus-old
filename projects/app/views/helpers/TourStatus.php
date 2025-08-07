<?php
class Base_View_Helper_TourStatus extends Zend_View_Helper_Abstract{

	public function tourStatus(){
		return $this;
	}

	function getStatus($status){
		switch($status) {

			case TourModel::CREATE:
				return (object)[
					'name' =>'Подготовка',
					'icon' =>'far fa-clock',
					'class' => 'text-info',
				];
			case TourModel::BACK:
				return (object)[
					'name' =>'Отклонено',
					'icon' =>'far fa-question-circle',
					'class' => 'text-info',
				];
			case TourModel::CHECK:
				return (object)[
					'name' =>'Проверка',
					'icon' =>'far fa-check-circle',
					'class' => 'text-warning',
				];
			
			case TourModel::ACTIVE:
				return (object)[
					'name' =>'Опубликовано',
					'icon' =>'far fa-play-circle',
					'class' => 'text-success',
				];
			case TourModel::ALOCK:
				return (object)[
					'name' =>'Заблокировано администратором', 
					'icon' =>'far fa-pause-circle',
					'class' => 'text-muted',
				];
			case TourModel::SLOCK:
				return (object)[
					'name' =>'Заблокировано постащиком', 
					'icon' =>'far fa-pause-circle',
					'class' => 'text-muted',
				];
			case TourModel::STOP:
				return (object)[
					'name' =>'Завершено',
					'icon' =>'fas fa-ban',
					'class' => 'text-muted',
				];

			default:
				throw new Exception('Invalid order status');
		}
	}
}



