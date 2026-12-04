<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Item;

use AxolotlBucketLabs\Customies\Internal\NbtTagRange;
use InvalidArgumentException;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\FloatTag;
use pocketmine\nbt\tag\ShortTag;

/**
 * Builds the captured nested kinetic weapon component payload.
 *
 * @see https://github.com/AxolotlBucketLabs/BedrockData/blob/latest-stable/data/versions/stable/1.26.66.1/registry/Data_Items/custom_items_nbt/netherite_spear.nbt
 */
final readonly class KineticWeaponComponent
{
    public function __construct(
        public ItemFloatRange $reach,
        public KineticWeaponConditions $damageConditions,
        public float $damageModifier,
        public KineticWeaponConditions $dismountConditions,
        public float $hitboxMargin,
        public KineticWeaponConditions $knockbackConditions,
        public ItemFloatRange $creativeReach,
        public float $damageMultiplier,
        public int $delay,
    ) {
        if (!is_finite($damageModifier) || !is_finite($damageMultiplier)) {
            throw new InvalidArgumentException("Kinetic weapon damage values must be finite");
        }
        if (!is_finite($hitboxMargin) || $hitboxMargin < 0) {
            throw new InvalidArgumentException("Kinetic weapon hitbox margin must be finite and non-negative");
        }
        if ($delay < 0 || $delay > NbtTagRange::SIGNED_SHORT_MAX) {
            throw new InvalidArgumentException("Kinetic weapon delay must fit a non-negative ShortTag");
        }
    }

    public function toTag(): CompoundTag
    {
        return CompoundTag::create()->setTag(ItemComponentId::KINETIC_WEAPON, CompoundTag::create()
            ->setTag(ItemDataKey::REACH, $this->reach->toTag())
            ->setTag(ItemDataKey::DAMAGE_CONDITIONS, $this->damageConditions->toTag())
            ->setTag(ItemDataKey::DAMAGE_MODIFIER, new FloatTag($this->damageModifier))
            ->setTag(ItemDataKey::DISMOUNT_CONDITIONS, $this->dismountConditions->toTag())
            ->setTag(ItemDataKey::HITBOX_MARGIN, new FloatTag($this->hitboxMargin))
            ->setTag(ItemDataKey::KNOCKBACK_CONDITIONS, $this->knockbackConditions->toTag())
            ->setTag(ItemDataKey::CREATIVE_REACH, $this->creativeReach->toTag())
            ->setTag(ItemDataKey::DAMAGE_MULTIPLIER, new FloatTag($this->damageMultiplier))
            ->setTag(ItemDataKey::DELAY, new ShortTag($this->delay)));
    }
}
