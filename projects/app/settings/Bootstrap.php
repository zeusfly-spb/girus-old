<?php

/**
* Настройка и запуск приложения.
* Для запуска Web-приложения используется метод run()
* для скриптов метод init()
*/

use Monolog\Logger;
use Monolog\Handler\StreamHandler;

function L($key){
	return new LString($key);
}
function LS($key){
	return L($key). "";
}

function LF($obj, $key = 'name', $lang = null){
	return new LField($obj, $key, $lang). "";
}

function printValues(...$values) {
	foreach ($values as $value) {
		echo "<pre>".htmlspecialchars(print_r($value,1))."</pre>";
	}
	echo "<hr />";
}


class Bootstrap{
	private	$_config = null;

	/**
	* Запуск web-приложения
	*/
	public function run($config){
		try{
			$this->init($config);


			$logger = new Logger("daily");
			$stream_handler = new StreamHandler("php://stdout");
			$logger->pushHandler($stream_handler);
			Zend_Registry::set('logger', $logger);

			$logger->debug("This file has been executed.");

			if (Zend_Registry::get('config')->isTest) {

			}
			$this->initMVC();
			require "SeoMiddleware.php";
			$seo = new SeoMiddleware();
			Zend_Registry::set('seo', $seo);
			Zend_Controller_Front::getInstance()->registerPlugin($seo);
			require_once 'CorsMiddleware.php';
			Zend_Controller_Front::getInstance()->registerPlugin(new CorsMiddleware());
			Zend_Controller_Front::run($this->_config->path->controllers);
		}catch(Exception $e){
			self::catchException($e);
		}
	}


	public function init($config){

		$paths = implode(PATH_SEPARATOR, array(
			get_include_path(),
			$config['path']['library'],
			$config['path']['models'],
			$config['path']['controllers'],
			//$config['path']['system']
		));
		set_include_path($paths);


		date_default_timezone_set("Europe/Moscow");
		mb_internal_encoding("UTF-8");
		mb_regex_encoding("UTF-8");
        // if (PHP_VERSION_ID < 50600)
        //     iconv_set_encoding('internal_encoding', "UTF-8");
        // else
        //     ini_set('default_charset', "UTF-8");
        //

		ini_set('default_charset', "UTF-8");
		// ini_set('display_errors', 'on');
		error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);



		require_once 'Zend/Loader/Autoloader.php';
		$autoloader	= Zend_Loader_Autoloader::getInstance();
		$autoloader->suppressNotFoundWarnings(true);
		$autoloader->setFallbackAutoloader(true);

		$config	= new Zend_Config($config);
		$this->_config = $config;
		Zend_Registry::set('config', $config);

		Base_UncaughtException::initErrorHandler();

		$locale = new Zend_Locale('ru_RU');
		Zend_Registry::set('Zend_Locale', $locale);

		$lang = $config->path->languages . 'errors.php';
		$trans = new Zend_Translate('array', $lang);
		Zend_Registry::set('Zend_Translate', $trans);


		$db	= Zend_Db::factory($config->db);
		Zend_Registry::set('db', $db);

		$sphinx	= Zend_Db::factory($config->sphinx);
		Zend_Registry::set('sphinx', $sphinx);


		$model = Model::getInstance();
		Zend_Registry::set('model', $model);
	}

	public function initMVC(){

		Zend_Layout::startMvc(array('layoutPath' =>	$this->_config->path->layouts));

		$layout = Zend_Layout::getMvcInstance();
		$layout->setViewSuffix('tpl');

		$view =	$layout->getView();
		$view->doctype(Zend_View_Helper_Doctype::XHTML1_RDFA);
		$view->baseUrl = $this->_config->url->base;
		$view->setBasePath($this->_config->path->views);
		$view->addHelperPath($this->_config->path->helpers, 'Base_View_Helper');
		$layout->setView($view);

		$viewRenderer =	new	Zend_Controller_Action_Helper_ViewRenderer();
		$viewRenderer->setView($view)->setViewSuffix('tpl');
		Zend_Controller_Action_HelperBroker::addHelper($viewRenderer);

		// router
		require($this->_config->path->settings . 'routes.php');
		if(!($router instanceof Zend_Controller_Router_Abstract))
			throw new Exception('Incorrect config file: routes');
		// front
		$front = Zend_Controller_Front::getInstance();
		$front->setBaseUrl($this->_config->url->base)->setRouter($router);
		$front->registerPlugin(new Base_SiteAuthPlugin());
		return $front;
	}

	/**
	* Обработка исключений
	* @param exception $exception исключение
	*/
	public static function catchException(Exception $exception){
		$str = $exception ."\n".print_r($_SERVER, true)."\n";
		// определяем файл
		$conf = Zend_Registry::get('config');
		$root = dirname(__FILE__) . '/../..';
		$path = $conf ? $conf->path->logs : $root.'/log/';
		$path .= 'boot';
		// добавляем запись
		$log = new Zend_Log(new Zend_Log_Writer_Stream($path));
		$log->debug($str);
        Base_SentryLog::log($exception);
    }

}
