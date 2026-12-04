<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\registry;

use AxolotlBucketLabs\Customies\BlockDefinition;
use AxolotlBucketLabs\Customies\BlockPaletteKey;
use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Identifier;
use AxolotlBucketLabs\Customies\ItemVersion;
use AxolotlBucketLabs\Customies\integration\ContentRegistry;
use AxolotlBucketLabs\Customies\integration\WorkerBlockDefinition;
use pocketmine\block\Block;
use pocketmine\block\BlockTypeIds;
use pocketmine\block\RuntimeBlockStateRegistry;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\network\mcpe\protocol\types\ItemTypeEntry;
use pocketmine\item\StringToItemParser;
use pocketmine\item\ItemTypeIds;
use pocketmine\network\mcpe\protocol\types\BlockPaletteEntry;
use pocketmine\network\mcpe\protocol\types\CacheableNbt;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\IntTag;
use pocketmine\nbt\tag\ListTag;
use pocketmine\nbt\tag\StringTag;
use pocketmine\nbt\tag\Tag;
use pocketmine\world\format\io\GlobalBlockStateHandlers;

final class BlockRegistry
{
    private const MAX_RUNTIME_BLOCK_STATES = 1 << Block::INTERNAL_STATE_DATA_BITS;

    /** @var array<string, Block> */
    private array $prototypes = [];

    public function __construct(private CreativeGroupRegistry $creativeGroups, private ContentRegistry $contentRegistry) {}

    /**
     * @template TBlock of Block
     * @param BlockDefinition<TBlock> $definition
     */
    public function register(BlockDefinition $definition): int
    {
        $identifier = $definition->identifier;
        Identifier::assertValid($identifier);
        $this->contentRegistry->assertRegistrationOpen();
        $factory = $definition->factory;
        $serializeState = $definition->serializeState ?? static fn(Block $block): BlockStateData => BlockStateData::current($identifier, []);
        $deserializeState = $definition->deserializeState ?? static fn(int $typeId, BlockStateReader $reader): Block => $factory($typeId);
        $clientStateOrder = $definition->clientStateOrder;
        $creativeInfo = $definition->creativeInfo;
        $paletteData = $definition->palette->toNbt();
        $blockTypeId = BlockTypeIds::newId();
        $prototype = clone self::assertBlock($factory($blockTypeId), $blockTypeId, "Block factory must return a Block using the assigned type ID");

        $runtimeRegistry = RuntimeBlockStateRegistry::getInstance();
        foreach ($runtimeRegistry->getAllKnownStates() as $registeredBlock) {
            if ($registeredBlock->getTypeId() === $blockTypeId) {
                throw new \InvalidArgumentException("Block type ID $blockTypeId is already registered");
            }
        }
        $generatedStates = [];
        $stateIds = [];
        $stateKeys = [];
        foreach ($prototype->generateStatePermutations() as $permutation) {
            if (count($generatedStates) >= self::MAX_RUNTIME_BLOCK_STATES) {
                throw new \InvalidArgumentException("Block $identifier has more states than Axolotl-MP's runtime state IDs can represent");
            }
            if ($permutation->getTypeId() !== $blockTypeId) {
                throw new \InvalidArgumentException("Block state permutation changed its type ID");
            }
            $stateId = $permutation->getStateId();
            if (isset($stateIds[$stateId]) || $runtimeRegistry->hasStateId($stateId)) {
                throw new \InvalidArgumentException("Block state ID $stateId is already registered");
            }
            $stateIds[$stateId] = true;
            $state = self::assertBlockStateData($serializeState($permutation), $identifier, "Block state serializer must return BlockStateData named $identifier");
            $key = $state->getName() . "\0" . \pocketmine\network\mcpe\convert\BlockStateDictionaryEntry::encodeStateProperties($state->getStates());
            if (isset($stateKeys[$key])) {
                throw new \InvalidArgumentException("Block state serializer produced duplicate state data for $identifier");
            }
            $reader = new BlockStateReader($state);
            $restored = self::assertBlock($deserializeState($blockTypeId, $reader), $blockTypeId, "Block state deserializer must return the registered block type");
            if ($restored->getStateId() !== $permutation->getStateId()) {
                throw new \InvalidArgumentException("Block state deserializer must restore the exact runtime state it received");
            }
            $reader->checkUnreadProperties();
            $roundTrip = self::assertBlockStateData($serializeState($restored), $identifier, "Block state serializer must return BlockStateData named $identifier");
            if (\pocketmine\network\mcpe\convert\BlockStateDictionaryEntry::encodeStateProperties($roundTrip->getStates()) !== \pocketmine\network\mcpe\convert\BlockStateDictionaryEntry::encodeStateProperties($state->getStates())) {
                throw new \InvalidArgumentException("Block state serializer and deserializer do not round trip for $identifier");
            }
            $generatedStates[] = $state;
            $stateKeys[$key] = $state;
        }
        if ($generatedStates === []) {
            throw new \InvalidArgumentException("Block $identifier produced no runtime state permutations");
        }
        if (!isset($stateIds[$prototype->getStateId()])) {
            throw new \InvalidArgumentException("Block factory for $identifier must return one of its generated state permutations");
        }
        if ($clientStateOrder === null) {
            if (count($generatedStates) > 1) {
                throw new \InvalidArgumentException("Block $identifier must provide its Bedrock client state order when it has multiple states");
            }
            $states = $generatedStates;
        } else {
            $states = $this->validateClientStateOrder($clientStateOrder, $identifier, $generatedStates, $stateKeys);
        }

        if ($paletteData->getCompoundTag(BlockPaletteKey::COMPONENTS) === null) {
            throw new \InvalidArgumentException("Block palette data must include a components compound");
        }
        $this->validatePaletteStateProperties($identifier, $generatedStates, $paletteData);
        $paletteEntry = new BlockPaletteEntry($identifier, new CacheableNbt(clone $paletteData));
        $networkStates = [];
        foreach ($states as $meta => $state) {
            $networkStates[] = [$state, $meta];
        }
        $itemEntry = new ItemTypeEntry($identifier, ItemTypeIds::newId(), false, ItemVersion::NONE->value, new CacheableNbt(new CompoundTag()));
        $this->contentRegistry->assertBlockAvailable($identifier, $networkStates, $paletteEntry, $itemEntry);
        $workerDefinition = new WorkerBlockDefinition($identifier, $blockTypeId, $factory, $serializeState, $deserializeState, $networkStates);
        $runtimeSerializer = GlobalBlockStateHandlers::getSerializer();
        $runtimeDeserializer = GlobalBlockStateHandlers::getDeserializer();
        $parser = StringToItemParser::getInstance();
        if ($runtimeSerializer->isRegistered($prototype)) {
            throw new \InvalidArgumentException("A block state serializer is already registered for type ID $blockTypeId");
        }
        if ($runtimeDeserializer->getDeserializerForId($identifier) !== null) {
            throw new \InvalidArgumentException("A block state deserializer is already registered for $identifier");
        }
        if ($parser->parse($identifier) !== null) {
            throw new \InvalidArgumentException("A block item parser entry is already registered for $identifier");
        }
        if ($creativeInfo !== null) {
            $creativeGroup = $this->creativeGroups->resolve($creativeInfo, $prototype->asItem());
        }

        $runtimeRegistry->register($prototype);
        $runtimeSerializer->map($prototype, $serializeState);
        $runtimeDeserializer->map($identifier, static fn(BlockStateReader $reader): Block => $deserializeState($blockTypeId, $reader));
        $parser->registerBlock($identifier, static fn(string $input): Block => clone $prototype);
        $this->contentRegistry->registerBlock($identifier, $networkStates, $paletteEntry, $itemEntry, $workerDefinition);
        if ($creativeInfo !== null) {
            $this->creativeGroups->add($creativeInfo, $prototype->asItem(), $creativeGroup);
        }
        $this->prototypes[$identifier] = clone $prototype;

        return $blockTypeId;
    }

    private static function assertBlock(mixed $value, int $blockTypeId, string $message): Block
    {
        if (!$value instanceof Block || $value->getTypeId() !== $blockTypeId) {
            throw new \InvalidArgumentException($message);
        }
        return $value;
    }

    private static function assertBlockStateData(mixed $value, string $identifier, string $message): BlockStateData
    {
        if (!$value instanceof BlockStateData || $value->getName() !== $identifier) {
            throw new \InvalidArgumentException($message);
        }
        return $value;
    }

    /**
     * @param list<BlockStateData> $generatedStates
     * @param array<string, BlockStateData> $stateKeys
     * @return list<BlockStateData>
     */
    private function validateClientStateOrder(mixed $clientStateOrder, string $identifier, array $generatedStates, array $stateKeys): array
    {
        if (!is_array($clientStateOrder) || !array_is_list($clientStateOrder) || count($clientStateOrder) !== count($generatedStates)) {
            throw new \InvalidArgumentException("Client state order for $identifier must list every generated state exactly once");
        }

        $states = [];
        $orderedKeys = [];
        foreach ($clientStateOrder as $clientState) {
            if (!$clientState instanceof BlockStateData || $clientState->getName() !== $identifier) {
                throw new \InvalidArgumentException("Client state order entries must be BlockStateData named $identifier");
            }
            $key = $clientState->getName() . "\0" . \pocketmine\network\mcpe\convert\BlockStateDictionaryEntry::encodeStateProperties($clientState->getStates());
            if (!isset($stateKeys[$key]) || isset($orderedKeys[$key])) {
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
    private function validatePaletteStateProperties(string $identifier, array $generatedStates, CompoundTag $paletteData): void
    {
        $propertiesTag = $paletteData->getTag(BlockPaletteKey::PROPERTIES);
        if ($propertiesTag !== null && !$propertiesTag instanceof ListTag) {
            throw new \InvalidArgumentException("Block palette properties for $identifier must be a list");
        }

        $stateCount = count($generatedStates);
        $paletteProperties = [];
        if ($propertiesTag instanceof ListTag) {
            foreach ($propertiesTag as $property) {
                if (!$property instanceof CompoundTag) {
                    throw new \InvalidArgumentException("Block palette properties for $identifier must contain compounds");
                }
                $nameTag = $property->getTag(BlockPaletteKey::NAME);
                $enumTag = $property->getTag(BlockPaletteKey::ENUM);
                if (!$nameTag instanceof StringTag || !$enumTag instanceof ListTag || count($enumTag) === 0) {
                    throw new \InvalidArgumentException("Each block palette property for $identifier must have a name and nonempty enum list");
                }
                $name = $nameTag->getValue();
                Identifier::assertValid($name, allowVanillaNamespace: true);
                if (count($enumTag) > $stateCount) {
                    throw new \InvalidArgumentException("Block palette property $name has more values than generated states for $identifier");
                }
                if (isset($paletteProperties[$name])) {
                    throw new \InvalidArgumentException("Block palette property $name is repeated for $identifier");
                }

                $enumValues = [];
                foreach ($enumTag as $enumValue) {
                    if (!$this->isBedrockBlockStateValue($enumValue)) {
                        throw new \InvalidArgumentException("Block palette property $name has a value type unsupported by Bedrock for $identifier");
                    }
                    $valueKey = \pocketmine\network\mcpe\convert\BlockStateDictionaryEntry::encodeStateProperties([BlockPaletteKey::VALUE => $enumValue]);
                    if (isset($enumValues[$valueKey])) {
                        throw new \InvalidArgumentException("Block palette property $name repeats an enum value for $identifier");
                    }
                    $enumValues[$valueKey] = false;
                }
                $paletteProperties[$name] = $enumValues;
            }
        }

        $expectedPropertyNames = array_keys($paletteProperties);
        sort($expectedPropertyNames, SORT_STRING);
        foreach ($generatedStates as $state) {
            $stateProperties = $state->getStates();
            $statePropertyNames = array_keys($stateProperties);
            sort($statePropertyNames, SORT_STRING);
            if ($statePropertyNames !== $expectedPropertyNames) {
                throw new \InvalidArgumentException("Block palette properties for $identifier must exactly match every generated state");
            }
            foreach ($stateProperties as $name => $value) {
                $valueKey = \pocketmine\network\mcpe\convert\BlockStateDictionaryEntry::encodeStateProperties([BlockPaletteKey::VALUE => $value]);
                if (!array_key_exists($valueKey, $paletteProperties[$name])) {
                    throw new \InvalidArgumentException("Block state value for property $name is missing from the palette enum for $identifier");
                }
                $paletteProperties[$name][$valueKey] = true;
            }
        }

        foreach ($paletteProperties as $name => $enumValues) {
            foreach ($enumValues as $used) {
                if (!$used) {
                    throw new \InvalidArgumentException("Block palette enum value for property $name is not generated by $identifier");
                }
            }
        }

        $expectedCombinationCount = 1;
        foreach ($paletteProperties as $enumValues) {
            $enumValueCount = count($enumValues);
            if ($expectedCombinationCount > intdiv($stateCount, $enumValueCount)) {
                throw new \InvalidArgumentException("Block palette properties for $identifier define more state combinations than generated states");
            }
            $expectedCombinationCount *= $enumValueCount;
        }
        if ($expectedCombinationCount !== $stateCount) {
            throw new \InvalidArgumentException("Block palette properties for $identifier do not define every generated state combination");
        }
    }

    private function isBedrockBlockStateValue(Tag $value): bool
    {
        return ($value instanceof ByteTag && ($value->getValue() === 0 || $value->getValue() === 1))
            || $value instanceof IntTag
            || $value instanceof StringTag;
    }

    public function get(string $identifier): Block
    {
        return $this->tryGet($identifier) ?? throw new \InvalidArgumentException("Unknown custom block $identifier");
    }

    public function tryGet(string $identifier): ?Block
    {
        $prototype = $this->prototypes[$identifier] ?? null;
        return $prototype !== null ? clone $prototype : null;
    }
}
