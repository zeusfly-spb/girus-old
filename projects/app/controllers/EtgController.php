<?php
/** 
* Апи островка



*/

class EtgController extends Base_SiteController{

	
	private function api(){
		return new EtgApi();
	}

	// апи островка
	public function indexAction(){
		$r = $this->_request;
		if(! $r->isPost()) return;
		$this->setNoRender();
		$uri = $r->getParam('uri');
		$data = $r->getParam('data');
		if(empty($uri) || empty($data))
			throw new Exception();
		$data = json_decode($data);
		$data->language = 'ru';
		$etg = $this->model()->etg();
		if($uri == 'autocomplete'){
			$res = $etg->getAutocomplete($data);
		}elseif($uri == 'search_region'){
			$res = $etg->searchRegion($data);
		//}elseif($uri == 'search_hotel'){
		//	$res = $etg->searchHotel($data);
		}elseif($uri == 'hotel'){
			$res = $etg->getHotelPage($data);
		}elseif($uri == 'form'){
			$res = $this->model()->etgBooking()->bookingPrepare($data->book_hash);
		}elseif($uri == 'booking'){
			$url = $this->getSiteUrl().$this->getBookingUrl($data->token);
			$this->model()->etgBooking()->bookingStart($data, $url);
			$res = (object)['url' => $url];
		}else{
			throw new Exception("Unsupported???");
		}
		echo json_encode($res, JSON_UNESCAPED_UNICODE);
	}
	


	private function getBookingUrl($token){
		return $this->urlHelper()->url(['token'=>$token], 'hotels_booking');
	}
	
	public function bookingAction(){
		$r = $this->_request;
		$token = $r->getParam('token');
		$url = $this->getSiteUrl().$this->getBookingUrl($token);
		$model = $this->model()->etgBooking();
		$book = $model->bookingProcess($token, $url);
		if(empty($book))
			return;
		//$book->status = 'complete';

		if($book->status == 'complete' && $r->isPost() && $r->getParam('CANCEL')){
			try{
				if($model->bookingCancel($book))
					$book = $model->bookingProcess($token, $url);
				else
					$this->view->cancelError = "Бронирование не может быть отменено.";
			}catch(Exception $ex){
				$this->view->cancelError = "Сервис временно недоступен";
				//echo "<pre>$ex</pre>";
			}
		}
		//$book->status = 'complete';

		//if($book->status == 'complete')
			$this->view->cancelUrl = $url;
		
		$this->view->book = $book;
		if($book->status == 'process' && ! empty($book->res)){
			$res = $book->res->data;
			if($book->status_process == '3ds'){
				$form = $this->getForm3ds($res->data_3ds);
				$this->view->form3ds = $form;
			}
		}

	}
	private function getForm3ds($data){
		//echo '<pre>'.print_r($data, true).'</pre>';
		$action = $data->action_url;
		$method = $data->method;
		$params = $data->data;
		$view = $this->view;
	
		$form = '<form class="3ds" method="'.$method.'" action="'.$action.'">';
		$form .= '<input class="btn btn-primary" type="submit" value="Оплатить">';
		if($method == 'post')
			foreach($params as $key => $val)
				$form .= $view->formHidden($key, $val);
		$form .= '</form>';
		return $form;
	
	}
	





	// в ответ придет 
	// response->order_token

	// потом в цикле запрашивать статус рах в 5 сек
	// https://api.worldota.net/api/b2b/v3/hotel/order/booking/finish/status/
	// до получения статуса ок или одной из ошибок описанных ниже

	/*
	Если банк-эмитент поддерживает карты 3-D Secure, для завершения бронирования требуется еще один шаг. В таком случае, когда отправляется правильный запрос статуса, получается ответ со значением 3ds ключа статуса и специальными данными в ключе data_3ds. Отправка соответствующего запроса с данными для проверки 3-D Secure может быть выполнена с помощью запроса типа GET или типа запроса POST. Ниже вы можете найти пример с информацией для отправки POST-запроса.
	*/


	// в ответе data_3ds, percent (% выполнения) и повтор partner_order_id

	/*
	//поучение информации о заказе
	// https://api.worldota.net/api/b2b/v3/hotel/order/info/ 
	$req = (object)[];
	$req->ordering = (object)[];
	$req->ordering->ordering_type ='asc'; //(asc, desc)
	$req->ordering->ordering_by ='cancelled_at'; 
	// cancelled_at, checkin_at, checkout_at, created_at, free_cancellation_before, 
	// payment_due, payment_pending
	$req->pagination= (object)[];
	$req->pagination->page_size = 50; // 1..50
	$req->pagination->page_number = 1;
	//$req->search
	// есть поиск по $req->search->partner_order_ids =  []
	//$req->language
	*/


}
