<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\StringTag;

final class BlockLiquidDetectionRule
{
    public function __construct(
        public readonly bool $canContainLiquid,
        public readonly BlockLiquidType $liquidType,
        public readonly BlockLiquidTouchBehavior $onLiquidTouches,
        public readonly bool $stopsLiquidFromDirection,
        public readonly bool $useLiquidClipping,
    ) {}

    public function toNbt(): CompoundTag
    {
        return CompoundTag::create()
            ->setTag(BlockPaletteKey::CAN_CONTAIN_LIQUID, new ByteTag((int) $this->canContainLiquid))
            ->setTag(BlockPaletteKey::LIQUID_TYPE, new StringTag($this->liquidType->value))
            ->setTag(BlockPaletteKey::ON_LIQUID_TOUCHES, new StringTag($this->onLiquidTouches->value))
            ->setTag(BlockPaletteKey::STOPS_LIQUID_FROM_DIRECTION, new ByteTag((int) $this->stopsLiquidFromDirection))
            ->setTag(BlockPaletteKey::USE_LIQUID_CLIPPING, new ByteTag((int) $this->useLiquidClipping));
    }
}
