<?php

declare(strict_types=1);

require dirname(__DIR__, 2) . "/tools/axolotl-bootstrap.php";

function protocolAssert(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$identifier = "customies:protocol_probe";
$components = AxolotlBucketLabs\Customies\Item\ItemComponents::create()
    ->icon("customies:protocol_probe")
    ->blockPlacer("customies:protocol_block", useOn: [
        "minecraft:stone",
        "minecraft:iron_block",
        AxolotlBucketLabs\Customies\Block\BlockPlacerTarget::withStates("minecraft:granite", ["stone_type" => 0]),
        AxolotlBucketLabs\Customies\Block\BlockPlacerTarget::matchingTags("q.any_tag('stone')"),
    ])
    ->attackDamage(7)
    ->miningSpeed(0.0)
    ->handEquipped()
    ->itemTags(["example:protocol_tool"])
    ->enchantable(slot: AxolotlBucketLabs\Customies\Item\EnchantableSlot::MELEE_SPEAR, value: 13)
    ->cooldown(category: "spear", duration: 0.5, type: AxolotlBucketLabs\Customies\Item\ItemCooldownType::ATTACK)
    ->displayName("item.protocol_probe.name")
    ->fuel(1600.0)
    ->compostable(65)
    ->dyeable(pocketmine\color\Color::fromRGB(0x175882))
    ->bundleInteraction(12)
    ->storageWeightLimit(64)
    ->storageWeightModifier(4)
    ->storageItem(
        maxSlots: 64,
        allowNestedStorageItems: true,
        allowedItems: ["minecraft:stone", "minecraft:iron_ingot"],
        bannedItems: ["minecraft:shulker_box", "minecraft:undyed_shulker_box"],
    )
    ->repairable(
        AxolotlBucketLabs\Customies\Item\RepairItem::forItem(
            "minecraft:copper_ingot",
            AxolotlBucketLabs\Customies\Item\RepairAmountQuery::QUARTER_MAX_DURABILITY,
        ),
    )
    ->seed("minecraft:carrots", ["minecraft:farmland"])
    ->projectile(AxolotlBucketLabs\Customies\Entity\ProjectileEntityId::ARROW, minimumCriticalPower: 1.0)
    ->record(comparatorSignal: 15, duration: 71.0, soundEvent: "record.11")
    ->swingDuration(0.85)
    ->swingSounds("item.protocol_probe.attack_hit", "item.protocol_probe.attack_miss")
    ->fireResistant()
    ->throwable(
        doSwingAnimation: true,
        launchPowerScale: 1.5,
        maxDrawDuration: 2.0,
        maxLaunchPower: 1.5,
        minDrawDuration: 0.25,
        scalePowerByDrawDuration: true,
    )
    ->maxDurability(120, damageChanceMin: 75, damageChanceMax: 100)
    ->digger(new AxolotlBucketLabs\Customies\Item\DiggerComponent(
        destroySpeeds: [
            AxolotlBucketLabs\Customies\Item\DiggerDestroySpeed::forBlock("minecraft:stone", 8),
            AxolotlBucketLabs\Customies\Item\DiggerDestroySpeed::matchingTags(["stone"], 4),
        ],
    ))
    ->toItemData($identifier, 4202);
$legacyData = AxolotlBucketLabs\Customies\Item\LegacyItemComponents::create()
    ->food(nutrition: 5, saturationModifier: 0.6, usingConvertsTo: "bowl")
    ->stackedByData()
    ->useDuration(32)
    ->toNetworkData(nativeMaxStackSize: 64);
$entries = [
    new pocketmine\network\mcpe\protocol\types\ItemTypeEntry(
        "customies:legacy_probe",
        4201,
        false,
        AxolotlBucketLabs\Customies\Item\ItemVersion::LEGACY->value,
        new pocketmine\network\mcpe\protocol\types\CacheableNbt($legacyData),
    ),
    new pocketmine\network\mcpe\protocol\types\ItemTypeEntry(
        $identifier,
        4202,
        true,
        AxolotlBucketLabs\Customies\Item\ItemVersion::DATA_DRIVEN->value,
        new pocketmine\network\mcpe\protocol\types\CacheableNbt($components),
    ),
];

$writer = new pmmp\encoding\ByteBufferWriter();
pocketmine\network\mcpe\protocol\ItemRegistryPacket::create($entries)->encode($writer);
$decoded = new pocketmine\network\mcpe\protocol\ItemRegistryPacket();
$decoded->decode(new pmmp\encoding\ByteBufferReader($writer->getData()));

$decodedByIdentifier = [];
foreach ($decoded->getEntries() as $entry) {
    $decodedByIdentifier[$entry->getStringId()] = $entry;
}
$legacy = $decodedByIdentifier["customies:legacy_probe"] ?? null;
$component = $decodedByIdentifier[$identifier] ?? null;
protocolAssert($legacy !== null && !$legacy->isComponentBased() && $legacy->getVersion() === AxolotlBucketLabs\Customies\Item\ItemVersion::LEGACY->value, "ItemRegistryPacket must preserve a legacy item entry");
protocolAssert($component !== null && $component->isComponentBased() && $component->getVersion() === AxolotlBucketLabs\Customies\Item\ItemVersion::DATA_DRIVEN->value, "ItemRegistryPacket must preserve a data-driven item entry");
$decodedLegacyComponents = $legacy?->getComponentNbt()->getRoot()->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemDataKey::COMPONENTS);
$decodedLegacyFood = $decodedLegacyComponents?->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemComponentId::FOOD);
protocolAssert($decodedLegacyFood?->getInt(AxolotlBucketLabs\Customies\Item\ItemDataKey::NUTRITION) === 5, "ItemRegistryPacket must preserve legacy component payload data");
protocolAssert($decodedLegacyComponents?->getInt(AxolotlBucketLabs\Customies\Item\ItemComponentId::USE_DURATION) === 32, "ItemRegistryPacket must preserve legacy duration fields");
$decodedIcon = $component?->getComponentNbt()->getRoot()->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemDataKey::COMPONENTS)?->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemDataKey::ITEM_PROPERTIES)?->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemPropertyId::ICON);
protocolAssert($decodedIcon?->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemDataKey::TEXTURES)?->getString(AxolotlBucketLabs\Customies\Item\ItemDataKey::DEFAULT) === "customies:protocol_probe", "ItemRegistryPacket must preserve the current icon component data");
$decodedComponents = $component?->getComponentNbt()->getRoot()->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemDataKey::COMPONENTS);
$decodedProperties = $decodedComponents?->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemDataKey::ITEM_PROPERTIES);
$decodedMiningSpeed = $decodedProperties?->getTag(AxolotlBucketLabs\Customies\Item\ItemPropertyId::MINING_SPEED);
$decodedEnchantable = $decodedComponents?->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemComponentId::ENCHANTABLE);
$decodedCooldown = $decodedComponents?->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemComponentId::COOLDOWN);
$decodedFireResistant = $decodedComponents?->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemComponentId::FIRE_RESISTANT);
$decodedDisplayName = $decodedComponents?->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemComponentId::DISPLAY_NAME);
$decodedFuel = $decodedComponents?->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemComponentId::FUEL);
$decodedCompostable = $decodedComponents?->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemComponentId::COMPOSTABLE);
$decodedDyeable = $decodedComponents?->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemComponentId::DYEABLE);
$decodedDefaultColor = $decodedDyeable?->getListTag(AxolotlBucketLabs\Customies\Item\ItemDataKey::DEFAULT_COLOR, pocketmine\nbt\tag\IntTag::class);
$decodedProjectile = $decodedComponents?->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemComponentId::PROJECTILE);
$decodedBundleInteraction = $decodedComponents?->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemComponentId::BUNDLE_INTERACTION);
$decodedBlockPlacer = $decodedComponents?->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemComponentId::BLOCK_PLACER);
$decodedBlockPlacerUseOn = $decodedBlockPlacer?->getListTag(AxolotlBucketLabs\Customies\Item\ItemDataKey::USE_ON, pocketmine\nbt\tag\CompoundTag::class);
$decodedBlockPlacerAligned = $decodedBlockPlacer?->getByte(AxolotlBucketLabs\Customies\Item\ItemDataKey::ALIGNED_PLACEMENT);
$decodedBlockPlacerBlock = $decodedBlockPlacer?->getString(AxolotlBucketLabs\Customies\Item\ItemDataKey::BLOCK);
$decodedBlockPlacerIcon = $decodedBlockPlacer?->getByte(AxolotlBucketLabs\Customies\Item\ItemDataKey::CAN_USE_BLOCK_AS_ICON);
$decodedBlockPlacerReplace = $decodedBlockPlacer?->getByte(AxolotlBucketLabs\Customies\Item\ItemDataKey::REPLACE_BLOCK_ITEM);
$decodedBlockPlacerStateFilter = $decodedBlockPlacerUseOn !== null && $decodedBlockPlacerUseOn->count() > 2 ? $decodedBlockPlacerUseOn->get(2) : null;
$decodedBlockPlacerTagFilter = $decodedBlockPlacerUseOn !== null && $decodedBlockPlacerUseOn->count() > 3 ? $decodedBlockPlacerUseOn->get(3) : null;
$decodedStorageWeightLimit = $decodedComponents?->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemComponentId::STORAGE_WEIGHT_LIMIT);
$decodedStorageWeightModifier = $decodedComponents?->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemComponentId::STORAGE_WEIGHT_MODIFIER);
$decodedStorageItem = $decodedComponents?->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemComponentId::STORAGE_ITEM);
$decodedStorageAllowedItems = $decodedStorageItem?->getListTag(AxolotlBucketLabs\Customies\Item\ItemDataKey::ALLOWED_ITEMS, pocketmine\nbt\tag\CompoundTag::class);
$decodedStorageBannedItems = $decodedStorageItem?->getListTag(AxolotlBucketLabs\Customies\Item\ItemDataKey::BANNED_ITEMS, pocketmine\nbt\tag\CompoundTag::class);
$decodedRepairable = $decodedComponents?->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemComponentId::REPAIRABLE);
$decodedSeed = $decodedComponents?->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemComponentId::SEED);
$decodedRepairItems = $decodedRepairable?->getListTag(AxolotlBucketLabs\Customies\Item\ItemDataKey::REPAIR_ITEMS, pocketmine\nbt\tag\CompoundTag::class);
$decodedRepairEntry = $decodedRepairItems !== null && $decodedRepairItems->count() > 0 ? $decodedRepairItems->get(0) : null;
$decodedRepairDescriptors = $decodedRepairEntry?->getListTag(AxolotlBucketLabs\Customies\Item\ItemDataKey::ITEMS, pocketmine\nbt\tag\CompoundTag::class);
$decodedRepairDescriptor = $decodedRepairDescriptors !== null && $decodedRepairDescriptors->count() > 0 ? $decodedRepairDescriptors->get(0) : null;
$decodedRepairName = $decodedRepairDescriptor?->getString(AxolotlBucketLabs\Customies\Item\ItemDataKey::NAME);
$decodedRepairAmountQuery = $decodedRepairEntry?->getString(AxolotlBucketLabs\Customies\Item\ItemDataKey::REPAIR_AMOUNT);
$decodedSeedPlantAt = $decodedSeed?->getListTag(AxolotlBucketLabs\Customies\Item\ItemDataKey::PLANT_AT, pocketmine\nbt\tag\StringTag::class);
$decodedSeedPlantFace = $decodedSeed?->getString(AxolotlBucketLabs\Customies\Item\ItemDataKey::PLANT_AT_FACE);
$decodedRecord = $decodedComponents?->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemComponentId::RECORD);
$decodedSwingDuration = $decodedComponents?->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemComponentId::SWING_DURATION);
$decodedSwingSounds = $decodedComponents?->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemComponentId::SWING_SOUNDS);
protocolAssert($decodedProperties?->getInt("max_stack_size") === 64, "ItemRegistryPacket must encode max stack size as an item property integer");
protocolAssert($decodedComponents?->getCompoundTag("minecraft:max_stack_size")?->getByte("value") === 64, "ItemRegistryPacket must encode max stack size as a compound byte component");
protocolAssert($decodedProperties?->getInt("damage") === 7, "ItemRegistryPacket must preserve attack damage as an item property integer");
protocolAssert($decodedMiningSpeed instanceof pocketmine\nbt\tag\FloatTag && $decodedMiningSpeed->getValue() === 0.0, "ItemRegistryPacket must preserve mining speed as a float item property");
protocolAssert($decodedProperties?->getByte(AxolotlBucketLabs\Customies\Item\ItemPropertyId::HAND_EQUIPPED) === 1 && $decodedComponents->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemComponentId::HAND_EQUIPPED)?->getByte(AxolotlBucketLabs\Customies\Item\ItemDataKey::VALUE) === 1, "ItemRegistryPacket must preserve the hand-equipped item property and component");
protocolAssert($decodedProperties?->getString(AxolotlBucketLabs\Customies\Item\ItemPropertyId::ENCHANTABLE_SLOT) === "melee_spear", "ItemRegistryPacket must preserve the enchantable slot item property");
protocolAssert($decodedProperties?->getInt(AxolotlBucketLabs\Customies\Item\ItemPropertyId::ENCHANTABLE_VALUE) === 13, "ItemRegistryPacket must preserve the enchantable value item property as an integer");
protocolAssert($decodedEnchantable?->getString(AxolotlBucketLabs\Customies\Item\ItemDataKey::SLOT) === "melee_spear" && $decodedEnchantable->getByte(AxolotlBucketLabs\Customies\Item\ItemDataKey::VALUE) === 13, "ItemRegistryPacket must preserve the enchantable component string and byte fields");
protocolAssert($decodedCooldown?->getString(AxolotlBucketLabs\Customies\Item\ItemDataKey::CATEGORY) === "spear" && $decodedCooldown->getFloat(AxolotlBucketLabs\Customies\Item\ItemDataKey::DURATION) === 0.5 && $decodedCooldown->getString(AxolotlBucketLabs\Customies\Item\ItemDataKey::TYPE) === AxolotlBucketLabs\Customies\Item\ItemCooldownType::ATTACK, "ItemRegistryPacket must preserve cooldown string and float fields");
protocolAssert($decodedFireResistant?->getByte(AxolotlBucketLabs\Customies\Item\ItemDataKey::VALUE) === 1, "ItemRegistryPacket must preserve fire resistance as a byte component");
protocolAssert($decodedDisplayName?->getString(AxolotlBucketLabs\Customies\Item\ItemDataKey::VALUE) === "item.protocol_probe.name", "ItemRegistryPacket must preserve a display name string component");
protocolAssert($decodedFuel?->getFloat(AxolotlBucketLabs\Customies\Item\ItemDataKey::DURATION) === 1600.0, "ItemRegistryPacket must preserve fuel duration as a float component");
protocolAssert($decodedCompostable?->getByte(AxolotlBucketLabs\Customies\Item\ItemDataKey::COMPOSTING_CHANCE) === 65, "ItemRegistryPacket must preserve composting chance as a byte component");
protocolAssert($decodedDefaultColor?->getTagType() === pocketmine\nbt\NBT::TAG_Int && $decodedDefaultColor->getAllValues() === [0x17, 0x58, 0x82], "ItemRegistryPacket must preserve the dyeable default color as an RGB integer list");
protocolAssert($decodedProjectile?->getFloat(AxolotlBucketLabs\Customies\Item\ItemDataKey::MINIMUM_CRITICAL_POWER) === 1.0 && $decodedProjectile->getString(AxolotlBucketLabs\Customies\Item\ItemDataKey::PROJECTILE_ENTITY) === AxolotlBucketLabs\Customies\Entity\ProjectileEntityId::ARROW, "ItemRegistryPacket must preserve projectile float and string fields");
protocolAssert($decodedBundleInteraction?->getInt(AxolotlBucketLabs\Customies\Item\ItemDataKey::NUM_VIEWABLE_SLOTS) === 12, "ItemRegistryPacket must preserve bundle viewable slots as an integer component");
protocolAssert($decodedBlockPlacerAligned === 0 && $decodedBlockPlacerBlock === "customies:protocol_block" && $decodedBlockPlacerIcon === 1 && $decodedBlockPlacerReplace === 0 && $decodedBlockPlacerUseOn?->getTagType() === pocketmine\nbt\NBT::TAG_Compound && $decodedBlockPlacerUseOn->count() === 4 && $decodedBlockPlacerUseOn->get(0)->getString(AxolotlBucketLabs\Customies\Item\ItemDataKey::NAME) === "minecraft:stone" && $decodedBlockPlacerUseOn->get(0)->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemDataKey::STATES)?->count() === 0 && $decodedBlockPlacerUseOn->get(0)->getString(AxolotlBucketLabs\Customies\Item\ItemDataKey::TAGS) === "", "ItemRegistryPacket must preserve captured block placer descriptor fields and compound list schema");
protocolAssert($decodedBlockPlacerStateFilter?->getString(AxolotlBucketLabs\Customies\Item\ItemDataKey::NAME) === "minecraft:granite" && $decodedBlockPlacerStateFilter->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemDataKey::STATES)?->getInt("stone_type") === 0 && $decodedBlockPlacerStateFilter->getString(AxolotlBucketLabs\Customies\Item\ItemDataKey::TAGS) === "", "ItemRegistryPacket must preserve typed block placer state filters");
protocolAssert($decodedBlockPlacerTagFilter?->getString(AxolotlBucketLabs\Customies\Item\ItemDataKey::NAME) === "" && $decodedBlockPlacerTagFilter->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemDataKey::STATES)?->count() === 0 && $decodedBlockPlacerTagFilter->getString(AxolotlBucketLabs\Customies\Item\ItemDataKey::TAGS) === "q.any_tag('stone')", "ItemRegistryPacket must preserve tag-only block placer filters");
protocolAssert($decodedStorageWeightLimit?->getInt(AxolotlBucketLabs\Customies\Item\ItemDataKey::MAX_WEIGHT_LIMIT) === 64 && $decodedStorageWeightModifier?->getInt(AxolotlBucketLabs\Customies\Item\ItemDataKey::WEIGHT_IN_STORAGE_ITEM) === 4, "ItemRegistryPacket must preserve bundle storage weight fields as integers");
protocolAssert($decodedStorageItem?->getByte(AxolotlBucketLabs\Customies\Item\ItemDataKey::ALLOW_NESTED_STORAGE_ITEMS) === 1 && $decodedStorageItem->getInt(AxolotlBucketLabs\Customies\Item\ItemDataKey::MAX_SLOTS) === 64 && $decodedStorageAllowedItems?->getTagType() === pocketmine\nbt\NBT::TAG_Compound && $decodedStorageAllowedItems->get(0)->getString(AxolotlBucketLabs\Customies\Item\ItemDataKey::NAME) === "minecraft:stone" && $decodedStorageAllowedItems->get(1)->getString(AxolotlBucketLabs\Customies\Item\ItemDataKey::NAME) === "minecraft:iron_ingot" && $decodedStorageBannedItems?->get(0)->getString(AxolotlBucketLabs\Customies\Item\ItemDataKey::NAME) === "minecraft:shulker_box", "ItemRegistryPacket must preserve storage flags, non-empty compound item filters, and slots");
protocolAssert($decodedRepairName === "minecraft:copper_ingot" && $decodedRepairAmountQuery === AxolotlBucketLabs\Customies\Item\RepairAmountQuery::QUARTER_MAX_DURABILITY, "ItemRegistryPacket must preserve nested repair item names and query strings");
protocolAssert($decodedSeed?->getString(AxolotlBucketLabs\Customies\Item\ItemDataKey::CROP_RESULT) === "minecraft:carrots" && $decodedSeedPlantAt?->getAllValues() === ["minecraft:farmland"] && $decodedSeed->getByte(AxolotlBucketLabs\Customies\Item\ItemDataKey::PLANT_AT_ANY_SOLID_SURFACE) === 0 && $decodedSeedPlantFace === AxolotlBucketLabs\Customies\Item\SeedPlantingFace::UP, "ItemRegistryPacket must preserve seed string-list and byte fields");
protocolAssert($decodedRecord?->getInt(AxolotlBucketLabs\Customies\Item\ItemDataKey::COMPARATOR_SIGNAL) === 15 && $decodedRecord->getFloat(AxolotlBucketLabs\Customies\Item\ItemDataKey::DURATION) === 71.0 && $decodedRecord->getString(AxolotlBucketLabs\Customies\Item\ItemDataKey::SOUND_EVENT) === "record.11", "ItemRegistryPacket must preserve record integer, float, and string fields");
protocolAssert(abs(($decodedSwingDuration?->getFloat(AxolotlBucketLabs\Customies\Item\ItemDataKey::VALUE) ?? -1.0) - 0.85) < 0.00001, "ItemRegistryPacket must preserve swing duration as a float component");
protocolAssert($decodedSwingSounds?->getString(AxolotlBucketLabs\Customies\Item\ItemDataKey::ATTACK_HIT) === "item.protocol_probe.attack_hit" && $decodedSwingSounds->getString(AxolotlBucketLabs\Customies\Item\ItemDataKey::ATTACK_MISS) === "item.protocol_probe.attack_miss", "ItemRegistryPacket must preserve caller-defined swing sound event strings");
protocolAssert($decodedComponents?->getListTag(AxolotlBucketLabs\Customies\Item\ItemDataKey::ITEM_TAGS)?->count() === 1, "ItemRegistryPacket must preserve the registry item tag list");
protocolAssert($decodedComponents?->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemComponentId::TAGS)?->getListTag(AxolotlBucketLabs\Customies\Item\ItemDataKey::TAGS)?->count() === 1, "ItemRegistryPacket must preserve the item tags component");
protocolAssert($decodedComponents?->getCompoundTag("minecraft:damage")?->getShort("value") === 7, "ItemRegistryPacket must encode attack damage as a compound short component");
protocolAssert($decodedProperties?->getByte("can_destroy_in_creative") === 1, "ItemRegistryPacket must include the default Creative destruction property");
protocolAssert($decodedComponents?->getCompoundTag("minecraft:can_destroy_in_creative")?->getByte("value") === 1, "ItemRegistryPacket must encode the default Creative destruction component");
protocolAssert($decodedComponents?->getCompoundTag("minecraft:digger")?->getListTag("destroy_speeds")?->count() === 2, "ItemRegistryPacket must preserve typed digger data");

fwrite(STDOUT, "PASS: ItemRegistryPacket legacy and typed data-driven component round trips\n");
