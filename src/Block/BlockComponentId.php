<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

/**
 * Known block component identifiers observed in the BedrockData stable 1.26.66.1 registry capture.
 * The generic BlockPalette::fromNbt() method remains available for other components.
 *
 * @see https://github.com/AxolotlBucketLabs/BedrockData/blob/latest-stable/data/versions/stable/1.26.66.1/customies/blocks.json
 */
final class BlockComponentId
{
    public const COLLISION_BOX = "minecraft:collision_box";
    public const CONNECTION_RULE = "minecraft:connection_rule";
    public const DESTRUCTIBLE_BY_MINING = "minecraft:destructible_by_mining";
    public const DESTRUCTION_PARTICLES = "minecraft:destruction_particles";
    public const GEOMETRY = "minecraft:geometry";
    public const LIQUID_DETECTION = "minecraft:liquid_detection";
    public const MATERIAL_INSTANCES = "minecraft:material_instances";
    public const PRECIPITATION_INTERACTIONS = "minecraft:precipitation_interactions";
    public const REDSTONE_CONDUCTIVITY = "minecraft:redstone_conductivity";
    public const REPLACEABLE = "minecraft:replaceable";
    public const SELECTION_BOX = "minecraft:selection_box";
    public const SUPPORT = "minecraft:support";
    public const TRANSFORMATION = "minecraft:transformation";

    private function __construct() {}
}
