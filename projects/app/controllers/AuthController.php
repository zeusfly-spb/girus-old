<?php

use \OAuth\ServerWrapper;
use \Psr\Http\Message\ServerRequestInterface;
use \Psr\Http\Message\ResponseInterface;
use \League\Url\UrlImmutable;
use \Laminas\HttpHandlerRunner\Emitter\SapiEmitter;

const MUTANT_PARAM = 'mutateInto';

class AuthController extends Base_Controller {
	private ServerRequestInterface $psrRequest;
	private ResponseInterface  $psrResponse;


	private static $scopeToAuthType = [
		'seller' => 'seller'
	];

	private function getUser(string $scope): ?object {
		$plugin = Zend_Controller_Front::getInstance()->getPlugin('Base_SiteAuthPlugin');
		$data = (object)$plugin->getAuth();
		try {
			$authType = self::$scopeToAuthType[$scope];
			return $data->$authType->user;
		} catch (Exception $e) {
			return null;
		}
	}

	private $adminUser;
	public function preDispatch(){
		$psr17Factory = new \Nyholm\Psr7\Factory\Psr17Factory();
		$creator = new \Nyholm\Psr7Server\ServerRequestCreator($psr17Factory, $psr17Factory, $psr17Factory, $psr17Factory);
		$this->psrRequest = $creator->fromGlobals();
		$this->psrResponse = $psr17Factory
            ->createResponse(200);

		$auth = new Base_AuthSession($this->model()->admin(), 'UIDA', $this->config()->salt);
		$auth->init($this->_request);
		$this->adminUser = $auth->user;
	}

	private function getAuthServer(): ServerWrapper {
		$s = new ServerWrapper();
		$redirectUri = $this->config()->sellerAdmin;
		$allowLocalhostRedirect = $this->config()->allowLocalhostRedirect;
		$allowSellerMutants = $this->config()->allowSellerMutants;
		$s->clientRepository->addClient(
			'seller-ui',
			$redirectUri,
			function ($requestedUri) use ($allowLocalhostRedirect, $allowSellerMutants, $redirectUri): bool {
				$url = UrlImmutable::createFromUrl($requestedUri);
				if ($url->getHost()->toUnicode() === 'localhost' && $allowLocalhostRedirect) {
					return true;
				}
				if ($allowSellerMutants) {
					$clear = (string) $url->setQuery([MUTANT_PARAM => null]);
					return $clear === $redirectUri;
				}
				return false;
			}
		);
		return $s;
	}
	private function emit($response) {
		$this->setNoRender();
		(new SapiEmitter())->emit($response);
	}

	private function goToLogin($scope) {
		$scopeToRoute = [
			"seller" => "seller_my"
		];
		$route = $scopeToRoute[$scope] ?? "seller_my";
		$this->goLocation($route, [], ["back" => urlencode($_SERVER['REQUEST_URI'])]);
	}

    /**
     * Получение токена
     * @return void
     * @throws Zend_Exception
     */
	public function authorizeAction()
    {
		$params = $this->psrRequest->getQueryParams();
		$scope = $params['scope'] ?? null;
		$redirectUri = $params['redirect_uri'] ?? null;

		if ( !$scope
            || !$redirectUri
            || !isset(self::$scopeToAuthType[$scope])
        ) {
			$this->setNoRender();
			return;
		}
		$allowSellerMutants = $this->config()->allowSellerMutants;

		if ( $allowSellerMutants
            && $this->adminUser
        ) {
			$mutantId = UrlImmutable::createFromUrl($redirectUri)->getQuery()[MUTANT_PARAM] ?? null;
			if ($mutantId && is_numeric($mutantId)) {
				$user = $this->model()->user()->get($mutantId, 'seller');
				if ($user) {
					$this->authorize($mutantId);
					return;
				}
			};
		}
		$user = $this->getUser($scope);

        if (!$user) {
            $this->goToLogin($scope);
            return;
        }

        $this->authorize($user->id);
	}

	private function authorize(
        int $userId
    ) {
        /**
         * @var \OAuth\ServerWrapper $server
         */
        $server = $this->getAuthServer();
        /**
         * @var Nyholm\Psr7\Response $response
         */
        $response = $server
            ->authorize($this->psrRequest, $this->psrResponse, $userId);
        $this->emit($response);
	}
	public function accesstokenAction() {
		$server = $this->getAuthServer();
        $response = $server->accessToken($this->psrRequest, $this->psrResponse);
		$this->emit($response);
	}
}
