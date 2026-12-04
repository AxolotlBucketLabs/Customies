<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Item;

use AxolotlBucketLabs\Customies\Internal\NbtTagRange;
use InvalidArgumentException;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\FloatTag;
use pocketmine\nbt\tag\ShortTag;

/**
 * Captured speed and duration thresholds for a kinetic weapon action.
 *
 * @see https://github.com/AxolotlBucketLabs/BedrockData/blob/latest-stable/data/versions/stable/1.26.66.1/registry/Data_Items/custom_items_nbt/netherite_spear.nbt
 */
final readonly class KineticWeaponConditions
{
    public function __construct(
        public int $maxDuration,
        public float $minRelativeSpeed,
        public float $minSpeed,
    ) {
        if ($maxDuration < 0 || $maxDuration > NbtTagRange::SIGNED_SHORT_MAX) {
            throw new InvalidArgumentException("Kinetic weapon max duration must fit a non-negative ShortTag");
        }
        if (!is_finite($minRelativeSpeed) || $minRelativeSpeed < 0 || !is_finite($minSpeed) || $minSpeed < 0) {
            throw new InvalidArgumentException("Kinetic weapon speed thresholds must be finite and non-negative");
        }
    }

    public function toTag(): CompoundTag
    {
        return CompoundTag::create()
            ->setTag(ItemDataKey::MAX_DURATION, new ShortTag($this->maxDuration))
            ->setTag(ItemDataKey::MIN_RELATIVE_SPEED, new FloatTag($this->minRelativeSpeed))
            ->setTag(ItemDataKey::MIN_SPEED, new FloatTag($this->minSpeed));
    }
}
