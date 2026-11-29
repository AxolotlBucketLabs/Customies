<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\Showcase;

use pocketmine\item\ItemIdentifier;
use pocketmine\item\Pickaxe;
use pocketmine\item\ToolTier;

final class ShowcasePickaxe extends Pickaxe{
	public function __construct(ItemIdentifier $identifier){
		parent::__construct($identifier, "Field Pickaxe", ToolTier::IRON);
	}
}
