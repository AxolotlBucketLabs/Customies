<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

final class BlockPaletteKey
{
    public const COMPONENTS = "components";
    public const VANILLA_BLOCK_DATA = "vanilla_block_data";
    public const BLOCK_ID = "block_id";
    public const PERMUTATIONS = "permutations";
    public const CONDITION = "condition";
    public const MAPPINGS = "mappings";
    public const MATERIALS = "materials";
    public const AMBIENT_OCCLUSION = "ambient_occlusion";
    public const PACKED_BOOLS = "packed_bools";
    public const PROPERTIES = "properties";
    public const BLOCK_TAGS = "blockTags";
    public const NAME = "name";
    public const ENUM = "enum";
    public const SHAPE = "shape";
    public const VALUE = "value";
    public const ALLOWS_WIRE_TO_STEP_DOWN = "allowsWireToStepDown";
    public const REDSTONE_CONDUCTOR = "redstoneConductor";
    public const PRECIPITATION_BEHAVIOR = "precipitation_behavior";
    public const PARTICLE_COUNT = "particle_count";
    public const TINT_METHOD = "tint_method";
    public const ACCEPTS_CONNECTIONS_FROM = "accepts_connections_from";
    public const ENABLED_DIRECTIONS = "enabled_directions";
    public const ENABLED = "enabled";
    public const ORIGIN = "origin";
    public const SIZE = "size";
    public const BOXES = "boxes";
    public const BONE_VISIBILITY = "bone_visibility";
    public const CULLING = "culling";
    public const CULLING_LAYER = "culling_layer";
    public const CULLING_SHAPE = "culling_shape";
    public const DETECTION_RULES = "detectionRules";
    public const CAN_CONTAIN_LIQUID = "canContainLiquid";
    public const LIQUID_TYPE = "liquidType";
    public const ON_LIQUID_TOUCHES = "onLiquidTouches";
    public const STOPS_LIQUID_FROM_DIRECTION = "stopsLiquidFromDirection";
    public const USE_LIQUID_CLIPPING = "use_liquid_clipping";
    public const MIN_X = "minX";
    public const MAX_X = "maxX";
    public const MIN_Y = "minY";
    public const MAX_Y = "maxY";
    public const MIN_Z = "minZ";
    public const MAX_Z = "maxZ";
    public const TEXTURE = "texture";
    public const RENDER_METHOD = "render_method";
    public const GEOMETRY_IDENTIFIER = "identifier";
    public const IGNORE_GEOMETRY_FOR_IS_SOLID = "ignoreGeometryForIsSolid";
    public const IS_V1_FULLBLOCK = "isV1Fullblock";
    public const NEEDS_LEGACY_TOP_ROTATION = "needsLegacyTopRotation";
    public const USE_BLOCK_TYPE_LIGHT_ABSORPTION = "useBlockTypeLightAbsorption";
    public const UV_LOCK = "uv_lock";
    public const DEFAULT_CULLING_LAYER = "minecraft:culling_layer.undefined";
    public const WILDCARD_FACE = "*";
    public const FULL_BLOCK_GEOMETRY = "minecraft:geometry.full_block";
    public const OPAQUE_RENDER_METHOD = BlockMaterialRenderMethod::OPAQUE;
    public const FACE_UP = "up";
    public const FACE_DOWN = "down";
    public const FACE_NORTH = "north";
    public const FACE_SOUTH = "south";
    public const FACE_EAST = "east";
    public const FACE_WEST = "west";

    private function __construct() {}
}
