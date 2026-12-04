<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Registry;

use AxolotlBucketLabs\Customies\Block\BlockDefinition;
use AxolotlBucketLabs\Customies\Block\BlockPaletteKey;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Identifier;
use AxolotlBucketLabs\Customies\Item\ItemVersion;
use AxolotlBucketLabs\Customies\Internal\BlockResultValidator;
use AxolotlBucketLabs\Customies\Internal\BlockPaletteStateValidator;
use AxolotlBucketLabs\Customies\Internal\BlockStatePermutationResolver;
use AxolotlBucketLabs\Customies\Integration\BlockStateHandlersAdapter;
use AxolotlBucketLabs\Customies\Integration\ContentRegistry;
use AxolotlBucketLabs\Customies\Integration\WorkerBlockDefinition;
use pocketmine\block\Block;
use pocketmine\block\BlockTypeIds;
use pocketmine\block\RuntimeBlockStateRegistry;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\network\mcpe\protocol\types\ItemTypeEntry;
use pocketmine\item\ItemTypeIds;
use pocketmine\network\mcpe\protocol\types\BlockPaletteEntry;
use pocketmine\network\mcpe\protocol\types\CacheableNbt;
use pocketmine\nbt\tag\CompoundTag;

final class BlockRegistry
{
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
        $blockStateHandlers = new BlockStateHandlersAdapter();
        $paletteData = $definition->palette->toNbt();
        $blockTypeId = BlockTypeIds::newId();
        $prototype = clone BlockResultValidator::assertFactoryResult($factory($blockTypeId), $blockTypeId);

        $runtimeRegistry = RuntimeBlockStateRegistry::getInstance();
        $resolvedStates = BlockStatePermutationResolver::resolve(
            identifier: $identifier,
            prototype: $prototype,
            blockTypeId: $blockTypeId,
            serializeState: $serializeState,
            deserializeState: $deserializeState,
            clientStateOrder: $clientStateOrder,
        );
        $generatedStates = $resolvedStates["generatedStates"];
        $networkStates = $resolvedStates["networkStates"];

        if ($paletteData->getCompoundTag(BlockPaletteKey::COMPONENTS) === null) {
            throw new \InvalidArgumentException("Block palette data must include a components compound");
        }
        BlockPaletteStateValidator::validatePaletteStateProperties($identifier, $generatedStates, $paletteData);
        $paletteEntry = new BlockPaletteEntry($identifier, new CacheableNbt(clone $paletteData));
        $itemEntry = new ItemTypeEntry($identifier, ItemTypeIds::newId(), false, ItemVersion::NONE->value, new CacheableNbt(new CompoundTag()));
        $this->contentRegistry->assertBlockAvailable($identifier, $networkStates, $paletteEntry, $itemEntry);
        $workerDefinition = new WorkerBlockDefinition($identifier, $blockTypeId, $factory, $serializeState, $deserializeState, $networkStates);
        $blockStateHandlers->assertRegistrationAvailable($prototype, $identifier, $blockTypeId);
        if ($creativeInfo !== null) {
            $creativeGroup = $this->creativeGroups->resolve($creativeInfo, $prototype->asItem());
        }

        $runtimeRegistry->register($prototype);
        $blockStateHandlers->register($prototype, $blockTypeId, $identifier, $serializeState, $deserializeState);
        $this->contentRegistry->registerBlock($identifier, $networkStates, $paletteEntry, $itemEntry, $workerDefinition);
        if ($creativeInfo !== null) {
            $this->creativeGroups->add($creativeInfo, $prototype->asItem(), $creativeGroup);
        }
        $this->prototypes[$identifier] = clone $prototype;

        return $blockTypeId;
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
