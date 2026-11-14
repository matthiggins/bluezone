<?php

declare(strict_types=1);

namespace Bluezone\Responses;

use Bluezone\Exceptions\UnexpectedResponseException;
use Bluezone\Resources\MatchResource;
use Illuminate\Support\Collection;
use Saloon\Http\Connector;
use Saloon\Http\Response;

final class Player extends PubgResponse
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $shard,
        public readonly ?string $clanId,
        public readonly ?string $banType,
        public readonly Collection $matches,
    ) {}

    public static function make(Response $response): self
    {
        $data = $response->json()['data'] ?? null;

        // Some responses wrap a single player in a list.
        if (is_array($data) && array_is_list($data) && count($data) === 1) {
            $data = $data[0];
        }

        if (! is_array($data)) {
            throw new UnexpectedResponseException('Player response has no data object.');
        }

        return self::fromArray($data);
    }

    /** @throws UnexpectedResponseException when $data is not a player resource object */
    public static function fromArray(array $data): self
    {
        if (! is_string($data['id'] ?? null) || ! is_string($data['attributes']['name'] ?? null) || ! is_string($data['attributes']['shardId'] ?? null)) {
            throw new UnexpectedResponseException(sprintf(
                'Expected a player resource object, got type [%s] with keys [%s].',
                is_scalar($data['type'] ?? null) ? $data['type'] : 'none',
                implode(',', array_keys($data)),
            ));
        }

        $matches = collect($data['relationships']['matches']['data'] ?? [])->map(fn ($match) => $match['id']);

        return new self(
            id: $data['id'],
            name: $data['attributes']['name'],
            shard: $data['attributes']['shardId'],
            clanId: $data['attributes']['clanId'] ?? null,
            banType: $data['attributes']['banType'] ?? null,
            matches: $matches
        );
    }

    public function recentMatches(Connector $connector, int $limit = 20): Collection
    {
        return $this->matches->take($limit)->map(fn ($matchId) => (new MatchResource($connector))->find($this->shard, $matchId));
    }
}
