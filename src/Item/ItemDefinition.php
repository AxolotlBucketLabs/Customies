<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Item;

use pocketmine\data\bedrock\item\SavedItemData;
use pocketmine\item\Item;

/**
 * @template TItem of Item
 */
final class ItemDefinition
{
    /**
     * @param \Closure(int) : TItem $factory
     * @param ItemComponents|LegacyItemComponents|\Closure(TItem) : ItemComponents|null $components
     * @param \Closure(Item) : SavedItemData|null $serializeData
     * @param \Closure(int, SavedItemData) : Item|null $deserializeData
     */
    public function __construct(
        public readonly string $identifier,
        public readonly \Closure $factory,
        ItemComponents|LegacyItemComponents|\Closure|null $components = null,
        public readonly ?CreativeInventoryInfo $creativeInfo = null,
        public readonly ?\Closure $serializeData = null,
        public readonly ?\Closure $deserializeData = null,
    ) {
        if (($serializeData === null) !== ($deserializeData === null)) {
            throw new \InvalidArgumentException("Custom item data serialization requires both serializeData and deserializeData callbacks");
        }
        $this->components = $components instanceof ItemComponents || $components instanceof LegacyItemComponents
            ? clone $components
            : $components;
    }

    /** @var ItemComponents|LegacyItemComponents|\Closure(TItem) : ItemComponents|null */
    public readonly ItemComponents|LegacyItemComponents|\Closure|null $components;

    /**
     * Creates a data-driven item with an icon using the identifier as its texture key.
     *
     * @template TSimpleItem of Item
     * @param \Closure(int) : TSimpleItem $factory
     * @return self<TSimpleItem>
     */
    public static function simple(
        string $identifier,
        \Closure $factory,
        ?CreativeInventoryInfo $creativeInfo = null,
        ?string $iconTextureKey = null,
    ): self {
        return new self(
            identifier: $identifier,
            factory: $factory,
            components: ItemComponents::create()->icon($iconTextureKey ?? $identifier),
            creativeInfo: $creativeInfo,
        );
    }

    /**
     * Creates an item using the protocol's legacy item version and component payload.
     *
     * @template TLegacyItem of Item
     * @param \Closure(int) : TLegacyItem $factory
     * @return self<TLegacyItem>
     */
    public static function legacy(
        string $identifier,
        \Closure $factory,
        LegacyItemComponents $components,
        ?CreativeInventoryInfo $creativeInfo = null,
    ): self {
        return new self(
            identifier: $identifier,
            factory: $factory,
            components: $components,
            creativeInfo: $creativeInfo,
        );
    }
}
