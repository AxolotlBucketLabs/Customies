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
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\world\format\io\GlobalBlockStateHandlers;

final class BlockRegistry{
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
		$prototype = $factory($blockTypeId);
		if(!$prototype instanceof Block || $prototype->getTypeId() !== $blockTypeId){
			throw new \InvalidArgumentException("Block factory must return a Block using the assigned type ID");
		}

		$runtimeRegistry = RuntimeBlockStateRegistry::getInstance();
		if($runtimeRegistry->hasTypeId($blockTypeId)){
			throw new \InvalidArgumentException("Block type ID $blockTypeId is already registered");
		}
		$generatedStates = [];
		$stateIds = [];
		$stateKeys = [];
		foreach($prototype->generateStatePermutations() as $permutation){
			if($permutation->getTypeId() !== $blockTypeId){
				throw new \InvalidArgumentException("Block state permutation changed its type ID");
			}
			$stateId = $permutation->getStateId();
			if(isset($stateIds[$stateId]) || $runtimeRegistry->hasStateId($stateId)){
				throw new \InvalidArgumentException("Block state ID $stateId is already registered");
			}
			$stateIds[$stateId] = true;
			$state = $serializeState($permutation);
			if(!$state instanceof BlockStateData || $state->getName() !== $identifier){
				throw new \InvalidArgumentException("Block state serializer must return BlockStateData named $identifier");
			}
			$key = $state->getName() . "\0" . \pocketmine\network\mcpe\convert\BlockStateDictionaryEntry::encodeStateProperties($state->getStates());
			if(isset($stateKeys[$key])){
				throw new \InvalidArgumentException("Block state serializer produced duplicate state data for $identifier");
			}
			$reader = new BlockStateReader($state);
			$restored = $deserializeState($blockTypeId, $reader);
			if(!$restored instanceof Block || $restored->getTypeId() !== $blockTypeId){
				throw new \InvalidArgumentException("Block state deserializer must return the registered block type");
			}
			if($restored->getStateId() !== $permutation->getStateId()){
				throw new \InvalidArgumentException("Block state deserializer must restore the exact runtime state it received");
			}
			$reader->checkUnreadProperties();
			$roundTrip = $serializeState($restored);
			if(!$roundTrip instanceof BlockStateData || $roundTrip->getName() !== $identifier || \pocketmine\network\mcpe\convert\BlockStateDictionaryEntry::encodeStateProperties($roundTrip->getStates()) !== \pocketmine\network\mcpe\convert\BlockStateDictionaryEntry::encodeStateProperties($state->getStates())){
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
			if(!array_is_list($clientStateOrder) || count($clientStateOrder) !== count($generatedStates)){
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
		}

		if($paletteData->getCompoundTag("components") === null){
			throw new \InvalidArgumentException("Block palette data must include a components compound");
		}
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

	public function get(string $identifier) : Block{
		return clone ($this->prototypes[$identifier] ?? throw new \InvalidArgumentException("Unknown custom block $identifier"));
	}
}
