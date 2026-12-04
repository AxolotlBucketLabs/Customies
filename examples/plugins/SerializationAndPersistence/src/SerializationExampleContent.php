<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\SerializationAndPersistence;

use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Item\ItemComponents;
use AxolotlBucketLabs\Customies\Item\ItemDefinition;
use AxolotlBucketLabs\Customies\Registry\ItemRegistry;
use LogicException;
use UnexpectedValueException;
use pocketmine\data\bedrock\item\SavedItemData;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\nbt\tag\CompoundTag;

final class SerializationExampleContent
{
    public const ITEM_ID = "serialization:marked_pear";

    public static function register(ItemRegistry $items): void
    {
        $items->register(new ItemDefinition(
            identifier: self::ITEM_ID,
            factory: static fn(int $typeId): MarkedPear => new MarkedPear(new ItemIdentifier($typeId), 3),
            components: ItemComponents::create()->icon(self::ITEM_ID),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::ITEMS),
            serializeData: static function (Item $item): SavedItemData {
                if (!$item instanceof MarkedPear) {
                    throw new LogicException("The marked pear serializer received the wrong item class");
                }
                return new SavedItemData(
                    self::ITEM_ID,
                    tag: CompoundTag::create()->setInt("quality", $item->getQuality()),
                );
            },
            deserializeData: static function (int $typeId, SavedItemData $data): Item {
                $quality = $data->getTag()?->getInt("quality", -1) ?? -1;
                if ($quality < 0 || $quality > 5) {
                    throw new UnexpectedValueException("Saved marked pear quality must be between 0 and 5");
                }
                return new MarkedPear(new ItemIdentifier($typeId), $quality);
            },
        ));
    }
}
