<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use pocketmine\data\bedrock\item\SavedItemData;
use pocketmine\item\Item;

/**
 * @template TItem of Item
 */
final class ItemDefinition{
	/**
	 * @param \Closure(int) : TItem $factory
	 * @param ItemComponents|\Closure(TItem) : ItemComponents|null $components
	 * @param \Closure(Item) : SavedItemData|null $serializeData
	 * @param \Closure(int, SavedItemData) : Item|null $deserializeData
	 */
	public function __construct(
		public readonly string $identifier,
		public readonly \Closure $factory,
		ItemComponents|\Closure|null $components = null,
		public readonly ?CreativeInventoryInfo $creativeInfo = null,
		public readonly ?\Closure $serializeData = null,
		public readonly ?\Closure $deserializeData = null
	){
		if(($serializeData === null) !== ($deserializeData === null)){
			throw new \InvalidArgumentException("Custom item data serialization requires both serializeData and deserializeData callbacks");
		}
		$this->components = $components instanceof ItemComponents ? clone $components : $components;
	}

	/** @var ItemComponents|\Closure(TItem) : ItemComponents|null */
	public readonly ItemComponents|\Closure|null $components;
}
