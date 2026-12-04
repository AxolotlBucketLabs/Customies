<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\integration;

use AxolotlBucketLabs\Customies\BlockPaletteKey;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\BlockTypeNames;
use pocketmine\network\mcpe\cache\StaticPacketCache;
use pocketmine\network\mcpe\convert\BlockStateDictionaryEntry;
use pocketmine\network\mcpe\convert\BlockTranslator;
use pocketmine\network\mcpe\convert\TypeConverter;
use pocketmine\network\mcpe\protocol\types\BlockPaletteEntry;
use pocketmine\network\mcpe\protocol\types\CacheableNbt;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\IntTag;

use function array_keys;
use function array_values;
use function count;
use function hash;
use function max;
use function strcmp;
use function usort;

final class BlockStatePaletteAdapter
{
    private const STATE_DICTIONARY_STATES = "states";
    private const STATE_DATA_TO_ID_LOOKUP = "stateDataToStateIdLookup";
    private const ID_META_TO_STATE_ID_CACHE = "idMetaToStateIdLookupCache";
    private const TRANSLATOR_NETWORK_ID_CACHE = "networkIdCache";
    private const TRANSLATOR_FALLBACK_STATE_ID = "fallbackStateId";
    private const MINIMUM_CUSTOM_BLOCK_ID = 10000;
    private const RECIPE_WILDCARD_METADATA = 0x7fff;
    private const BLOCK_PALETTE_SORT_HASH_ALGORITHM = "fnv164";

    /** @var array<string, true> */
    private array $vanillaBlockNames = [];

    /** @var array<string, BlockPaletteEntry> */
    private array $customPaletteEntries = [];

    /** @var array<string, true> */
    private array $customStateKeys = [];

    /** @var list<BlockPaletteEntry>|null */
    private ?array $resolvedPaletteEntries = null;

    private int $firstCustomBlockId;

    public function __construct()
    {
        $maxVanillaBlockId = 0;
        foreach (StaticPacketCache::getInstance()->getBlockPaletteEntries() as $entry) {
            $this->vanillaBlockNames[$entry->getName()] = true;
            $blockData = $entry->getStates()->getRoot()->getCompoundTag(BlockPaletteKey::VANILLA_BLOCK_DATA);
            if ($blockData !== null) {
                $maxVanillaBlockId = max($maxVanillaBlockId, $blockData->getInt(BlockPaletteKey::BLOCK_ID, -1));
            }
        }
        $this->firstCustomBlockId = max(self::MINIMUM_CUSTOM_BLOCK_ID, $maxVanillaBlockId + 1);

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
    public function assertAvailable(string $identifier, array $networkStates, BlockPaletteEntry $paletteEntry): void
    {
        if (isset($this->vanillaBlockNames[$identifier]) || isset($this->customPaletteEntries[$identifier])) {
            throw new \InvalidArgumentException("Block palette entry $identifier already exists");
        }
        if ($paletteEntry->getName() !== $identifier) {
            throw new \InvalidArgumentException("Block palette and runtime state identifiers must match");
        }
        if ($paletteEntry->getStates()->getRoot()->getCompoundTag(BlockPaletteKey::VANILLA_BLOCK_DATA) !== null) {
            throw new \InvalidArgumentException("Custom block palette data cannot define " . BlockPaletteKey::VANILLA_BLOCK_DATA);
        }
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
            $key = self::stateKey($state);
            if (isset($incoming[$key]) || isset($this->customStateKeys[$key]) || $dictionary->lookupStateIdFromData($state) !== null) {
                throw new \InvalidArgumentException("Block state " . $state->getName() . " is already registered");
            }
            $incoming[$key] = true;
        }
    }

    /**
     * @param list<array{BlockStateData, int}> $networkStates
     */
    public function register(string $identifier, array $networkStates, BlockPaletteEntry $paletteEntry): void
    {
        $this->assertAvailable($identifier, $networkStates, $paletteEntry);
        foreach ($networkStates as [$state]) {
            $key = self::stateKey($state);
            $this->customStateKeys[$key] = true;
        }
        $this->customPaletteEntries[$identifier] = $paletteEntry;
        $this->resolvedPaletteEntries = null;
        self::rebuildStateDictionary($networkStates);
    }

    /**
     * Registers the network block states in an Axolotl-MP async worker.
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
            $key = self::stateKey($state);
            if (isset($seen[$key]) || $dictionary->lookupStateIdFromData($state) !== null) {
                throw new \UnexpectedValueException("Worker block state " . $state->getName() . " is already registered");
            }
            $seen[$key] = true;
        }
        self::rebuildStateDictionary($networkStates);
    }

    /**
     * @param list<BlockPaletteEntry> $vanillaEntries
     * @return list<BlockPaletteEntry>
     */
    public function appendToPalette(array $vanillaEntries): array
    {
        $names = [];
        foreach ($vanillaEntries as $entry) {
            $names[$entry->getName()] = true;
        }
        foreach ($this->getPaletteEntries() as $entry) {
            if (isset($names[$entry->getName()])) {
                throw new \LogicException("Custom block palette entry " . $entry->getName() . " conflicts with a vanilla entry");
            }
            $names[$entry->getName()] = true;
            $vanillaEntries[] = $entry;
        }
        return $vanillaEntries;
    }

    /**
     * @return list<BlockPaletteEntry>
     */
    public function getPaletteEntries(): array
    {
        if ($this->resolvedPaletteEntries !== null) {
            return $this->resolvedPaletteEntries;
        }
        $entries = array_values($this->customPaletteEntries);
        usort($entries, static function (BlockPaletteEntry $left, BlockPaletteEntry $right): int {
            return strcmp(
                hash(self::BLOCK_PALETTE_SORT_HASH_ALGORITHM, $left->getName()),
                hash(self::BLOCK_PALETTE_SORT_HASH_ALGORITHM, $right->getName()),
            ) ?: strcmp($left->getName(), $right->getName());
        });

        $result = [];
        foreach ($entries as $offset => $entry) {
            $states = clone $entry->getStates()->getRoot();
            $states->setTag(BlockPaletteKey::VANILLA_BLOCK_DATA, CompoundTag::create()->setTag(BlockPaletteKey::BLOCK_ID, new IntTag($this->firstCustomBlockId + $offset)));
            $result[] = new BlockPaletteEntry($entry->getName(), new CacheableNbt($states));
        }
        return $this->resolvedPaletteEntries = $result;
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
        usort($names, static function (string $left, string $right): int {
            return strcmp(
                hash(self::BLOCK_PALETTE_SORT_HASH_ALGORITHM, $left),
                hash(self::BLOCK_PALETTE_SORT_HASH_ALGORITHM, $right),
            ) ?: strcmp($left, $right);
        });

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

    private static function stateKey(BlockStateData $state): string
    {
        return $state->getName() . "\0" . BlockStateDictionaryEntry::encodeStateProperties($state->getStates());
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
