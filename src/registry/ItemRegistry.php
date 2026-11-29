<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\registry;

use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Identifier;
use pocketmine\data\bedrock\item\SavedItemData;
use pocketmine\item\Durable;
use pocketmine\network\mcpe\protocol\types\ItemTypeEntry;
use pocketmine\item\Item;
use pocketmine\item\ItemBlock;
use pocketmine\item\ItemTypeIds;
use pocketmine\item\StringToItemParser;
use pocketmine\network\mcpe\convert\DynamicContentRegistry;
use pocketmine\network\mcpe\convert\TypeConverter;
use pocketmine\network\mcpe\protocol\types\CacheableNbt;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\world\format\io\GlobalItemDataHandlers;
use function min;

final class ItemRegistry{
	// Bedrock ItemVersion values: Legacy = 0 and DataDriven = 1.
	private const LEGACY_ITEM_VERSION = 0;
	private const DATA_DRIVEN_ITEM_VERSION = 1;

	/** @var array<string, Item> */
	private array $prototypes = [];

	public function __construct(private CreativeGroupRegistry $creativeGroups){}

	/**
	 * @param \Closure(int) : Item $factory
	 * @param (\Closure(int, Item) : CompoundTag)|null $componentDataFactory
	 * @param (\Closure(Item) : SavedItemData)|null $serializeData
	 * @param (\Closure(int, SavedItemData) : Item)|null $deserializeData
	 */
	public function register(
		string $identifier,
		\Closure $factory,
		?\Closure $componentDataFactory = null,
		?CreativeInventoryInfo $creativeInfo = null,
		?\Closure $serializeData = null,
		?\Closure $deserializeData = null
	) : int{
		Identifier::assertValid($identifier);
		$dynamicContent = DynamicContentRegistry::getInstance();
		$dynamicContent->assertRegistrationOpen();
		$componentBased = $componentDataFactory !== null;
		if(($serializeData === null) !== ($deserializeData === null)){
			throw new \InvalidArgumentException("Custom item data serialization requires both serialize and deserialize callbacks");
		}

		$typeId = ItemTypeIds::newId();
		$prototype = clone self::assertItem($factory($typeId), $typeId, null, "Item factory must return an Item using the assigned type ID");
		$prototypeClass = get_class($prototype);
		if($serializeData !== null && $deserializeData !== null){
			$defaultData = self::assertSavedItemData($serializeData(clone $prototype), $identifier, "Custom item serializer must return SavedItemData for $identifier without block state data");
			$restoredDefault = self::assertItem($deserializeData($typeId, $defaultData), $typeId, $prototypeClass, "Custom item deserializer must restore the registered item class and type ID");
			$roundTripData = self::assertSavedItemData($serializeData($restoredDefault), $identifier, "Custom item serializer must return SavedItemData for $identifier without block state data");
			if(!$defaultData->toNbt()->equals($roundTripData->toNbt())){
				throw new \InvalidArgumentException("Custom item serializer and deserializer must round trip for $identifier");
			}
		}

		$componentData = new CompoundTag();
		if($componentDataFactory !== null){
			$componentData = self::assertComponentData($componentDataFactory($typeId, clone $prototype), $typeId, $identifier);
		}

		$entry = new ItemTypeEntry(
			$identifier,
			$typeId,
			$componentBased,
			$componentBased ? self::DATA_DRIVEN_ITEM_VERSION : self::LEGACY_ITEM_VERSION,
			new CacheableNbt(clone $componentData)
		);
		$typeConverter = TypeConverter::getInstance();
		$typeConverter->validateCustomItemType($entry);
		$itemSerializer = GlobalItemDataHandlers::getSerializer();
		$itemDeserializer = GlobalItemDataHandlers::getDeserializer();
		$parser = StringToItemParser::getInstance();
		if($itemSerializer->isRegistered($prototype)){
			throw new \InvalidArgumentException("An item serializer is already registered for type ID $typeId");
		}
		if($itemDeserializer->getDeserializerForId($identifier) !== null){
			throw new \InvalidArgumentException("An item deserializer is already registered for $identifier");
		}
		if($parser->parse($identifier) !== null){
			throw new \InvalidArgumentException("An item parser entry is already registered for $identifier");
		}
		if($creativeInfo !== null){
			$creativeGroup = $this->creativeGroups->resolve($creativeInfo, $prototype);
		}

		$itemSerializer->map($prototype, static function(Item $item) use ($identifier, $serializeData) : SavedItemData{
			return $serializeData !== null ?
				self::assertSavedItemData($serializeData($item), $identifier, "Custom item serializer must return SavedItemData for $identifier without block state data") :
				new SavedItemData($identifier, $item instanceof Durable ? $item->getDamage() : 0);
		});
		$itemDeserializer->map($identifier, static function(SavedItemData $data) use ($typeId, $prototype, $prototypeClass, $deserializeData) : Item{
			$item = $deserializeData !== null ? $deserializeData($typeId, $data) : clone $prototype;
			if($deserializeData === null && $item instanceof Durable && ($damage = $data->getMeta()) > 0){
				$item->setDamage(min($damage, $item->getMaxDurability()));
			}
			return self::assertItem(
				$item,
				$typeId,
				$prototypeClass,
				"Custom item deserializer must return the registered item class and type ID",
				true
			);
		});
		$parser->register($identifier, static fn(string $input) : Item => clone $prototype);
		$typeConverter->registerCustomItemType($entry);
		if($creativeInfo !== null){
			$this->creativeGroups->add($creativeInfo, $prototype, $creativeGroup);
		}
		$this->prototypes[$identifier] = clone $prototype;

		return $typeId;
	}

	public function get(string $identifier, int $amount = 1) : Item{
		return $this->tryGet($identifier, $amount) ?? throw new \InvalidArgumentException("Unknown custom item $identifier");
	}

	public function tryGet(string $identifier, int $amount = 1) : ?Item{
		if($amount < 1){
			throw new \InvalidArgumentException("Custom item amount must be positive");
		}
		$prototype = $this->prototypes[$identifier] ?? null;
		if($prototype === null){
			return null;
		}
		$item = clone $prototype;
		$item->setCount($amount);
		return $item;
	}

	private static function assertItem(mixed $value, int $typeId, ?string $expectedClass, string $message, bool $unexpectedValue = false) : Item{
		if(!$value instanceof Item || $value instanceof ItemBlock || $value->getTypeId() !== $typeId || ($expectedClass !== null && get_class($value) !== $expectedClass)){
			if($unexpectedValue){
				throw new \UnexpectedValueException($message);
			}
			throw new \InvalidArgumentException($message);
		}
		return $value;
	}

	private static function assertSavedItemData(mixed $value, string $identifier, string $message) : SavedItemData{
		if(!$value instanceof SavedItemData || $value->getName() !== $identifier || $value->getBlock() !== null){
			throw new \InvalidArgumentException($message);
		}
		return $value;
	}

	private static function assertComponentData(mixed $value, int $typeId, string $identifier) : CompoundTag{
		if(!$value instanceof CompoundTag){
			throw new \InvalidArgumentException("Item component data factory must return a CompoundTag");
		}
		if($value->getString("name", "") !== $identifier || $value->getInt("id", -1) !== $typeId){
			throw new \InvalidArgumentException("Item component data must declare the registered name and type ID");
		}
		if($value->getCompoundTag("components") === null){
			throw new \InvalidArgumentException("Item component data must include a components compound");
		}
		return $value;
	}
}
