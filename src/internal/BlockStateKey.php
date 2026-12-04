<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\internal;

use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\network\mcpe\convert\BlockStateDictionaryEntry;

final class BlockStateKey
{
    private function __construct() {}

    public static function encode(BlockStateData $state): string
    {
        return $state->getName() . "\0" . BlockStateDictionaryEntry::encodeStateProperties($state->getStates());
    }
}
