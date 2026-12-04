<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Integration;

use AxolotlBucketLabs\Customies\Internal\BlockStateKey;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\BlockTypeNames;
use pocketmine\network\mcpe\convert\BlockStateDictionaryEntry;
use pocketmine\network\mcpe\convert\BlockTranslator;
use pocketmine\network\mcpe\convert\TypeConverter;
use pocketmine\nbt\tag\IntTag;

use function array_keys;
use function count;
use function usort;

final class BlockStateDictionaryAdapter
{
    private const STATE_DICTIONARY_STATES = "states";
    private const STATE_DATA_TO_ID_LOOKUP = "stateDataToStateIdLookup";
    private const ID_META_TO_STATE_ID_CACHE = "idMetaToStateIdLookupCache";
    private const TRANSLATOR_NETWORK_ID_CACHE = "networkIdCache";
    private const TRANSLATOR_FALLBACK_STATE_ID = "fallbackStateId";
    private const RECIPE_WILDCARD_METADATA = 0x7fff;

    /** @var array<string, true> */
    private array $customStateKeys = [];

    public function __construct()
    {
        $dictionary = TypeConverter::getInstance()->getBlockTranslator()->getBlockStateDictionary();
        foreach ([self::STATE_DICTIONARY_STATES, self::STATE_DATA_TO_ID_LOOKUP] as $property) {
            AxolotlInternalProperties::assertArrayProperty($dictionary, $property);
        }
        AxolotlInternalProperties::assertNullableArrayProperty($dictionary, self::ID_META_TO_STATE_ID_CACHE);
        $translator = TypeConverter::getInstance()->getBlockTranslator();
        AxolotlInternalProperties::assertArrayProperty($translator, self::TRANSLATOR_NETWORK_ID_CACHE);
        $this->assertFallbackProperty($translator);
    }

    /**
     * @param list<array{BlockStateData, int}> $networkStates
     */
    public function assertAvailable(string $identifier, array $networkStates): void
    {
        if ($networkStates === []) {
            throw new \InvalidArgumentException("Custom blocks must register at least one network state");
        }

        $dictionary = TypeConverter::getInstance()->getBlockTranslator()->getBlockStateDictionary();
        $incoming = [];
        foreach ($networkStates as $index => [$state, $meta]) {
            if ($meta !== $index || $meta >= self::RECIPE_WILDCARD_METADATA) {
                throw new \InvalidArgumentException("Custom block state metadata must match client order and remain below the recipe wildcard value");
            }
            if ($state->getName() !== $identifier) {
                throw new \InvalidArgumentException("Custom block state $index has an unexpected identifier");
            }
            $key = BlockStateKey::encode($state);
            if (isset($incoming[$key]) || isset($this->customStateKeys[$key]) || $dictionary->lookupStateIdFromData($state) !== null) {
                throw new \InvalidArgumentException("Block state " . $state->getName() . " is already registered");
            }
            $incoming[$key] = true;
        }
    }

    /**
     * @param list<array{BlockStateData, int}> $networkStates
     */
    public function register(array $networkStates): void
    {
        foreach ($networkStates as [$state]) {
            $this->customStateKeys[BlockStateKey::encode($state)] = true;
        }
        self::rebuildStateDictionary($networkStates);
    }

    /**
     * Registers network states in an Axolotl-MP async worker.
     *
     * @param list<array{BlockStateData, int}> $networkStates
     */
    public static function registerWorkerStates(array $networkStates): void
    {
        if ($networkStates === []) {
            return;
        }
        $dictionary = TypeConverter::getInstance()->getBlockTranslator()->getBlockStateDictionary();
        $nextMetadata = [];
        $seen = [];
        foreach ($networkStates as [$state, $meta]) {
            $name = $state->getName();
            $expectedMetadata = $nextMetadata[$name] ?? 0;
            if ($meta !== $expectedMetadata) {
                throw new \UnexpectedValueException("Worker block metadata for $name must be contiguous and start at zero");
            }
            $nextMetadata[$name] = $expectedMetadata + 1;
            $key = BlockStateKey::encode($state);
            if (isset($seen[$key]) || $dictionary->lookupStateIdFromData($state) !== null) {
                throw new \UnexpectedValueException("Worker block state " . $state->getName() . " is already registered");
            }
            $seen[$key] = true;
        }
        self::rebuildStateDictionary($networkStates);
    }

    /**
     * @param list<array{BlockStateData, int}> $networkStates
     */
    private static function rebuildStateDictionary(array $networkStates): void
    {
        $translator = TypeConverter::getInstance()->getBlockTranslator();
        $dictionary = $translator->getBlockStateDictionary();
        $groups = [];
        foreach ($dictionary->getStates() as $state) {
            $groups[$state->getStateName()][] = $state;
        }
        foreach ($networkStates as [$state, $meta]) {
            $groups[$state->getName()][] = new BlockStateDictionaryEntry($state->getName(), $state->getStates(), $meta);
        }

        $names = array_keys($groups);
        usort($names, BlockPaletteNameOrder::compare(...));

        $states = [];
        /** @var array<string, array<string, int>|int> $stateDataLookup */
        $stateDataLookup = [];
        foreach ($names as $name) {
            $group = $groups[$name];
            if (count($group) === 1) {
                $entry = $group[0];
                $stateDataLookup[$name] = count($states);
                $states[] = $entry;
                continue;
            }
            $propertyLookup = [];
            foreach ($group as $entry) {
                $stateId = count($states);
                $states[] = $entry;
                $propertyLookup[$entry->getRawStateProperties()] = $stateId;
            }
            $stateDataLookup[$name] = $propertyLookup;
        }

        AxolotlInternalProperties::writeArray($dictionary, self::STATE_DICTIONARY_STATES, $states);
        AxolotlInternalProperties::writeArray($dictionary, self::STATE_DATA_TO_ID_LOOKUP, $stateDataLookup);
        AxolotlInternalProperties::writeNullableArray($dictionary, self::ID_META_TO_STATE_ID_CACHE, null);
        AxolotlInternalProperties::writeArray($translator, self::TRANSLATOR_NETWORK_ID_CACHE, []);
        $fallbackId = $dictionary->lookupStateIdFromData(BlockStateData::current(BlockTypeNames::INFO_UPDATE, []));
        if ($fallbackId === null) {
            throw new \LogicException(BlockTypeNames::INFO_UPDATE . " must remain in the block state dictionary");
        }
        AxolotlInternalProperties::writeInt($translator, self::TRANSLATOR_FALLBACK_STATE_ID, $fallbackId);
    }

    private function assertFallbackProperty(BlockTranslator $translator): void
    {
        AxolotlInternalProperties::assertIntProperty($translator, self::TRANSLATOR_FALLBACK_STATE_ID);
        $fallback = TypeConverter::getInstance()->getBlockTranslator()->getBlockStateDictionary()->lookupStateIdFromData(BlockStateData::current(BlockTypeNames::INFO_UPDATE, []));
        if ($fallback === null) {
            throw new \LogicException(BlockTypeNames::INFO_UPDATE . " must exist in the block state dictionary");
        }
    }
}
