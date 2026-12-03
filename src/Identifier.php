<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

final class Identifier
{
    public static function assertValid(string $identifier, bool $allowVanillaNamespace = false): void
    {
        if (preg_match('/^[a-z0-9_.-]+:[a-z0-9_.-]+(?:\/[a-z0-9_.-]+)*$/D', $identifier) !== 1 || (!$allowVanillaNamespace && str_starts_with($identifier, "minecraft:"))) {
            throw new \InvalidArgumentException("Invalid namespaced identifier \"$identifier\"");
        }
    }
}
