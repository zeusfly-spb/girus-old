<?php

class CorsMiddleware extends Zend_Controller_Plugin_Abstract {
	static array $allowedHeaders = [
		'x-requested-with',
		'content-type',
		'accept',
		'origin',
		'authorization'
	];
	static array $allowedOrigins = [
		'~http://localhost:?\d*~',
		'~https?://[a-z0-9]+\.getinrussia.ru~'
	];
	static array $allowedMethods = [
		'GET',
		'POST',
		'PUT',
		'DELETE',
		'PATCH',
		'OPTIONS'
	];
	public function routeStartup(Zend_Controller_Request_Abstract $request) {
		$res = self::apply(
			$request,
			$this->getResponse(),
		);
		if (strtoupper($request->getMethod()) === 'OPTIONS') {
			$res->sendHeaders();
			die();
		}
	}

	public static function apply(
		?Zend_Controller_Request_Abstract $request,
		Zend_Controller_Response_Abstract $response
	): Zend_Controller_Response_Abstract
	{
		if (!($request instanceof Zend_Controller_Request_Http)) {
			return $response;
		}
		/*$origin = $request->getHeader('Origin');
		foreach (self::$allowedOrigins as $originRex) {
			if (preg_match($originRex, $origin)) {
				$response->setHeader('Access-Control-Allow-Origin', $origin);
				break;
			}
		}*/
		$response->setHeader('Access-Control-Allow-Origin', '*');
        $response->setHeader('Access-Control-Allow-Headers', join(', ', self::$allowedHeaders));
		$response->setHeader('Access-Control-Allow-Methods', join(', ', self::$allowedMethods));
		return $response;
	}
}
