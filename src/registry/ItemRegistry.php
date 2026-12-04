<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\registry;

use AxolotlBucketLabs\Customies\Identifier;
use AxolotlBucketLabs\Customies\ItemDefinition;
use AxolotlBucketLabs\Customies\ItemComponents;
use AxolotlBucketLabs\Customies\ItemVersion;
use AxolotlBucketLabs\Customies\LegacyItemComponents;
use AxolotlBucketLabs\Customies\internal\ItemResultValidator;
use AxolotlBucketLabs\Customies\integration\ContentRegistry;
use AxolotlBucketLabs\Customies\integration\ItemDataHandlersAdapter;
use pocketmine\network\mcpe\protocol\types\ItemTypeEntry;
use pocketmine\item\Item;
use pocketmine\item\ItemTypeIds;
use pocketmine\network\mcpe\protocol\types\CacheableNbt;
use pocketmine\nbt\tag\CompoundTag;

final class ItemRegistry
{
    /** @var array<string, Item> */
    private array $prototypes = [];

    public function __construct(private CreativeGroupRegistry $creativeGroups, private ContentRegistry $contentRegistry) {}

    /**
     * @template TItem of Item
     * @param ItemDefinition<TItem> $definition
     */
    public function register(ItemDefinition $definition): int
    {
        $identifier = $definition->identifier;
        Identifier::assertValid($identifier);
        $this->contentRegistry->assertRegistrationOpen();
        $components = $definition->components;
        $serializeData = $definition->serializeData;
        $deserializeData = $definition->deserializeData;
        $creativeInfo = $definition->creativeInfo;
        $itemDataHandlers = new ItemDataHandlersAdapter();

        $typeId = ItemTypeIds::newId();
        $factory = $definition->factory;
        $factoryResult = $factory($typeId);
        ItemResultValidator::assertItem($factoryResult, $typeId, null, "Item factory must return an Item using the assigned type ID");
        $prototype = clone $factoryResult;
        $prototypeClass = get_class($prototype);
        if ($components instanceof \Closure) {
            $components = ItemResultValidator::assertItemComponents($components(clone $prototype));
        }
        $componentBased = $components instanceof ItemComponents;
        if ($serializeData !== null && $deserializeData !== null) {
            $defaultData = ItemDataHandlersAdapter::assertSavedItemData($serializeData(clone $prototype), $identifier, "Custom item serializer must return SavedItemData for $identifier without block state data");
            $restoredDefault = ItemResultValidator::assertItem($deserializeData($typeId, $defaultData), $typeId, $prototypeClass, "Custom item deserializer must restore the registered item class and type ID");
            $roundTripData = ItemDataHandlersAdapter::assertSavedItemData($serializeData($restoredDefault), $identifier, "Custom item serializer must return SavedItemData for $identifier without block state data");
            if (!$defaultData->toNbt()->equals($roundTripData->toNbt())) {
                throw new \InvalidArgumentException("Custom item serializer and deserializer must round trip for $identifier");
            }
        }

        $componentData = match (true) {
            $components instanceof ItemComponents => $components->toItemData(
                $identifier,
                $typeId,
                nativeMaxStackSize: $prototype->getMaxStackSize(),
                creativeInfo: $creativeInfo,
            ),
            $components instanceof LegacyItemComponents => $components->toNetworkData(
                nativeMaxStackSize: $prototype->getMaxStackSize(),
            ),
            default => new CompoundTag(),
        };
        if ($componentBased) {
            $componentData = ItemResultValidator::assertComponentData($componentData, $typeId, $identifier);
        }

        $entry = new ItemTypeEntry(
            $identifier,
            $typeId,
            $componentBased,
            ($componentBased ? ItemVersion::DATA_DRIVEN : ItemVersion::LEGACY)->value,
            new CacheableNbt(clone $componentData),
        );
        $this->contentRegistry->assertItemTypeAvailable($entry);
        $itemDataHandlers->assertRegistrationAvailable($typeId, $identifier);
        if ($creativeInfo !== null) {
            $creativeGroup = $this->creativeGroups->resolve($creativeInfo, $prototype);
        }

        $itemDataHandlers->register($prototype, $typeId, $identifier, $serializeData, $deserializeData);
        $this->contentRegistry->registerItemType($entry);
        if ($creativeInfo !== null) {
            $this->creativeGroups->add($creativeInfo, $prototype, $creativeGroup);
        }
        $this->prototypes[$identifier] = clone $prototype;

        return $typeId;
    }

    public function get(string $identifier, int $amount = 1): Item
    {
        return $this->tryGet($identifier, $amount) ?? throw new \InvalidArgumentException("Unknown custom item $identifier");
    }

    public function tryGet(string $identifier, int $amount = 1): ?Item
    {
        if ($amount < 1) {
            throw new \InvalidArgumentException("Custom item amount must be positive");
        }
        $prototype = $this->prototypes[$identifier] ?? null;
        if ($prototype === null) {
            return null;
        }
        $item = clone $prototype;
        $item->setCount($amount);
        return $item;
    }

}
