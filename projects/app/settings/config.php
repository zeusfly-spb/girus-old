<?php
/**
* Конфигурация приложения
*/

// Физический путь к корню сайта
$root = dirname(__DIR__,2) . DIRECTORY_SEPARATOR;

// Путь к zend
// $zendlib =  $root. 'zendlib/';
// $paths = implode(PATH_SEPARATOR, array(get_include_path(), $zendlib));
// set_include_path($paths);

// Физический путь к document_root
$rootPublic = $root . 'htdocs/';

// Базовый URL.
$baseUrl = '/';



$config = [
	'isTest' => false,
    'isNoInternet' => false,
	'host' => 'getinrussia.ru',
	'site' => 'https://getinrussia.ru',
	'sellerAdmin' => 'https://seller.getinrussia.ru/',
	'db' => [
		'adapter' => 'PDO_MYSQL',
		'params'  => [
			'host' =>  'localhost',
			//'port'   => $dbPort,
			'username' => 'getinruss',
			'password' => '1XoFQOtMBn',
			'dbname'   => 'getinruss',
			'driver_options'=> [
				PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES UTF8',
				PDO::MYSQL_ATTR_LOCAL_INFILE => true
			],
			'profiler' => false,
		],
	],
	'sphinx' => [
		'adapter' => 'PDO_MYSQL',
		'params'  => [
			'host'     => 'girus_sphinx_1',
			'port'     => '9306',
			'username' => '',
			'password' => '',
			'dbname'   => '',
			'options' => ['autoQuoteIdentifiers' => false]
		],
	],


	'url' => [
		'base'      => $baseUrl,
		'img'       => $baseUrl . 'img',
		'css'       => $baseUrl . 'css',
		'media'     => $baseUrl . 'media/',
	],
	'path' => [
		'root'         => $root,
		'public'       => $rootPublic,
		'logs'         => $root . 'logs/',
		'application'  => $root . 'app/',
		'library'      => $root . 'app/lib/',
		'settings'     => $root . 'app/settings/',
		'models'       => $root . 'app/models/',
		'controllers'  => $root . 'app/controllers/',
		'views'        => $root . 'app/views/',
		'layouts'      => $root . 'app/views/scripts/',
		'helpers'      => $root . 'app/views/helpers/',
		'languages'    => $root . 'app/languages/',
		'tmp'          => $root . 'tmp/',
		'media'        => $rootPublic . 'media/',
	],

	'smtp' =>[
		'host' => '127.0.0.1',
		'port' => 25
	],
	'email'=> [
		'from' => 'sales@getinrussia.ru',
		'admin' => 'sales@getinrussia.ru',
        'privacy' => 'sales@getinrussia.ru',
	],
	'yandexMoney' => [
		'id' => '679836',
 		'key' => 'live_CW-ZZq0N9SWYc_mjUYiG2-EVgHw2wDgdscRA5PLq53w',
 		'url' => 'https://payment.yandex.net/api/v3/',
 	],
 	'tinkoffPayment' => [
		'terminal' => '1598266653783',
		'password' => 'u9vocof0xna3pe5e'
 	],
    // соль авторизации
	'authSalt'   => 'ahXahH!ue8oegie2.#Thailahv2te%quaiQuahjeo8x-eipha@@3Zahxoi9!FahGhier',
	'cookieSalt' => 'po%@ogh5oRaub^&iu5tioho=t4sa5a,hYaliiijoo0Va++a?8sho3Oh#rae5eLiweimu',
];

$local = $root."localconfig.php";
if(file_exists($local))
	include $local;
