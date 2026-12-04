<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Internal;

use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Identifier;
use AxolotlBucketLabs\Customies\Item\ItemComponentId;
use AxolotlBucketLabs\Customies\Item\ItemComponents;
use AxolotlBucketLabs\Customies\Item\ItemDataKey;
use AxolotlBucketLabs\Customies\Item\ItemPropertyId;
use InvalidArgumentException;
use pocketmine\inventory\CreativeCategory;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\IntTag;
use pocketmine\network\mcpe\protocol\CreativeContentPacket;

final class ItemComponentsSerializer
{
    private function __construct() {}

    public static function serialize(
        string $identifier,
        int $typeId,
        CompoundTag $sourceComponents,
        CompoundTag $sourceItemProperties,
        ?int $nativeMaxStackSize,
        ?CreativeInventoryInfo $creativeInfo,
    ): CompoundTag {
        Identifier::assertValid($identifier);
        $blockPlacer = $sourceComponents->getCompoundTag(ItemComponentId::BLOCK_PLACER);
        if ($blockPlacer !== null && $blockPlacer->getByte(ItemDataKey::REPLACE_BLOCK_ITEM) === 1 && $blockPlacer->getString(ItemDataKey::BLOCK) !== $identifier) {
            throw new InvalidArgumentException("A block placer with replaceBlockItem enabled must use the block identifier as the item identifier");
        }
        $components = clone $sourceComponents;
        $itemProperties = clone $sourceItemProperties;
        $stackSize = $itemProperties->getTag(ItemPropertyId::MAX_STACK_SIZE);
        $networkStackSize = $components->getTag(ItemComponentId::MAX_STACK_SIZE);
        $networkStackSizeValue = null;
        if ($networkStackSize !== null) {
            if (!$networkStackSize instanceof CompoundTag) {
                throw new InvalidArgumentException("The minecraft:max_stack_size component must be a compound");
            }
            $networkStackSizeTag = $networkStackSize->getTag(ItemDataKey::VALUE);
            if (!$networkStackSizeTag instanceof ByteTag || $networkStackSizeTag->getValue() < ItemComponents::MIN_STACK_SIZE || $networkStackSizeTag->getValue() > ItemComponents::MAX_STACK_SIZE) {
                throw new InvalidArgumentException("The minecraft:max_stack_size component must contain a byte value between " . ItemComponents::MIN_STACK_SIZE . " and " . ItemComponents::MAX_STACK_SIZE);
            }
            $networkStackSizeValue = $networkStackSizeTag->getValue();
        }
        if ($stackSize === null) {
            $stackSizeValue = $networkStackSizeValue ?? $nativeMaxStackSize ?? ItemComponents::DEFAULT_STACK_SIZE;
            if ($stackSizeValue < ItemComponents::MIN_STACK_SIZE || $stackSizeValue > ItemComponents::MAX_STACK_SIZE) {
                throw new InvalidArgumentException("Native item max stack size must be between " . ItemComponents::MIN_STACK_SIZE . " and " . ItemComponents::MAX_STACK_SIZE);
            }
        } elseif (!$stackSize instanceof IntTag || $stackSize->getValue() < ItemComponents::MIN_STACK_SIZE || $stackSize->getValue() > ItemComponents::MAX_STACK_SIZE) {
            throw new InvalidArgumentException("Item max stack size component must be an integer between " . ItemComponents::MIN_STACK_SIZE . " and " . ItemComponents::MAX_STACK_SIZE);
        } else {
            $stackSizeValue = $stackSize->getValue();
        }
        if ($networkStackSizeValue !== null && $networkStackSizeValue !== $stackSizeValue) {
            throw new InvalidArgumentException("Item max stack size property conflicts with the minecraft:max_stack_size component");
        }
        if ($nativeMaxStackSize !== null && $stackSizeValue > $nativeMaxStackSize) {
            throw new InvalidArgumentException("Item max stack size cannot exceed the registered item's native max stack size");
        }
        $itemProperties->setInt(ItemPropertyId::MAX_STACK_SIZE, $stackSizeValue);
        if ($networkStackSize === null) {
            $components->setTag(ItemComponentId::MAX_STACK_SIZE, CompoundTag::create()
                ->setTag(ItemDataKey::VALUE, new ByteTag($stackSizeValue)));
        }
        self::synchronizeBooleanPropertyAndComponent($itemProperties, $components, ItemPropertyId::CAN_DESTROY_IN_CREATIVE, ItemComponentId::CAN_DESTROY_IN_CREATIVE, true);
        self::synchronizeBooleanPropertyAndComponent($itemProperties, $components, ItemPropertyId::FOIL, ItemComponentId::GLINT, null);
        self::synchronizeBooleanPropertyAndComponent($itemProperties, $components, ItemPropertyId::HAND_EQUIPPED, ItemComponentId::HAND_EQUIPPED, null);
        if ($creativeInfo !== null) {
            $itemProperties->setInt(ItemPropertyId::CREATIVE_CATEGORY, match ($creativeInfo->category) {
                CreativeCategory::CONSTRUCTION => CreativeContentPacket::CATEGORY_CONSTRUCTION,
                CreativeCategory::NATURE => CreativeContentPacket::CATEGORY_NATURE,
                CreativeCategory::EQUIPMENT => CreativeContentPacket::CATEGORY_EQUIPMENT,
                CreativeCategory::ITEMS => CreativeContentPacket::CATEGORY_ITEMS,
            });
            $itemProperties->setString(ItemPropertyId::CREATIVE_GROUP, $creativeInfo->groupName ?? "none");
        }
        if ($itemProperties->getValue() !== []) {
            $components->setTag(ItemDataKey::ITEM_PROPERTIES, $itemProperties);
        }
        return CompoundTag::create()
            ->setTag(ItemDataKey::COMPONENTS, $components)
            ->setInt(ItemDataKey::ID, $typeId)
            ->setString(ItemDataKey::NAME, $identifier);
    }

    private static function synchronizeBooleanPropertyAndComponent(
        CompoundTag $itemProperties,
        CompoundTag $components,
        string $propertyName,
        string $componentName,
        ?bool $default,
    ): void {
        $property = $itemProperties->getTag($propertyName);
        $componentTag = $components->getTag($componentName);
        if ($componentTag !== null && !$componentTag instanceof CompoundTag) {
            throw new InvalidArgumentException("Item component $componentName must be a compound");
        }
        $componentValue = $componentTag instanceof CompoundTag ? $componentTag->getTag(ItemDataKey::VALUE) : null;
        if ($property !== null && !$property instanceof ByteTag) {
            throw new InvalidArgumentException("Item property $propertyName must be a byte value");
        }
        if ($componentTag instanceof CompoundTag && !$componentValue instanceof ByteTag) {
            throw new InvalidArgumentException("Item component $componentName must contain a byte value");
        }
        if ($property === null && $componentValue === null && $default === null) {
            return;
        }
        if ($property instanceof ByteTag && $componentValue instanceof ByteTag && ($property->getValue() !== 0) !== ($componentValue->getValue() !== 0)) {
            throw new InvalidArgumentException("Item property $propertyName conflicts with component $componentName");
        }
        $enabled = match (true) {
            $property instanceof ByteTag => $property->getValue() !== 0,
            $componentValue instanceof ByteTag => $componentValue->getValue() !== 0,
            $default !== null => $default,
            default => throw new \LogicException("A default or a boolean item value is required"),
        };
        if (!$property instanceof ByteTag) {
            $itemProperties->setTag($propertyName, new ByteTag($enabled ? 1 : 0));
        }
        if (!$componentTag instanceof CompoundTag) {
            $components->setTag($componentName, CompoundTag::create()
                ->setTag(ItemDataKey::VALUE, new ByteTag($enabled ? 1 : 0)));
        }
    }
}
