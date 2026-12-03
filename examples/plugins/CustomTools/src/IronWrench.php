<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomTools;

use pocketmine\item\ItemIdentifier;
use pocketmine\item\Pickaxe;
use pocketmine\item\ToolTier;

final class IronWrench extends Pickaxe
{
    public function __construct(ItemIdentifier $identifier)
    {
        parent::__construct($identifier, "Iron Wrench", ToolTier::IRON);
    }
}
