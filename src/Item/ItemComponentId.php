<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Item;

/**
 * Item component identifiers used by Customies helpers or observed in the BedrockData stable registry capture.
 * The generic ItemComponents::component() method remains available for newer or custom identifiers.
 *
 * @see https://github.com/AxolotlBucketLabs/BedrockData/blob/latest-stable/data/versions/stable/1.26.66.1/customies/items.json
 */
final class ItemComponentId
{
    public const BLOCK = "minecraft:block";
    public const BLOCK_PLACER = "minecraft:block_placer";
    public const BUNDLE_INTERACTION = "minecraft:bundle_interaction";
    public const CAN_DESTROY_IN_CREATIVE = "minecraft:can_destroy_in_creative";
    public const CAMERA = "minecraft:camera";
    public const COMPOSTABLE = "minecraft:compostable";
    public const COOLDOWN = "minecraft:cooldown";
    public const DAMAGE = "minecraft:damage";
    public const DISPLAY_NAME = "minecraft:display_name";
    public const DYEABLE = "minecraft:dyeable";
    public const DURABILITY = "minecraft:durability";
    public const DIGGER = "minecraft:digger";
    public const ENCHANTABLE = "minecraft:enchantable";
    public const FIRE_RESISTANT = "minecraft:fire_resistant";
    public const FOIL = "minecraft:foil";
    public const FOOD = "minecraft:food";
    public const FUEL = "minecraft:fuel";
    public const GLINT = "minecraft:glint";
    public const HAND_EQUIPPED = "minecraft:hand_equipped";
    public const KINETIC_WEAPON = "minecraft:kinetic_weapon";
    public const MAX_STACK_SIZE = "minecraft:max_stack_size";
    public const PIERCING_WEAPON = "minecraft:piercing_weapon";
    public const PROJECTILE = "minecraft:projectile";
    public const PUBLISHER_ON_USE_ON = "minecraft:publisher_on_use_on";
    public const RECORD = "minecraft:record";
    public const REPAIRABLE = "minecraft:repairable";
    public const SEED = "minecraft:seed";
    public const STACKED_BY_DATA = "minecraft:stacked_by_data";
    public const STORAGE_ITEM = "minecraft:storage_item";
    public const STORAGE_WEIGHT_LIMIT = "minecraft:storage_weight_limit";
    public const STORAGE_WEIGHT_MODIFIER = "minecraft:storage_weight_modifier";
    public const SWING_DURATION = "minecraft:swing_duration";
    public const SWING_SOUNDS = "minecraft:swing_sounds";
    public const TAGS = "minecraft:tags";
    public const THROWABLE = "minecraft:throwable";
    public const USE_ANIMATION = "minecraft:use_animation";
    public const USE_DURATION = "minecraft:use_duration";
    public const USE_MODIFIERS = "minecraft:use_modifiers";
    public const WEARABLE = "minecraft:wearable";

    private function __construct() {}
}
