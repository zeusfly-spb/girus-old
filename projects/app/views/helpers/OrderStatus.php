<?php
class Base_View_Helper_OrderStatus extends Zend_View_Helper_Abstract{

	public function orderStatus(){
		return $this;
	}


	function getHistory($order){
		$history = [];
		$history[] = (object)[
			'time' => $order->_ctime,
			'class'=> 'text-info',
			'icon'=> 'far fa-clock',
			'name'=> L('my-orders-status-booked'),
		];
		if($order->_ptime)
			$history[] = (object)[
				'time' => $order->_ptime,
				'class'=> 'text-success',
				'icon'=> 'far fa-check-circle',
				'name'=>  L('my-orders-status-payed'),
			];
		$isExpired = ($order->cancel_reason == OrderModel::REASON_EXPIRED);

		if($order->_xtime){
			$history[] = (object)[
				'time' => $order->_xtime,
				'class'=> 'text-danger',
				'icon'=> $isExpired ? 'fas fa-ban' : 'far fa-times-circle',
				'name'=> L('my-orders-status-canceled'),
			];
			if($order->_etime && $order->_xtime != $order->_etime)
				$history[] = (object)[
					'time' => $order->_etime,
					'class'=> 'text-muted',
					'icon'=> 'fab fa-creative-commons-nd',
					'name'=> L('my-orders-status-back'),
				];
		}
		return $history;
	}
	// текущий статус
	function getStatus($order){

		$isExpired = ($order->cancel_reason == OrderModel::REASON_EXPIRED);
		switch($order->status) {
			case OrderModel::BOOKED:
				return (object)[
					'class'=> 'text-info',
					'icon'=> 'far fa-clock',
					'name'=> L('my-orders-status-booked'),
					'info'=> L('my-orders-status-waitpay'),
					'time'=> $order->_ctime,
				];
			case OrderModel::COMPLETED:
				return (object)[
					'class'=> 'text-success',
					'icon'=> 'far fa-check-circle',
					'name'=>  L('my-orders-status-payed'),
					'info'=>  L('my-orders-status-fullpayed'),
					'time'=> $order->_ptime,
				];
			case OrderModel::CANCELING:
				return (object)[
					'class'=> 'text-danger',
					'icon'=> $isExpired ?'fas fa-ban' : 'far fa-times-circle',
					'name'=> L($isExpired ? 'my-orders-status-expired':'my-orders-status-usercancel'),
					'info'=> L('my-orders-status-waitback'),
					'time'=> $order->_xtime,
				];

			case OrderModel::CANCELED:
				if($order->back > 0)
					return (object)[
						'class'=> 'text-muted',
						'icon'=> 'fab fa-creative-commons-nd',
						'name'=> L('my-orders-status-back'),
						'info'=> L('my-orders-status-closed'),
						'time'=> $order->_etime,
					];

				else
					return (object)[
						'class'=> 'text-danger',
						'icon'=> $isExpired ? 'fas fa-ban' : 'far fa-times-circle',
						'name'=> L($isExpired ? 'my-orders-status-expired':'my-orders-status-usercancel'),
						'info'=> L('my-orders-status-closed'),
						'time'=> $order->_etime,
					];

			default:
				throw new Exception('Invalid order status');
		}
	}


	// текущий статус
	function getStatusName($status){

		switch($status) {
			case OrderModel::BOOKED:
				return L('my-orders-status-waitpay');
			case OrderModel::COMPLETED:
				return L('my-orders-status-payed');
			case OrderModel::CANCELING:
				return L('my-orders-status-waitback'); 
			case OrderModel::CANCELED:
				return L('my-orders-status-canceled'); 
			default:
				return $status.'???';
		}
	}
}



