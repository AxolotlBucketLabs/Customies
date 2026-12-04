<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Item;

use InvalidArgumentException;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\FloatTag;

/**
 * Builds the captured camera item component payload.
 *
 * @see https://github.com/AxolotlBucketLabs/BedrockData/blob/latest-stable/data/versions/stable/1.26.66.1/registry/Data_Items/custom_items_nbt/camera.nbt
 */
final readonly class CameraComponent
{
    public function __construct(
        public float $blackBarsDuration,
        public float $blackBarsScreenRatio,
        public float $pictureDuration,
        public float $shutterDuration,
        public float $shutterScreenRatio,
        public float $slideAwayDuration,
    ) {
        foreach ([$blackBarsDuration, $blackBarsScreenRatio, $pictureDuration, $shutterDuration, $shutterScreenRatio, $slideAwayDuration] as $value) {
            if (!is_finite($value)) {
                throw new InvalidArgumentException("Camera component values must be finite floats");
            }
        }
    }

    public function toTag(): CompoundTag
    {
        return CompoundTag::create()
            ->setTag(ItemDataKey::BLACK_BARS_DURATION, new FloatTag($this->blackBarsDuration))
            ->setTag(ItemDataKey::BLACK_BARS_SCREEN_RATIO, new FloatTag($this->blackBarsScreenRatio))
            ->setTag(ItemDataKey::PICTURE_DURATION, new FloatTag($this->pictureDuration))
            ->setTag(ItemDataKey::SHUTTER_DURATION, new FloatTag($this->shutterDuration))
            ->setTag(ItemDataKey::SHUTTER_SCREEN_RATIO, new FloatTag($this->shutterScreenRatio))
            ->setTag(ItemDataKey::SLIDE_AWAY_DURATION, new FloatTag($this->slideAwayDuration));
    }
}
