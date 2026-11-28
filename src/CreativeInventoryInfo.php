<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use pocketmine\inventory\CreativeCategory;
use pocketmine\inventory\CreativeGroup;
use pocketmine\item\Item;

final class CreativeInventoryInfo{
	public function __construct(
		public readonly CreativeCategory $category,
		public readonly ?string $groupName = null,
		public readonly ?Item $groupIcon = null
	){
		if($groupName !== null && trim($groupName) === ""){
			throw new \InvalidArgumentException("Creative group name cannot be empty");
		}
		if($groupName === null && $groupIcon !== null){
			throw new \InvalidArgumentException("A creative group icon requires a group name");
		}
	}

	public function createGroup(Item $defaultIcon) : ?CreativeGroup{
		if($this->groupName === null){
			return null;
		}
		return new CreativeGroup($this->groupName, clone ($this->groupIcon ?? $defaultIcon));
	}
}
