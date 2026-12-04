<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Item;

/**
 * Known item property identifiers observed in the BedrockData stable 1.26.66.1 registry capture.
 *
 * @see https://github.com/AxolotlBucketLabs/BedrockData/blob/latest-stable/data/versions/stable/1.26.66.1/customies/items.json
 */
final class ItemPropertyId
{
    public const ALLOW_OFF_HAND = "allow_off_hand";
    public const CAN_DESTROY_IN_CREATIVE = "can_destroy_in_creative";
    public const CREATIVE_CATEGORY = "creative_category";
    public const CREATIVE_GROUP = "creative_group";
    public const DAMAGE = "damage";
    public const ENCHANTABLE_SLOT = "enchantable_slot";
    public const ENCHANTABLE_VALUE = "enchantable_value";
    public const FOIL = "foil";
    public const FRAME_COUNT = "frame_count";
    public const HAND_EQUIPPED = "hand_equipped";
    public const HIDDEN_IN_COMMANDS = "hidden_in_commands";
    public const ICON = "minecraft:icon";
    public const LIQUID_CLIPPED = "liquid_clipped";
    public const MAX_STACK_SIZE = "max_stack_size";
    public const MINING_SPEED = "mining_speed";
    public const SHOULD_DESPAWN = "should_despawn";
    public const STACKED_BY_DATA = "stacked_by_data";
    public const USE_ANIMATION = "use_animation";
    public const USE_DURATION = "use_duration";

    private function __construct() {}
}
