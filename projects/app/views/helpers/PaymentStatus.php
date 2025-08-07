<?php
class Base_View_Helper_PaymentStatus extends Zend_View_Helper_Abstract{

	public function paymentStatus(){
		return $this;
	}

	function getStatus($payment){
		switch($payment->status) {
			case PaymentModel::STARTED:
				return (object)[
					'class'=> 'text-info',
					'icon'=> 'far fa-clock',
					'name'=> 'В обработке',
				];
			case PaymentModel::COMPLETED:
				return (object)[
					'class'=> 'text-success',
					'icon'=> 'far fa-check-circle',
					'name'=> 'Успешно',
				];
			case PaymentModel::CANCELED:
				return (object)[
					'class'=> 'text-muted',
					'icon'=> 'far fa-times-circle',
					'name'=> 'Отменено',
				];

			default:
				throw new Exception('Invalid order status');
		}
	}
}



