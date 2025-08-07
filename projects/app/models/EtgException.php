<?php
class EtgException extends Exception{
	public $etg;
	public $response;
	public function __construct($etg_code, $response){
		parent::__construct($etg_code);
		$this->etg = $etg_code;
	}
	public function getCardTokenMessage(){
		$msg = 'Неверно указаны данные карты';
		switch ($this->etg) {
			case 'invalid_month': return $msg.' (месяц)';
			case 'invalid_year': return $msg.' (год)';
			case 'invalid_cvc': return $msg.' (cvc)';
			case 'invalid_card_number': return $msg;
			case 'invalid_card_holder': return $msg.' (владелец)';
			case 'luhn_algorithm_error': return $msg.' (номер)';
			default: return 'техническая ошибка при обработке карты';
			/*
			body_error	Incorrect JSON body.
			validation_error	In case you did not provide all the obligatory information.
			invalid_pay_uuid	The value of the parameter should fulfill Regex 
			invalid_init_uuid	The value of the parameter should fulfill Regex 
			invalid_is_cvc_required	Incorret is_cvc_required parameter.
			*/
		}
	}	

	public function getFinishBookingMessage(){
		switch ($this->etg){
			// таймаут или ранее успешно зарезервировано
			case 'timeout':
			case 'double_booking_finish':
				return 'в обработке';
			
			// ошибки пользователя
			case 'email': 
				return 'неверно указан email';
			
				return 'неверно заполнена информация о госях';
			case 'rate_not_found': 
				return 'прошло слишком много времени';
			

			// ошибки приложения, нарушен порядок или не хватает данных
			case 'booking_form': 
			case 'book_hash_not_found': 
			case 'order_not_found':
			case 'return_path_required':
			case 'credit_card_required':
			case 'not_enough_credit_card_data':
			case 'incorrect_init_uuid_format':
			case 'incorrect_pay_uuid_format':
			case 'incorrect_chosen_payment_type':
			case 'incorrect_guests_number': 
			case 'incorrect_children_data': 
			case 'incorrect_rooms_number':
			case 'incorrect_guest_name': 

			case 'arrival_date_differs_from_checkin_date': // пока не сделано???

			// превышен лимит резервирований (звонить!)
			case 'exceed_limit':

			// более 6 бронирований одног отеля на одну дату
			// надо делать групповую бронь, связаться с группой поддержки
			// или заполнить форму группового бронирования на сайте.
			case 'unauthorized_group_booking':	

			default:
				return 'техническая ошибка при бронировании';
		}
	}

	public function getBookingStatusMessage(){
		switch ($this->etg){
			case 'unknown': 
				return 'в обработке';

			case 'block':
			case 'charge': 
			case '3ds': 
				return 'оплата картой отклонена';

			case 'soldout': 
				return 'прошло слишком много времени';

			case 'provider':
			case 'book_limit':
			case 'order_not_found':
			case 'booking_finish_did_not_succeed':
			default:	
				return 'техническая ошибка при бронировании';		
		}

	}
}
