<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Item;

/** Slot values accepted by the Bedrock 1.26.60 item schema. */
final class EnchantableSlot
{
    public const NONE = "none";
    public const ALL = "all";
    public const G_ARMOR = "g_armor";
    public const ARMOR_HEAD = "armor_head";
    public const ARMOR_TORSO = "armor_torso";
    public const ARMOR_FEET = "armor_feet";
    public const ARMOR_LEGS = "armor_legs";
    public const SWORD = "sword";
    public const BOW = "bow";
    public const SPEAR = "spear";
    public const CROSSBOW = "crossbow";
    public const MELEE_SPEAR = "melee_spear";
    public const G_TOOL = "g_tool";
    public const HOE = "hoe";
    public const SHEARS = "shears";
    public const FLINTSTEEL = "flintsteel";
    public const SHIELD = "shield";
    public const G_DIGGING = "g_digging";
    public const AXE = "axe";
    public const PICKAXE = "pickaxe";
    public const SHOVEL = "shovel";
    public const FISHING_ROD = "fishing_rod";
    public const CARROT_STICK = "carrot_stick";
    public const ELYTRA = "elytra";
    public const COSMETIC_HEAD = "cosmetic_head";

    /** @var list<string> */
    private const VALUES = [
        self::NONE,
        self::ALL,
        self::G_ARMOR,
        self::ARMOR_HEAD,
        self::ARMOR_TORSO,
        self::ARMOR_FEET,
        self::ARMOR_LEGS,
        self::SWORD,
        self::BOW,
        self::SPEAR,
        self::CROSSBOW,
        self::MELEE_SPEAR,
        self::G_TOOL,
        self::HOE,
        self::SHEARS,
        self::FLINTSTEEL,
        self::SHIELD,
        self::G_DIGGING,
        self::AXE,
        self::PICKAXE,
        self::SHOVEL,
        self::FISHING_ROD,
        self::CARROT_STICK,
        self::ELYTRA,
        self::COSMETIC_HEAD,
    ];

    public static function isSupported(string $slot): bool
    {
        return in_array($slot, self::VALUES, true);
    }

    /** @return list<string> */
    public static function values(): array
    {
        return self::VALUES;
    }

    private function __construct() {}
}
