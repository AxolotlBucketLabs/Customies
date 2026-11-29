<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\registry;

use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Identifier;
use pocketmine\block\Block;
use pocketmine\block\BlockTypeIds;
use pocketmine\block\RuntimeBlockStateRegistry;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\data\bedrock\item\BlockItemIdMap;
use pocketmine\network\mcpe\protocol\types\ItemTypeEntry;
use pocketmine\inventory\CreativeInventory;
use pocketmine\item\StringToItemParser;
use pocketmine\item\ItemTypeIds;
use pocketmine\network\mcpe\convert\DynamicContentRegistry;
use pocketmine\network\mcpe\convert\TypeConverter;
use pocketmine\network\mcpe\protocol\types\BlockPaletteEntry;
use pocketmine\network\mcpe\protocol\types\CacheableNbt;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\DoubleTag;
use pocketmine\nbt\tag\FloatTag;
use pocketmine\nbt\tag\IntTag;
use pocketmine\nbt\tag\ListTag;
use pocketmine\nbt\tag\LongTag;
use pocketmine\nbt\tag\ShortTag;
use pocketmine\nbt\tag\StringTag;
use pocketmine\nbt\tag\Tag;
use pocketmine\world\format\io\GlobalBlockStateHandlers;

final class BlockRegistry{
	private const MAX_RUNTIME_BLOCK_STATES = 1 << Block::INTERNAL_STATE_DATA_BITS;

	/** @var array<string, Block> */
	private array $prototypes = [];

	/**
	 * @param \Closure(int) : Block $factory
	 * @param \Closure(Block) : BlockStateData $serializeState
	 * @param \Closure(int, BlockStateReader) : Block $deserializeState
	 * @param list<BlockStateData>|null $clientStateOrder
	 */
	public function register(
		string $identifier,
		\Closure $factory,
		\Closure $serializeState,
		\Closure $deserializeState,
		CompoundTag $paletteData,
		?array $clientStateOrder = null,
		?CreativeInventoryInfo $creativeInfo = null
	) : int{
		Identifier::assertValid($identifier);
		$dynamicContent = DynamicContentRegistry::getInstance();
		$dynamicContent->assertRegistrationOpen();
		$blockTypeId = BlockTypeIds::newId();
		$prototype = self::assertBlock($factory($blockTypeId), $blockTypeId, "Block factory must return a Block using the assigned type ID");

		$runtimeRegistry = RuntimeBlockStateRegistry::getInstance();
		if($runtimeRegistry->hasTypeId($blockTypeId)){
			throw new \InvalidArgumentException("Block type ID $blockTypeId is already registered");
		}
		$generatedStates = [];
		$stateIds = [];
		$stateKeys = [];
		foreach($prototype->generateStatePermutations() as $permutation){
			if(count($generatedStates) >= self::MAX_RUNTIME_BLOCK_STATES){
				throw new \InvalidArgumentException("Block $identifier has more states than Axolotl-MP's runtime state IDs can represent");
			}
			if($permutation->getTypeId() !== $blockTypeId){
				throw new \InvalidArgumentException("Block state permutation changed its type ID");
			}
			$stateId = $permutation->getStateId();
			if(isset($stateIds[$stateId]) || $runtimeRegistry->hasStateId($stateId)){
				throw new \InvalidArgumentException("Block state ID $stateId is already registered");
			}
			$stateIds[$stateId] = true;
			$state = self::assertBlockStateData($serializeState($permutation), $identifier, "Block state serializer must return BlockStateData named $identifier");
			$key = $state->getName() . "\0" . \pocketmine\network\mcpe\convert\BlockStateDictionaryEntry::encodeStateProperties($state->getStates());
			if(isset($stateKeys[$key])){
				throw new \InvalidArgumentException("Block state serializer produced duplicate state data for $identifier");
			}
			$reader = new BlockStateReader($state);
			$restored = self::assertBlock($deserializeState($blockTypeId, $reader), $blockTypeId, "Block state deserializer must return the registered block type");
			if($restored->getStateId() !== $permutation->getStateId()){
				throw new \InvalidArgumentException("Block state deserializer must restore the exact runtime state it received");
			}
			$reader->checkUnreadProperties();
			$roundTrip = self::assertBlockStateData($serializeState($restored), $identifier, "Block state serializer must return BlockStateData named $identifier");
			if(\pocketmine\network\mcpe\convert\BlockStateDictionaryEntry::encodeStateProperties($roundTrip->getStates()) !== \pocketmine\network\mcpe\convert\BlockStateDictionaryEntry::encodeStateProperties($state->getStates())){
				throw new \InvalidArgumentException("Block state serializer and deserializer do not round trip for $identifier");
			}
			$generatedStates[] = $state;
			$stateKeys[$key] = $state;
		}
		if($generatedStates === []){
			throw new \InvalidArgumentException("Block $identifier produced no runtime state permutations");
		}
		if(!isset($stateIds[$prototype->getStateId()])){
			throw new \InvalidArgumentException("Block factory for $identifier must return one of its generated state permutations");
		}
		if($clientStateOrder === null){
			if(count($generatedStates) > 1){
				throw new \InvalidArgumentException("Block $identifier must provide its Bedrock client state order when it has multiple states");
			}
			$states = $generatedStates;
		}else{
			$states = $this->validateClientStateOrder($clientStateOrder, $identifier, $generatedStates, $stateKeys);
		}

		if($paletteData->getCompoundTag("components") === null){
			throw new \InvalidArgumentException("Block palette data must include a components compound");
		}
		$this->validatePaletteStateProperties($identifier, $generatedStates, $paletteData);
		$paletteEntry = new BlockPaletteEntry($identifier, new CacheableNbt(clone $paletteData));
		$networkStates = [];
		foreach($states as $meta => $state){
			$networkStates[] = [$state, $meta];
		}
		$dynamicContent->validateCustomBlock($networkStates, $paletteEntry);
		$typeConverter = TypeConverter::getInstance();
		$itemEntry = new ItemTypeEntry($identifier, ItemTypeIds::newId(), false, 2, new CacheableNbt(new CompoundTag()));
		$typeConverter->validateCustomItemType($itemEntry);
		$blockItemIdMap = BlockItemIdMap::getInstance();
		$runtimeSerializer = GlobalBlockStateHandlers::getSerializer();
		$runtimeDeserializer = GlobalBlockStateHandlers::getDeserializer();
		$parser = StringToItemParser::getInstance();
		if($blockItemIdMap->lookupItemId($identifier) !== null || $blockItemIdMap->lookupBlockId($identifier) !== null){
			throw new \InvalidArgumentException("Block item mapping for $identifier is already registered");
		}
		if($runtimeSerializer->isRegistered($prototype)){
			throw new \InvalidArgumentException("A block state serializer is already registered for type ID $blockTypeId");
		}
		if($runtimeDeserializer->getDeserializerForId($identifier) !== null){
			throw new \InvalidArgumentException("A block state deserializer is already registered for $identifier");
		}
		if($parser->parse($identifier) !== null){
			throw new \InvalidArgumentException("A block item parser entry is already registered for $identifier");
		}
		if($creativeInfo !== null){
			$creativeInventory = CreativeInventory::getInstance();
			$creativeGroup = $creativeInfo->createGroup($prototype->asItem());
		}

		$runtimeRegistry->register($prototype);
		$runtimeSerializer->map($prototype, $serializeState);
		$runtimeDeserializer->map($identifier, static fn(BlockStateReader $reader) : Block => $deserializeState($blockTypeId, $reader));
		$blockItemIdMap->register($identifier, $identifier);
		$typeConverter->registerCustomItemType($itemEntry);
		$parser->registerBlock($identifier, static fn(string $input) : Block => clone $prototype);
		$dynamicContent->registerCustomBlock($networkStates, $paletteEntry);
		if($creativeInfo !== null){
			$creativeInventory->add($prototype->asItem(), $creativeInfo->category, $creativeGroup);
		}
		$this->prototypes[$identifier] = clone $prototype;

		return $blockTypeId;
	}

	private static function assertBlock(mixed $value, int $blockTypeId, string $message) : Block{
		if(!$value instanceof Block || $value->getTypeId() !== $blockTypeId){
			throw new \InvalidArgumentException($message);
		}
		return $value;
	}

	private static function assertBlockStateData(mixed $value, string $identifier, string $message) : BlockStateData{
		if(!$value instanceof BlockStateData || $value->getName() !== $identifier){
			throw new \InvalidArgumentException($message);
		}
		return $value;
	}

	/**
	 * @param list<BlockStateData> $generatedStates
	 * @param array<string, BlockStateData> $stateKeys
	 * @return list<BlockStateData>
	 */
	private function validateClientStateOrder(mixed $clientStateOrder, string $identifier, array $generatedStates, array $stateKeys) : array{
		if(!is_array($clientStateOrder) || !array_is_list($clientStateOrder) || count($clientStateOrder) !== count($generatedStates)){
			throw new \InvalidArgumentException("Client state order for $identifier must list every generated state exactly once");
		}

		$states = [];
		$orderedKeys = [];
		foreach($clientStateOrder as $clientState){
			if(!$clientState instanceof BlockStateData || $clientState->getName() !== $identifier){
				throw new \InvalidArgumentException("Client state order entries must be BlockStateData named $identifier");
			}
			$key = $clientState->getName() . "\0" . \pocketmine\network\mcpe\convert\BlockStateDictionaryEntry::encodeStateProperties($clientState->getStates());
			if(!isset($stateKeys[$key]) || isset($orderedKeys[$key])){
				throw new \InvalidArgumentException("Client state order for $identifier contains an unknown or repeated state");
			}
			$orderedKeys[$key] = true;
			$states[] = $stateKeys[$key];
		}

		return $states;
	}

	/**
	 * @param list<BlockStateData> $generatedStates
	 */
	private function validatePaletteStateProperties(string $identifier, array $generatedStates, CompoundTag $paletteData) : void{
		$propertiesTag = $paletteData->getTag("properties");
		if($propertiesTag !== null && !$propertiesTag instanceof ListTag){
			throw new \InvalidArgumentException("Block palette properties for $identifier must be a list");
		}

		$stateCount = count($generatedStates);
		$paletteProperties = [];
		if($propertiesTag instanceof ListTag){
			foreach($propertiesTag as $property){
				if(!$property instanceof CompoundTag){
					throw new \InvalidArgumentException("Block palette properties for $identifier must contain compounds");
				}
				$nameTag = $property->getTag("name");
				$enumTag = $property->getTag("enum");
				if(!$nameTag instanceof StringTag || !$enumTag instanceof ListTag || count($enumTag) === 0){
					throw new \InvalidArgumentException("Each block palette property for $identifier must have a name and nonempty enum list");
				}
				$name = $nameTag->getValue();
				Identifier::assertValid($name, allowVanillaNamespace: true);
				if(count($enumTag) > $stateCount){
					throw new \InvalidArgumentException("Block palette property $name has more values than generated states for $identifier");
				}
				if(isset($paletteProperties[$name])){
					throw new \InvalidArgumentException("Block palette property $name is repeated for $identifier");
				}

				$enumValues = [];
				foreach($enumTag as $enumValue){
					if(!$this->isBedrockBlockStateValue($enumValue)){
						throw new \InvalidArgumentException("Block palette property $name has a value type unsupported by Bedrock for $identifier");
					}
					$valueKey = \pocketmine\network\mcpe\convert\BlockStateDictionaryEntry::encodeStateProperties(["value" => $enumValue]);
					if(isset($enumValues[$valueKey])){
						throw new \InvalidArgumentException("Block palette property $name repeats an enum value for $identifier");
					}
					$enumValues[$valueKey] = false;
				}
				$paletteProperties[$name] = $enumValues;
			}
		}

		$expectedPropertyNames = array_keys($paletteProperties);
		sort($expectedPropertyNames, SORT_STRING);
		foreach($generatedStates as $state){
			$stateProperties = $state->getStates();
			$statePropertyNames = array_keys($stateProperties);
			sort($statePropertyNames, SORT_STRING);
			if($statePropertyNames !== $expectedPropertyNames){
				throw new \InvalidArgumentException("Block palette properties for $identifier must exactly match every generated state");
			}
			foreach($stateProperties as $name => $value){
				$valueKey = \pocketmine\network\mcpe\convert\BlockStateDictionaryEntry::encodeStateProperties(["value" => $value]);
				if(!array_key_exists($valueKey, $paletteProperties[$name])){
					throw new \InvalidArgumentException("Block state value for property $name is missing from the palette enum for $identifier");
				}
				$paletteProperties[$name][$valueKey] = true;
			}
		}

		foreach($paletteProperties as $name => $enumValues){
			foreach($enumValues as $used){
				if(!$used){
					throw new \InvalidArgumentException("Block palette enum value for property $name is not generated by $identifier");
				}
			}
		}

		$expectedCombinationCount = 1;
		foreach($paletteProperties as $enumValues){
			$enumValueCount = count($enumValues);
			if($expectedCombinationCount > intdiv($stateCount, $enumValueCount)){
				throw new \InvalidArgumentException("Block palette properties for $identifier define more state combinations than generated states");
			}
			$expectedCombinationCount *= $enumValueCount;
		}
		if($expectedCombinationCount !== $stateCount){
			throw new \InvalidArgumentException("Block palette properties for $identifier do not define every generated state combination");
		}
	}

	private function isBedrockBlockStateValue(Tag $value) : bool{
		return $value instanceof ByteTag ||
			$value instanceof ShortTag ||
			$value instanceof IntTag ||
			$value instanceof LongTag ||
			$value instanceof FloatTag ||
			$value instanceof DoubleTag ||
			$value instanceof StringTag;
	}

	public function get(string $identifier) : Block{
		return clone ($this->prototypes[$identifier] ?? throw new \InvalidArgumentException("Unknown custom block $identifier"));
	}
}
