<?php
namespace OAuth\Repositories;

use League\OAuth2\Server\Repositories\ClientRepositoryInterface;
use Psr\Http\Message\ServerRequestInterface;
use OAuth\Entities\ClientEntity;

class ClientWrapper {
	public ClientEntity $entity;
	private ?\Closure $validator;
	public function __construct(ClientEntity $entity, ?Callable $redirectUriValidator = null) {
		$this->entity = $entity;
		if ($redirectUriValidator) {
			$this->validator = \Closure::fromCallable($redirectUriValidator);
		}
	}

	public function maybeMutate($redirectUri) {
		$validator = $this->validator;
		if (!$validator) {
			return;
		}

		$isValid = $validator($redirectUri);
		if ($isValid) {
			$this->entity->setRedirectUri($redirectUri);
		}
	}
}
