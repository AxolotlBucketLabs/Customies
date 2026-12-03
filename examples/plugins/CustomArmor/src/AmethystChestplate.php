<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomArmor;

use pocketmine\inventory\ArmorInventory;
use pocketmine\item\Armor;
use pocketmine\item\ArmorTypeInfo;
use pocketmine\item\ItemIdentifier;

final class AmethystChestplate extends Armor
{
    public function __construct(ItemIdentifier $identifier)
    {
        parent::__construct(
            $identifier,
            "Amethyst Chestplate",
            new ArmorTypeInfo(defensePoints: 6, maxDurability: 240, armorSlot: ArmorInventory::SLOT_CHEST),
        );
    }
}
