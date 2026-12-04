<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use InvalidArgumentException;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\FloatTag;
use pocketmine\nbt\tag\IntTag;

use function is_finite;

/**
 * Builds the captured mixed-width minecraft:transformation component.
 * The version flag is written as the only observed ByteTag value, zero.
 *
 * @see https://github.com/AxolotlBucketLabs/BedrockData/blob/latest-stable/data/versions/stable/1.26.66.1/registry/Data_Blocks/custom_blocks_nbt/shelf_mushroom.nbt
 */
final readonly class BlockTransformation
{
    public const OBSERVED_HAS_JSON_VERSION_BEFORE_VALIDATION = 0;
    private const MIN_ROTATION = -0x80000000;
    private const MAX_ROTATION = 0x7fffffff;

    public function __construct(
        public int $rotationX = 0,
        public int $rotationY = 0,
        public int $rotationZ = 0,
        public float $rotationPivotX = 0.0,
        public float $rotationPivotY = 0.0,
        public float $rotationPivotZ = 0.0,
        public float $scaleX = 1.0,
        public float $scaleY = 1.0,
        public float $scaleZ = 1.0,
        public float $scalePivotX = 0.0,
        public float $scalePivotY = 0.0,
        public float $scalePivotZ = 0.0,
        public float $translationX = 0.0,
        public float $translationY = 0.0,
        public float $translationZ = 0.0,
    ) {
        foreach ([$rotationX, $rotationY, $rotationZ] as $rotation) {
            if ($rotation < self::MIN_ROTATION || $rotation > self::MAX_ROTATION) {
                throw new InvalidArgumentException("Block transformation rotations must fit signed NBT Int tags");
            }
        }

        foreach ([
            $rotationPivotX,
            $rotationPivotY,
            $rotationPivotZ,
            $scaleX,
            $scaleY,
            $scaleZ,
            $scalePivotX,
            $scalePivotY,
            $scalePivotZ,
            $translationX,
            $translationY,
            $translationZ,
        ] as $value) {
            if (!is_finite($value)) {
                throw new InvalidArgumentException("Block transformation float fields must be finite");
            }
        }
    }

    public static function identity(): self
    {
        return new self();
    }

    public function toNbt(): CompoundTag
    {
        return CompoundTag::create()
            ->setTag(BlockTransformationKey::ROTATION_X, new IntTag($this->rotationX))
            ->setTag(BlockTransformationKey::ROTATION_Y, new IntTag($this->rotationY))
            ->setTag(BlockTransformationKey::ROTATION_Z, new IntTag($this->rotationZ))
            ->setTag(BlockTransformationKey::ROTATION_PIVOT_X, new FloatTag($this->rotationPivotX))
            ->setTag(BlockTransformationKey::ROTATION_PIVOT_Y, new FloatTag($this->rotationPivotY))
            ->setTag(BlockTransformationKey::ROTATION_PIVOT_Z, new FloatTag($this->rotationPivotZ))
            ->setTag(BlockTransformationKey::SCALE_X, new FloatTag($this->scaleX))
            ->setTag(BlockTransformationKey::SCALE_Y, new FloatTag($this->scaleY))
            ->setTag(BlockTransformationKey::SCALE_Z, new FloatTag($this->scaleZ))
            ->setTag(BlockTransformationKey::SCALE_PIVOT_X, new FloatTag($this->scalePivotX))
            ->setTag(BlockTransformationKey::SCALE_PIVOT_Y, new FloatTag($this->scalePivotY))
            ->setTag(BlockTransformationKey::SCALE_PIVOT_Z, new FloatTag($this->scalePivotZ))
            ->setTag(BlockTransformationKey::TRANSLATION_X, new FloatTag($this->translationX))
            ->setTag(BlockTransformationKey::TRANSLATION_Y, new FloatTag($this->translationY))
            ->setTag(BlockTransformationKey::TRANSLATION_Z, new FloatTag($this->translationZ))
            ->setTag(
                BlockTransformationKey::HAS_JSON_VERSION_BEFORE_VALIDATION,
                new ByteTag(self::OBSERVED_HAS_JSON_VERSION_BEFORE_VALIDATION),
            );
    }
}
