<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\internal;

use AxolotlBucketLabs\Customies\ItemComponents;
use AxolotlBucketLabs\Customies\ItemDataKey;
use InvalidArgumentException;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\item\Item;
use pocketmine\item\ItemBlock;
use UnexpectedValueException;

use function get_class;

final class ItemResultValidator
{
    private function __construct() {}

    public static function assertItem(
        mixed $value,
        int $typeId,
        ?string $expectedClass,
        string $message,
        bool $unexpectedValue = false,
    ): Item {
        if (!$value instanceof Item || $value instanceof ItemBlock || $value->getTypeId() !== $typeId || ($expectedClass !== null && get_class($value) !== $expectedClass)) {
            if ($unexpectedValue) {
                throw new \UnexpectedValueException($message);
            }
            throw new \InvalidArgumentException($message);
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
}
