<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\integration;

use pocketmine\network\mcpe\protocol\types\BlockPaletteEntry;
use pocketmine\network\mcpe\protocol\types\ItemTypeEntry;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\scheduler\AsyncPool;

final class ContentRegistry
{
    private RegistrationLifecycle $lifecycle;
    private ItemTypeDictionaryAdapter $itemTypes;
    private BlockItemIdMapAdapter $blockItemIds;
    private BlockStatePaletteAdapter $blockPalette;
    private BlockStateDictionaryAdapter $blockStates;
    private ActorIdentifierRegistry $actors;
    private ?WorkerBlockSynchronizer $workerBlocks;

    public function __construct(?AsyncPool $asyncPool = null)
    {
        $this->lifecycle = new RegistrationLifecycle();
        $this->itemTypes = new ItemTypeDictionaryAdapter();
        $this->blockItemIds = new BlockItemIdMapAdapter();
        $this->blockPalette = new BlockStatePaletteAdapter();
        $this->blockStates = new BlockStateDictionaryAdapter();
        $this->actors = new ActorIdentifierRegistry();
        $this->workerBlocks = $asyncPool !== null ? new WorkerBlockSynchronizer($asyncPool) : null;
    }

    public function assertRegistrationOpen(): void
    {
        $this->lifecycle->assertOpen();
    }

    public function assertItemTypeAvailable(ItemTypeEntry $entry): void
    {
        $this->assertRegistrationOpen();
        $this->itemTypes->assertAvailable($entry);
    }

    public function registerItemType(ItemTypeEntry $entry): void
    {
        $this->assertItemTypeAvailable($entry);
        $this->itemTypes->register($entry);
        if ($entry->isComponentBased()) {
            $this->lifecycle->markDataDrivenContent();
        }
    }

    /**
     * @param list<array{BlockStateData, int}> $networkStates
     */
    public function assertBlockAvailable(string $identifier, array $networkStates, BlockPaletteEntry $paletteEntry, ItemTypeEntry $itemEntry): void
    {
        $this->assertRegistrationOpen();
        $this->blockPalette->assertAvailable($identifier, $paletteEntry);
        $this->blockStates->assertAvailable($identifier, $networkStates);
        $this->blockItemIds->assertAvailable($identifier);
        $this->itemTypes->assertAvailable($itemEntry);
    }

    /**
     * @param list<array{BlockStateData, int}> $networkStates
     */
    public function registerBlock(
        string $identifier,
        array $networkStates,
        BlockPaletteEntry $paletteEntry,
        ItemTypeEntry $itemEntry,
        WorkerBlockDefinition $workerDefinition,
    ): void {
        $this->assertBlockAvailable($identifier, $networkStates, $paletteEntry, $itemEntry);
        $this->itemTypes->register($itemEntry);
        $this->blockItemIds->register($identifier);
        $this->blockPalette->register($identifier, $paletteEntry);
        $this->blockStates->register($networkStates);
        $this->lifecycle->markDataDrivenContent();
        $this->workerBlocks?->register($workerDefinition);
    }

    public function assertActorAvailable(string $identifier): void
    {
        $this->assertRegistrationOpen();
        $this->actors->assertAvailable($identifier);
    }

    public function registerActor(string $identifier, ?string $behaviorIdentifier): void
    {
        $this->assertActorAvailable($identifier);
        $this->actors->register($identifier, $behaviorIdentifier);
    }

    public function closeRegistration(): void
    {
        $this->lifecycle->close();
    }

    public function isRegistrationClosed(): bool
    {
        return $this->lifecycle->isClosed();
    }

    public function hasDataDrivenContent(): bool
    {
        return $this->lifecycle->hasDataDrivenContent();
    }

    /**
     * @param list<BlockPaletteEntry> $vanillaEntries
     * @return list<BlockPaletteEntry>
     */
    public function appendBlockPalette(array $vanillaEntries): array
    {
        return $this->blockPalette->appendToPalette($vanillaEntries);
    }

    public function appendActorIdentifiers(\pocketmine\network\mcpe\protocol\AvailableActorIdentifiersPacket $packet): \pocketmine\network\mcpe\protocol\AvailableActorIdentifiersPacket
    {
        return $this->actors->appendToPacket($packet);
    }
}
