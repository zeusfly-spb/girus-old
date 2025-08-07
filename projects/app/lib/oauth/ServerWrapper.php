<?php

namespace OAuth;

use Nyholm\Psr7\Stream;
use League\OAuth2\Server\AuthorizationServer;
use League\OAuth2\Server\Exception\OAuthServerException;
use OAuth\Repositories\AccessTokenRepository;
use OAuth\Repositories\ClientRepository;
use OAuth\Repositories\ScopeRepository;
use OAuth\Repositories\AuthCodeRepository;
use OAuth\Repositories\RefreshTokenRepository;
use OAuth\Entities\UserEntity;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
// use Slim\App;

class ServerWrapper
{
	private AuthorizationServer $server;
	public ClientRepository $clientRepository;


	public function __construct()
	{
		$this->clientRepository = new ClientRepository();
		$scopeRepository = new ScopeRepository();
		$accessTokenRepository = new AccessTokenRepository();
		$authCodeRepository = new AuthCodeRepository();
		$refreshTokenRepository = new RefreshTokenRepository();

		// Path to public and private keys
		$privateKey = require_once 'private_key.php';

		// Setup the authorization server
		$server = new AuthorizationServer(
			$this->clientRepository,
			$accessTokenRepository,
			$scopeRepository,
			$privateKey,
			'lxZFUEsBCJ2Yb14IF2ygAHI5N4+ZAUXXaSeeJm6+twsUmIen'
		);
		$grant = new \League\OAuth2\Server\Grant\AuthCodeGrant(
			$authCodeRepository,
			$refreshTokenRepository,
			new \DateInterval('PT10M') // authorization codes will expire after 10 minutes
		);

		$grant->setRefreshTokenTTL(new \DateInterval('P1M'));

		// Enable the authentication code grant on the server
		$server->enableGrantType(
			$grant,
			new \DateInterval('PT1H') // access tokens will expire after 1 hour
		);

		$this->server = $server;
	}

	public function getServer(): AuthorizationServer {
		return $this->server;
	}

	public function authorize(
        ServerRequestInterface $request,
        ResponseInterface $response,
        int $userId
    ): ResponseInterface {
		try {
			$this->clientRepository->mutateRedirectUri($request);
            $authRequest = $this->server->validateAuthorizationRequest($request);
            $user = new UserEntity($userId);
            $authRequest->setUser($user);
            $authRequest->setAuthorizationApproved(true);
			// Return the HTTP redirect response
			return $this->server->completeAuthorizationRequest($authRequest, $response);
		} catch (OAuthServerException $exception) {
			// All instances of OAuthServerException can be formatted into a HTTP response
			return $exception->generateHttpResponse($response);
		} catch (\Exception $exception) {
			// Unknown exception
			$body = Stream::create($exception->getMessage());
			return $response->withStatus(500)->withBody($body);
		}
	}

	public function accessToken(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface {
		try {
			return $this->server->respondToAccessTokenRequest($request, $response);
		} catch (OAuthServerException $exception) {
			return $exception->generateHttpResponse($response);
		} catch (\Exception $exception) {
			$body = Stream::create($exception->getMessage());
			return $response->withStatus(500)->withBody($body);
		}
	}
}
