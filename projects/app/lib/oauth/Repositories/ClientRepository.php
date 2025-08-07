<?php
namespace OAuth\Repositories;

use League\OAuth2\Server\Repositories\ClientRepositoryInterface;
use Psr\Http\Message\ServerRequestInterface;
use OAuth\Entities\ClientEntity;
use OAuth\Repositories\ClientWrapper;

class ClientRepository implements ClientRepositoryInterface
{
	private array $clients;
	public function addClient(string $clientId, string $redirectUri, ?Callable $redirectUriValidator = null)
	{
		$client = new ClientEntity();
		$client->setIdentifier($clientId);
		$client->setName($clientId);
		$client->setRedirectUri($redirectUri);
		$this->clients[$clientId] = new ClientWrapper($client, $redirectUriValidator);
	}

	private function getClient($id): ?ClientWrapper {
		if (\array_key_exists($id, $this->clients) === false) {
			return null;
		}
		return $this->clients[$id];
	}

    public function getClientEntity($clientIdentifier): ?ClientEntity
    {
		$wrapper = $this->getClient($clientIdentifier);
		return $wrapper ? $wrapper->entity : null;
    }

    public function validateClient($clientIdentifier, $clientSecret, $grantType): bool
    {
        return $this->getClient($clientIdentifier) !== null;
    }

	public function mutateRedirectUri(ServerRequestInterface $req) {
		$params = $req->getQueryParams();
		if (!isset($params['redirect_uri']) || !isset($params['client_id'])) {
			return;
		}
		$client = $this->getClient($params['client_id']);
		if (!$client) {
			return;
		}
		$client->maybeMutate($params['redirect_uri']);
	}
}
