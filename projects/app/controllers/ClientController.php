<?php
/** 
* Кабинет покупателя 
*/

class ClientController extends MyController{

	public function init(){
		$this->setUserType(UserModel::CLIENT);
	}

	public function indexAction(){
		$this->_ordersAction();
	}
	public function orderAction(){
		$order = $this->_orderAction();
		if(empty($order)) return;
		$r = $this->_request;
		$id = $r->getParam('id');
		
		// отзывы
		$feedback = $this->model()->feedback()->get($id);
		if($feedback){
			$this->view->feedback = $feedback;
		}else{
			/*
			echo '<pre>';
			print_r([
				'status',
				$order->status , OrderModel::COMPLETED ,
				$order->status == OrderModel::COMPLETED ,
				'date',
				date("Y-m-d"), 
				$order->date,
				date("Y-m-d") > $order->date,
				date("Y-m-d") < $order->date,
			]);
			echo '</pre>';*/
			if($order->status == OrderModel::COMPLETED && date("Y-m-d") > $order->date){
				$form = $this->formFeedback($id);
				if($r->isPost() && $r->getParam('FEEDBACK') && $form->isValid($r->getParams())){
					$rating = $form->rating->getValue();
					$text = $form->msg->getValue();
					$this->model()->feedback()->addFeedback($order, $rating, $text);
					$this->view->feedback = $this->model()->feedback()->get($id);
					return;
				}
				$this->view->formFeedback = $form;
			}
		}

	}

	private function formFeedback($order_id){
		$max_rating = 5;
		$ratings = [];
		for($i = 1; $i <= $max_rating; $i++)
			$ratings["$i"] =  Base_Talk::talkNumber($i, 'балл', 'балла', 'баллов', null, null, ' ').' из '.$max_rating;

		$form = new Base_Form();
		$form->setMethod("post");
		//$form->setAction($this->urlHelper()->url(['id'=>$order_id], 'client_order_feedback'));
		
		$form->addSelect('rating', 'Оценка', $ratings);
		$e = $form->addTextAreaField('msg', 'Отзыв');
		$e->addFilter(new Base_Filter_CleanMultiline());
		$form->addSubmitButton('FEEDBACK', 'Отправить');
		return $form;

	}
	public function visitAction(){
		$this->_visitAction();
	}
	
	public function cancelAction(){
		$this->_cancelAction();
	}
	public function promoAction(){
		$this->_promoAction();
	}
	public function paymentAction(){
		$this->_paymentAction();
	}
	public function voucherAction(){
		$this->_voucherAction();
	}
	public function paybackAction(){
		$this->_paybackAction();	
	}
	public function visaAction(){
		$this->_visaAction();
	}
	public function addvisaAction(){
		$this->_addvisaAction();
	}
	public function cancelvisaAction(){
		$this->_cancelvisaAction();
	}

	public function profileAction(){
		$this->_profileAction();
	}
	public function msgAction(){
		$this->_msgAction();
	}
	public function logoutAction(){
		$this->_logoutAction();
	}


	

}
