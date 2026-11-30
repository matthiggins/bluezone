<?php

declare(strict_types=1);

namespace Bluezone\Requests;

use Bluezone\Enums\Shard;
use Bluezone\Exceptions\PlayerPrivacyProtectedException;
use Bluezone\Responses\Player;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Request\HasConnector;

class PlayerAccountRequest extends Request
{
    use HasConnector;

    protected Method $method = Method::GET;

    public function __construct(
        protected Shard $shard,
        protected string $accountId,
    ) {}

    public function resolveEndpoint(): string
    {
        return 'shards/'.$this->shard->value.'/players/'.$this->accountId;
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        if (Player::isPrivacyProtected($response->json()['data'] ?? [])) {
            throw PlayerPrivacyProtectedException::forAccountId($this->shard, $this->accountId);
        }

        return Player::make($response);
    }
}
