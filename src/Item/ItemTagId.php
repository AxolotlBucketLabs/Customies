<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Item;

/**
 * Item tag identifiers observed in BedrockData captures or verified through the pinned server matcher.
 * These constants name registry strings and do not imply Axolotl-MP recipe membership.
 *
 * @see https://github.com/AxolotlBucketLabs/BedrockData/blob/latest-stable/data/versions/stable/1.26.66.1/customies/items.json
 */
final class ItemTagId
{
    public const COPPER_TIER = "minecraft:copper_tier";
    public const DIAMOND_TIER = "minecraft:diamond_tier";
    public const GOLDEN_TIER = "minecraft:golden_tier";
    public const IRON_TIER = "minecraft:iron_tier";
    public const IS_FOOD = "minecraft:is_food";
    public const IS_SPEAR = "minecraft:is_spear";
    public const MUSHROOMS_FOR_STEW = "minecraft:mushrooms_for_stew";
    public const NETHERITE_TIER = "minecraft:netherite_tier";
    public const PLANKS = "minecraft:planks";
    public const STONE_TIER = "minecraft:stone_tier";
    public const TRANSFORMABLE_ITEMS = "minecraft:transformable_items";
    public const WOODEN_TIER = "minecraft:wooden_tier";

    private function __construct() {}
}
