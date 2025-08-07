<?php
/*
Описание схемы АПИ кабинета продавца
*/
require "jsonrpc.php";



class ApiSeller extends RpcEndpoint{
	public function __construct(){
		parent::__construct();


		$this->addMethod(new RpcMethod('Service.summary', [], ServiceSummary()));
		$this->addMethod(new RpcMethod('Order.summary', [], OrderSummary()));

		$T = 'tour';
		$E = 'excursion';

		foreach([$T, $E] as $type){
			$pfx = ucfirst($type);

			$this->addMethod(new RpcMethod(
				"$pfx.list", ServiceListParams(), ServiceListResult($type)
			));
			$this->addMethod(new RpcMethod(
				"$pfx.get", ServiceGetParams(), ServiceGetResult($type)
			));
			$this->addMethod(new RpcMethod(
					"$pfx.add", ServiceAddParams($type), IdResult()
			));
			$this->addMethod(new RpcMethod(
				"$pfx.setInfo", ServiceSetInfoParams($type), OkResult()
			));
			$this->addMethod(new RpcMethod(
				"$pfx.updateInfo", ServiceUpdateInfoParams($type), OkResult()
			));
			$this->addMethod(new RpcMethod(
				"$pfx.setDescription", ServiceSetDescParams(), OkResult()
			));
			$this->addMethod(new RpcMethod(
				"$pfx.updateDescription", ServiceUpdateDescParams(), OkResult()
			));

			$this->addMethod(new RpcMethod(
				"$pfx.setImages", SetImagesParams(), OkResult()
			));
			$this->addMethod(new RpcMethod(
				"$pfx.setOffers", SetOffersParams($type), OkResult()
			));

			$this->addMethod(new RpcMethod(
				"$pfx.Status.get", ServiceGetParams(), ServiceStatusResult($type)
			));

			$this->addMethod(new RpcMethod(
				"$pfx.Status.set", ServiceStatusSetParams(), ServiceStatusResult($type)
			));


		}
		$this->addMethod(new RpcMethod(
			"Tour.deleteOffers", DeleteOffersParams('tour'), OkResult()
		));


		// отели
		$this->addMethod(new RpcMethod(
			'Hotel.list', HotelListParams(), HotelListResult()
		));
		$this->addMethod(new RpcMethod('Hotel.get', HotelGetParams(), HotelGetResult()));
		$this->addMethod(new RpcMethod('Hotel.add', HotelAddParams(), IdResult()));
		$this->addMethod(new RpcMethod('Hotel.set', HotelSetParams(), OkResult()));
		$this->addMethod(new RpcMethod('Hotel.update', HotelUpdateParams(), OkResult()));


		// справочники
		$this->addMethod(new RpcMethod('Lang.list', LangParams(), LangList()));
		$this->addMethod(new RpcMethod('Target.list', LangParams(), IdNameList()));
		$this->addMethod(new RpcMethod('Town.list', LangParams(), IdNameList()));
		$this->addMethod(new RpcMethod('Star.list', LangParams(), IdNameList()));
		$this->addMethod(new RpcMethod('Sight.list', LangParams(), IdNameList()));
		$this->addMethod(new RpcMethod('Food.list', LangTypeParams(), IdNameList()));
		$this->addMethod(new RpcMethod('Difficulty.list', LangParams(), IdNameList()));
		$this->addMethod(new RpcMethod('Collection.list', LangParams(), IdNameList()));
		$this->addMethod(new RpcMethod('Category.list', LangTypeParams(), IdNameDifficultyList()));
		$this->addMethod(new RpcMethod('PartCount.list', LangTypeParams(), IdNameList()));
		$this->addMethod(new RpcMethod('Transfer.list', LangTypeParams(), IdNameList()));




		$this->addMethod(new RpcMethod(
			'User.getProfile', [], UserProfileResult()
		));
		$this->addMethod(new RpcMethod(
			'User.setProfile', UserSetProfileParams(), OkResult()
		));
		$this->addMethod(new RpcMethod(
			'User.setPassword', UserPasswordParams(), OkResult()
		));
		$this->addMethod(new RpcMethod(
			'Feedback.send', FeedbackSendParams(), OkResult()
		));
		$this->addMethod(new RpcMethod(
			'Feedback.list', [], FeedbackListResult()
		));

		$this->addMethod(new RpcMethod('Order.report', OrderReportParams(), OrderReport()));
		$this->addMethod(new RpcMethod('Order.list', OrderListParams(), OrderList()));
		$this->addMethod(new RpcMethod('Order.get', OrderGetParams(), OrderGetResult()));

		$this->addMethod(new RpcMethod(
			'Order.Feedback.list', OrderFeedbackParams(), FeedbackListResult()
		));
		$this->addMethod(new RpcMethod(
			'Order.Feedback.send', OrderFeedbackSendParams(), OkResult()
		));
	}
}
function OrderListParams(){
	return [];
}

function OrderList(){
	return new RpcArray(
		new RpcObject([
			'id' => new RpcInt(),
			'status' => new RpcString(),
			'service' => new RpcInt(),
			'service_type' => ServiceType(),
			'pay' => new RpcInt(),
			'cost' => new RpcInt(),
			'msg_count' => new RpcInt(),
			'service_info' => new RpcString(),
			'order_info' => new RpcString(),
			'order_url' => new RpcString(),
			'service_url' => new RpcString(),
		])
	);
}

function OrderGetParams(){
	return ['id' => new RpcInt(['example'=>15])];
}

# todo !!!!
function OrderGetResult(){
	return new RpcObject([
		'id' => new RpcInt(),
		'created' => new RpcDate(),
		'status' => new RpcString(),
		'cancel_reason' => new RpcString(),
		'offer' => new RpcInt(),
		'lang' => new RpcInt(),
		'service' => new RpcInt(),
		'service_type' => new RpcString(),
		'service_info' => new RpcString(),
		'order_info' => new RpcString(),
		'date' => new RpcDate(),
		'qty' => new RpcInt(),
		'qty1' => new RpcInt(),
		'qty2' => new RpcInt(),
		'base_cost' => new RpcInt(),
		'promo_cost' => new RpcInt(),
		'cost' => new RpcInt(),
		'pay' => new RpcString(),
		'next_pay' => new RpcInt(),
		'next_time' => new RpcDate(),
		'pay_days' => new RpcInt(),
		'terms' => new RpcString(),
		'fine' => new RpcString(),
		'back' => new RpcString(),
		'visa' => new RpcString(),
		'visa_fine' => new RpcString(),
		'promo' => new RpcString(),
		'promo_info' => new RpcString(),
		'msg_user' => new RpcInt(),
		'msg_seller' => new RpcInt(),
		'msg_count' => new RpcInt(),
		// 'summary' => new RpcArray(),
		'details' => new RpcArray(
			new RpcArray(new RpcString())
		),
		'isCanVisaOrder' => new RpcString(),
		// 'payments' => new RpcArray()
	]);
}


function OrderFeedbackParams(){
	return ['id' => new RpcInt(['example'=>15])];
}

function OrderFeedbackSendParams(){
	return [
		'id' => new RpcInt(['example'=>15]),
		'text' => new RpcString([
			'description' => 'Текст сообщения',
			'minlen' => '1',
		])
	];
}


function OrderReportParams(){
	return [
		'report' => new RpcStringEnum(
			['booked', 'completed', 'canceled'],
			['description' => 'Тип отчета: новые/оплаченные/аннулированные заявки)']
		),
		'group' => new RpcStringEnum(
			['service_type', 'date', 'service'],
			['description' => 'Группировка: дата/тип услги/услуга']
		),
		'date' => new RpcObject(
			['min' => new RpcDate(), 'max' => new RpcDate()],
			['description'=>'Отчетный период']
		),
		'service_type' => ServiceType(['nullable'=>true]),
	];
}
function OrderReport(){
	return new RpcObject([
		'info' => new RpcObject([
			'created' => new RpcDatetime(['description'=>'Дата и время формирования отчета']),
			'timing' => new RpcString(['description'=>'Время заявки']),
			'download' => new RpcString(['description'=>'Ссылка для скачивания xlsx']),
		]),
		'data' => new RpcArray(
			new RpcObject([
				'group' => new RpcString(['description'=>'Группа']),
				'count' => new RpcInt(['description'=>'Количество заявок']),
				'cost' => new RpcInt(['description'=>'Общая стоимость заявок']),
			])
		)
	]);
}


function FeedbackSendParams(){
	return [
		'text' => new RpcString([
			'description' => 'Текст сообщения',
			'minlen' => '1',
		])
	];
}
function FeedbackListResult(){
	return new RpcArray(
		new RpcObject([
			'author'=> new RpcStringEnum(['user', 'admin'], ['description' => 'Автор']),
			'time' => new RpcDatetime(['description' => 'Время отправки']),
			'text' => new RpcString(['description' => 'Текст сообщения']),
		])
	);
}

function UserProfileResult(){
	return new RpcObject(UserSetProfileParams());
}
function UserSetProfileParams(){
	return [
		'name' => new RpcString([
			'description' => 'ФИО',
			'minlen' => '1',
		]),
		'phone' => new RpcString([
			'description' => 'телефон',
			'regex' => '/^[0-9\+\-()]+$/',
		]),
	];
}

function UserPasswordParams(){
	return [
		'password' => new RpcString([
			'description' => 'новый пароль',
			'minlen' => '6',
			'maxlen' => '30',
			'example' => '111111'
		])
	];
}

function LangParams(){
	return ['lang'=> PageLang()];
}
function TypeParams(){
	return ['service_type'=> ServiceType()];
}
function LangTypeParams(){
	return ['lang'=> PageLang(), 'service_type'=> ServiceType()];
}

function OkResult(){
	return new RpcStringEnum(['ok']);
}

function IdResult(){
	return new RpcObject([
		'id' => new RpcInt(['description'=>'Идентификатор созданного объекта'])
	]);
}


/*********** Операции с услугой ***********/

function ServiceSummary(){
	return new RpcArray(
		new RpcObject([
			'type' => ServiceType(),
			'status' => ServiceStatus(),
			'count' => new RpcInt(['description'=>'Количество объектов']),
		])
	);
}
function OrderSummary(){
	$status = new RpcStringEnum(
		array_keys(OrderModel::getStatuses()),
		['description' => 'Статус заяквки']
	);
	return  new RpcArray(
		new RpcObject([
			'status' => $status,
			'count' => new RpcInt(['description' => 'Количество']),
			'cost' => new RpcInt(['description' => 'Общая Сумма']),
			'mintime' => new RpcDatetime(['description' => 'Время первой заявки']),
			'maxtime' => new RpcDatetime(['description' => 'Время последней заявки']),
		])
	);
}


function HotelListParams(){
	return [
		// todo после перехода на общий список - убратьл
		'service'=> ServiceId(),
		'query' => new RpcObject([
			'limit'=> new RpcInt(['required'=>false]),
			'offset'=> new RpcInt(['required'=>false]),
		],['required'=>false])
	];
}

function HotelListResult(){
	/*
	$item = new RpcObject([
		'id' => new RpcInt(),
		'name' => new RpcString(),
		'star' => new RpcInt(),
		'food' => new RpcInt(),
	]);
	*/
	return ItemListResult(new RpcObject(HotelParams('id', new Rpcint(), true)));
}


function HotelParams($key, $type, $isFull){
	$params = [
		$key => $type,
		'description' => new RpcArray(
			new RpcObject([
				'lang' => Lang(),
				'name' => new RpcString(['description' => 'Название']),
				'info' => new RpcString(['description' => 'Описание']),
			])
		)
	];
	if($isFull)
		$params = array_merge($params, [
			'star' => new RpcInt(),
			'food' => new RpcInt(),
		]);
	return $params;;

}


function HotelAddParams(){
	return HotelParams('service', ServiceId(), true);
}
function HotelSetParams(){
	return HotelParams('id', new Rpcint(), true);
}
function HotelUpdateParams(){
	return HotelParams('id', new Rpcint(), false);
}



function HotelGetParams(){
	return ['id'=> new RpcInt()];

}
function HotelGetResult(){
	return new RpcObject(HotelParams('id', new Rpcint(), true));
}





function ServiceListParams(){
	return [
		'lang'=> PageLang(),
		'query' => new RpcObject([
			'status' => ServiceStatus(['required'=>false]),
			'target'=> new RpcInt(['required'=>false]),
			'limit'=> new RpcInt(['required'=>false]),
			'offset'=> new RpcInt(['required'=>false]),
			'search' => new RpcString(['required' => false])
		],['required'=>false])
	];
}


function ServiceListResult($type){
	$item = new RpcObject([
		'id' => ServiceId(),
		'type' => ServiceTypeFixed($type),
		'status' => ServiceStatus(),
		'target' => new RpcInt(),
		'town' => new RpcInt(),
		'name' => new RpcString(),
		'duration' => new RpcInt(),
		'pay_days' => new RpcInt(),
		'stop_days' => new RpcInt(),
		'img' => Image(['nullable'=>true, 'description'=>'Фото обложки']),
	]);
	return ItemListResult($item);
}


function ServiceLangs(){
	return new RpcArray(
		new RpcString(['example'=>'ru']),
		['minlen' => 1, 'uniq'=>true, 'description'=>'Языки публикации услуги']
	);
}


function ServiceGetParams(){
	return [
		'id' => ServiceId(),
		'lang'=> PageLang(),
	];
}

function ServiceTypeFixed($type){
	return new RpcStringEnum([$type], ['description' => 'Тип услуги']);
}

function ServiceGetResult($type){
	return new RpcObject([
		'id' => ServiceId(),
		'status' => ServiceStatus(),
		'type' => ServiceTypeFixed($type),
		'lang' => ServiceLangs(),
		'info' => ServiceInfo($type),
		'description' => TourDescription(),
		'images' => TourImages(),
		'offers' => ServiceOffers($type),
	]);
}





function EditMode($params = []){
	$params['description'] =  'Режим редактирования';
	return new RpcStringEnum(
		['full', 'limited', 'readonly'],
		$params
	);
}

function StatusAction($params = []){
	$params['description'] =  'Код действия';
	return new RpcStringEnum(
		[
			'check', # отправить на проверку
			'lock', # заблокировать
			'unlock',  # разблокировать
		],
		$params
	);
}


function ServiceStatusResult($type){
	return new RpcObject([
		'status' => new RpcObject([
			'id' => ServiceStatus(),
			'info' => new RpcString(['description' => 'Описание']),
			'edit' => EditMode(),
			'required' => new RpcArray(
				new RpcString(),
				['description'=>'Необходимо заполнить данные', 'required'=>false]
			),
		]),
		'actions' => new RpcArray(
			new RpcObject([
				'id' => StatusAction(),
				'name' => new RpcString(['description' => 'Название']),

			]),
			['description'=>'Доступные действия']
		),
	]);
}

 function ServiceStatusSetParams(){
 	return [
		'id' => ServiceId(),
		'lang'=> PageLang(),
		'action' => StatusAction(),
	];

 }





function ServiceAddParams($type){
	return [
		'lang' => ServiceLangs(),
		'info' => ServiceInfo($type),
	];
}


function SetImagesParams(){
	return [
		'id' => ServiceId(),
		'images' => TourImages()
	];
}
function ServiceSetInfoParams($type){
	return [
		'id' => ServiceId(),
		'info' => ServiceInfo($type)
	];
}
function ServiceUpdateInfoParams($type){
	return [
		'id' => ServiceId(),
		'info' => ServiceUpdateInfo($type)
	];
}





function ServiceSetDescParams(){
	return [
		'id' => ServiceId(),
		'description' => TourDescription()
	];
}
function ServiceUpdateDescParams(){
	return [
		'id' => ServiceId(),
		'description' => TourUpdateDescription()
	];
}






function ItemListResult($item){
	return new RpcObject([
		'items' => new RpcArray($item),
		'next' => new RpcBoolean(['description'=>'Есть ли еще объекты'])
	]);
}




/************ данные услуги  ************/

function PayDays(){
	return new RpcInt(['min' => 1, 'example'=> 7, 'description'=>'Срок оплаты, сутки']);
}
function StopDays(){
	return new RpcInt(['min' => 1, 'example'=> 5, 'description'=>'Срок авторелиза, сутки']);
}

function TimeTable(){
	return new RpcArray(
		new RpcString(['regex' => '/^\d{2}:\d{2}$/']),
		['example' => ['12:00', '18:45'], 'description'=>'Время начала']
	);
}

function ServiceInfo($type){
	$params = [
		'target' => new RpcInt(['example' => 54]),
		'town' => new RpcInt(['example' => 5]),
		'pay_days' => PayDays(),
		'stop_days' => StopDays(),
		'terms' => Terms(),
		'categories' => new RpcArray(
				new RpcInt(), ['minlen' =>1, 'example'=>[131072, 131073]]
		),
		'duration' => new RpcInt(['min' => 1, 'description'=>'Количество ночей']),
		'partcount' => new RpcInt(['example' => 2]),
		'targets' => new RpcArray(new RpcInt(), ['example' => [260]]),
		'sights' => new RpcArray(new RpcInt(),  ['example' => [25]]),
	];
	if($type == 'tour'){
		$params = array_merge($params, [
			'transfer' => new RpcInt(['example' => 1]),
			'difficulty' => new RpcInt(['nullable'=>true]),
			'collections' => new RpcArray(new RpcInt(), ['example' => [9]]),
		]);
	}else{
		$params = array_merge($params, [
			'food' => new RpcInt(['example' => 1]),
			'timetable' => TimeTable()
		]);

	}
	return new RpcObject($params, ['validators' => [new ServicePayStopDaysValidator()]]);
}

function ServiceUpdateInfo($type){
	$params = [
		'pay_days' => PayDays(),
		'stop_days' => StopDays(),
	];
	if($type == 'tour'){
		$params = array_merge($params, [
			'collections' => new RpcArray(new RpcInt(), ['example' => [9]]),
		]);
	}else{
		$params = array_merge($params, [
			'timetable' => TimeTable()
		]);

	}
	return new RpcObject($params, ['validators' => [new ServicePayStopDaysValidator()]]);
}



function Lang(){
	return new RpcString(['description' => 'Язык', 'example'=>'ru']);
}



function TourDescription(){
	return new RpcArray(
		new RpcObject([
			'lang' => Lang(),
			'name' => new RpcString(['description' => 'Название']),
			'teaser' => new RpcString(['description' => 'Краткое описание']),
			'info' => new RpcString(['description' => 'Подробное описание, html']),
			'program' => new RpcArray(
				new RpcObject([
					'title' => new RpcString(['description' => 'Заголовок']),
					'text' => new RpcString(['description' => 'Описание, html']),
					'img' => Image(['nullable'=>true]),
				]),
				['description' => 'Программа']
			)
		]),
		[
			'minlen'=>1,
			'description' => 'Описание на одном из языков'
		]
	);
}

function TourUpdateDescription(){
		return new RpcArray(
		new RpcObject([
			'lang' => Lang(),
			'name' => new RpcString(['description' => 'Название']),
			'teaser' => new RpcString(['description' => 'Краткое описание']),
			'info' => new RpcString(['description' => 'Подробное описание, html']),
		]),
		[
			'minlen'=>1,
			'description' => 'Описание на одном из языков'
		]
	);

}

function TourImages(){
	return new RpcObject([
		'cover' => Image(['description' => 'Обложка']),
		'gallery' => new RpcArray(
			new RpcObject([
				'img' => Image(),
				'text' => new RpcArray(
					new RpcObject([
						'lang' => Lang(),
						'text' => new RpcString(['required'=>false])
					]),
					['nullable'=>true, 'description' => 'Подпись к фото']
				)
			]),
			['description' => 'Галерея']
		)
	]);
}


function SetOffersParams($type){
	$params = ['id' => ServiceId()];
	if(ServiceModel::isTour($type)) {
		$params['hotel'] = new RpcObject(HotelParams('id', new Rpcint(), true), ['description' => 'Отель']);
	}
	$params['offers'] = new RpcArray(DatesOffer($type), [
		'minlen'=>1,
		'description'=>'Даты, цены и квоты'
	]);
	return $params;
}
function DeleteOffersParams($type){
	if($type != 'tour')
		throw new Exception('Unsupported operation');
	return [
		'id' => ServiceId(),
		'hotel' => new RpcInt(['description'=>'Отель'])
	];
}


function ServiceOffers($type){
	if($type == 'tour')
		return new RpcArray(HotelOffers(),[
			'description'=>'Варианты размещения'
		]);
	if($type == 'excursion')
		return new RpcArray(DatesOffer('excursion'),[
			'minlen' => 1,
			'description'=>'Даты, цены и квоты'
		]);
	throw new Exception();

}




// отель + [даты + цены]
function HotelOffers(){
	return new RpcObject([
		'hotel' => new RpcObject(HotelParams('id', new Rpcint(), true)),
		'offers' => new RpcArray(DatesOffer('tour'), [
			'minlen'=>1,
			'description'=>'Даты, цены и квоты'
		])
	],['description'=>'Вариант размещения']);
}


// даты + цены
function DatesOffer($type){
	return new RpcObject([
		'dates'=> new RpcArray(
			new RpcObject(
				array_merge(
					['date' => new RpcDate(['validators' => [new DateValidator()]])],
					$type === 'tour' ? [
						'stock1' => new RpcInt(),
						'stock2' => new RpcInt(),
					] : ['stock' => new RpcInt()]
				)
			)
		),
		'prices'=> new RpcArray(LangOffer($type),
			['description'=>'Вариант цен для каждого из языков услуги']
		),
	],[
		'description'=>'Цены и квоты на определенные даты'
	]);
}


// цены и квоты для одного из языков
function LangOffer($type){
	$isTour = ServiceModel::isTour($type);
	$priceCount = $isTour ? 6 : 9;
	$params = [
		'lang' => Lang(),
		'prices' => new RpcArray(PriceFee(), [
			'minlen'=> $priceCount,
			'maxlen' => $priceCount,
			'description'=>'Варианты цен для разного размещения(6 шт.)',
			'validators' => [new PricesValidator()],
			'example' =>[
				['price' => 1000, 'fee'=>"100", 'feeunit'=>'₽'],
				['price' => 2000, 'fee'=>"1.23", 'feeunit'=>'%'],
				null,null,null,null
			]
		])
	];
	if($isTour){
		$params['quota1'] = new RpcInt(['min'=>1, 'description'=>'Квота 1-местная']);
		$params['quota2'] = new RpcInt(['min'=>1, 'description'=>'Квота 2-местная']);
	}else{
		$params['quota'] = new RpcInt(['min'=>1, 'description'=>'Квота']);
	}
	return new RpcObject($params);
}

// цена и комиссия
function PriceFee(){
	return new RpcObject([
		'price' => new RpcInt(['min'=>1, 'description' =>'цена']),
		'fee' => new RpcDecimal([
			'min'=>0,
			'description' => 'Комиссия'
		]),
		'feeunit' => new RpcStringEnum(['%','₽'], ['description' => 'Единицы комиссии'])
	], [
		'nullable' => true,
		'validators' => [
			new FeeRurValidator(),
			new FeePercentValidator(),
			new FeeValidator()
		]
	]);
}


function TourOffer(){
	return new RpcObject([
		/*
		'id' => new RpcInt(),
		'hotel' => new RpcInt(),
		'prices'=> new RpcArray(
			LangPrice(),
			['description'=>'Вариант цен для каждого из языков услуги']
		),
		'dates'=> new RpcArray(
			new RpcDate(['validators' => [new DateValidator()]]),
			['minlen' => 1, 'uniq'=>true, 'description'=>'Даты услуги']
		),
		*/
	]);
}



/********* прочее *******/

function ServiceId(){
	return new RpcInt(['description' => 'Идентификатор услуги', 'example' => 3072]);
}

function ServiceType($params = []){
	$params['description'] = 'Тип услуги';
	return new RpcStringEnum(['tour','excursion'], $params);
}

function ServiceStatus($params = []){
	$params['description'] =  'Статус услуги';
	return new RpcStringEnum(
		['create', 'check', 'back', 'active', 'alock', 'slock', 'stop'],
		$params
	);
}

function PageLang(){
	return new RpcStringEnum(['ru','en'], ['description' => 'Язык страницы']);
}




function IdNameList(){
	return new RpcArray(new RpcObject([
		'id' => new RpcInt(),
		'name' => new RpcString()
	]));
}
function IdNameDifficultyList (){
	return new RpcArray(new RpcObject([
		'id' => new RpcInt(),
		'name' => new RpcString(),
		'difficulty' => new RpcBoolean([
			'description' => 'В категории доступен выбор сложности (Difficalty)'
		]),

	]));
}

function LangList(){
	return new RpcArray(new RpcObject([
		'id' => new RpcString(['example'=>'ru']),
		'name' => new RpcString(['example'=>'Russian'])
	]));
}




// TODO там доп валидация!
function Terms(){
	return new RpcObject([
		'fine0' => new RpcInt([
			'min'=>1, 'nullable'=>true, 'description'=>'без штрафа, дни'
		]),
		'fine20' => new RpcInt([
			'min'=>1, 'nullable'=>true, 'description'=>'штраф 20%, дни'
		]),
		'fine50' => new RpcInt([
			'min'=>1, 'nullable'=>true, 'description'=>'штраф 50%, дни'
		]),
	],[
		'required'=>false,
		'description' => 'Правила аннуляции',
		'validators' => [new TermsValidator()],
		'example' => (object)[
	        "fine0" => 10,
	        "fine20" => 9,
	        "fine50" => 8
		]
	]);
}


class TermsValidator{
	public function __construct(){
		$this->description = 'Должно выполняться условие fine0 > fine20 > fine50';
	}
	public function validate($val){
		$fine = [];
		foreach(['fine0', 'fine20', 'fine50'] as $key)
			if(isset($val->$key))
				$fine[] = $val->$key;
		$count = count($fine);
		if($count > 1)
			for($i = 1; $i < $count; $i++)
				if($fine[$i] >= $fine[$i - 1])
					return false;
		return true;
	}
}



class FeeRurValidator extends RpcValidator{
	public function __construct(){
		$this->description = 'Комиссия в рублях должна быть целым числом.';
	}
	public function validate($val){
		return $val->feeunit == '₽' ? preg_match('/^\d+$/', $val->fee) : true;
	}
}

class FeePercentValidator extends RpcValidator{
	public function __construct(){
		$this->description = 'Точность комиссии в % - не более 2х знаков после точки';
	}
	public function validate($val){
		return $val->feeunit == '%' ? preg_match('/^\d+(\.\d\d?)?$/', $val->fee) : true;
	}
}
class FeeValidator extends RpcValidator{
	public function __construct(){
		$this->description = 'Комиссия не должна превышать цену';
	}
	public function validate($val){
		$max = $val->feeunit == '₽' ?  $val->price : 100;
		return $val->fee < $max;
	}
}

class PricesValidator extends RpcValidator{
	public function __construct(){
		$this->description = 'Первые два варианта цены обязательны, не могут быть null';
	}
	public function validate($val){
		return $val[0] != null && $val[1] != null;
	}
}

class DateValidator extends RpcValidator{
	public function __construct(){
		$this->description = 'Минимальная дата - завтрашний день';
	}
	public function validate($val){
		return strcmp($val, date('Y-m-d')) > 0;
	}
}

class ServicePayStopDaysValidator extends RpcValidator{
	public function __construct(){
		$this->description =
			'Срок оплаты(pay_days) должен быть больше срока авторелиза(stop_days)';
	}
	public function validate($val){
		return $val->pay_days > $val->stop_days ;
	}
}


function Image($params = []){
	$params['regex'] = '/^[a-z0-9]{6}\.(jpg|png|gif)$/';
	$params['example'] = "aabb77.jpg";
	if(empty($params['description']))
		$params['description'] = 'Имя загруженного файла';
	return new RpcString($params);
}





