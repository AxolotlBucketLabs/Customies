<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Item;

/** Bedrock's supported item wearable slots. */
enum WearableSlot: string
{
    case ARMOR_HEAD = "slot.armor.head";
    case ARMOR_CHEST = "slot.armor.chest";
    case ARMOR_LEGS = "slot.armor.legs";
    case ARMOR_FEET = "slot.armor.feet";
    case ARMOR_BODY = "slot.armor.body";
    case WEAPON_MAINHAND = "slot.weapon.mainhand";
    case WEAPON_OFFHAND = "slot.weapon.offhand";
}
