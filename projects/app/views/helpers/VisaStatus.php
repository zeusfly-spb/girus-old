<?php
class Base_View_Helper_VisaStatus extends Zend_View_Helper_Abstract{

	public function visaStatus(){
		return $this;
	}

	function getStatus($status){
		switch($status) {
			case VisaModel::READY:
				return (object)[
					'name' =>'Подтверждена',
					'icon' =>'far fa-question-circle',
					'class' => 'text-muted',
				];
			case VisaModel::PAYED:
				return (object)[
					'name' =>'Оплачена',
					'icon' =>'far fa-clock',
					'class' => 'text-info',
				];
			case VisaModel::COMPLETED:
				return (object)[
					'name' =>'Обработана',
					'icon' =>'far fa-check-circle',
					'class' => 'text-success',
				];
			case VisaModel::CANCELED:
				return (object)[
					'name' =>'Аннулирована',
					'icon' =>'far fa-times-circle',
					'class' => 'text-danger',
				];
		
			default:
				throw new Exception('Invalid order status: '.$status);
		}
	}
}



