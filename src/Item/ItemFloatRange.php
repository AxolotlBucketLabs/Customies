<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Item;

use InvalidArgumentException;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\FloatTag;

/**
 * A non-negative float range used by captured item components.
 *
 * @see https://github.com/AxolotlBucketLabs/BedrockData/blob/latest-stable/data/versions/stable/1.26.66.1/registry/Data_Items/custom_items_nbt/netherite_spear.nbt
 */
final readonly class ItemFloatRange
{
    public function __construct(public float $min, public float $max)
    {
        if (!is_finite($min) || !is_finite($max) || $min < 0 || $max < $min) {
            throw new InvalidArgumentException("Item float range values must be finite and non-negative, with max greater than or equal to min");
        }
    }

    public function toTag(): CompoundTag
    {
        return CompoundTag::create()
            ->setTag(ItemDataKey::MIN, new FloatTag($this->min))
            ->setTag(ItemDataKey::MAX, new FloatTag($this->max));
    }
}
