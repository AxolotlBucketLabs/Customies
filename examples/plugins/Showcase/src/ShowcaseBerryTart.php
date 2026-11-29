<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\Showcase;

use pocketmine\item\Food;
use pocketmine\item\ItemIdentifier;

final class ShowcaseBerryTart extends Food{
	public function __construct(ItemIdentifier $identifier){
		parent::__construct($identifier, "Berry Tart");
	}

	public function getFoodRestore() : int{
		return 5;
	}

	public function getSaturationRestore() : float{
		return 6.0;
	}
}
