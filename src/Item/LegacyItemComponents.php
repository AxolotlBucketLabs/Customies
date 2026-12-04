<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Item;

use AxolotlBucketLabs\Customies\Identifier;
use AxolotlBucketLabs\Customies\Internal\NbtTagRange;
use InvalidArgumentException;
use pocketmine\nbt\NBT;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\FloatTag;
use pocketmine\nbt\tag\IntTag;
use pocketmine\nbt\tag\ListTag;
use pocketmine\nbt\tag\StringTag;
use pocketmine\nbt\tag\Tag;

use function array_is_list;

/**
 * Builds the legacy component payload used with ItemVersion::LEGACY.
 *
 * @see https://github.com/AxolotlBucketLabs/BedrockData/blob/latest-stable/data/versions/stable/1.26.66.1/customies/items.json
 */
final class LegacyItemComponents
{
    public const MIN_STACK_SIZE = ItemComponents::MIN_STACK_SIZE;
    public const MAX_STACK_SIZE = ItemComponents::MAX_STACK_SIZE;

    private function __construct(private CompoundTag $components) {}

    public static function create(): self
    {
        return new self(new CompoundTag());
    }

    public function maxStackSize(int $size): self
    {
        if ($size < self::MIN_STACK_SIZE || $size > self::MAX_STACK_SIZE) {
            throw new InvalidArgumentException("Legacy item max stack size must be between " . self::MIN_STACK_SIZE . " and " . self::MAX_STACK_SIZE);
        }
        return $this->component(ItemComponentId::MAX_STACK_SIZE, new IntTag($size));
    }

    public function stackedByData(bool $enabled = true): self
    {
        return $this->component(ItemComponentId::STACKED_BY_DATA, new ByteTag($enabled ? 1 : 0));
    }

    public function handEquipped(bool $enabled = true): self
    {
        return $this->component(ItemComponentId::HAND_EQUIPPED, new ByteTag($enabled ? 1 : 0));
    }

    public function foil(bool $enabled = true): self
    {
        return $this->component(ItemComponentId::FOIL, new ByteTag($enabled ? 1 : 0));
    }

    public function blockReference(string $blockIdentifier): self
    {
        Identifier::assertValid($blockIdentifier, allowVanillaNamespace: true);
        return $this->component(ItemComponentId::BLOCK, new StringTag($blockIdentifier));
    }

    public function camera(CameraComponent $camera): self
    {
        return $this->component(ItemComponentId::CAMERA, $camera->toTag());
    }

    /** @param array<array-key, mixed> $plantAt */
    public function seed(
        string $cropResult,
        array $plantAt,
        string $plantAtFace = SeedPlantingFace::UP,
        bool $plantAtAnySolidSurface = false,
    ): self {
        return $this->component(ItemComponentId::SEED, (new SeedComponent(
            cropResult: $cropResult,
            plantAt: $plantAt,
            plantAtFace: $plantAtFace,
            plantAtAnySolidSurface: $plantAtAnySolidSurface,
        ))->toTag());
    }

    public function useDuration(int $ticks): self
    {
        if ($ticks < 1) {
            throw new InvalidArgumentException("Legacy item use duration must be positive");
        }
        NbtTagRange::assertInt($ticks, "Legacy item use duration");
        return $this->component(ItemComponentId::USE_DURATION, new IntTag($ticks));
    }

    /**
     * @param list<int|float> $onUseRange
     */
    public function food(
        int $nutrition,
        float $saturationModifier,
        bool $canAlwaysEat = false,
        string $cooldownType = "",
        int $cooldownTime = 0,
        string $usingConvertsTo = "",
        int $onUseAction = -1,
        array $onUseRange = [8.0, 8.0, 8.0],
    ): self {
        if ($nutrition < 0 || !is_finite($saturationModifier) || $saturationModifier < 0 || $cooldownTime < 0) {
            throw new InvalidArgumentException("Legacy food values must be non-negative");
        }
        NbtTagRange::assertInt($nutrition, "Legacy food nutrition");
        NbtTagRange::assertInt($cooldownTime, "Legacy food cooldown time");
        NbtTagRange::assertInt($onUseAction, "Legacy food on-use action");
        if ($usingConvertsTo !== "") {
            if (preg_match('/^[a-z0-9_.-]+$/D', $usingConvertsTo) !== 1) {
                Identifier::assertValid($usingConvertsTo, allowVanillaNamespace: true);
            }
        }
        return $this->component(ItemComponentId::FOOD, CompoundTag::create()
            ->setTag(ItemDataKey::CAN_ALWAYS_EAT, new ByteTag($canAlwaysEat ? 1 : 0))
            ->setTag(ItemDataKey::COOLDOWN_TIME, new IntTag($cooldownTime))
            ->setTag(ItemDataKey::COOLDOWN_TYPE, new StringTag($cooldownType))
            ->setTag(ItemDataKey::NUTRITION, new IntTag($nutrition))
            ->setTag(ItemDataKey::ON_USE_ACTION, new IntTag($onUseAction))
            ->setTag(ItemDataKey::ON_USE_RANGE, self::foodUseRange($onUseRange))
            ->setTag(ItemDataKey::SATURATION_MODIFIER, new FloatTag($saturationModifier))
            ->setTag(ItemDataKey::USING_CONVERTS_TO, new StringTag($usingConvertsTo)));
    }

    private static function foodUseRange(mixed $values): ListTag
    {
        if (!is_array($values) || !array_is_list($values)) {
            throw new InvalidArgumentException("Legacy food use range must be a list of exactly three values");
        }
        if (count($values) !== 3) {
            throw new InvalidArgumentException("Legacy food use range must be a list of exactly three values");
        }

        $range = [];
        foreach ($values as $value) {
            if (!is_int($value) && !is_float($value)) {
                throw new InvalidArgumentException("Legacy food use range values must be integers or floats");
            }
            if (!is_finite((float) $value) || $value < 0) {
                throw new InvalidArgumentException("Legacy food use range values must be finite and non-negative");
            }
            $range[] = new FloatTag((float) $value);
        }

        return new ListTag($range, NBT::TAG_Float);
    }

    public function component(string $identifier, Tag $value): self
    {
        if ($identifier === ItemDataKey::ITEM_PROPERTIES) {
            throw new InvalidArgumentException("Legacy item components cannot contain the item_properties compound");
        }
        Identifier::assertValid($identifier, allowVanillaNamespace: true);
        if ($this->components->getTag($identifier) !== null) {
            throw new InvalidArgumentException("Legacy item component $identifier is already defined");
        }
        $copy = clone $this;
        $copy->components->setTag($identifier, clone $value);
        return $copy;
    }

    public function toNetworkData(?int $nativeMaxStackSize = null): CompoundTag
    {
        $components = clone $this->components;
        $maxStackSize = $components->getTag(ItemComponentId::MAX_STACK_SIZE);
        if ($maxStackSize !== null) {
            if (!$maxStackSize instanceof IntTag || $maxStackSize->getValue() < self::MIN_STACK_SIZE || $maxStackSize->getValue() > self::MAX_STACK_SIZE) {
                throw new InvalidArgumentException("Legacy item max stack size must be an integer between " . self::MIN_STACK_SIZE . " and " . self::MAX_STACK_SIZE);
            }
            if ($nativeMaxStackSize !== null && $maxStackSize->getValue() > $nativeMaxStackSize) {
                throw new InvalidArgumentException("Legacy item max stack size cannot exceed the native item's max stack size");
            }
        }
        return CompoundTag::create()->setTag(ItemDataKey::COMPONENTS, $components);
    }

    public function __clone(): void
    {
        $this->components = clone $this->components;
    }
}
