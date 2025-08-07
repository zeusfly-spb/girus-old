<?php


function route($url, $controller, $action, $patterns = null, $defaults = null){
	$params = array('controller' => $controller, 'action' => $action);
	if(! empty($defaults))
		foreach($defaults as $k => $v)
			$params[$k] = $v;
	if(empty($patterns))
		$patterns = array();
	return new Zend_Controller_Router_Route($url, $params, $patterns);
}




/*
- все мультиязычные страницы содержат префикс языка, и русские тоже
- на главной сразу 302 редирект, язык берем из кук, по умолчанию русскуий
- показанный язык сразу запоминаем в куках
- куки меняем только при переключении языка
*/


class RouterBuilder{
	public $router;
	public $lang;
	public function __construct($router, $lang){
		$this->router = $router;
		$this->lang = $lang;
	}

	public function create($url, $controller, $action, $patterns = null, $defaults = null){
		$params = array('controller' => $controller, 'action' => $action);
		if(! empty($defaults))
			foreach($defaults as $k => $v)
				$params[$k] = $v;
		if(empty($patterns))
			$patterns = array();
		return new Zend_Controller_Router_Route($url, $params, $patterns);
	}
	public function add($name, $route){
		$this->router->addRoute($name, $route);
	}
	public function route($name, $url, $controller, $action, $patterns = null, $defaults = null){
		$route  = $this->create($url, $controller, $action, $patterns, $defaults);
		$this->add($name, $route);
	}
	public function lroute($name, $url, $controller, $action, $patterns = null, $defaults = null){
		$route = $this->create($url, $controller, $action, $patterns, $defaults);
		$this->add($name, $this->lang->chain($route));
	}

}


$router = new Zend_Controller_Router_Rewrite();
$lang = new Zend_Controller_Router_Route('/:lang',
	['controller' => 'index', 'action' => 'index'],
	['lang'=>'(ru|en|es)']
);
$router->setGlobalParam('lang', 'ru');
$rb = new RouterBuilder($router, $lang);



$ID = ['id' => '\d+'];

$rb->add('authorize', route('/authorize', 'auth', 'authorize'));
$rb->add('access_token', route('/access_token', 'auth', 'accesstoken'));

// сайт
$rb->add('start', route('/', 'index', 'start'));
$rb->add('default', $lang);


$rb->lroute('partner',   '/partner', 'index', 'partner');
$rb->lroute('seller',    '/seller', 'index', 'seller');
$rb->lroute('contact',   '/contact', 'index', 'contact');
$rb->lroute('services',  '/services', 'index', 'services');
$rb->lroute('visa',      '/visa', 'index', 'visa');
$rb->lroute('avia',      '/avia', 'index', 'avia');
$rb->lroute('railway',   '/railway', 'index', 'railway');
$rb->lroute('hotels',    '/hotels', 'etg', 'index');
$rb->lroute('privacy',    '/privacy', 'index', 'privacy');
$rb->lroute('conditions', '/conditions', 'index', 'conditions');
$rb->lroute('termsofuse', '/termsofuse', 'index', 'termsofuse');
$rb->lroute('howitworks', '/howitworks', 'index', 'howitworks');
//$rb->lroute('сruises',    '/сruises', 'vodohod', 'index');

$TOKEN = ['token' => '[0-9a-zA-Z_\-]{32}'];
$rb->lroute('hotels_booking',    '/hotels/booking/:token', 'etg', 'booking', $TOKEN);
//$rb->lroute('hotels_cancel',    '/hotels/cancel/:token', 'etg', 'cancel', $TOKEN);


$rb->lroute('extapi',    '/extapi', 'index', 'extapi');


$rb->lroute('targets',   '/targets', 'index', 'targets');
$rb->lroute('tour',       '/tour/:id', 'index', 'tour', $ID);
$rb->lroute('tours',      '/tour', 'index', 'tours');
$rb->lroute('excursions', '/excursion', 'index', 'excursions');
$rb->lroute('excursion',  '/excursion/:id', 'index', 'excursion', $ID);
$rb->lroute('guides',     '/guide', 'index', 'guides');
$rb->lroute('guide',      '/guide/:id', 'index', 'guide', $ID);
$rb->lroute('translators', '/translator', 'index', 'translators');
$rb->lroute('translator',  '/translator/:id', 'index', 'translator', $ID);


$rb->lroute('articles', '/events', 'index', 'articles');
$rb->lroute('section', '/events/:section', 'index', 'articles');
$rb->lroute('article',  '/events/article/:id', 'index', 'article', $ID);

// закешированные файлы js для поиска
$rb->lroute('searchjs','/cache/search.js', 'index', 'searchjs');

// заказ
$rb->lroute('booking', '/booking', 'index', 'booking');
$rb->lroute('noquota', '/noquota', 'index', 'noquota');
// обработка ссылки с токеном из почты
$rb->lroute('token', '/token/:token', 'index', 'token');

// подписка
$rb->lroute('subscribe', '/subscribe', 'index', 'subscribe');




// личный кабинет покупателя
$rb->lroute('client_my', '/my', 'client', 'index');
$rb->lroute('client_profile', '/my/profile', 'client', 'profile');
$rb->lroute('client_logout', '/my/logout', 'client', 'logout');
$rb->lroute('client_order', '/my/order/:id', 'client', 'order', $ID);
$rb->lroute('client_msg', '/my/msg', 'client', 'msg');
$rb->lroute('client_order_cancel', '/my/cancel/:id', 'client', 'cancel', $ID);
$rb->lroute('client_order_promo', '/my/promo/:id', 'client', 'promo', $ID);
$rb->lroute('client_order_payment', '/my/payment/:id', 'client', 'payment', $ID);
$rb->lroute('client_order_voucher', '/my/voucher/:id', 'client', 'voucher', $ID);
$rb->lroute('client_order_payback', '/my/payback/:id', 'client', 'payback', $ID);
$rb->lroute('client_order_visit', '/my/visit/:id', 'client', 'visit', $ID);
$rb->lroute('client_order_visa', '/my/visa/:id', 'client', 'visa', $ID);
$rb->lroute('client_order_visa_add', '/my/visa/:id/add', 'client', 'addvisa', $ID);
$rb->lroute('client_order_visa_cancel', '/my/visa/:id/cancel', 'client', 'cancelvisa', $ID);

//$rb->add('client_order_feedback', '/my/feedback/:id', 'client', 'feedback', $ID));



// личный кабинет партнера
$rb->lroute('partner_my', '/partner/my', 'partner', 'index');
$rb->lroute('partner_profile', '/partner/profile', 'partner', 'profile');
$rb->lroute('partner_logout', '/partner/logout', 'partner', 'logout');
$rb->lroute('partner_msg', '/partner/msg', 'partner', 'msg');
$rb->lroute('partner_order', '/partner/order/:id', 'partner', 'order', $ID);
$rb->lroute('partner_order_cancel', '/partner/cancel/:id', 'partner', 'cancel', $ID);
$rb->lroute('partner_order_promo', '/partner/promo/:id', 'partner', 'promo', $ID);
$rb->lroute('partner_order_payment', '/partner/payment/:id', 'partner', 'payment', $ID);
$rb->lroute('partner_order_voucher', '/partner/voucher/:id', 'partner', 'voucher', $ID);
$rb->lroute('partner_order_payback', '/partner/payback/:id', 'partner', 'payback', $ID);
$rb->lroute('partner_order_visit', '/partner/visit/:id', 'partner', 'visit', $ID);
$rb->lroute('partner_order_visa', '/partner/visa/:id', 'partner', 'visa', $ID);
$rb->lroute('partner_order_visa_add', '/partner/visa/:id/add', 'partner', 'addvisa', $ID);
$rb->lroute('partner_order_visa_cancel', '/partner/visa/:id/cancel', 'partner', 'cancelvisa', $ID);
$rb->lroute('partner_widget', '/partner/widget', 'partner', 'widget');

// постащик - личный кабинет
$rb->lroute('seller_my', '/seller/my', 'seller', 'index', [], []);
$rb->lroute('seller_profile','/seller/profile', 'seller', 'profile');
$rb->lroute('seller_msg', '/seller/msg', 'seller', 'msg');
$rb->lroute('seller_logout', '/seller/logout', 'seller', 'logout');

$rb->lroute('seller_api', '/seller/api', 'seller-api', 'index');
$rb->lroute('seller_api_doc', '/seller/api/doc', 'seller-api', 'doc');
$rb->lroute('seller_api_schema', '/seller/api/schema', 'seller-api', 'schema');

// поставщик - личный кабинет - услуги
$SERVICE = ['service' => '(tour|excursion|guide|translator)'];
$SERVICE_ID = $SERVICE + $ID;
$SERVICE_STATUS = $SERVICE_ID + ['status'=> '(check|slock|active)'];
$rb->lroute('seller_services', '/seller/services', 'seller', 'services');
$rb->lroute('seller_service_list', '/seller/:service', 'seller-service', 'list', $SERVICE);
$rb->lroute('seller_service_add', '/seller/:service/add', 'seller-service', 'add', $SERVICE);
$rb->lroute('seller_service_edit', '/seller/:service/:id', 'seller-service', 'edit', $SERVICE_ID);
$rb->lroute('seller_service_status', '/seller/:service/:id/:status', 'seller-service', 'status', $SERVICE_STATUS);


$rb->lroute('seller_service_hotel_add', '/seller/:service/:id/hotel/add', 'seller-service', 'addhotel', $SERVICE_ID);

$HOTEL_ID = $SERVICE_ID + ['hid' => '\d+'];
$rb->lroute('seller_service_hotel', '/seller/:service/:id/hotel/:hid', 'seller-service', 'hotel', $HOTEL_ID);

$rb->lroute('seller_service_hotel_offer_add', '/seller/:service/:id/hotel/:hid/addoffer', 'seller-service', 'addoffer', $HOTEL_ID);



$OFFER_ID = $SERVICE_ID + ['oid' => '\d+'];
$rb->lroute('seller_service_offer', '/seller/:service/:id/offer/:oid', 'seller-service', 'offer', $OFFER_ID);












// поставщик - личный кабинет - заявки
$rb->lroute('seller_orders', '/seller/orders', 'seller', 'orders');
$rb->lroute('seller_order', '/seller/order/:id', 'seller', 'order', $ID);
$rb->lroute('seller_order_visit', '/seller/visit/:id', 'seller', 'visit', $ID);
// поставщик - личный кабинет - отчеты
$rb->lroute('seller_report', '/seller/report', 'seller-report', 'index');



$rb->add('robots', route('/robots.txt', 'index', 'robots'));


/************** платежи **************/
$rb->add('pay_pay', route('/pay/pay', 'pay', 'pay'));
$rb->add('pay_success', route('/pay/success', 'pay', 'success'));
$rb->add('pay_fail', route('/pay/fail', 'pay', 'fail'));


/************** апи партнера **************/
$API = ['partner' => '\d+', 'service' => '(tour|excursion)'];

$rb->add('api_doc', route('/api/partner/v1/doc', 'index', 'apidoc'));
$rb->add('api_form', route('/api/partner/v1/:partner/:service/form', 'api', 'form', $API));
$rb->add('api_town', route('/api/partner/v1/:partner/:service/town', 'api', 'town', $API));
$rb->add('api_go', route('/api/partner/v1/:partner/:service/go', 'api', 'go', $API));
$rb->add('api_widget', route('/api/partner/v1/:partner/widget', 'api', 'widget', $ID));





/************** аминка **************/


// главная страница админки
$rb->add('admin', route('/admin', 'admin', 'index'));
$rb->add('admin_login', route('/admin/login', 'admin', 'login'));
$rb->add('admin_logout', route('/admin/logout', 'admin', 'logout'));
$rb->add('admin_passwd', route('/admin/passwd', 'admin', 'passwd'));

// промокоды
$rb->add('admin_promo', route('/admin/promo', 'promo', 'index'));
$rb->add('admin_promo_edit', route('/admin/promo/edit/:id', 'promo', 'edit'));
$rb->add('admin_promo_add', route('/admin/promo/add', 'promo', 'add'));


// страны
$rb->add('admin_country', route('/admin/country', 'country', 'index'));
$rb->add('admin_country_add', route('/admin/country/add', 'country', 'add'));
$rb->add('admin_country_edit', route('/admin/country/:id', 'country', 'edit', $ID));
// города
$rb->add('admin_town', route('/admin/town', 'town', 'index'));
$rb->add('admin_town_add', route('/admin/town/add', 'town', 'add'));
$rb->add('admin_town_edit', route('/admin/town/:id', 'town', 'edit', $ID));
// питание
$rb->add('admin_food', route('/admin/food', 'food', 'index'));
$rb->add('admin_food_add', route('/admin/food/add', 'food', 'add'));
$rb->add('admin_food_edit', route('/admin/food/:id', 'food', 'edit', $ID));
// языки
$rb->add('admin_lang', route('/admin/lang', 'lang', 'index'));
$rb->add('admin_lang_add', route('/admin/lang/add', 'lang', 'add'));
$rb->add('admin_lang_edit', route('/admin/lang/:id', 'lang', 'edit', $ID));

// регионы + направления
$rb->add('admin_region', route('/admin/region', 'region', 'index'));
$rb->add('admin_region_add', route('/admin/region/add', 'region', 'add'));
$rb->add('admin_region_edit', route('/admin/region/:id', 'region', 'edit', $ID));

//$rb->add('admin_target', route('/admin/target', 'region', 'index'));
$rb->add('admin_target_add', route('/admin/region/:id/add', 'target', 'add', $ID));
$rb->add('admin_target_edit', route('/admin/target/:id', 'target', 'edit', $ID));
$rb->add('admin_target_services', route('/admin/target/:id/:type', 'classifier', 'index', ['type' => '(tour|excursion)'] + $ID, ["classifier" => "targets"]));

// кол-во участников
$rb->add('admin_partcount', route('/admin/partcount', 'partcount', 'index'));
$rb->add('admin_partcount_add', route('/admin/partcount/add', 'partcount', 'add'));
$rb->add('admin_partcount_edit', route('/admin/partcount/:id', 'partcount', 'edit', $ID));


// seo ссылки
$SEO_TYPE =  ['type' => '(tour|excursion)'];
$rb->add('admin_seosearch', route('/admin/seosearch', 'admin-seosearch', 'index'));
$rb->add('admin_seosearch_edit', route('/admin/seosearch/:id', 'admin-seosearch', 'edit', $ID));
$rb->add('admin_seosearch_add', route('/admin/seosearch/add/:type', 'admin-seosearch', 'add', $SEO_TYPE));

// $rb->add('admin_seodata', route('/admin/seo', 'admin-seo-data', 'index'));
$rb->add('admin_seodata_combos', route('/admin/seo/combos', 'admin-seo-data', 'combos', [], ['masks' => false]));
$rb->add('admin_seodata_combo_form', route('/admin/seo/combos/:id', 'admin-seo-data', 'comboform', ['id' => '(new|[0-9]+)'], ['masks' => false]));
$rb->add('admin_seodata_combo_delete', route('/admin/seo/combos/delete/:id', 'admin-seo-data', 'combodelete', ['id' => '([0-9]+)']));
$rb->add('admin_seodata_classifiers', route('/admin/seo/classifiers', 'admin-seo-data', 'classifiers', [], ["classifier" => ClassifierModel::COLLECTION, "type" => "classifier"]));
$rb->add('admin_seodata_classifiers_cl', route('/admin/seo/classifiers/:classifier', 'admin-seo-data', 'classifiers', ['classifier' => '([a-z]+)'], ["type" => "classifier"]));
$rb->add('admin_seodata_classifiers_type', route('/admin/seo/classifiers/:classifier/:type', 'admin-seo-data', 'classifiers', ['classifier' => '([a-z]+)', 'type' => '(tours|excursions)']));
$rb->add('admin_seodata_classifiers_form', route('/admin/seo/classifiers/:id', 'admin-seo-data', 'comboform', $ID, ['mode' => 'classifier']));
//
// $rb->add('admin_seodata_mask_form', route('/admin/seo/masks/:id', 'admin-seo-data', 'maskform', ['id' => '(new|[0-9]+)']));
$rb->add('admin_seodata_config', route('/admin/seo/config/', 'admin-seo-data', 'config'));
$rb->add('admin_seodata_masks', route('/admin/seo/masks/', 'admin-seo-data', 'combos', [], ['masks' => true]));
$rb->add('admin_seodata_mask_form', route('/admin/seo/masks/:id', 'admin-seo-data', 'comboform', ['id' => '(new|[0-9]+)'], ['masks' => true]));
$rb->add('admin_seodata_service', route('/admin/seo/masks/service/:type', 'admin-seo-data', 'service', $SEO_TYPE));
$rb->add('admin_seodata_migrate', route('/admin/seo/migrate', 'admin-seo-data', 'migrate'));


// размещение/категория отеля
$rb->add('admin_acmd', route('/admin/acmd', 'acmd', 'index'));
$rb->add('admin_acmd_add', route('/admin/acmd/add', 'acmd', 'add'));
$rb->add('admin_acmd_edit', route('/admin/acmd/:id', 'acmd', 'edit', $ID));
$rb->add('admin_star_add', route('/admin/acmd/:id/add', 'star', 'add', $ID));
$rb->add('admin_star_edit', route('/admin/acmd/star/:id', 'star', 'edit', $ID));




// сложность
$rb->add('admin_difficulty', route('/admin/difficulty', 'difficulty', 'index'));
$rb->add('admin_difficulty_add', route('/admin/difficulty/add', 'difficulty', 'add'));
$rb->add('admin_difficulty_edit', route('/admin/difficulty/:id', 'difficulty', 'edit', $ID));

// коллекции
$rb->add('admin_collection', route('/admin/collection', 'collection', 'index'));
$rb->add('admin_collection_add', route('/admin/collection/add', 'collection', 'add'));
$rb->add('admin_collection_edit', route('/admin/collection/:id', 'collection', 'edit', $ID));
$rb->add('admin_collection_services', route('/admin/collection/:id/:type', 'classifier', 'index', $ID, ["classifier" => ClassifierModel::COLLECTION]));

// категории
$rb->add('admin_category', route('/admin/category', 'category', 'index'));
$rb->add('admin_category_add', route('/admin/category/add', 'category', 'add'));
$rb->add('admin_category_edit', route('/admin/category/:id', 'category', 'edit', $ID));
$rb->add('admin_category_services', route('/admin/category/:id/services', 'classifier', 'index', $ID, ["classifier" => ClassifierModel::CATEGORY]));

// тематики
$TEM_TYPE =  ['type' => '(tour|excursion)'];
$rb->add('admin_tematics', route('/admin/tematics', 'tematics', 'index',[], ['type'=>'tour']));
$rb->add('admin_tematics_type', route('/admin/tematics/:type', 'tematics', 'index', $TEM_TYPE));
$rb->add('admin_tematics_add', route('/admin/tematics/:type/add', 'tematics', 'add', $TEM_TYPE));
$rb->add('admin_tematics_edit', route('/admin/tematics/:id', 'tematics', 'edit', $ID));
$rb->add('admin_tematics_services', route('/admin/tematics/:id/:type', 'classifier', 'index', ['type' => '(tour|excursion)'] + $ID, ["classifier" => ClassifierModel::TEMATICS]));

// достопримечательности
$rb->add('admin_sight', route('/admin/sight', 'sight', 'index'));
$rb->add('admin_sight_add', route('/admin/sight/add', 'sight', 'add'));
$rb->add('admin_sight_edit', route('/admin/sight/:id', 'sight', 'edit', $ID));
$rb->add('admin_sight_services', route('/admin/sight/:id/:type', 'classifier', 'index', ['type' => '(tour|excursion)'] + $ID, ["classifier" => ClassifierModel::SIGHT]));

// статьи
$rb->add('admin_cms', route('/admin/cms', 'cms', 'index'));
$rb->add('admin_cms_add', route('/admin/cms/add', 'cms', 'add'));
$rb->add('admin_cms_edit', route('/admin/cms/:id', 'cms', 'edit', $ID));

// разделы статей
$rb->add('admin_section', route('/admin/section', 'section', 'index'));
$rb->add('admin_section_add', route('/admin/section/add', 'section', 'add'));
$rb->add('admin_section_edit', route('/admin/section/:id', 'section', 'edit', $ID));

// картинки
$rb->add('media_add', route('/imagemedia/add', 'media', 'add'));
$rb->add('media_addfile', route('/imagemedia/addfile', 'media', 'addfile'));
$rb->add('media_delete', route('/imagemedia/delete/:name', 'media', 'delete'));


// пользвователи
$CLIENT = ['type'=>'client'];
$ID_STATUS = ['id' => '\d+', 'status'=> '[012]'];
$rb->add('admin_client', route('/admin/client', 'user', 'index', [], $CLIENT));
$rb->add('admin_client_view', route('/admin/client/:id', 'user', 'view', $ID, $CLIENT));
$rb->add('admin_client_status', route('/admin/client/:id/:status', 'user', 'status', $ID_STATUS, $CLIENT));

$SELLER = ['type'=>'seller'];
$rb->add('admin_seller', route('/admin/seller', 'user', 'index', [], $SELLER));
$rb->add('admin_seller_view', route('/admin/seller/:id', 'user', 'view', $ID, $SELLER));
$rb->add('admin_seller_status', route('/admin/seller/:id/:status', 'user', 'status', $ID_STATUS, $SELLER));

$PARTNER = ['type'=>'partner'];
$rb->add('admin_partner', route('/admin/partner', 'user', 'index', [], $PARTNER));
$rb->add('admin_partner_view', route('/admin/partner/:id', 'user', 'view', $ID, $PARTNER));
$rb->add('admin_partner_status', route('/admin/partner/:id/:status', 'user', 'status', $ID_STATUS, $PARTNER));


// администраторы
$rb->add('admin_admin', route('/admin/admin', 'admins', 'index'));
$rb->add('admin_admin_edit', route('/admin/admin/:id', 'admins', 'edit', $ID));
$rb->add('admin_admin_reset', route('/admin/admin/reset/:id', 'admins', 'reset', $ID));
$rb->add('admin_admin_add', route('/admin/admin/add', 'admins', 'add'));

// подписка
$rb->add('admin_subscribe', route('/admin/subscribe', 'subscribe', 'index'));

// туры
$SERVICE_STATUS = $SERVICE_ID + ['status'=> '(active|back|alock)'];
$rb->add('admin_service', route('/admin/:service', 'admin-service', 'index', $SERVICE));
$rb->add('admin_service_edit', route('/admin/:service/:id', 'admin-service', 'edit', $SERVICE_ID));
$rb->add('admin_service_status', route('/admin/:service/:id/:status', 'admin-service', 'status', $SERVICE_STATUS));


// заявки
$rb->add('admin_orders', route('/admin/order', 'admin-order', 'index'));
$rb->add('admin_order', route('/admin/order/:id', 'admin-order', 'edit', $ID));
$rb->add('admin_order_back', route('/admin/order/:id/back', 'admin-order', 'back'));
$rb->add('admin_order_voucher', route('/admin/order/:id/voucher', 'admin-order', 'voucher'));

$rb->add('admin_payments', route('/admin/payment', 'admin-payment', 'index'));

$rb->add('admin_visa', route('/admin/visa', 'admin-visa', 'index'));
$rb->add('admin_visa_view', route('/admin/visa/:id', 'admin-visa', 'view', $ID));
$rb->add('admin_visa_complete', route('/admin/visa/:id/complete', 'admin-visa', 'complete'));



$rb->add('admin_report', route('/admin/report', 'admin-report', 'index'));



$rb->add('admin_text', route('/admin/text', 'admin-text', 'index'));
$rb->add('admin_text_edit', route('/admin/text/edit/:id', 'admin-text', 'edit'));
$rb->add('admin_text_deploy', route('/admin/text/deploy', 'admin-text', 'deploy'));
$rb->add('admin_text_auto', route('/admin/text/auto', 'admin-text', 'auto'));



// отзывы
$ID_STATUS = ['id' => '\d+', 'status'=> '(active|delete)'];
$rb->add('admin_feedback', route('/admin/feedback', 'admin-feedback', 'index'));
$rb->add('admin_feedback_status', route('/admin/feedback/:id/:status', 'admin-feedback', 'status', $ID));


// фейковые отзывы
$rb->add('admin_fakeback', route('/admin/fakeback', 'admin-fakeback', 'index'));
$rb->add('admin_fakeback_edit',route('/admin/fakeback/:id', 'admin-fakeback', 'edit', $ID));


$rb->add('admin_seolist', route('/admin/seolist', 'admin', 'seolist'));




$rb->add('admin_test', route('/admin/test', 'admin', 'test'));





// переписка
//$rb->add('admin_msg', route('/admin/msg', 'admin-msg', 'index'));
//$rb->add('admin_msg_edit', route('/admin/msg/:id', 'admin-msg', 'edit', $ID));
//$rb->add('admin_msg_add', route('/admin/msg/add', 'admin-msg', 'add'));

