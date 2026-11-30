<?php

declare(strict_types=1);

namespace Bluezone\Exceptions;

use Bluezone\Enums\Shard;

/**
 * The player exists but has turned on privacy protection, so the API withholds their account id, matches and stats.
 * A PlayerNotFoundException, so code that only handles a miss treats them as one.
 */
final class PlayerPrivacyProtectedException extends PlayerNotFoundException
{
    public static function forName(Shard $shard, string $name): self
    {
        return new self($shard, $name, "Player [{$name}] on shard [{$shard->value}] is privacy protected.", 403);
    }

    public static function forAccountId(Shard $shard, string $accountId): self
    {
        return new self($shard, $accountId, "Player with account id [{$accountId}] on shard [{$shard->value}] is privacy protected.", 403);
    }
}
