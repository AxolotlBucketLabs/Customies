<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Item;

use AxolotlBucketLabs\Customies\Block\BlockPlacerTarget;
use AxolotlBucketLabs\Customies\Item\CameraComponent;
use AxolotlBucketLabs\Customies\Item\DiggerComponent;
use AxolotlBucketLabs\Customies\Item\EnchantableSlot;
use AxolotlBucketLabs\Customies\Item\KineticWeaponComponent;
use AxolotlBucketLabs\Customies\Item\WearableSlot;
use AxolotlBucketLabs\Customies\Item\DiggerDestroySpeed;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Item\ItemComponentId;
use AxolotlBucketLabs\Customies\Item\ItemCooldownType;
use AxolotlBucketLabs\Customies\Item\ItemComponents;
use AxolotlBucketLabs\Customies\Item\ItemDataKey;
use AxolotlBucketLabs\Customies\Item\ItemFloatRange;
use AxolotlBucketLabs\Customies\Item\ItemPropertyId;
use AxolotlBucketLabs\Customies\Item\ItemTagId;
use AxolotlBucketLabs\Customies\Item\KineticWeaponConditions;
use AxolotlBucketLabs\Customies\Entity\ProjectileEntityId;
use AxolotlBucketLabs\Customies\Item\RepairAmountQuery;
use AxolotlBucketLabs\Customies\Item\RepairItem;
use AxolotlBucketLabs\Customies\Item\SeedPlantingFace;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use pocketmine\color\Color;
use pocketmine\inventory\ArmorInventory;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\Armor;
use pocketmine\item\ArmorTypeInfo;
use pocketmine\item\Food;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\Pickaxe;
use pocketmine\item\ToolTier;
use pocketmine\network\mcpe\protocol\CreativeContentPacket;
use pocketmine\nbt\NBT;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\FloatTag;
use pocketmine\nbt\tag\IntTag;
use pocketmine\nbt\tag\ListTag;
use pocketmine\nbt\tag\ShortTag;
use pocketmine\nbt\tag\StringTag;
use ReflectionMethod;

enum ItemComponentsTestStoneType: int
{
    case GRANITE = 0;
}

final class ItemComponentsTestFood extends Food
{
    public function __construct(
        ItemIdentifier $identifier,
        private int $nutrition,
        private float $saturation,
        private bool $requiresHunger = true,
    ) {
        parent::__construct($identifier, "Test Food");
    }

    public function getFoodRestore(): int
    {
        return $this->nutrition;
    }

    public function getSaturationRestore(): float
    {
        return $this->saturation;
    }

    public function requiresHunger(): bool
    {
        return $this->requiresHunger;
    }
}

final class ItemComponentsTestPickaxe extends Pickaxe
{
    public function __construct(ItemIdentifier $identifier, ToolTier $tier)
    {
        parent::__construct($identifier, "Test Pickaxe", $tier);
    }
}

final class ItemComponentsTest extends TestCase
{
    public function testToolPresetDerivesAttackDamageDurabilityAndFireResistance(): void
    {
        $data = ItemComponents::forTool(new ItemComponentsTestPickaxe(new ItemIdentifier(45), ToolTier::NETHERITE))
            ->toItemData("test:tool", 45);
        $components = $data->getCompoundTag(ItemDataKey::COMPONENTS);

        self::assertNotNull($components);
        self::assertSame(7, $components->getCompoundTag(ItemComponentId::DAMAGE)?->getShort(ItemDataKey::VALUE));
        self::assertSame(2032, $components->getCompoundTag(ItemComponentId::DURABILITY)?->getInt(ItemDataKey::MAX_DURABILITY));
        self::assertSame(1, $components->getCompoundTag(ItemComponentId::FIRE_RESISTANT)?->getByte(ItemDataKey::VALUE));
        self::assertSame(7, $components->getCompoundTag(ItemDataKey::ITEM_PROPERTIES)?->getInt(ItemPropertyId::DAMAGE));
    }

    public function testDurablePresetCopiesMaxDurabilityAndFireResistance(): void
    {
        $components = ItemComponents::forDurable(new Armor(
            new ItemIdentifier(45),
            "Test Fireproof Durable Item",
            new ArmorTypeInfo(defensePoints: 6, maxDurability: 240, armorSlot: ArmorInventory::SLOT_CHEST, fireProof: true),
        ))->toItemData("test:durable", 45)->getCompoundTag(ItemDataKey::COMPONENTS);

        self::assertNotNull($components);
        $durability = $components->getCompoundTag(ItemComponentId::DURABILITY);
        $fireResistance = $components->getCompoundTag(ItemComponentId::FIRE_RESISTANT);
        self::assertNotNull($durability);
        self::assertNotNull($fireResistance);
        self::assertSame(240, $durability->getInt(ItemDataKey::MAX_DURABILITY));
        self::assertSame(1, $fireResistance->getByte(ItemDataKey::VALUE));
    }

    public function testDurablePresetOmitsFalseFireResistance(): void
    {
        $components = ItemComponents::forDurable(new Armor(
            new ItemIdentifier(45),
            "Test Durable Item",
            new ArmorTypeInfo(defensePoints: 6, maxDurability: 240, armorSlot: ArmorInventory::SLOT_CHEST),
        ))->toItemData("test:durable", 45)->getCompoundTag(ItemDataKey::COMPONENTS);

        self::assertNull($components?->getTag(ItemComponentId::FIRE_RESISTANT));
    }

    public function testArmorPresetDerivesDurabilitySlotAndProtection(): void
    {
        $components = ItemComponents::forArmor(new Armor(
            new ItemIdentifier(45),
            "Test Chestplate",
            new ArmorTypeInfo(defensePoints: 6, maxDurability: 240, armorSlot: ArmorInventory::SLOT_CHEST),
        ))->toItemData("test:chestplate", 45);
        $registryComponents = $components->getCompoundTag(ItemDataKey::COMPONENTS);
        $wearable = $registryComponents?->getCompoundTag(ItemComponentId::WEARABLE);

        self::assertNotNull($wearable);
        self::assertSame(240, $registryComponents?->getCompoundTag(ItemComponentId::DURABILITY)?->getInt(ItemDataKey::MAX_DURABILITY));
        self::assertSame(WearableSlot::ARMOR_CHEST->value, $wearable->getString(ItemDataKey::SLOT));
        self::assertSame(6, $wearable->getInt(ItemDataKey::PROTECTION));
        self::assertSame(
            1,
            $components->getCompoundTag(ItemDataKey::COMPONENTS)?->getCompoundTag(ItemDataKey::ITEM_PROPERTIES)?->getInt(ItemPropertyId::MAX_STACK_SIZE),
        );
    }

    public function testArmorPresetAddsFireResistanceOnlyWhenNativeArmorHasIt(): void
    {
        $components = ItemComponents::forArmor(new Armor(
            new ItemIdentifier(45),
            "Test Fireproof Chestplate",
            new ArmorTypeInfo(defensePoints: 6, maxDurability: 240, armorSlot: ArmorInventory::SLOT_CHEST, fireProof: true),
        ))->toItemData("test:fireproof_chestplate", 45)->getCompoundTag(ItemDataKey::COMPONENTS);

        self::assertSame(1, $components?->getCompoundTag(ItemComponentId::FIRE_RESISTANT)?->getByte(ItemDataKey::VALUE));
    }

    public function testArmorPresetRejectsUnsupportedNativeArmorSlots(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::forArmor(new Armor(
            new ItemIdentifier(45),
            "Test Unsupported Armor",
            new ArmorTypeInfo(defensePoints: 1, maxDurability: 10, armorSlot: 99),
        ));
    }

    public function testFoodPresetCopiesNativeFoodValuesIntoTypedComponent(): void
    {
        $food = ItemComponents::forFood(new ItemComponentsTestFood(new ItemIdentifier(45), 5, 6.0))
            ->toItemData("test:food", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::FOOD);

        self::assertNotNull($food);
        self::assertSame(5, $food->getInt(ItemDataKey::NUTRITION));
        self::assertSame(0.6, $food->getFloat(ItemDataKey::SATURATION_MODIFIER));
        self::assertSame(0, $food->getByte(ItemDataKey::CAN_ALWAYS_EAT));
    }

    public function testFoodPresetMapsNativeHungerRuleToCanAlwaysEat(): void
    {
        $food = ItemComponents::forFood(new ItemComponentsTestFood(new ItemIdentifier(45), 2, 0.0, requiresHunger: false))
            ->toItemData("test:always_eat", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::FOOD);

        self::assertNotNull($food);
        self::assertSame(1, $food->getByte(ItemDataKey::CAN_ALWAYS_EAT));
    }

    public function testFoodPresetAllowsZeroNutritionAndSaturation(): void
    {
        $food = ItemComponents::forFood(new ItemComponentsTestFood(new ItemIdentifier(45), 0, 0.0))
            ->toItemData("test:empty_food", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::FOOD);

        self::assertNotNull($food);
        self::assertSame(0, $food->getInt(ItemDataKey::NUTRITION));
        self::assertSame(0.0, $food->getFloat(ItemDataKey::SATURATION_MODIFIER));
    }

    public function testFoodPresetRejectsSaturationThatCannotBeRepresented(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::forFood(new ItemComponentsTestFood(new ItemIdentifier(45), 0, 1.0));
    }

    public function testAttackDamageUsesProtocolShortRange(): void
    {
        $components = ItemComponents::create()
            ->attackDamage(32767)
            ->toItemData("test:high_damage", 45)
            ->getCompoundTag("components");

        self::assertNotNull($components);
        $damage = $components->getCompoundTag("minecraft:damage");
        self::assertNotNull($damage);
        self::assertInstanceOf(ShortTag::class, $damage->getTag("value"));
        self::assertSame(32767, $damage->getShort("value"));
        self::assertSame(32767, $components->getCompoundTag("item_properties")?->getInt("damage"));
    }

    public function testAttackDamageRejectsValuesOutsideProtocolRange(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->attackDamage(32768);
    }

    public function testMiningSpeedUsesFloatItemPropertyAndPreservesZero(): void
    {
        $property = ItemComponents::create()
            ->miningSpeed(0.0)
            ->toItemData("test:mining_speed", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemDataKey::ITEM_PROPERTIES)
            ?->getTag(ItemPropertyId::MINING_SPEED);

        self::assertInstanceOf(FloatTag::class, $property);
        self::assertSame(0.0, $property->getValue());
    }

    public function testMiningSpeedRejectsNegativeValues(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->miningSpeed(-0.1);
    }

    public function testMiningSpeedRejectsNonFiniteValues(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->miningSpeed(INF);
    }

    public function testCapturedBooleanItemPropertiesUseBytesAndPreserveFalse(): void
    {
        $properties = ItemComponents::create()
            ->allowOffHand()
            ->liquidClipped(false)
            ->shouldDespawn()
            ->stackedByData(false)
            ->toItemData("test:boolean_properties", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemDataKey::ITEM_PROPERTIES);

        self::assertNotNull($properties);
        self::assertSame(1, $properties->getByte(ItemPropertyId::ALLOW_OFF_HAND));
        self::assertSame(0, $properties->getByte(ItemPropertyId::LIQUID_CLIPPED));
        self::assertSame(1, $properties->getByte(ItemPropertyId::SHOULD_DESPAWN));
        self::assertSame(0, $properties->getByte(ItemPropertyId::STACKED_BY_DATA));
    }

    public function testCapturedFrameCountUsesIntTag(): void
    {
        $properties = ItemComponents::create()
            ->frameCount(1)
            ->toItemData("test:animated_item", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemDataKey::ITEM_PROPERTIES);

        self::assertNotNull($properties);
        $frameCount = $properties->getTag(ItemPropertyId::FRAME_COUNT);
        self::assertInstanceOf(IntTag::class, $frameCount);
        self::assertSame(1, $frameCount->getValue());
    }

    public function testItemTagsBuildBothRegistryLayoutsAsStringLists(): void
    {
        $expected = ["example:tools", ItemTagId::IS_SPEAR];
        $components = ItemComponents::create()
            ->itemTags($expected)
            ->toItemData("test:tool", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS);

        self::assertNotNull($components);
        self::assertSame($expected, $this->stringTagListValues($components->getListTag(ItemDataKey::ITEM_TAGS)));
        self::assertSame(
            $expected,
            $this->stringTagListValues($components->getCompoundTag(ItemComponentId::TAGS)?->getListTag(ItemDataKey::TAGS)),
        );
    }

    public function testCapturedItemTagIdsMatchBedrockDataValues(): void
    {
        self::assertSame([
            "minecraft:planks",
            "minecraft:copper_tier",
            "minecraft:diamond_tier",
            "minecraft:golden_tier",
            "minecraft:iron_tier",
            "minecraft:is_food",
            "minecraft:is_spear",
            "minecraft:mushrooms_for_stew",
            "minecraft:netherite_tier",
            "minecraft:stone_tier",
            "minecraft:transformable_items",
            "minecraft:wooden_tier",
        ], [
            ItemTagId::PLANKS,
            ItemTagId::COPPER_TIER,
            ItemTagId::DIAMOND_TIER,
            ItemTagId::GOLDEN_TIER,
            ItemTagId::IRON_TIER,
            ItemTagId::IS_FOOD,
            ItemTagId::IS_SPEAR,
            ItemTagId::MUSHROOMS_FOR_STEW,
            ItemTagId::NETHERITE_TIER,
            ItemTagId::STONE_TIER,
            ItemTagId::TRANSFORMABLE_ITEMS,
            ItemTagId::WOODEN_TIER,
        ]);
    }

    public function testItemTagsPreserveExplicitEmptyLists(): void
    {
        $components = ItemComponents::create()
            ->itemTags([])
            ->toItemData("test:untagged", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS);

        self::assertNotNull($components);
        self::assertSame([], $this->stringTagListValues($components->getListTag(ItemDataKey::ITEM_TAGS)));
        self::assertSame(
            [],
            $this->stringTagListValues($components->getCompoundTag(ItemComponentId::TAGS)?->getListTag(ItemDataKey::TAGS)),
        );
    }

    public function testItemTagsRejectInvalidIdentifiers(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->itemTags(["example:invalid tag"]);
    }

    public function testItemTagsRejectDuplicates(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->itemTags(["example:tool", "example:tool"]);
    }

    public function testItemTagsRequireAList(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->itemTags(["tool" => "example:tool"]);
    }

    public function testEnchantableBuildsBothPropertyAndComponentTypes(): void
    {
        $components = ItemComponents::create()
            ->enchantable(EnchantableSlot::MELEE_SPEAR, 13)
            ->toItemData("test:spear", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS);

        self::assertNotNull($components);
        $properties = $components->getCompoundTag(ItemDataKey::ITEM_PROPERTIES);
        self::assertNotNull($properties);
        self::assertSame("melee_spear", $properties->getString(ItemPropertyId::ENCHANTABLE_SLOT));
        self::assertSame(13, $properties->getInt(ItemPropertyId::ENCHANTABLE_VALUE));

        $enchantable = $components->getCompoundTag(ItemComponentId::ENCHANTABLE);
        self::assertNotNull($enchantable);
        self::assertSame("melee_spear", $enchantable->getString(ItemDataKey::SLOT));
        self::assertSame(13, $enchantable->getByte(ItemDataKey::VALUE));
    }

    public function testEnchantablePreservesAZeroValue(): void
    {
        $components = ItemComponents::create()
            ->enchantable(EnchantableSlot::NONE, 0)
            ->toItemData("test:non_enchantable", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS);

        self::assertNotNull($components);
        $properties = $components->getCompoundTag(ItemDataKey::ITEM_PROPERTIES);
        self::assertNotNull($properties);
        self::assertSame(0, $properties->getInt(ItemPropertyId::ENCHANTABLE_VALUE));
        self::assertSame(0, $components->getCompoundTag(ItemComponentId::ENCHANTABLE)?->getByte(ItemDataKey::VALUE));
    }

    public function testEnchantableAcceptsEverySupportedSlot(): void
    {
        $slots = EnchantableSlot::values();
        self::assertCount(25, $slots);
        self::assertSame($slots, array_values(array_unique($slots)));

        foreach ($slots as $slot) {
            self::assertTrue(EnchantableSlot::isSupported($slot));
            ItemComponents::create()->enchantable($slot, 1);
        }
    }

    public function testEnchantableRejectsInvalidSlots(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->enchantable("invalid slot", 1);
    }

    public function testEnchantableRejectsUnsupportedSlot(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Unsupported item enchantable slot 'hammer'. Use a value from EnchantableSlot for Bedrock 1.26.60.");
        ItemComponents::create()->enchantable("hammer", 1);
    }

    public function testEnchantableRejectsValuesOutsideTheByteRange(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->enchantable("melee_spear", 128);
    }

    public function testCooldownBuildsCapturedDataTypes(): void
    {
        $cooldown = ItemComponents::create()
            ->cooldown(category: "spear", duration: 0.85, type: ItemCooldownType::ATTACK)
            ->toItemData("test:spear", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::COOLDOWN);

        self::assertNotNull($cooldown);
        self::assertSame("spear", $cooldown->getString(ItemDataKey::CATEGORY));
        self::assertSame(0.85, $cooldown->getFloat(ItemDataKey::DURATION));
        self::assertSame(ItemCooldownType::ATTACK, $cooldown->getString(ItemDataKey::TYPE));
    }

    public function testCooldownRejectsEmptyCategories(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->cooldown(category: "", duration: 1, type: ItemCooldownType::USE);
    }

    public function testCooldownRejectsEmptyTypes(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->cooldown(category: "spear", duration: 1, type: " ");
    }

    public function testCooldownRejectsNegativeDurations(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->cooldown(category: "spear", duration: -0.1, type: ItemCooldownType::ATTACK);
    }

    public function testCooldownRejectsNonFiniteDurations(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->cooldown(category: "spear", duration: INF, type: ItemCooldownType::ATTACK);
    }

    public function testFireResistantUsesAByteComponent(): void
    {
        $component = ItemComponents::create()
            ->fireResistant()
            ->toItemData("test:fire_resistant", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::FIRE_RESISTANT);

        self::assertNotNull($component);
        self::assertSame(1, $component->getByte(ItemDataKey::VALUE));
    }

    public function testFireResistantPreservesFalse(): void
    {
        $component = ItemComponents::create()
            ->fireResistant(false)
            ->toItemData("test:fire_vulnerable", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::FIRE_RESISTANT);

        self::assertNotNull($component);
        self::assertSame(0, $component->getByte(ItemDataKey::VALUE));
    }

    public function testDisplayNameBuildsAStringComponentValue(): void
    {
        $component = ItemComponents::create()
            ->displayName("item.example_tool.name")
            ->toItemData("test:tool", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::DISPLAY_NAME);

        self::assertNotNull($component);
        self::assertInstanceOf(StringTag::class, $component->getTag(ItemDataKey::VALUE));
        self::assertSame("item.example_tool.name", $component->getString(ItemDataKey::VALUE));
    }

    public function testDisplayNameRejectsAnEmptyValue(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->displayName(" ");
    }

    public function testFuelBuildsAFloatDurationAndPreservesZero(): void
    {
        $component = ItemComponents::create()
            ->fuel(0.0)
            ->toItemData("test:fuel", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::FUEL);

        self::assertNotNull($component);
        self::assertInstanceOf(FloatTag::class, $component->getTag(ItemDataKey::DURATION));
        self::assertSame(0.0, $component->getFloat(ItemDataKey::DURATION));
    }

    public function testFuelRejectsNegativeDuration(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->fuel(-0.1);
    }

    public function testFuelRejectsNonFiniteDuration(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->fuel(INF);
    }

    public function testCompostableBuildsCapturedByteChance(): void
    {
        $component = ItemComponents::create()
            ->compostable(65)
            ->toItemData("test:compostable", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::COMPOSTABLE);

        self::assertNotNull($component);
        self::assertInstanceOf(ByteTag::class, $component->getTag(ItemDataKey::COMPOSTING_CHANCE));
        self::assertSame(65, $component->getByte(ItemDataKey::COMPOSTING_CHANCE));
    }

    public function testCompostableAcceptsMinimumAndMaximumChance(): void
    {
        self::assertSame(
            ItemComponents::MIN_COMPOSTING_CHANCE,
            ItemComponents::create()
                ->compostable(ItemComponents::MIN_COMPOSTING_CHANCE)
                ->toItemData("test:compostable_minimum", 45)
                ->getCompoundTag(ItemDataKey::COMPONENTS)
                ?->getCompoundTag(ItemComponentId::COMPOSTABLE)
                ?->getByte(ItemDataKey::COMPOSTING_CHANCE),
        );
        self::assertSame(
            ItemComponents::MAX_COMPOSTING_CHANCE,
            ItemComponents::create()
                ->compostable(ItemComponents::MAX_COMPOSTING_CHANCE)
                ->toItemData("test:compostable_maximum", 45)
                ->getCompoundTag(ItemDataKey::COMPONENTS)
                ?->getCompoundTag(ItemComponentId::COMPOSTABLE)
                ?->getByte(ItemDataKey::COMPOSTING_CHANCE),
        );
    }

    public function testCompostableRejectsChanceOutsideTheSupportedRange(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->compostable(0);
    }

    public function testDyeableWritesTheCapturedRgbIntList(): void
    {
        $component = ItemComponents::create()
            ->dyeable(Color::fromRGB(0x175882))
            ->toItemData("test:dyeable", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::DYEABLE);

        self::assertNotNull($component);
        $defaultColor = $component->getListTag(ItemDataKey::DEFAULT_COLOR, IntTag::class);
        self::assertNotNull($defaultColor);
        self::assertSame(NBT::TAG_Int, $defaultColor->getTagType());
        self::assertSame([0x17, 0x58, 0x82], $defaultColor->getAllValues());
    }

    public function testPublisherOnUseOnWritesCapturedByteField(): void
    {
        $component = ItemComponents::create()
            ->publisherOnUseOn(autoSucceedOnClient: false)
            ->toItemData("test:publisher_on_use_on", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::PUBLISHER_ON_USE_ON);

        self::assertNotNull($component);
        self::assertInstanceOf(ByteTag::class, $component->getTag(ItemDataKey::AUTO_SUCCEED_ON_CLIENT));
        self::assertSame(0, $component->getByte(ItemDataKey::AUTO_SUCCEED_ON_CLIENT));
    }

    public function testPiercingWeaponWritesCapturedFloatRanges(): void
    {
        $component = ItemComponents::create()
            ->piercingWeapon(
                reach: new ItemFloatRange(min: 2.0, max: 4.5),
                creativeReach: new ItemFloatRange(min: 2.0, max: 7.5),
                hitboxMargin: 0.25,
            )
            ->toItemData("test:piercing_weapon", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::PIERCING_WEAPON);

        self::assertNotNull($component);
        $reach = $component->getCompoundTag(ItemDataKey::REACH);
        $creativeReach = $component->getCompoundTag(ItemDataKey::CREATIVE_REACH);
        self::assertNotNull($reach);
        self::assertNotNull($creativeReach);
        self::assertInstanceOf(FloatTag::class, $reach->getTag(ItemDataKey::MIN));
        self::assertInstanceOf(FloatTag::class, $reach->getTag(ItemDataKey::MAX));
        self::assertInstanceOf(FloatTag::class, $creativeReach->getTag(ItemDataKey::MIN));
        self::assertInstanceOf(FloatTag::class, $creativeReach->getTag(ItemDataKey::MAX));
        self::assertInstanceOf(FloatTag::class, $component->getTag(ItemDataKey::HITBOX_MARGIN));
        self::assertSame(2.0, $reach->getFloat(ItemDataKey::MIN));
        self::assertSame(4.5, $reach->getFloat(ItemDataKey::MAX));
        self::assertSame(2.0, $creativeReach->getFloat(ItemDataKey::MIN));
        self::assertSame(7.5, $creativeReach->getFloat(ItemDataKey::MAX));
        self::assertSame(0.25, $component->getFloat(ItemDataKey::HITBOX_MARGIN));
    }

    public function testPiercingWeaponRejectsNegativeHitboxMargin(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->piercingWeapon(
            reach: new ItemFloatRange(min: 2.0, max: 4.5),
            creativeReach: new ItemFloatRange(min: 2.0, max: 7.5),
            hitboxMargin: -0.25,
        );
    }

    public function testItemFloatRangeRejectsAnInvertedRange(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new ItemFloatRange(min: 4.5, max: 2.0);
    }

    public function testKineticWeaponWritesCapturedNestedSpearData(): void
    {
        $component = ItemComponents::create()
            ->kineticWeapon(new KineticWeaponComponent(
                reach: new ItemFloatRange(min: 2.0, max: 4.5),
                damageConditions: new KineticWeaponConditions(maxDuration: 175, minRelativeSpeed: 4.6, minSpeed: 0.0),
                damageModifier: 0.0,
                dismountConditions: new KineticWeaponConditions(maxDuration: 50, minRelativeSpeed: 0.0, minSpeed: 9.0),
                hitboxMargin: 0.25,
                knockbackConditions: new KineticWeaponConditions(maxDuration: 110, minRelativeSpeed: 0.0, minSpeed: 5.1),
                creativeReach: new ItemFloatRange(min: 2.0, max: 7.5),
                damageMultiplier: 1.2,
                delay: 8,
            ))
            ->toItemData("test:kinetic_weapon", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::KINETIC_WEAPON)
            ?->getCompoundTag(ItemComponentId::KINETIC_WEAPON);

        self::assertNotNull($component);
        self::assertInstanceOf(FloatTag::class, $component->getCompoundTag(ItemDataKey::REACH)?->getTag(ItemDataKey::MIN));
        self::assertInstanceOf(ShortTag::class, $component->getCompoundTag(ItemDataKey::DAMAGE_CONDITIONS)?->getTag(ItemDataKey::MAX_DURATION));
        self::assertInstanceOf(FloatTag::class, $component->getCompoundTag(ItemDataKey::DAMAGE_CONDITIONS)->getTag(ItemDataKey::MIN_RELATIVE_SPEED));
        self::assertInstanceOf(FloatTag::class, $component->getCompoundTag(ItemDataKey::DAMAGE_CONDITIONS)->getTag(ItemDataKey::MIN_SPEED));
        self::assertInstanceOf(FloatTag::class, $component->getTag(ItemDataKey::DAMAGE_MODIFIER));
        self::assertInstanceOf(ShortTag::class, $component->getCompoundTag(ItemDataKey::DISMOUNT_CONDITIONS)?->getTag(ItemDataKey::MAX_DURATION));
        self::assertInstanceOf(FloatTag::class, $component->getTag(ItemDataKey::HITBOX_MARGIN));
        self::assertInstanceOf(ShortTag::class, $component->getCompoundTag(ItemDataKey::KNOCKBACK_CONDITIONS)?->getTag(ItemDataKey::MAX_DURATION));
        self::assertInstanceOf(FloatTag::class, $component->getCompoundTag(ItemDataKey::CREATIVE_REACH)?->getTag(ItemDataKey::MAX));
        self::assertInstanceOf(FloatTag::class, $component->getTag(ItemDataKey::DAMAGE_MULTIPLIER));
        self::assertInstanceOf(ShortTag::class, $component->getTag(ItemDataKey::DELAY));
    }

    public function testKineticWeaponConditionsRejectDurationOutsideShortTagRange(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new KineticWeaponConditions(maxDuration: 32768, minRelativeSpeed: 0.0, minSpeed: 0.0);
    }

    public function testCameraWritesCapturedFloatFields(): void
    {
        $component = ItemComponents::create()
            ->camera(new CameraComponent(
                blackBarsDuration: 0.2,
                blackBarsScreenRatio: 0.08,
                pictureDuration: 1.0,
                shutterDuration: 0.2,
                shutterScreenRatio: 0.5,
                slideAwayDuration: 0.2,
            ))
            ->toItemData("test:camera", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::CAMERA);

        self::assertNotNull($component);
        foreach ([
            ItemDataKey::BLACK_BARS_DURATION,
            ItemDataKey::BLACK_BARS_SCREEN_RATIO,
            ItemDataKey::PICTURE_DURATION,
            ItemDataKey::SHUTTER_DURATION,
            ItemDataKey::SHUTTER_SCREEN_RATIO,
            ItemDataKey::SLIDE_AWAY_DURATION,
        ] as $key) {
            self::assertInstanceOf(FloatTag::class, $component->getTag($key));
        }
        self::assertSame(1.0, $component->getFloat(ItemDataKey::PICTURE_DURATION));
        self::assertSame(0.08, $component->getFloat(ItemDataKey::BLACK_BARS_SCREEN_RATIO));
    }

    public function testCameraRejectsNonFiniteValues(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new CameraComponent(
            blackBarsDuration: INF,
            blackBarsScreenRatio: 0.08,
            pictureDuration: 1.0,
            shutterDuration: 0.2,
            shutterScreenRatio: 0.5,
            slideAwayDuration: 0.2,
        );
    }

    public function testBlockReferenceWritesCapturedStringIdentifier(): void
    {
        $component = ItemComponents::create()
            ->blockReference("test:camera_block")
            ->toItemData("test:camera_item", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getTag(ItemComponentId::BLOCK);

        self::assertInstanceOf(StringTag::class, $component);
        self::assertSame("test:camera_block", $component->getValue());
    }

    public function testBlockReferenceRejectsInvalidIdentifier(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->blockReference("invalid block");
    }

    public function testUseModifiersWritesOptionalCapturedFields(): void
    {
        $data = ItemComponents::create()
            ->useModifiers(
                duration: 72000.0,
                movementModifier: 1.0,
                emitVibrations: false,
                startSound: "item.netherite_spear.use",
                startUsing: "always",
            )
            ->toItemData("test:use_modifiers", 45);
        $component = $data->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::USE_MODIFIERS);

        self::assertNotNull($component);
        self::assertInstanceOf(FloatTag::class, $component->getTag(ItemDataKey::USE_DURATION));
        self::assertInstanceOf(FloatTag::class, $component->getTag(ItemDataKey::MOVEMENT_MODIFIER));
        self::assertInstanceOf(ByteTag::class, $component->getTag(ItemDataKey::EMIT_VIBRATIONS));
        self::assertInstanceOf(StringTag::class, $component->getTag(ItemDataKey::START_SOUND));
        self::assertInstanceOf(StringTag::class, $component->getTag(ItemDataKey::START_USING));
        self::assertSame(0, $component->getByte(ItemDataKey::EMIT_VIBRATIONS));
        self::assertSame("item.netherite_spear.use", $component->getString(ItemDataKey::START_SOUND));
        self::assertSame("always", $component->getString(ItemDataKey::START_USING));
        self::assertSame(1_440_000, $data->getCompoundTag(ItemDataKey::COMPONENTS)?->getCompoundTag(ItemDataKey::ITEM_PROPERTIES)?->getInt(ItemPropertyId::USE_DURATION));
    }

    public function testUseModifiersLeavesOptionalCapturedFieldsUnsetByDefault(): void
    {
        $component = ItemComponents::create()
            ->useModifiers(duration: 2.0)
            ->toItemData("test:basic_use_modifiers", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::USE_MODIFIERS);

        self::assertNotNull($component);
        self::assertNull($component->getTag(ItemDataKey::EMIT_VIBRATIONS));
        self::assertNull($component->getTag(ItemDataKey::START_SOUND));
        self::assertNull($component->getTag(ItemDataKey::START_USING));
    }

    public function testUseModifiersRejectsDurationOutsideSignedIntTagRange(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Item use duration in ticks must fit a signed NBT IntTag");
        ItemComponents::create()->useModifiers(duration: 107374182.4);
    }

    public function testUseModifiersPreservesTruncationWhenConvertedTicksFitIntTagRange(): void
    {
        $data = ItemComponents::create()
            ->useModifiers(duration: 107374182.375)
            ->toItemData("test:max_use_duration", 45);

        self::assertSame(
            2147483647,
            $data->getCompoundTag(ItemDataKey::COMPONENTS)
                ?->getCompoundTag(ItemDataKey::ITEM_PROPERTIES)
                ?->getInt(ItemPropertyId::USE_DURATION),
        );
    }

    public function testProjectileBuildsCapturedStringAndFloatFields(): void
    {
        $component = ItemComponents::create()
            ->projectile(ProjectileEntityId::ARROW, minimumCriticalPower: 1.0)
            ->toItemData("test:projectile", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::PROJECTILE);

        self::assertNotNull($component);
        self::assertInstanceOf(FloatTag::class, $component->getTag(ItemDataKey::MINIMUM_CRITICAL_POWER));
        self::assertInstanceOf(StringTag::class, $component->getTag(ItemDataKey::PROJECTILE_ENTITY));
        self::assertSame(1.0, $component->getFloat(ItemDataKey::MINIMUM_CRITICAL_POWER));
        self::assertSame(ProjectileEntityId::ARROW, $component->getString(ItemDataKey::PROJECTILE_ENTITY));
    }

    public function testProjectilePreservesCapturedNegativeCriticalPower(): void
    {
        $component = ItemComponents::create()
            ->projectile(ProjectileEntityId::SNOWBALL, minimumCriticalPower: -1.0)
            ->toItemData("test:snowball", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::PROJECTILE);

        self::assertNotNull($component);
        self::assertSame(-1.0, $component->getFloat(ItemDataKey::MINIMUM_CRITICAL_POWER));
    }

    public function testProjectileRejectsAnEmptyEntityValue(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->projectile(" ", 1.0);
    }

    public function testProjectileRejectsNonFiniteCriticalPower(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->projectile(ProjectileEntityId::ARROW, INF);
    }

    public function testRecordBuildsCapturedDataTypesWithoutTruncatingSignal(): void
    {
        $component = ItemComponents::create()
            ->record(comparatorSignal: 15, duration: 71.0, soundEvent: "record.11")
            ->toItemData("test:record", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::RECORD);

        self::assertNotNull($component);
        self::assertInstanceOf(IntTag::class, $component->getTag(ItemDataKey::COMPARATOR_SIGNAL));
        self::assertInstanceOf(FloatTag::class, $component->getTag(ItemDataKey::DURATION));
        self::assertInstanceOf(StringTag::class, $component->getTag(ItemDataKey::SOUND_EVENT));
        self::assertSame(15, $component->getInt(ItemDataKey::COMPARATOR_SIGNAL));
        self::assertSame(71.0, $component->getFloat(ItemDataKey::DURATION));
        self::assertSame("record.11", $component->getString(ItemDataKey::SOUND_EVENT));
    }

    public function testRecordRejectsNegativeDuration(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->record(1, -0.1, "record.example");
    }

    public function testRecordRejectsNonFiniteDuration(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->record(1, INF, "record.example");
    }

    public function testRecordRejectsAnEmptySoundEvent(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->record(1, 1.0, " ");
    }

    public function testSwingDurationBuildsCapturedFloatValueAndPreservesZero(): void
    {
        $component = ItemComponents::create()
            ->swingDuration(0.0)
            ->toItemData("test:swing_duration", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::SWING_DURATION);

        self::assertNotNull($component);
        self::assertInstanceOf(FloatTag::class, $component->getTag(ItemDataKey::VALUE));
        self::assertSame(0.0, $component->getFloat(ItemDataKey::VALUE));
    }

    public function testSwingDurationRejectsNegativeValues(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->swingDuration(-0.1);
    }

    public function testSwingSoundsBuildsCapturedStringFields(): void
    {
        $component = ItemComponents::create()
            ->swingSounds("item.example.attack_hit", "item.example.attack_miss")
            ->toItemData("test:swing_sounds", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::SWING_SOUNDS);

        self::assertNotNull($component);
        self::assertInstanceOf(StringTag::class, $component->getTag(ItemDataKey::ATTACK_HIT));
        self::assertInstanceOf(StringTag::class, $component->getTag(ItemDataKey::ATTACK_MISS));
        self::assertSame("item.example.attack_hit", $component->getString(ItemDataKey::ATTACK_HIT));
        self::assertSame("item.example.attack_miss", $component->getString(ItemDataKey::ATTACK_MISS));
    }

    public function testSwingSoundsRejectsAnEmptyEvent(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->swingSounds("item.example.attack_hit", " ");
    }

    public function testBundleInteractionBuildsCapturedIntegerSlotCount(): void
    {
        $component = ItemComponents::create()
            ->bundleInteraction(12)
            ->toItemData("test:bundle", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::BUNDLE_INTERACTION);

        self::assertNotNull($component);
        self::assertInstanceOf(IntTag::class, $component->getTag(ItemDataKey::NUM_VIEWABLE_SLOTS));
        self::assertSame(12, $component->getInt(ItemDataKey::NUM_VIEWABLE_SLOTS));
    }

    public function testBundleInteractionRejectsNegativeSlotCounts(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->bundleInteraction(-1);
    }

    public function testStorageWeightLimitBuildsCapturedIntegerAndPreservesZero(): void
    {
        $component = ItemComponents::create()
            ->storageWeightLimit(0)
            ->toItemData("test:bundle", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::STORAGE_WEIGHT_LIMIT);

        self::assertNotNull($component);
        self::assertInstanceOf(IntTag::class, $component->getTag(ItemDataKey::MAX_WEIGHT_LIMIT));
        self::assertSame(0, $component->getInt(ItemDataKey::MAX_WEIGHT_LIMIT));
    }

    public function testStorageWeightLimitRejectsNegativeValues(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->storageWeightLimit(-1);
    }

    public function testStorageWeightModifierBuildsCapturedInteger(): void
    {
        $component = ItemComponents::create()
            ->storageWeightModifier(4)
            ->toItemData("test:bundle", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::STORAGE_WEIGHT_MODIFIER);

        self::assertNotNull($component);
        self::assertInstanceOf(IntTag::class, $component->getTag(ItemDataKey::WEIGHT_IN_STORAGE_ITEM));
        self::assertSame(4, $component->getInt(ItemDataKey::WEIGHT_IN_STORAGE_ITEM));
    }

    public function testStorageWeightModifierRejectsNegativeValues(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->storageWeightModifier(-1);
    }

    public function testBlockPlacerBuildsCapturedFieldsAndEmptyUseOnList(): void
    {
        $component = ItemComponents::create()
            ->blockPlacer("test:custom_block")
            ->toItemData("test:custom_block", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::BLOCK_PLACER);

        self::assertNotNull($component);
        self::assertSame(0, $component->getByte(ItemDataKey::ALIGNED_PLACEMENT));
        self::assertSame("test:custom_block", $component->getString(ItemDataKey::BLOCK));
        self::assertSame(1, $component->getByte(ItemDataKey::CAN_USE_BLOCK_AS_ICON));
        self::assertSame(0, $component->getByte(ItemDataKey::REPLACE_BLOCK_ITEM));
        $useOn = $component->getListTag(ItemDataKey::USE_ON);
        self::assertNotNull($useOn);
        self::assertSame(NBT::TAG_End, $useOn->getTagType());
        self::assertSame([], $useOn->getAllValues());
    }

    public function testBlockPlacerBuildsCapturedNonEmptyUseOnDescriptors(): void
    {
        $component = ItemComponents::create()
            ->blockPlacer("test:custom_block", useOn: ["minecraft:stone", "minecraft:iron_block"])
            ->toItemData("test:custom_block", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::BLOCK_PLACER);

        self::assertNotNull($component);
        $useOn = $component->getListTag(ItemDataKey::USE_ON, CompoundTag::class);
        self::assertNotNull($useOn);
        self::assertSame(NBT::TAG_Compound, $useOn->getTagType());
        self::assertCount(2, $useOn);

        $first = $useOn->get(0);
        self::assertSame("minecraft:stone", $first->getString(ItemDataKey::NAME));
        self::assertSame([], $first->getCompoundTag(ItemDataKey::STATES)?->getValue());
        self::assertSame("", $first->getString(ItemDataKey::TAGS));

        $second = $useOn->get(1);
        self::assertSame("minecraft:iron_block", $second->getString(ItemDataKey::NAME));
        self::assertSame([], $second->getCompoundTag(ItemDataKey::STATES)?->getValue());
        self::assertSame("", $second->getString(ItemDataKey::TAGS));
    }

    public function testBlockPlacerBuildsTypedStateAndTagFilters(): void
    {
        $component = ItemComponents::create()
            ->blockPlacer("test:custom_block", useOn: [
                BlockPlacerTarget::withStates("minecraft:granite", [
                    "stone_type" => ItemComponentsTestStoneType::GRANITE,
                    "snowy" => false,
                    "variant" => "smooth",
                ]),
                BlockPlacerTarget::matchingTags("q.any_tag('stone')"),
            ])
            ->toItemData("test:custom_block", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::BLOCK_PLACER);

        self::assertNotNull($component);
        $useOn = $component->getListTag(ItemDataKey::USE_ON, CompoundTag::class);
        self::assertNotNull($useOn);
        self::assertSame(NBT::TAG_Compound, $useOn->getTagType());
        self::assertCount(2, $useOn);

        $stateTarget = $useOn->get(0);
        self::assertSame("minecraft:granite", $stateTarget->getString(ItemDataKey::NAME));
        $states = $stateTarget->getCompoundTag(ItemDataKey::STATES);
        self::assertNotNull($states);
        self::assertInstanceOf(IntTag::class, $states->getTag("stone_type"));
        self::assertSame(0, $states->getInt("stone_type"));
        self::assertInstanceOf(ByteTag::class, $states->getTag("snowy"));
        self::assertSame(0, $states->getByte("snowy"));
        self::assertInstanceOf(StringTag::class, $states->getTag("variant"));
        self::assertSame("smooth", $states->getString("variant"));
        self::assertSame("", $stateTarget->getString(ItemDataKey::TAGS));

        $tagTarget = $useOn->get(1);
        self::assertSame("", $tagTarget->getString(ItemDataKey::NAME));
        self::assertSame([], $tagTarget->getCompoundTag(ItemDataKey::STATES)?->getValue());
        self::assertSame("q.any_tag('stone')", $tagTarget->getString(ItemDataKey::TAGS));
    }

    public function testBlockPlacerStateFilterRejectsEmptyAndUnrepresentableValues(): void
    {
        try {
            BlockPlacerTarget::withStates("minecraft:stone", []);
            self::fail("Expected an empty block state filter to be rejected");
        } catch (InvalidArgumentException $exception) {
            self::assertStringContainsString("at least one state", $exception->getMessage());
        }

        try {
            BlockPlacerTarget::withStates("minecraft:stone", ["stone_type" => 2147483648]);
            self::fail("Expected an out-of-range NBT integer to be rejected");
        } catch (InvalidArgumentException $exception) {
            self::assertStringContainsString("IntTag", $exception->getMessage());
        }

        $this->expectException(InvalidArgumentException::class);
        $this->withBlockPlacerStatesUnchecked(["stone_type" => 0.5]);
    }

    public function testBlockPlacerTagFilterRejectsEmptyExpression(): void
    {
        $this->expectException(InvalidArgumentException::class);
        BlockPlacerTarget::matchingTags("  ");
    }

    public function testBlockPlacerRejectsNonListUseOnTargets(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->withBlockPlacerTargetsUnchecked(["target" => "minecraft:stone"]);
    }

    public function testBlockPlacerRejectsInvalidUseOnIdentifier(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->blockPlacer("test:custom_block", useOn: ["not-an-identifier"]);
    }

    public function testBlockPlacerRejectsNonStringUseOnTarget(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->withBlockPlacerTargetsUnchecked([false]);
    }

    public function testBlockPlacerReplaceItemRequiresMatchingIdentifier(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()
            ->blockPlacer("test:custom_block", replaceBlockItem: true)
            ->toItemData("test:custom_item", 45);
    }

    public function testBlockPlacerReplaceItemAcceptsMatchingIdentifier(): void
    {
        $data = ItemComponents::create()
            ->blockPlacer("test:custom_block", replaceBlockItem: true)
            ->toItemData("test:custom_block", 45);

        self::assertSame("test:custom_block", $data->getString(ItemDataKey::NAME));
    }

    public function testBlockPlacerRejectsInvalidBlockIdentifier(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->blockPlacer("not-an-identifier");
    }

    public function testStorageItemBuildsCapturedFilterAndSlotTypes(): void
    {
        $component = ItemComponents::create()
            ->storageItem(
                maxSlots: 64,
                allowNestedStorageItems: true,
                allowedItems: ["minecraft:stone", "minecraft:iron_ingot"],
                bannedItems: ["minecraft:shulker_box", "minecraft:undyed_shulker_box"],
            )
            ->toItemData("test:bundle", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::STORAGE_ITEM);

        self::assertNotNull($component);
        self::assertSame(1, $component->getByte(ItemDataKey::ALLOW_NESTED_STORAGE_ITEMS));
        self::assertSame(64, $component->getInt(ItemDataKey::MAX_SLOTS));
        $allowedItems = $component->getListTag(ItemDataKey::ALLOWED_ITEMS, CompoundTag::class);
        self::assertNotNull($allowedItems);
        self::assertSame(NBT::TAG_Compound, $allowedItems->getTagType());
        self::assertSame("minecraft:stone", $allowedItems->get(0)->getString(ItemDataKey::NAME));
        self::assertSame("minecraft:iron_ingot", $allowedItems->get(1)->getString(ItemDataKey::NAME));
        $bannedItems = $component->getListTag(ItemDataKey::BANNED_ITEMS, CompoundTag::class);
        self::assertNotNull($bannedItems);
        self::assertSame(NBT::TAG_Compound, $bannedItems->getTagType());
        self::assertSame("minecraft:shulker_box", $bannedItems->get(0)->getString(ItemDataKey::NAME));
        self::assertSame("minecraft:undyed_shulker_box", $bannedItems->get(1)->getString(ItemDataKey::NAME));
    }

    public function testStorageItemPreservesFalseAndEmptyLimits(): void
    {
        $component = ItemComponents::create()
            ->storageItem(maxSlots: 0, allowNestedStorageItems: false)
            ->toItemData("test:empty_storage", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::STORAGE_ITEM);

        self::assertNotNull($component);
        self::assertSame(0, $component->getByte(ItemDataKey::ALLOW_NESTED_STORAGE_ITEMS));
        self::assertSame(0, $component->getInt(ItemDataKey::MAX_SLOTS));
    }

    public function testStorageItemRejectsNegativeSlots(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->storageItem(maxSlots: -1, allowNestedStorageItems: false);
    }

    public function testStorageItemRejectsDuplicateFilters(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->storageItem(
            maxSlots: 1,
            allowNestedStorageItems: false,
            allowedItems: ["minecraft:stone", "minecraft:stone"],
        );
    }

    public function testRepairableBuildsCapturedItemNameAndQueryFields(): void
    {
        $component = ItemComponents::create()
            ->repairable(RepairItem::forItem("minecraft:copper_ingot", RepairAmountQuery::QUARTER_MAX_DURABILITY))
            ->toItemData("test:copper_spear", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::REPAIRABLE);

        self::assertNotNull($component);
        $repairItems = $component->getListTag(ItemDataKey::REPAIR_ITEMS, CompoundTag::class);
        self::assertNotNull($repairItems);
        self::assertSame(1, $repairItems->count());
        $repairItem = $repairItems->get(0);
        self::assertInstanceOf(CompoundTag::class, $repairItem);
        self::assertSame(RepairAmountQuery::QUARTER_MAX_DURABILITY, $repairItem->getString(ItemDataKey::REPAIR_AMOUNT));
        $items = $repairItem->getListTag(ItemDataKey::ITEMS, CompoundTag::class);
        self::assertNotNull($items);
        self::assertSame("minecraft:copper_ingot", $items->get(0)->getString(ItemDataKey::NAME));
    }

    public function testRepairItemRejectsAnEmptyItemList(): void
    {
        $this->expectException(InvalidArgumentException::class);
        RepairItem::forItems([], RepairAmountQuery::REMAINING_DURABILITY);
    }

    public function testRepairItemRejectsAnEmptyQuery(): void
    {
        $this->expectException(InvalidArgumentException::class);
        RepairItem::forItem("minecraft:copper_ingot", " ");
    }

    public function testRepairableRequiresAtLeastOneEntry(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->repairable();
    }

    public function testSeedBuildsCapturedFieldTypesAndPreservesEmptyBlockList(): void
    {
        $component = ItemComponents::create()
            ->seed(
                cropResult: "minecraft:carrots",
                plantAt: [],
                plantAtFace: SeedPlantingFace::UP,
                plantAtAnySolidSurface: true,
            )
            ->toItemData("test:carrot_seed", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::SEED);

        self::assertNotNull($component);
        self::assertInstanceOf(StringTag::class, $component->getTag(ItemDataKey::CROP_RESULT));
        $plantAt = $component->getListTag(ItemDataKey::PLANT_AT);
        self::assertNotNull($plantAt);
        self::assertInstanceOf(ListTag::class, $plantAt);
        self::assertSame(NBT::TAG_String, $plantAt->getTagType());
        self::assertSame([], $plantAt->getAllValues());
        self::assertInstanceOf(ByteTag::class, $component->getTag(ItemDataKey::PLANT_AT_ANY_SOLID_SURFACE));
        self::assertSame(1, $component->getByte(ItemDataKey::PLANT_AT_ANY_SOLID_SURFACE));
        self::assertSame("up", $component->getString(ItemDataKey::PLANT_AT_FACE));
    }

    public function testSeedSerializesPlantingBlocksAsStringTags(): void
    {
        $plantAt = ItemComponents::create()
            ->seed("minecraft:carrots", ["minecraft:farmland"])
            ->toItemData("test:carrot_seed", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::SEED)
            ?->getListTag(ItemDataKey::PLANT_AT, StringTag::class);

        self::assertNotNull($plantAt);
        self::assertSame(["minecraft:farmland"], $plantAt->getAllValues());
    }

    public function testSeedRejectsInvalidBlockNames(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->seed("minecraft:carrots", ["not-an-identifier"]);
    }

    public function testWearableDefaultsToOneItemPerStack(): void
    {
        $data = ItemComponents::create()
            ->wearable(WearableSlot::ARMOR_HEAD)
            ->toItemData("test:helmet", 45);
        $components = $data->getCompoundTag("components");
        $properties = $components?->getCompoundTag("item_properties");

        self::assertNotNull($components);
        self::assertSame(1, $properties?->getInt("max_stack_size"));
        self::assertSame(1, $components->getCompoundTag("minecraft:max_stack_size")?->getByte("value"));
        self::assertSame("slot.armor.head", $components->getCompoundTag("minecraft:wearable")?->getString("slot"));
    }

    public function testItemDataDefaultsToTheNativeMaxStackSize(): void
    {
        $data = ItemComponents::create()
            ->food(nutrition: 4, saturationModifier: 0.6)
            ->toItemData("test:food", 45, nativeMaxStackSize: 16);
        $components = $data->getCompoundTag("components");

        self::assertNotNull($components);
        $properties = $components->getCompoundTag("item_properties");
        self::assertNotNull($properties);
        self::assertSame(16, $properties->getInt("max_stack_size"));
        self::assertSame(16, $components->getCompoundTag("minecraft:max_stack_size")?->getByte("value"));
        self::assertSame(1, $properties->getByte("can_destroy_in_creative"));
        self::assertSame(1, $components->getCompoundTag("minecraft:can_destroy_in_creative")?->getByte("value"));
    }

    public function testHandEquippedAndGlintUseTheirBedrockNetworkLayouts(): void
    {
        $components = ItemComponents::create()
            ->handEquipped()
            ->glint()
            ->toItemData("test:tool", 45)
            ->getCompoundTag("components");
        self::assertNotNull($components);
        $properties = $components->getCompoundTag("item_properties");
        self::assertNotNull($properties);

        self::assertSame(1, $properties->getByte("hand_equipped"));
        self::assertSame(1, $properties->getByte("foil"));
        self::assertSame(1, $components->getCompoundTag(ItemComponentId::HAND_EQUIPPED)?->getByte(ItemDataKey::VALUE));
        self::assertSame(1, $components->getCompoundTag("minecraft:glint")?->getByte("value"));
    }

    public function testHandEquippedPreservesFalseInBothRegistryLocations(): void
    {
        $components = ItemComponents::create()
            ->handEquipped(false)
            ->toItemData("test:non_hand_equipped", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS);

        self::assertNotNull($components);
        self::assertSame(0, $components->getCompoundTag(ItemDataKey::ITEM_PROPERTIES)?->getByte(ItemPropertyId::HAND_EQUIPPED));
        self::assertSame(0, $components->getCompoundTag(ItemComponentId::HAND_EQUIPPED)?->getByte(ItemDataKey::VALUE));
    }

    public function testItemDataRejectsAStackSizeAboveTheNativeItemMaximum(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()
            ->maxStackSize(16)
            ->toItemData("test:tool", 45, nativeMaxStackSize: 1);
    }

    public function testItemDataAllowsAStackSizeBelowTheNativeItemMaximum(): void
    {
        $properties = ItemComponents::create()
            ->maxStackSize(1)
            ->toItemData("test:key", 45, nativeMaxStackSize: 64)
            ->getCompoundTag("components")
            ?->getCompoundTag("item_properties");

        self::assertSame(1, $properties?->getInt("max_stack_size"));
    }

    public function testRawNetworkStackComponentIsValidatedAndNormalized(): void
    {
        $components = ItemComponents::create()
            ->component("minecraft:max_stack_size", CompoundTag::create()->setTag("value", new ByteTag(1)))
            ->toItemData("test:key", 45, nativeMaxStackSize: 64)
            ->getCompoundTag("components");

        self::assertNotNull($components);
        self::assertSame(1, $components->getCompoundTag("item_properties")?->getInt("max_stack_size"));
        self::assertSame(1, $components->getCompoundTag("minecraft:max_stack_size")?->getByte("value"));
    }

    public function testRawNetworkStackComponentMustMatchTheProperty(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()
            ->maxStackSize(16)
            ->component("minecraft:max_stack_size", CompoundTag::create()->setTag("value", new ByteTag(32)))
            ->toItemData("test:key", 45, nativeMaxStackSize: 64);
    }

    public function testItemPropertyAcceptsUnnamespacedBedrockNetworkKeys(): void
    {
        $components = ItemComponents::create()
            ->itemProperty("custom_property", new \pocketmine\nbt\tag\StringTag("value"))
            ->toItemData("test:item", 45)
            ->getCompoundTag("components");

        self::assertNotNull($components);
        self::assertSame("value", $components->getCompoundTag("item_properties")?->getString("custom_property"));
    }

    public function testItemDataIncludesCreativeCategoryAndGroupProperties(): void
    {
        $categories = [
            [CreativeCategory::CONSTRUCTION, CreativeContentPacket::CATEGORY_CONSTRUCTION],
            [CreativeCategory::NATURE, CreativeContentPacket::CATEGORY_NATURE],
            [CreativeCategory::EQUIPMENT, CreativeContentPacket::CATEGORY_EQUIPMENT],
            [CreativeCategory::ITEMS, CreativeContentPacket::CATEGORY_ITEMS],
        ];
        foreach ($categories as [$category, $bedrockCategory]) {
            $data = ItemComponents::create()
                ->icon("test:item")
                ->toItemData(
                    "test:item",
                    45,
                    creativeInfo: new CreativeInventoryInfo($category, "itemGroup.name.pickaxe"),
                );
            $properties = $data->getCompoundTag("components")?->getCompoundTag("item_properties");

            self::assertNotNull($properties);
            self::assertSame($bedrockCategory, $properties->getInt("creative_category"));
            self::assertSame("itemGroup.name.pickaxe", $properties->getString("creative_group"));
            self::assertSame("test:item", $properties->getCompoundTag("minecraft:icon")?->getCompoundTag("textures")?->getString("default"));
        }
    }

    public function testItemDataUsesNoCreativeGroupWhenNoneIsConfigured(): void
    {
        $properties = ItemComponents::create()
            ->toItemData(
                "test:item",
                45,
                creativeInfo: new CreativeInventoryInfo(CreativeCategory::ITEMS),
            )
            ->getCompoundTag("components")
            ?->getCompoundTag("item_properties");

        self::assertNotNull($properties);
        self::assertSame(CreativeContentPacket::CATEGORY_ITEMS, $properties->getInt("creative_category"));
        self::assertSame("none", $properties->getString("creative_group"));
    }

    public function testTypedToolHelpersBuildExpectedBedrockTags(): void
    {
        $data = ItemComponents::create()
            ->attackDamage(7)
            ->canDestroyInCreative(false)
            ->throwable(
                doSwingAnimation: true,
                launchPowerScale: 1.5,
                maxDrawDuration: 2.0,
                maxLaunchPower: 1.5,
                minDrawDuration: 0.25,
                scalePowerByDrawDuration: true,
            )
            ->maxDurability(130, damageChanceMin: 100, damageChanceMax: 100)
            ->digger(new DiggerComponent(
                destroySpeeds: [
                    DiggerDestroySpeed::forBlock("minecraft:stone", 12),
                    DiggerDestroySpeed::matchingTags(["stone", "metal"], 8),
                ],
                useEfficiency: true,
            ))
            ->toItemData("test:tool", 45);

        $components = $data->getCompoundTag("components");
        self::assertNotNull($components);
        $properties = $components->getCompoundTag("item_properties");
        self::assertNotNull($properties);
        self::assertSame(7, $properties->getInt("damage"));
        self::assertSame(7, $components->getCompoundTag("minecraft:damage")?->getShort("value"));
        self::assertSame(0, $properties->getByte("can_destroy_in_creative"));
        self::assertSame(0, $components->getCompoundTag("minecraft:can_destroy_in_creative")?->getByte("value"));
        self::assertSame(1, $components->getCompoundTag("minecraft:throwable")?->getByte("do_swing_animation"));
        $throwable = $components->getCompoundTag("minecraft:throwable");
        self::assertSame(1.5, $throwable->getFloat("launch_power_scale"));
        self::assertSame(2.0, $throwable->getFloat("max_draw_duration"));
        self::assertSame(1.5, $throwable->getFloat("max_launch_power"));
        self::assertSame(0.25, $throwable->getFloat("min_draw_duration"));
        self::assertSame(1, $throwable->getByte("scale_power_by_draw_duration"));

        $durability = $components->getCompoundTag("minecraft:durability");
        self::assertNotNull($durability);
        self::assertSame(130, $durability->getInt("max_durability"));
        $damageChance = $durability->getCompoundTag("damage_chance");
        self::assertNotNull($damageChance);
        self::assertSame(100, $damageChance->getInt("min"));
        self::assertSame(100, $damageChance->getInt("max"));

        $digger = $components->getCompoundTag("minecraft:digger");
        self::assertNotNull($digger);
        self::assertSame(1, $digger->getByte("use_efficiency"));
        $destroySpeeds = $digger->getListTag("destroy_speeds");
        self::assertNotNull($destroySpeeds);
        $entries = $destroySpeeds->getValue();
        self::assertCount(2, $entries);
        self::assertInstanceOf(CompoundTag::class, $entries[0]);
        self::assertSame("minecraft:stone", $entries[0]->getString("block"));
        self::assertSame(12, $entries[0]->getInt("speed"));
        self::assertInstanceOf(CompoundTag::class, $entries[1]);
        self::assertSame(
            "query.any_tag('stone', 'metal')",
            $entries[1]->getCompoundTag("block")?->getString("tags"),
        );
        self::assertSame(8, $entries[1]->getInt("speed"));
    }

    public function testMaximumDurabilityKeepsItsSimpleDefaultShape(): void
    {
        $durability = ItemComponents::create()
            ->maxDurability(250)
            ->toItemData("test:tool", 46)
            ->getCompoundTag("components")
            ?->getCompoundTag("minecraft:durability");

        self::assertNotNull($durability);
        self::assertSame(250, $durability->getInt("max_durability"));
        self::assertNull($durability->getTag("damage_chance"));
    }

    public function testTypedIntegerFieldsRejectValuesOutsideSignedNbtIntRange(): void
    {
        $builders = [
            "frame count" => static fn() => ItemComponents::create()->frameCount(PHP_INT_MAX),
            "bundle viewable slots" => static fn() => ItemComponents::create()->bundleInteraction(PHP_INT_MAX),
            "storage weight limit" => static fn() => ItemComponents::create()->storageWeightLimit(PHP_INT_MAX),
            "storage weight modifier" => static fn() => ItemComponents::create()->storageWeightModifier(PHP_INT_MAX),
            "storage slot count" => static fn() => ItemComponents::create()->storageItem(PHP_INT_MAX, false),
            "maximum durability" => static fn() => ItemComponents::create()->maxDurability(PHP_INT_MAX),
            "record comparator signal" => static fn() => ItemComponents::create()->record(PHP_INT_MIN, 0, "test:record"),
            "wearable protection" => static fn() => ItemComponents::create()->wearable(WearableSlot::ARMOR_HEAD, PHP_INT_MAX),
            "food nutrition" => static fn() => ItemComponents::create()->food(PHP_INT_MAX, 0.5),
        ];

        foreach ($builders as $field => $build) {
            try {
                $build();
            } catch (InvalidArgumentException $exception) {
                self::assertStringContainsString("must fit a signed NBT IntTag", $exception->getMessage(), $field);
                continue;
            }

            self::fail("Item $field accepted a value outside the signed NBT IntTag range");
        }
    }

    public function testDamageChanceRangeRequiresBothOrderedPercentageBounds(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->maxDurability(10, damageChanceMin: 80);
    }

    public function testDiggerRequiresAtLeastOneDestroySpeed(): void
    {
        $this->expectException(InvalidArgumentException::class);
        self::assertInstanceOf(DiggerComponent::class, new DiggerComponent([]));
    }

    public function testDiggerRejectsValuesOutsideItsTypedList(): void
    {
        $this->expectException(InvalidArgumentException::class);
        self::assertInstanceOf(DiggerComponent::class, new DiggerComponent(["minecraft:stone"]));
    }

    public function testDiggerTagFactoryBuildsMolangQueryFromTypedTags(): void
    {
        $tagQuery = DiggerDestroySpeed::matchingTags(["stone", "metal"], 8)
            ->toTag()
            ->getCompoundTag("block")
            ?->getString("tags");

        self::assertSame("query.any_tag('stone', 'metal')", $tagQuery);
    }

    public function testDiggerBlockFactoryRejectsInvalidBlockIdentifiers(): void
    {
        $this->expectException(InvalidArgumentException::class);
        DiggerDestroySpeed::forBlock("minecraft:stone block", 8);
    }

    public function testThrowableRejectsInvalidDrawDurationRange(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->throwable(maxDrawDuration: 1, minDrawDuration: 2);
    }

    /** @param mixed $states */
    private function withBlockPlacerStatesUnchecked(mixed $states): void
    {
        (new ReflectionMethod(BlockPlacerTarget::class, "withStates"))->invoke(null, "minecraft:stone", $states);
    }

    /** @param mixed $targets */
    private function withBlockPlacerTargetsUnchecked(mixed $targets): void
    {
        (new ReflectionMethod(ItemComponents::class, "blockPlacer"))->invoke(
            ItemComponents::create(),
            "test:custom_block",
            false,
            true,
            false,
            $targets,
        );
    }

    /** @return list<string> */
    private function stringTagListValues(?ListTag $list): array
    {
        self::assertNotNull($list);
        $values = [];
        foreach ($list->getValue() as $tag) {
            self::assertInstanceOf(StringTag::class, $tag);
            $values[] = $tag->getValue();
        }
        return $values;
    }
}
