<?php

declare(strict_types=1);

namespace Bluezone\Exceptions;

use Bluezone\Enums\Shard;

/** The player exists but has turned on privacy protection, so the API withholds their account id, matches and stats. */
final class PlayerPrivacyProtectedException extends BluezoneException
{
    private function __construct(
        public readonly Shard $shard,
        public readonly string $identifier,
        string $message,
    ) {
        parent::__construct($message, 403);
    }

    public static function forName(Shard $shard, string $name): self
    {
        return new self($shard, $name, "Player [{$name}] on shard [{$shard->value}] is privacy protected.");
    }

    public static function forAccountId(Shard $shard, string $accountId): self
    {
        return new self($shard, $accountId, "Player with account id [{$accountId}] on shard [{$shard->value}] is privacy protected.");
    }
}
