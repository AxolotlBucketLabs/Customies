<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\integration;

use pocketmine\data\bedrock\item\SavedItemData;
use pocketmine\item\Durable;
use pocketmine\item\Item;
use pocketmine\item\ItemBlock;
use pocketmine\item\StringToItemParser;
use pocketmine\world\format\io\GlobalItemDataHandlers;

use function get_class;
use function min;

final class ItemDataHandlersAdapter
{
    private const ITEM_SERIALIZERS = "itemSerializers";

    public function assertRegistrationAvailable(int $typeId, string $identifier): void
    {
        $serializer = GlobalItemDataHandlers::getSerializer();
        $deserializer = GlobalItemDataHandlers::getDeserializer();
        $serializers = AxolotlInternalProperties::readArray($serializer, self::ITEM_SERIALIZERS);
        if (isset($serializers[$typeId])) {
            throw new \InvalidArgumentException("An item serializer is already registered for type ID $typeId");
        }
        if ($deserializer->getDeserializerForId($identifier) !== null) {
            throw new \InvalidArgumentException("An item deserializer is already registered for $identifier");
        }
        if (StringToItemParser::getInstance()->parse($identifier) !== null) {
            throw new \InvalidArgumentException("An item parser entry is already registered for $identifier");
        }
    }

    /**
     * @param (\Closure(Item) : SavedItemData)|null $serializeData
     * @param (\Closure(int, SavedItemData) : Item)|null $deserializeData
     */
    public function register(
        Item $prototype,
        int $typeId,
        string $identifier,
        ?\Closure $serializeData,
        ?\Closure $deserializeData,
    ): void {
        $prototypeClass = get_class($prototype);
        $itemSerializer = GlobalItemDataHandlers::getSerializer();
        $itemDeserializer = GlobalItemDataHandlers::getDeserializer();
        $itemSerializer->map($prototype, static function (Item $item) use ($identifier, $serializeData): SavedItemData {
            return $serializeData !== null
                ? self::assertSavedItemData($serializeData($item), $identifier, "Custom item serializer must return SavedItemData for $identifier without block state data")
                : new SavedItemData($identifier, $item instanceof Durable ? $item->getDamage() : 0);
        });
        $itemDeserializer->map($identifier, static function (SavedItemData $data) use ($typeId, $prototype, $prototypeClass, $deserializeData): Item {
            $item = $deserializeData !== null ? $deserializeData($typeId, $data) : clone $prototype;
            if ($deserializeData === null && $item instanceof Durable && ($damage = $data->getMeta()) > 0) {
                $item->setDamage(min($damage, $item->getMaxDurability()));
            }
            return self::assertItem(
                $item,
                $typeId,
                $prototypeClass,
                "Custom item deserializer must return the registered item class and type ID",
                true,
            );
        });
        StringToItemParser::getInstance()->register($identifier, static fn(string $input): Item => clone $prototype);
    }

    public static function assertSavedItemData(mixed $value, string $identifier, string $message): SavedItemData
    {
        if (!$value instanceof SavedItemData || $value->getName() !== $identifier || $value->getBlock() !== null) {
            throw new \InvalidArgumentException($message);
        }
        return $value;
    }

    private static function assertItem(mixed $value, int $typeId, ?string $expectedClass, string $message, bool $unexpectedValue = false): Item
    {
        if (!$value instanceof Item || $value instanceof ItemBlock || $value->getTypeId() !== $typeId || ($expectedClass !== null && get_class($value) !== $expectedClass)) {
            if ($unexpectedValue) {
                throw new \UnexpectedValueException($message);
            }
            throw new \InvalidArgumentException($message);
        }
        return $value;
    }
}
