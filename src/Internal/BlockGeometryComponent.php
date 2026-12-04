<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Internal;

use AxolotlBucketLabs\Customies\Block\BlockPaletteKey;
use AxolotlBucketLabs\Customies\Identifier;
use InvalidArgumentException;
use pocketmine\nbt\tag\CompoundTag;

/**
 * Builds the captured geometry component used by block palettes and permutations.
 *
 * @see https://github.com/AxolotlBucketLabs/BedrockData/blob/d718f59519ba9fc8e2264f4efebe91c696f52f8d/data/versions/stable/1.26.66.1/registry/Data_Blocks/custom_blocks_nbt/shelf_mushroom.snbt
 */
final class BlockGeometryComponent
{
    public static function toNbt(string $identifier, string $culling = ""): CompoundTag
    {
        if (trim($identifier) === "") {
            throw new InvalidArgumentException("Block geometry identifier cannot be empty");
        }
        if ($culling !== "") {
            Identifier::assertValid($culling, allowVanillaNamespace: true);
        }

        return CompoundTag::create()
            ->setTag(BlockPaletteKey::BONE_VISIBILITY, CompoundTag::create())
            ->setString(BlockPaletteKey::CULLING, $culling)
            ->setString(BlockPaletteKey::CULLING_LAYER, BlockPaletteKey::DEFAULT_CULLING_LAYER)
            ->setString(BlockPaletteKey::CULLING_SHAPE, "")
            ->setString(BlockPaletteKey::GEOMETRY_IDENTIFIER, $identifier)
            ->setByte(BlockPaletteKey::IGNORE_GEOMETRY_FOR_IS_SOLID, 0)
            ->setByte(BlockPaletteKey::IS_V1_FULLBLOCK, 0)
            ->setByte(BlockPaletteKey::NEEDS_LEGACY_TOP_ROTATION, 0)
            ->setByte(BlockPaletteKey::USE_BLOCK_TYPE_LIGHT_ABSORPTION, 0)
            ->setByte(BlockPaletteKey::UV_LOCK, 0);
    }
}
