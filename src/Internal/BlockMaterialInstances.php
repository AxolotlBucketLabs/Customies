<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Internal;

use AxolotlBucketLabs\Customies\Block\BlockMaterialInstance;
use AxolotlBucketLabs\Customies\Block\BlockPaletteKey;
use InvalidArgumentException;
use pocketmine\nbt\tag\CompoundTag;

/**
 * @internal
 * @see https://github.com/AxolotlBucketLabs/BedrockData/blob/d718f59519ba9fc8e2264f4efebe91c696f52f8d/data/versions/stable/1.26.66.1/registry/Data_Blocks/custom_blocks_nbt/shelf_mushroom.nbt
 */
final class BlockMaterialInstances
{
    /**
     * @param array<array-key, mixed> $materials
     */
    public static function toNbt(array $materials): CompoundTag
    {
        if ($materials === []) {
            throw new InvalidArgumentException("Block material instances must be a nonempty name-to-instance map");
        }

        $definitions = CompoundTag::create();
        foreach ($materials as $name => $material) {
            if (!is_string($name)) {
                throw new InvalidArgumentException("Block material names must be strings");
            }
            if (trim($name) === "") {
                throw new InvalidArgumentException("Block material names must be nonempty strings");
            }
            if (!$material instanceof BlockMaterialInstance) {
                throw new InvalidArgumentException("Block material maps must contain only BlockMaterialInstance values");
            }
            $definitions->setTag($name, $material->toNbt());
        }

        return CompoundTag::create()
            ->setTag(BlockPaletteKey::MAPPINGS, CompoundTag::create())
            ->setTag(BlockPaletteKey::MATERIALS, $definitions);
    }
}
