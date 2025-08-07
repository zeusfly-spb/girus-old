<?php

/**
Шаблоны писем 
@todo  - сделать хранение в базе
*/ 

class TemplateModel extends Base_Model{
	

	public function getSignSite(){
		$host = $this->config()->host;
		return "\n\nС уважением,\nАдминистрация сайта ".$host;	
	}
	
	public function getTemplate($name){
		switch($name){
			case 'user.register':
				return new EmailTemplate(
					"Регистрация на сайте", 
					"Здравствуйте, {user.name}!\n".
					"Для завершения регистрации на сайте Вам необходимо перейти по ссылке:\n".
					"{link}".$this->getSignSite()
				);
			case 'user.register_order':
				return new EmailTemplate(
					"Подтверждение  заказа", 
					"Здравствуйте, {user.name}!\n".
					"Для подтверждения заказа Вам необходимо перейти по ссылке:\n".
					"{link}".$this->getSignSite()
				);
			case 'user.restore':
				return new EmailTemplate(
					"Восстановление пароля", 
					"Здравствуйте, {user.name}!\n".
					"Для восстановления пароля Вам необходимо перейти по ссылке:\n".
					"{link}".$this->getSignSite()
				);
			case 'user.checked':
				return new EmailTemplate(
					"Подтвреждение регистрации", 
					"Здравствуйте, {user.name}!\n".
					"Администратор подтвердил Вашу регистрацию на сайте\n".
					"Ваш кабинет доступен по ссылке:\n".
					"{link}".$this->getSignSite()
				);

			// письмо о новом заказе для продавца или покупателя
			case 'order.created':
				return new EmailTemplate(
					"Новая заявка", 
					"Здравствуйте, {user.name}!\n".
					"Создана новая заявка. Подробности по ссылке:\n".
					"{link}".$this->getSignSite()
				);

            // письмо о новом заказе для покупателя с напоминанием о платеже
            case 'order.created.buyer.next_time':
                return new EmailTemplate(
                    "Новая заявка",
                    "Здравствуйте, {user.name}!\n".
                    "Создана новая заявка.\n".
                    "Обратите, пожалуйста, внимание, что Ваше бронирование необходимо оплатить до {order.next_time}.\n".
                    "Подробности по ссылке:\n".
                    "{link}".$this->getSignSite()
                );

            // предупреждение о скором аннулировании заказа.
            case 'order.notify_annul.buyer':
                return new EmailTemplate(
                    "Информация по заявка",
                    "Здравствуйте, {user.name}!\n".
                    "Ваше бронирование {service.type} '{service.name}' от {order.ctime} необходимо оплатить до {order.next_time}.\n".
                    "Неоплаченное бронирование будет автоматически аннулировано системой.\n".
                    "Подробности по ссылке:\n".
                    "{link}".$this->getSignSite()
                );

            case 'order.message':
				return new EmailTemplate(
					"Комментарий к заявке", 
					"Здравствуйте, {user.name}!\n".
					"Появился новый комментарий к заявке. Подробности по ссылке:\n".
					"{link}".$this->getSignSite()
				);

			case 'order.payment':
				return new EmailTemplate(
					"Оплата заявки", 
					"Здравствуйте, {user.name}!\n".
					"Поступило подтверждение оплаты заявки. Подробности по ссылке:\n".
					"{link}".$this->getSignSite()
				);
			case 'order.fullpayment':
				return new EmailTemplate(
					"Оплата заявки", 
					"Здравствуйте, {user.name}!\n".
					"Поступило подтверждение полной оплаты заявки. Подробности по ссылке:\n".
					"{link}".$this->getSignSite()
				);


			case 'order.expired':
				return new EmailTemplate(
					"Оплата заявки", 
					"Здравствуйте, {user.name}!\n".
					"Заявка автоматически аннулирована, истек срок оплаты. Подробности по ссылке:\n".
					"{link}".$this->getSignSite()
				);
			case 'order.canceled':
				return new EmailTemplate(
					"Отмена заявки", 
					"Здравствуйте, {user.name}!\n".
					"Заявка аннулирована. Подробности по ссылке:\n".
					"{link}".$this->getSignSite()
				);
			case 'order.back':
				return new EmailTemplate(
					"Возврат средств", 
					"Здравствуйте, {user.name}!\n".
					"Средства по заявке возвращены. Подробности по ссылке:\n".
					"{link}".$this->getSignSite()
				);
			case 'admin.message':
				return new EmailTemplate(
					"Сообщение администратора", 
					"Здравствуйте, {user.name}!\n".
					"Администратор написал Вам новое сообщение. Подробности по ссылке:\n".
					"{link}".$this->getSignSite()
				);
			case 'service.status':
				return new EmailTemplate(
					"Изменение статуса услуги", 
					"Здравствуйте, {user.name}!\n".
					"Администратор {action} Ваше предложение услуги. Подробности по ссылке:\n".
					"{link}".$this->getSignSite()
				);
			case 'etg.booking':
				return new EmailTemplate(
					"Бронирование", 
					"Здравствуйте, {name}!\n".
					"Подробности Вашего бронирования Вы можете узнать по ссылке:\n".
					"{link}".$this->getSignSite()
				);
			default:
				throw new Exception("Unexpected template '$name'");
		}
	}
}
class EmailTemplate{
	private $subject;
	private $body;
	private $vars;
	public function __construct($subject, $body, $vars = null){
		$this->subject = $subject;
		$this->body = $body;
		$this->vars = $vars;
	}
	public function apply($email, $vals){
		$subject  = $this->subject;	
		$body  = $this->body;	
		foreach($vals as $key => $value){
			$regex = '/\{'.str_replace('.', '\\.', $key).'\}/u';
			$subject = preg_replace($regex,  $value, $subject);
			$body = preg_replace($regex,  $value, $body);
		}
		if(preg_match('/\{|\}/', $subject) || preg_match('/\{|\}/', $body))
			throw new Exception("Nonfilled params: [$subject] [$body]");
		$conf = Zend_Registry::get('config');
		$from = $conf->email->from;
		$msg = (object)[
			'from' =>  $from, 
			'to' => $email,
			'subject' => $subject,
			'text' => $body,
		];
		return $msg;
	}

}
