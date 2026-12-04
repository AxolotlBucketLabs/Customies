<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Integration;

use AxolotlBucketLabs\Customies\Block\BlockPaletteKey;
use pocketmine\network\mcpe\cache\StaticPacketCache;
use pocketmine\network\mcpe\protocol\types\BlockPaletteEntry;
use pocketmine\network\mcpe\protocol\types\CacheableNbt;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\IntTag;

use function array_values;
use function max;
use function usort;

final class BlockStatePaletteAdapter
{
    private const MINIMUM_CUSTOM_BLOCK_ID = 10000;

    /** @var array<string, true> */
    private array $vanillaBlockNames = [];

    /** @var array<string, BlockPaletteEntry> */
    private array $customPaletteEntries = [];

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
    }

    public function assertAvailable(string $identifier, BlockPaletteEntry $paletteEntry): void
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
    }

    public function register(string $identifier, BlockPaletteEntry $paletteEntry): void
    {
        $this->customPaletteEntries[$identifier] = $paletteEntry;
        $this->resolvedPaletteEntries = null;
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
        usort($entries, static fn(BlockPaletteEntry $left, BlockPaletteEntry $right): int => BlockPaletteNameOrder::compare($left->getName(), $right->getName()));

        $result = [];
        foreach ($entries as $offset => $entry) {
            $states = clone $entry->getStates()->getRoot();
            $states->setTag(BlockPaletteKey::VANILLA_BLOCK_DATA, CompoundTag::create()->setTag(BlockPaletteKey::BLOCK_ID, new IntTag($this->firstCustomBlockId + $offset)));
            $result[] = new BlockPaletteEntry($entry->getName(), new CacheableNbt($states));
        }
        return $this->resolvedPaletteEntries = $result;
    }
}
