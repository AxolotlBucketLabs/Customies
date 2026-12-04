<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Integration;

use function hash;
use function strcmp;

final class BlockPaletteNameOrder
{
    private const HASH_ALGORITHM = "fnv164";

    private function __construct() {}

    public static function compare(string $left, string $right): int
    {
        return strcmp(hash(self::HASH_ALGORITHM, $left), hash(self::HASH_ALGORITHM, $right)) ?: strcmp($left, $right);
    }
}
