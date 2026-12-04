<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Internal;

use AxolotlBucketLabs\Customies\Item\ItemComponents;
use AxolotlBucketLabs\Customies\Item\ItemDataKey;
use InvalidArgumentException;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\item\Item;
use pocketmine\item\ItemBlock;
use UnexpectedValueException;

use function get_class;

final class ItemResultValidator
{
    private function __construct() {}

    public static function assertFactoryResult(mixed $value, int $typeId): Item
    {
        if (!self::isValidItem($value, $typeId, null)) {
            throw new InvalidArgumentException("Item factory must return an Item using the assigned type ID");
        }

        return $value;
    }

    public static function assertRoundTripResult(mixed $value, int $typeId, string $expectedClass): Item
    {
        if (!self::isValidItem($value, $typeId, $expectedClass)) {
            throw new InvalidArgumentException("Custom item deserializer must restore the registered item class and type ID");
        }

        return $value;
    }

    public static function assertRuntimeDeserializerResult(mixed $value, int $typeId, string $expectedClass): Item
    {
        if (!self::isValidItem($value, $typeId, $expectedClass)) {
            throw new UnexpectedValueException("Custom item deserializer must return the registered item class and type ID");
        }

        return $value;
    }

    public static function assertItemComponents(mixed $value): ItemComponents
    {
        if (!$value instanceof ItemComponents) {
            throw new UnexpectedValueException("Custom item component factory must return ItemComponents");
        }
        return $value;
    }

    public static function assertComponentData(mixed $value, int $typeId, string $identifier): CompoundTag
    {
        if (!$value instanceof CompoundTag) {
            throw new InvalidArgumentException("Item component data factory must return a CompoundTag");
        }
        if ($value->getString(ItemDataKey::NAME, "") !== $identifier || $value->getInt(ItemDataKey::ID, -1) !== $typeId) {
            throw new InvalidArgumentException("Item component data must declare the registered name and type ID");
        }
        if ($value->getCompoundTag(ItemDataKey::COMPONENTS) === null) {
            throw new InvalidArgumentException("Item component data must include a components compound");
        }
        return $value;
    }

    /**
     * @phpstan-assert-if-true Item $value
     */
    private static function isValidItem(mixed $value, int $typeId, ?string $expectedClass): bool
    {
        return $value instanceof Item && !$value instanceof ItemBlock && $value->getTypeId() === $typeId && ($expectedClass === null || get_class($value) === $expectedClass);
    }
}
