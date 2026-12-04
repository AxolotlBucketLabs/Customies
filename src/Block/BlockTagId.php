<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

/**
 * Block palette tag identifiers observed in the BedrockData stable 1.26.66.1 capture.
 *
 * @see https://github.com/AxolotlBucketLabs/BedrockData/blob/latest-stable/data/versions/stable/1.26.66.1/customies/blocks.json
 */
final class BlockTagId
{
    public const PICKAXE_ITEM_DESTRUCTIBLE = "minecraft:is_pickaxe_item_destructible";
    public const SHEARS_ITEM_DESTRUCTIBLE = "minecraft:is_shears_item_destructible";

    private function __construct() {}
}
