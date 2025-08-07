<?php

namespace OAuth;

use League\OAuth2\Server\ResourceServer;
use OAuth\Repositories\AccessTokenRepository;
use \Nyholm\Psr7\Factory\Psr17Factory;
use \Nyholm\Psr7Server\ServerRequestCreator;

class ResourceServerWrapper {
	private ResourceServer $server;
	private ?array $data = null;
	public function __construct() {
		$publicKey = require_once 'public_key.php';
		$this->server = new ResourceServer(
			new AccessTokenRepository(),
			$publicKey
		);
	}

	protected function getData(): array
	{
		if (!$this->data) {
			$psr17Factory = new Psr17Factory();
			$creator = new ServerRequestCreator($psr17Factory, $psr17Factory, $psr17Factory, $psr17Factory);
			try {
				$req = $this->server->validateAuthenticatedRequest($creator->fromGlobals());
				$scopes = $req->getAttribute('oauth_scopes');
				$this->data = [
					'user_id' => $req->getAttribute('oauth_user_id'),
					'scopes' => is_array($scopes) ? $scopes : []
				];
			} catch (\Exception $e) {
				$this->data = [
					'user_id' => 0,
					'scopes' => []
				];
			}
		}
		return $this->data;
	}

	public function getUserId()
	{
		return $this->getData()['user_id'];
	}

	public function getScopes(): array
	{
		return $this->getData()['scopes'];
	}

	public function hasScope($scope): bool
	{
		return in_array($scope, $this->getScopes());
	}
}
