<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\SerializationAndPersistence;

use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\registry\ItemRegistry;
use pocketmine\data\bedrock\item\SavedItemData;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\nbt\tag\CompoundTag;

final class SerializationExampleContent{
	public const ITEM_ID = "serialization:marked_pear";

	public static function register(ItemRegistry $items) : void{
		$items->register(
			self::ITEM_ID,
			static fn(int $typeId) : Item => new MarkedPear(new ItemIdentifier($typeId), 3),
			static fn(int $typeId, Item $item) : CompoundTag => CompoundTag::create()
				->setTag("components", CompoundTag::create()
					->setTag("item_properties", CompoundTag::create()
						->setTag("minecraft:icon", CompoundTag::create()->setTag("textures", CompoundTag::create()->setString("default", self::ITEM_ID)))))
				->setInt("id", $typeId)
				->setString("name", self::ITEM_ID),
			new CreativeInventoryInfo(CreativeCategory::NATURE),
			static function(Item $item) : SavedItemData{
				if(!$item instanceof MarkedPear){
					throw new \LogicException("The marked pear serializer received the wrong item class");
				}
				return new SavedItemData(
					self::ITEM_ID,
					tag: CompoundTag::create()->setInt("quality", $item->getQuality())
				);
			},
			static function(int $typeId, SavedItemData $data) : Item{
				$quality = $data->getTag()?->getInt("quality", -1) ?? -1;
				if($quality < 0 || $quality > 5){
					throw new \UnexpectedValueException("Saved marked pear quality must be between 0 and 5");
				}
				return new MarkedPear(new ItemIdentifier($typeId), $quality);
			}
		);
	}
}
