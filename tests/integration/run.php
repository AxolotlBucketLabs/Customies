<?php

declare(strict_types=1);

use AxolotlBucketLabs\Customies\Block\BlockPaletteKey;

require dirname(__DIR__, 2) . "/vendor/autoload.php";
require dirname(__DIR__, 2) . "/tools/axolotl-server-bootstrap.php";
require_once __DIR__ . "/ConsumerIntegrationFixture.php";
require_once __DIR__ . "/WorkerIntegrationBlock.php";
require_once __DIR__ . "/WorkerBlockRegistrationProbeTask.php";
require_once __DIR__ . "/WorkerPermutationIntegrationBlock.php";

$examplePluginsRoot = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . "examples" . DIRECTORY_SEPARATOR . "plugins";
spl_autoload_register(static function (string $class) use ($examplePluginsRoot): void {
    $prefix = "AxolotlBucketLabs\\Customies\\Examples\\";
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relativeClass = substr($class, strlen($prefix));
    $namespaceSeparator = strpos($relativeClass, "\\");
    if ($namespaceSeparator === false) {
        return;
    }
    $plugin = substr($relativeClass, 0, $namespaceSeparator);
    $classPath = substr($relativeClass, $namespaceSeparator + 1);
    $sourcePath = $examplePluginsRoot . DIRECTORY_SEPARATOR . $plugin . DIRECTORY_SEPARATOR . "src" . DIRECTORY_SEPARATOR . str_replace("\\", DIRECTORY_SEPARATOR, $classPath) . ".php";
    if (is_file($sourcePath)) {
        require_once $sourcePath;
    }
});

final class IntegrationFoodItem extends pocketmine\item\Item
{
    public function __construct(int $typeId)
    {
        parent::__construct(new pocketmine\item\ItemIdentifier($typeId), "Integration Food");
    }
}

final class IntegrationRewardItem extends pocketmine\item\Durable
{
    public function __construct(int $typeId)
    {
        parent::__construct(new pocketmine\item\ItemIdentifier($typeId), "Integration Reward Tool");
    }

    public function getMaxDurability(): int
    {
        return 100;
    }
}

final class IntegrationMultiStateBlock extends pocketmine\block\Block
{
    public function __construct(pocketmine\block\BlockIdentifier $identifier, private bool $open = false)
    {
        parent::__construct($identifier, "Integration Multi State Block", new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)));
    }

    protected function describeBlockOnlyState(pocketmine\data\runtime\RuntimeDataDescriber $writer): void
    {
        $writer->bool($this->open);
    }

    public function isOpen(): bool
    {
        return $this->open;
    }

    public function setOpen(bool $open): void
    {
        $this->open = $open;
    }
}

final class IntegrationSingleStateBlock extends pocketmine\block\Block
{
    public function __construct(pocketmine\block\BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Integration Single State Block", new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)));
    }
}

final class IntegrationItemStateBlock extends pocketmine\block\Block
{
    public function __construct(pocketmine\block\BlockIdentifier $identifier, private bool $charged = false)
    {
        parent::__construct($identifier, "Integration Item State Block", new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)));
    }

    public function describeBlockItemState(pocketmine\data\runtime\RuntimeDataDescriber $writer): void
    {
        $writer->bool($this->charged);
    }

    public function isCharged(): bool
    {
        return $this->charged;
    }

    public function setCharged(bool $charged): void
    {
        $this->charged = $charged;
    }
}

final class IntegrationPartialCombinationBlock extends pocketmine\block\Block
{
    public function __construct(pocketmine\block\BlockIdentifier $identifier, private bool $open = false, private bool $powered = false)
    {
        parent::__construct($identifier, "Integration Partial Combination Block", new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)));
    }

    protected function describeBlockOnlyState(pocketmine\data\runtime\RuntimeDataDescriber $writer): void
    {
        $writer->bool($this->open);
        $writer->bool($this->powered);
    }

    public function setStates(bool $open, bool $powered): void
    {
        $this->open = $open;
        $this->powered = $powered;
    }

    public function isOpen(): bool
    {
        return $this->open;
    }

    public function isPowered(): bool
    {
        return $this->powered;
    }

    public function generateStatePermutations(): Generator
    {
        yield clone $this;
        $openState = clone $this;
        $openState->open = true;
        yield $openState;
        $poweredState = clone $this;
        $poweredState->powered = true;
        yield $poweredState;
    }
}

final class IntegrationInvalidDefaultBlock extends pocketmine\block\Block
{
    public function __construct(pocketmine\block\BlockIdentifier $identifier, private bool $open = true)
    {
        parent::__construct($identifier, "Integration Invalid Default Block", new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)));
    }

    protected function describeBlockOnlyState(pocketmine\data\runtime\RuntimeDataDescriber $writer): void
    {
        $writer->bool($this->open);
    }

    public function isOpen(): bool
    {
        return $this->open;
    }

    public function generateStatePermutations(): Generator
    {
        $validDefault = clone $this;
        $validDefault->open = false;
        yield $validDefault;
    }
}

final class IntegrationTooManyStatesBlock extends pocketmine\block\Block
{
    public function __construct(pocketmine\block\BlockIdentifier $identifier, private int $state = 0)
    {
        parent::__construct($identifier, "Integration Too Many States Block", new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)));
    }

    protected function describeBlockOnlyState(pocketmine\data\runtime\RuntimeDataDescriber $writer): void
    {
        $writer->boundedIntAuto(0, 0x7ff, $this->state);
    }

    public function getState(): int
    {
        return $this->state;
    }

    public function generateStatePermutations(): Generator
    {
        for ($state = 0; $state <= 0x7ff; ++$state) {
            $permutation = clone $this;
            $permutation->state = $state;
            yield $permutation;
        }
        $duplicate = clone $this;
        $duplicate->state = 0;
        yield $duplicate;
    }
}

final class IntegrationVariantItem extends pocketmine\item\Item
{
    public function __construct(int $typeId, public int $variant = 0)
    {
        parent::__construct(new pocketmine\item\ItemIdentifier($typeId), "Integration Variant");
    }
}

final class IntegrationDialogueEntity extends pocketmine\entity\Entity
{
    public static function getNetworkTypeId(): string
    {
        return "consumer_b:dialogue_entity";
    }

    protected function getInitialSizeInfo(): pocketmine\entity\EntitySizeInfo
    {
        return new pocketmine\entity\EntitySizeInfo(1.0, 1.0);
    }

    protected function getInitialDragMultiplier(): float
    {
        return 0.0;
    }

    protected function getInitialGravity(): float
    {
        return 0.0;
    }

    public function __destruct() {}
}

final class IntegrationFactoryOwnerEntity extends pocketmine\entity\Entity
{
    public static function getNetworkTypeId(): string
    {
        return "consumer_b:factory_owner_entity";
    }

    protected function getInitialSizeInfo(): pocketmine\entity\EntitySizeInfo
    {
        return new pocketmine\entity\EntitySizeInfo(1.0, 1.0);
    }

    protected function getInitialDragMultiplier(): float
    {
        return 0.0;
    }

    protected function getInitialGravity(): float
    {
        return 0.0;
    }
}

function integrationAssert(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

/**
 * @param \Closure(int) : pocketmine\item\Item $factory
 * @param AxolotlBucketLabs\Customies\Item\ItemComponents|AxolotlBucketLabs\Customies\Item\LegacyItemComponents|\Closure(pocketmine\item\Item) : AxolotlBucketLabs\Customies\Item\ItemComponents|null $components
 * @param \Closure(pocketmine\item\Item) : pocketmine\data\bedrock\item\SavedItemData|null $serializeData
 * @param \Closure(int, pocketmine\data\bedrock\item\SavedItemData) : pocketmine\item\Item|null $deserializeData
 */
function registerIntegrationItem(
    AxolotlBucketLabs\Customies\Registry\ItemRegistry $items,
    string $identifier,
    \Closure $factory,
    AxolotlBucketLabs\Customies\Item\ItemComponents|AxolotlBucketLabs\Customies\Item\LegacyItemComponents|\Closure|null $components = null,
    ?AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo $creativeInfo = null,
    ?\Closure $serializeData = null,
    ?\Closure $deserializeData = null,
): int {
    return $items->register(new AxolotlBucketLabs\Customies\Item\ItemDefinition(
        identifier: $identifier,
        factory: $factory,
        components: $components,
        creativeInfo: $creativeInfo,
        serializeData: $serializeData,
        deserializeData: $deserializeData,
    ));
}

/**
 * @param \Closure(int) : pocketmine\block\Block $factory
 * @param \Closure(pocketmine\block\Block) : pocketmine\data\bedrock\block\BlockStateData $serializeState
 * @param \Closure(int, pocketmine\data\bedrock\block\convert\BlockStateReader) : pocketmine\block\Block $deserializeState
 * @param list<pocketmine\data\bedrock\block\BlockStateData>|null $clientStateOrder
 */
function registerIntegrationBlock(
    AxolotlBucketLabs\Customies\Registry\BlockRegistry $blocks,
    string $identifier,
    \Closure $factory,
    \Closure $serializeState,
    \Closure $deserializeState,
    pocketmine\nbt\tag\CompoundTag $palette,
    ?array $clientStateOrder = null,
    ?AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo $creativeInfo = null,
): int {
    return $blocks->register(new AxolotlBucketLabs\Customies\Block\BlockDefinition(
        identifier: $identifier,
        factory: $factory,
        serializeState: $serializeState,
        deserializeState: $deserializeState,
        palette: AxolotlBucketLabs\Customies\Block\BlockPalette::fromNbt($palette),
        clientStateOrder: $clientStateOrder,
        creativeInfo: $creativeInfo,
    ));
}

function registerFoodConsumer(AxolotlBucketLabs\Customies\Registry\ItemRegistry $items): int
{
    return registerIntegrationItem(
        $items,
        "consumer_a:food",
        static fn(int $typeId) => new IntegrationFoodItem($typeId),
        components: AxolotlBucketLabs\Customies\Item\ItemComponents::create()->icon("consumer_food"),
        creativeInfo: new AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo(
            pocketmine\inventory\CreativeCategory::ITEMS,
            "itemGroup.name.miscFood",
        ),
    );
}

function registerRewardConsumer(AxolotlBucketLabs\Customies\Registry\ItemRegistry $items): int
{
    return registerIntegrationItem($items, "consumer_b:reward_tool", static fn(int $typeId) => new IntegrationRewardItem($typeId));
}

$creativeGroups = new AxolotlBucketLabs\Customies\Registry\CreativeGroupRegistry();
$contentRegistry = new AxolotlBucketLabs\Customies\Integration\ContentRegistry();
$items = new AxolotlBucketLabs\Customies\Registry\ItemRegistry($creativeGroups, $contentRegistry);
$foodId = registerFoodConsumer($items);
$rewardId = registerRewardConsumer($items);
$legacyFoodIdentifier = "consumer_a:legacy_food";
$legacyFoodId = registerIntegrationItem(
    $items,
    $legacyFoodIdentifier,
    static fn(int $typeId) => new IntegrationFoodItem($typeId),
    components: AxolotlBucketLabs\Customies\Item\LegacyItemComponents::create()
        ->food(nutrition: 4, saturationModifier: 0.3)
        ->useDuration(32)
        ->stackedByData()
        ->maxStackSize(1),
);
/** @var list<IntegrationVariantItem> $retainedItemPrototypes */
$retainedItemPrototypes = [];
$isolatedItemIdentifier = "consumer_b:isolated_factory_item";

registerIntegrationItem(
    $items,
    $isolatedItemIdentifier,
    static function (int $typeId) use (&$retainedItemPrototypes): IntegrationVariantItem {
        $item = new IntegrationVariantItem($typeId, 7);
        $retainedItemPrototypes[] = $item;
        return $item;
    },
);
$retainedItemPrototype = $retainedItemPrototypes[0] ?? throw new LogicException("Item factory did not retain its prototype");
$retainedItemPrototype->variant = 99;
$parsedIsolatedItem = pocketmine\item\StringToItemParser::getInstance()->parse($isolatedItemIdentifier);
integrationAssert($parsedIsolatedItem instanceof IntegrationVariantItem && $parsedIsolatedItem->variant === 7, "Item parser prototypes must be isolated from references retained by consumer factories");
integrationAssert($items->get($isolatedItemIdentifier) instanceof IntegrationVariantItem && $items->get($isolatedItemIdentifier)->variant === 7, "Item registry prototypes must retain their registration-time state");
$sharedCreativeGroupName = "customies:integration_shared_group";
$nativeSharedCreativeGroup = new pocketmine\inventory\CreativeGroup(
    $sharedCreativeGroupName,
    pocketmine\item\VanillaItems::STICK(),
);
pocketmine\inventory\CreativeInventory::getInstance()->add(
    pocketmine\item\VanillaItems::STICK(),
    pocketmine\inventory\CreativeCategory::ITEMS,
    $nativeSharedCreativeGroup,
);
$sharedCreativeInfo = new AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo(
    pocketmine\inventory\CreativeCategory::ITEMS,
    $sharedCreativeGroupName,
);

registerIntegrationItem(
    $items,
    "consumer_a:shared_group_item",
    static fn(int $typeId) => new IntegrationFoodItem($typeId),
    creativeInfo: $sharedCreativeInfo,
);

registerIntegrationItem(
    $items,
    "consumer_b:shared_group_item",
    static fn(int $typeId) => new IntegrationRewardItem($typeId),
    creativeInfo: $sharedCreativeInfo,
);
$conflictingCreativeIconRejected = false;
try {
    registerIntegrationItem(
        $items,
        "consumer_b:shared_group_conflicting_icon",
        static fn(int $typeId) => new IntegrationFoodItem($typeId),
        creativeInfo: new AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo(
            pocketmine\inventory\CreativeCategory::ITEMS,
            $sharedCreativeGroupName,
            pocketmine\item\VanillaItems::DIAMOND(),
        ),
    );
} catch (InvalidArgumentException) {
    $conflictingCreativeIconRejected = true;
}
integrationAssert($conflictingCreativeIconRejected, "Registrations must reject a conflicting icon for an existing creative group");
integrationAssert($items->tryGet("consumer_b:shared_group_conflicting_icon") === null, "Rejected creative group registrations must not leave an item registered");
$ambiguousCreativeGroupName = "customies:integration_ambiguous_group";
pocketmine\inventory\CreativeInventory::getInstance()->add(
    pocketmine\item\VanillaItems::STICK(),
    pocketmine\inventory\CreativeCategory::CONSTRUCTION,
    new pocketmine\inventory\CreativeGroup($ambiguousCreativeGroupName, pocketmine\item\VanillaItems::STICK()),
);
pocketmine\inventory\CreativeInventory::getInstance()->add(
    pocketmine\item\VanillaItems::DIAMOND(),
    pocketmine\inventory\CreativeCategory::CONSTRUCTION,
    new pocketmine\inventory\CreativeGroup($ambiguousCreativeGroupName, pocketmine\item\VanillaItems::DIAMOND()),
);
$ambiguousCreativeGroupRejected = false;
try {
    registerIntegrationItem(
        $items,
        "consumer_b:ambiguous_group",
        static fn(int $typeId) => new IntegrationFoodItem($typeId),
        creativeInfo: new AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo(
            pocketmine\inventory\CreativeCategory::CONSTRUCTION,
            $ambiguousCreativeGroupName,
        ),
    );
} catch (InvalidArgumentException) {
    $ambiguousCreativeGroupRejected = true;
}
integrationAssert($ambiguousCreativeGroupRejected, "Registrations must reject ambiguous pre-existing creative groups");
integrationAssert($items->tryGet("consumer_b:ambiguous_group") === null, "Rejected ambiguous creative groups must not leave an item registered");

registerIntegrationItem(
    $items,
    "consumer_b:shared_group_other_category",
    static fn(int $typeId) => new IntegrationFoodItem($typeId),
    creativeInfo: new AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo(
        pocketmine\inventory\CreativeCategory::NATURE,
        $sharedCreativeGroupName,
    ),
);
$nativeTranslatedCreativeGroup = null;
$nativeTranslatedCreativeCategory = null;
foreach (pocketmine\inventory\CreativeInventory::getInstance()->getAllEntries() as $creativeEntry) {
    $group = $creativeEntry->getGroup();
    if ($group?->getName() instanceof pocketmine\lang\Translatable && $group->getName()->getParameters() === []) {
        $nativeTranslatedCreativeGroup = $group;
        $nativeTranslatedCreativeCategory = $creativeEntry->getCategory();
        break;
    }
}
if ($nativeTranslatedCreativeGroup === null || $nativeTranslatedCreativeCategory === null) {
    throw new RuntimeException("Axolotl-MP must provide a native translated creative group for this integration test");
}
$nativeTranslatedCreativeGroupName = $nativeTranslatedCreativeGroup->getName();
if (!$nativeTranslatedCreativeGroupName instanceof pocketmine\lang\Translatable) {
    throw new RuntimeException("Expected the selected native creative group to have a translated name");
}
$translatedGroupItemId = registerIntegrationItem(
    $items,
    "consumer_b:translated_group_item",
    static fn(int $typeId) => new IntegrationFoodItem($typeId),
    creativeInfo: new AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo(
        $nativeTranslatedCreativeCategory,
        $nativeTranslatedCreativeGroupName->getText(),
    ),
);
$translatedGroupWasReused = false;
foreach (pocketmine\inventory\CreativeInventory::getInstance()->getAllEntries() as $creativeEntry) {
    if ($creativeEntry->getItem()->getTypeId() === $translatedGroupItemId) {
        $translatedGroupWasReused = $creativeEntry->getGroup() === $nativeTranslatedCreativeGroup;
        break;
    }
}
integrationAssert($translatedGroupWasReused, "Registrations must reuse native creative groups identified by translation keys");
$wrongDeserializerClassRejected = false;
try {
    registerIntegrationItem(
        $items,
        "consumer_b:wrong_variant",
        static fn(int $typeId) => new IntegrationVariantItem($typeId),
        serializeData: static fn(pocketmine\item\Item $item) => new pocketmine\data\bedrock\item\SavedItemData("consumer_b:wrong_variant", $item instanceof IntegrationVariantItem ? $item->variant : 0),
        deserializeData: static fn(int $typeId, pocketmine\data\bedrock\item\SavedItemData $data) => new IntegrationFoodItem($typeId),
    );
} catch (InvalidArgumentException) {
    $wrongDeserializerClassRejected = true;
}
integrationAssert($wrongDeserializerClassRejected, "Custom item deserializers must return the class assigned by the item factory");
$variantId = registerIntegrationItem(
    $items,
    "consumer_b:variant",
    static fn(int $typeId) => new IntegrationVariantItem($typeId),
    serializeData: static function (pocketmine\item\Item $item): pocketmine\data\bedrock\item\SavedItemData {
        if (!$item instanceof IntegrationVariantItem) {
            throw new LogicException("Unexpected variant item");
        }
        return new pocketmine\data\bedrock\item\SavedItemData("consumer_b:variant", $item->variant);
    },
    deserializeData: static fn(int $typeId, pocketmine\data\bedrock\item\SavedItemData $data) => new IntegrationVariantItem($typeId, $data->getMeta()),
);
$sharedIconKey = pocketmine\nbt\tag\CompoundTag::create()->setString("default", "snapshot_icon");
$snapshotId = registerIntegrationItem(
    $items,
    "consumer_b:snapshot",
    static fn(int $typeId) => new IntegrationFoodItem($typeId),
    AxolotlBucketLabs\Customies\Item\ItemComponents::create()->itemProperty(
        "minecraft:icon",
        pocketmine\nbt\tag\CompoundTag::create()->setTag("textures", $sharedIconKey),
    ),
);
$sharedIconKey->setString("default", "mutated_after_registration");

$food = $items->get("consumer_a:food");
$foodClone = $items->tryGet("consumer_a:food", 3);
integrationAssert($foodClone !== null && $foodClone !== $food && $foodClone->getCount() === 3, "Cross-consumer lookup must return an independent item with the requested amount");
integrationAssert($items->tryGet("consumer_b:unknown") === null, "Optional lookup of an unknown identifier must return null");
try {
    $items->get("consumer_b:unknown");
    throw new RuntimeException("get() did not reject an unknown item");
} catch (InvalidArgumentException) {
}
try {
    $items->tryGet("consumer_a:food", 0);
    throw new RuntimeException("tryGet() did not reject a zero amount");
} catch (InvalidArgumentException) {
}

$entries = pocketmine\network\mcpe\convert\TypeConverter::getInstance()->getItemTypeDictionary()->getEntries();
$foodEntry = null;
$rewardEntry = null;
foreach ($entries as $entry) {
    if ($entry->getStringId() === "consumer_a:food") {
        $foodEntry = $entry;
    }
    if ($entry->getStringId() === "consumer_b:reward_tool") {
        $rewardEntry = $entry;
    }
}
if ($foodEntry === null) {
    throw new RuntimeException("The registered component food item is missing from the item type dictionary");
}
integrationAssert($foodEntry->isComponentBased() && $foodEntry->getVersion() === 1, "Component items must use Bedrock's data driven item version");
integrationAssert($rewardEntry !== null && !$rewardEntry->isComponentBased() && $rewardEntry->getVersion() === 0, "Items without components must use Bedrock's legacy item version");
$foodItemProperties = $foodEntry->getComponentNbt()->getRoot()->getCompoundTag("components")?->getCompoundTag("item_properties");
$foodNetworkComponents = $foodEntry->getComponentNbt()->getRoot()->getCompoundTag("components");
integrationAssert(
    $foodItemProperties?->getInt("creative_category") === pocketmine\network\mcpe\protocol\CreativeContentPacket::CATEGORY_ITEMS,
    "Component item registration must include the Bedrock creative category metadata",
);
integrationAssert($foodItemProperties?->getString("creative_group") === "itemGroup.name.miscFood", "Component item registration must include the Bedrock creative group metadata");
integrationAssert($foodItemProperties?->getInt("max_stack_size") === 64, "Component item registration must include the native max stack size as an item property");
integrationAssert($foodNetworkComponents?->getCompoundTag("minecraft:max_stack_size")?->getByte("value") === 64, "Component item registration must include the network max stack size byte component");
$itemPacketWriter = new pmmp\encoding\ByteBufferWriter();
pocketmine\network\mcpe\protocol\ItemRegistryPacket::create($entries)->encode($itemPacketWriter);
$decodedItemPacket = new pocketmine\network\mcpe\protocol\ItemRegistryPacket();
$decodedItemPacket->decode(new pmmp\encoding\ByteBufferReader($itemPacketWriter->getData()));
$snapshotEntry = null;
foreach ($decodedItemPacket->getEntries() as $entry) {
    if ($entry->getStringId() === "consumer_b:snapshot") {
        $snapshotEntry = $entry;
        break;
    }
}
if ($snapshotEntry === null) {
    throw new RuntimeException("ItemRegistryPacket did not contain the registered snapshot item");
}
$snapshotIcon = $snapshotEntry->getComponentNbt()->getRoot()->getCompoundTag("components")?->getCompoundTag("item_properties")?->getCompoundTag("minecraft:icon");
integrationAssert($snapshotEntry->isComponentBased() && $snapshotEntry->getVersion() === 1, "ItemRegistryPacket must preserve the component item version");
integrationAssert($snapshotIcon?->getCompoundTag("textures")?->getString("default") === "snapshot_icon", "ItemRegistryPacket component data must preserve the current icon shape in its registration-time snapshot");
$overflowEntry = new pocketmine\network\mcpe\protocol\types\ItemTypeEntry(
    "consumer_b:out_of_range",
    0x8000,
    false,
    0,
    new pocketmine\network\mcpe\protocol\types\CacheableNbt(pocketmine\nbt\tag\CompoundTag::create()),
);
$overflowRejected = false;
try {
    $contentRegistry->assertItemTypeAvailable($overflowEntry);
} catch (InvalidArgumentException) {
    $overflowRejected = true;
}
integrationAssert($overflowRejected, "Item IDs outside the signed 16-bit protocol range must be rejected");

$reward = $items->get("consumer_b:reward_tool");
if (!$reward instanceof IntegrationRewardItem) {
    throw new RuntimeException("The reward item lookup returned an unexpected class");
}
$reward->setDamage(31);
$savedReward = pocketmine\world\format\io\GlobalItemDataHandlers::getSerializer()->serializeType($reward);
$restoredReward = pocketmine\world\format\io\GlobalItemDataHandlers::getDeserializer()->deserializeStack(
    new pocketmine\data\bedrock\item\SavedItemStackData($savedReward, 1, null, null, [], []),
);
integrationAssert($restoredReward instanceof IntegrationRewardItem && $restoredReward->getDamage() === 31, "Durability must survive item disk serialization");
// Type deserialization is also used when converting incoming network item IDs.
$restoredRewardType = pocketmine\world\format\io\GlobalItemDataHandlers::getDeserializer()->deserializeType($savedReward);
integrationAssert($restoredRewardType instanceof IntegrationRewardItem && $restoredRewardType->getDamage() === 31, "Durability must survive item type deserialization");
$overdamagedRewardType = pocketmine\world\format\io\GlobalItemDataHandlers::getDeserializer()->deserializeType(
    new pocketmine\data\bedrock\item\SavedItemData("consumer_b:reward_tool", 101),
);
integrationAssert($overdamagedRewardType instanceof IntegrationRewardItem && $overdamagedRewardType->getDamage() === $overdamagedRewardType->getMaxDurability(), "Durability metadata must be clamped to the item's maximum");
[$rewardNetworkId, $rewardMeta, $rewardBlockRuntimeId] = pocketmine\network\mcpe\convert\TypeConverter::getInstance()->getItemTranslator()->toNetworkId($reward);
integrationAssert($rewardMeta === 31 && $rewardNetworkId === $rewardId, "Durability must survive item network serialization");
$restoredNetworkReward = pocketmine\network\mcpe\convert\TypeConverter::getInstance()->getItemTranslator()->fromNetworkId(
    $rewardNetworkId,
    $rewardMeta,
    $rewardBlockRuntimeId ?? pocketmine\network\mcpe\convert\ItemTranslator::NO_BLOCK_RUNTIME_ID,
);
integrationAssert($restoredNetworkReward instanceof IntegrationRewardItem && $restoredNetworkReward->getDamage() === 31, "Durability must survive item network deserialization");
$variant = $items->get("consumer_b:variant");
if (!$variant instanceof IntegrationVariantItem) {
    throw new RuntimeException("The variant item lookup returned an unexpected class");
}
$variant->variant = 7;
$savedVariant = pocketmine\world\format\io\GlobalItemDataHandlers::getSerializer()->serializeType($variant);
$restoredVariant = pocketmine\world\format\io\GlobalItemDataHandlers::getDeserializer()->deserializeType($savedVariant);
integrationAssert($restoredVariant instanceof IntegrationVariantItem && $restoredVariant->variant === 7, "Custom item metadata must survive its serializer callbacks");
integrationAssert($variantId > 0 && $foodId !== $rewardId, "Separate consumers must receive unique server item type IDs");
integrationAssert($snapshotId > 0 && $snapshotId !== $foodId && $snapshotId !== $rewardId, "Snapshot items must receive independent server item type IDs");

$blocks = new AxolotlBucketLabs\Customies\Registry\BlockRegistry($creativeGroups, $contentRegistry);
$tooManyStatesIdentifier = "consumer_b:too_many_states";
$tooManyStatesSerializerCalls = 0;
$tooManyStatesRejected = false;
$tooManyStatesFailureMessage = "";
try {
    registerIntegrationBlock(
        $blocks,
        $tooManyStatesIdentifier,
        static fn(int $typeId) => new IntegrationTooManyStatesBlock(new pocketmine\block\BlockIdentifier($typeId)),
        static function (pocketmine\block\Block $block) use ($tooManyStatesIdentifier, &$tooManyStatesSerializerCalls): pocketmine\data\bedrock\block\BlockStateData {
            ++$tooManyStatesSerializerCalls;
            return pocketmine\data\bedrock\block\BlockStateData::current($tooManyStatesIdentifier, ["consumer_b:state" => new pocketmine\nbt\tag\IntTag($block instanceof IntegrationTooManyStatesBlock ? $block->getState() : 0)]);
        },
        static function (int $typeId, pocketmine\data\bedrock\block\convert\BlockStateReader $reader): pocketmine\block\Block {
            return new IntegrationTooManyStatesBlock(new pocketmine\block\BlockIdentifier($typeId), $reader->readInt("consumer_b:state"));
        },
        pocketmine\nbt\tag\CompoundTag::create()->setTag("components", pocketmine\nbt\tag\CompoundTag::create()),
    );
} catch (InvalidArgumentException $exception) {
    $tooManyStatesFailureMessage = $exception->getMessage();
    $tooManyStatesRejected = str_contains($exception->getMessage(), "more states than Axolotl-MP's runtime state IDs can represent");
}
integrationAssert($tooManyStatesRejected, "Custom block registrations must stop before exceeding Axolotl-MP's runtime state limit (received: $tooManyStatesFailureMessage)");
integrationAssert($tooManyStatesSerializerCalls === 0x800 * 2, "Custom block state enumeration must stop before serializing an unrepresentable state");

$blockId = registerIntegrationBlock(
    $blocks,
    "consumer_a:storage_block",
    static fn(int $typeId) => new pocketmine\block\Block(new pocketmine\block\BlockIdentifier($typeId), "Storage Block", new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0))),
    static fn(pocketmine\block\Block $block) => pocketmine\data\bedrock\block\BlockStateData::current("consumer_a:storage_block", []),
    static fn(int $typeId, pocketmine\data\bedrock\block\convert\BlockStateReader $reader) => new pocketmine\block\Block(new pocketmine\block\BlockIdentifier($typeId), "Storage Block", new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0))),
    pocketmine\nbt\tag\CompoundTag::create()->setTag("components", pocketmine\nbt\tag\CompoundTag::create()),
);
$taggedBlockIdentifier = "consumer_a:tagged_block";
$blocks->register(new AxolotlBucketLabs\Customies\Block\BlockDefinition(
    identifier: $taggedBlockIdentifier,
    factory: static fn(int $typeId) => new pocketmine\block\Block(
        new pocketmine\block\BlockIdentifier($typeId),
        "Tagged Block",
        new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)),
    ),
    palette: AxolotlBucketLabs\Customies\Block\BlockPalette::fullCube($taggedBlockIdentifier)
        ->withMaterialInstances([
            "small" => new AxolotlBucketLabs\Customies\Block\BlockMaterialInstance(
                texture: "integration:small",
                renderMethod: AxolotlBucketLabs\Customies\Block\BlockMaterialRenderMethod::ALPHA_TEST_SINGLE_SIDED,
                ambientOcclusion: 0.0,
                packedBools: 5,
                tintMethod: AxolotlBucketLabs\Customies\Block\BlockMaterialTintMethod::NONE,
            ),
        ])
        ->withCustomGeometry("geometry.integration_tagged_block")
        ->withBlockTags("minecraft:is_pickaxe_item_destructible", "example:custom_block_tag")
        ->destructibleByMining(1.8)
        ->withPermutations(
            AxolotlBucketLabs\Customies\Block\BlockPermutation::when(AxolotlBucketLabs\Customies\Block\BlockStateCondition::allOf(
                AxolotlBucketLabs\Customies\Block\BlockStateCondition::equals("growth", 0),
                AxolotlBucketLabs\Customies\Block\BlockStateCondition::equals("minecraft:cardinal_direction", "south"),
            ))->withCustomGeometry("geometry.integration_growth", "integration:culling_growth")
                ->withTransformation(new AxolotlBucketLabs\Customies\Block\BlockTransformation(rotationY: 2))
                ->withMaterialInstances([
                    "large" => AxolotlBucketLabs\Customies\Block\BlockMaterialInstance::opaque("integration:large"),
                ]),
        )
        ->redstoneConductivity(true, false)
        ->precipitationInteractions(AxolotlBucketLabs\Customies\Block\BlockPrecipitationBehavior::SNOWLOGGING)
        ->destructionParticles(48, "", AxolotlBucketLabs\Customies\Block\BlockParticleTintMethod::NONE)
        ->connectionRule(
            AxolotlBucketLabs\Customies\Block\BlockConnectionTarget::NONE,
            AxolotlBucketLabs\Customies\Block\BlockConnectionDirection::SOUTH,
            AxolotlBucketLabs\Customies\Block\BlockConnectionDirection::NORTH,
            AxolotlBucketLabs\Customies\Block\BlockConnectionDirection::EAST,
            AxolotlBucketLabs\Customies\Block\BlockConnectionDirection::WEST,
        )
        ->replaceable()
        ->selectionBox(true, new pocketmine\math\Vector3(-5.0, 8.0, 1.0), new pocketmine\math\Vector3(10.0, 3.0, 7.0))
        ->collisionBox(true, new AxolotlBucketLabs\Customies\Block\BlockPaletteCollisionBox(
            new pocketmine\math\Vector3(3.0, 4.0, 9.0),
            new pocketmine\math\Vector3(13.0, 11.0, 16.0),
        ))
        ->liquidDetection(new AxolotlBucketLabs\Customies\Block\BlockLiquidDetectionRule(
            canContainLiquid: true,
            liquidType: AxolotlBucketLabs\Customies\Block\BlockLiquidType::WATER,
            onLiquidTouches: AxolotlBucketLabs\Customies\Block\BlockLiquidTouchBehavior::BLOCKING,
            stopsLiquidFromDirection: false,
            useLiquidClipping: false,
        ))
        ->supportShape(AxolotlBucketLabs\Customies\Block\BlockSupportShape::STAIR),
));
$slabIdentifier = "consumer_a:integration_slab";
$blocks->register(AxolotlBucketLabs\Customies\Block\SlabBlockDefinitionFactory::create(
    identifier: $slabIdentifier,
    statePropertyName: "consumer_a:slab_type",
    className: pocketmine\block\Slab::class,
    factory: static fn(int $typeId): pocketmine\block\Slab => new pocketmine\block\Slab(
        new pocketmine\block\BlockIdentifier($typeId),
        "Integration",
        new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)),
    ),
    palette: AxolotlBucketLabs\Customies\Block\BlockPalette::fullCube($slabIdentifier)
        ->withCustomGeometry("geometry.integration_slab"),
    clientStateOrder: [
        pocketmine\block\utils\SlabType::DOUBLE,
        pocketmine\block\utils\SlabType::TOP,
        pocketmine\block\utils\SlabType::BOTTOM,
    ],
));
$stairIdentifier = "consumer_a:integration_stair";
$blocks->register(AxolotlBucketLabs\Customies\Block\StairBlockDefinitionFactory::create(
    identifier: $stairIdentifier,
    facingPropertyName: "consumer_a:stair_facing",
    upsideDownPropertyName: "consumer_a:stair_upside_down",
    cornerPropertyName: "consumer_a:stair_corner",
    className: pocketmine\block\Stair::class,
    factory: static fn(int $typeId): pocketmine\block\Stair => new pocketmine\block\Stair(
        new pocketmine\block\BlockIdentifier($typeId),
        "Integration Stair",
        new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)),
    ),
    palette: AxolotlBucketLabs\Customies\Block\BlockPalette::fullCube($stairIdentifier),
    clientStateOrder: AxolotlBucketLabs\Customies\Block\StairBlockState::all(),
));
$fenceIdentifier = "consumer_a:integration_fence";
$blocks->register(AxolotlBucketLabs\Customies\Block\FenceBlockDefinitionFactory::create(
    identifier: $fenceIdentifier,
    northPropertyName: "consumer_a:fence_north",
    eastPropertyName: "consumer_a:fence_east",
    southPropertyName: "consumer_a:fence_south",
    westPropertyName: "consumer_a:fence_west",
    className: pocketmine\block\Fence::class,
    factory: static fn(int $typeId): pocketmine\block\Fence => new pocketmine\block\Fence(
        new pocketmine\block\BlockIdentifier($typeId),
        "Integration Fence",
        new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)),
    ),
    palette: AxolotlBucketLabs\Customies\Block\BlockPalette::fullCube($fenceIdentifier),
    clientStateOrder: AxolotlBucketLabs\Customies\Block\FenceBlockState::all(),
));
$glassPaneIdentifier = "consumer_a:integration_glass_pane";
$blocks->register(AxolotlBucketLabs\Customies\Block\HorizontalConnectableBlockDefinitionFactory::create(
    identifier: $glassPaneIdentifier,
    northPropertyName: "consumer_a:glass_pane_north",
    eastPropertyName: "consumer_a:glass_pane_east",
    southPropertyName: "consumer_a:glass_pane_south",
    westPropertyName: "consumer_a:glass_pane_west",
    className: pocketmine\block\GlassPane::class,
    factory: static fn(int $typeId): pocketmine\block\GlassPane => new pocketmine\block\GlassPane(
        new pocketmine\block\BlockIdentifier($typeId),
        "Integration Glass Pane",
        new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)),
    ),
    palette: AxolotlBucketLabs\Customies\Block\BlockPalette::fullCube($glassPaneIdentifier),
    clientStateOrder: AxolotlBucketLabs\Customies\Block\HorizontalConnectionBlockState::all(),
));
AxolotlBucketLabs\Customies\Examples\GlassPaneBlock\ExampleContent::register($blocks);
$fenceGateIdentifier = "consumer_a:integration_fence_gate";
$blocks->register(AxolotlBucketLabs\Customies\Block\FenceGateBlockDefinitionFactory::create(
    identifier: $fenceGateIdentifier,
    facingPropertyName: "consumer_a:fence_gate_facing",
    openPropertyName: "consumer_a:fence_gate_open",
    inWallPropertyName: "consumer_a:fence_gate_in_wall",
    className: pocketmine\block\FenceGate::class,
    factory: static fn(int $typeId): pocketmine\block\FenceGate => new pocketmine\block\FenceGate(
        new pocketmine\block\BlockIdentifier($typeId),
        "Integration Fence Gate",
        new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)),
        pocketmine\block\utils\WoodType::OAK,
    ),
    palette: AxolotlBucketLabs\Customies\Block\BlockPalette::fullCube($fenceGateIdentifier),
    clientStateOrder: AxolotlBucketLabs\Customies\Block\FenceGateBlockState::all(),
));
$doorIdentifier = "consumer_a:integration_door";
$blocks->register(AxolotlBucketLabs\Customies\Block\DoorBlockDefinitionFactory::create(
    identifier: $doorIdentifier,
    facingPropertyName: "consumer_a:door_facing",
    topPropertyName: "consumer_a:door_top",
    hingeRightPropertyName: "consumer_a:door_hinge_right",
    openPropertyName: "consumer_a:door_open",
    className: pocketmine\block\Door::class,
    factory: static fn(int $typeId): pocketmine\block\Door => new pocketmine\block\Door(
        new pocketmine\block\BlockIdentifier($typeId),
        "Integration Door",
        new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)),
    ),
    palette: AxolotlBucketLabs\Customies\Block\BlockPalette::fullCube($doorIdentifier),
    clientStateOrder: AxolotlBucketLabs\Customies\Block\DoorBlockState::all(),
));
$ladderIdentifier = "consumer_a:integration_ladder";
$blocks->register(AxolotlBucketLabs\Customies\Block\HorizontalFacingBlockDefinitionFactory::create(
    identifier: $ladderIdentifier,
    propertyName: "consumer_a:ladder_facing",
    className: pocketmine\block\Ladder::class,
    factory: static fn(int $typeId): pocketmine\block\Ladder => new pocketmine\block\Ladder(
        new pocketmine\block\BlockIdentifier($typeId),
        "Integration Ladder",
        new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)),
    ),
    palette: AxolotlBucketLabs\Customies\Block\BlockPalette::fullCube($ladderIdentifier),
    clientStateOrder: AxolotlBucketLabs\Customies\Block\HorizontalFacingBlockState::all(),
));
$trapdoorIdentifier = "consumer_a:integration_trapdoor";
$blocks->register(AxolotlBucketLabs\Customies\Block\TrapdoorBlockDefinitionFactory::create(
    identifier: $trapdoorIdentifier,
    facingPropertyName: "consumer_a:trapdoor_facing",
    topPropertyName: "consumer_a:trapdoor_top",
    openPropertyName: "consumer_a:trapdoor_open",
    className: pocketmine\block\Trapdoor::class,
    factory: static fn(int $typeId): pocketmine\block\Trapdoor => new pocketmine\block\Trapdoor(
        new pocketmine\block\BlockIdentifier($typeId),
        "Integration Trapdoor",
        new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)),
    ),
    palette: AxolotlBucketLabs\Customies\Block\BlockPalette::fullCube($trapdoorIdentifier),
    clientStateOrder: AxolotlBucketLabs\Customies\Block\TrapdoorBlockState::all(),
));
$leverIdentifier = "consumer_a:integration_lever";
$blocks->register(AxolotlBucketLabs\Customies\Block\LeverBlockDefinitionFactory::create(
    identifier: $leverIdentifier,
    directionPropertyName: "consumer_a:lever_direction",
    activatedPropertyName: "consumer_a:lever_activated",
    className: pocketmine\block\Lever::class,
    factory: static fn(int $typeId): pocketmine\block\Lever => new pocketmine\block\Lever(
        new pocketmine\block\BlockIdentifier($typeId),
        "Integration Lever",
        new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)),
    ),
    palette: AxolotlBucketLabs\Customies\Block\BlockPalette::fullCube($leverIdentifier),
    clientStateOrder: AxolotlBucketLabs\Customies\Block\LeverBlockState::all(),
));
$ageableIdentifier = "consumer_a:integration_wheat";
$blocks->register(AxolotlBucketLabs\Customies\Block\CropBlockDefinitionFactory::create(
    identifier: $ageableIdentifier,
    className: pocketmine\block\Wheat::class,
    factory: static fn(int $typeId): pocketmine\block\Wheat => new pocketmine\block\Wheat(
        new pocketmine\block\BlockIdentifier($typeId),
        "Integration Wheat",
        new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)),
    ),
    palette: AxolotlBucketLabs\Customies\Block\BlockPalette::fullCube($ageableIdentifier),
    agePropertyName: "consumer_a:wheat_growth",
));
$leavesIdentifier = "consumer_a:integration_leaves";
$leavesPersistentProperty = "consumer_a:leaves_persistent";
$leavesUpdateProperty = "consumer_a:leaves_update";
$blocks->register(AxolotlBucketLabs\Customies\Block\LeavesBlockDefinitionFactory::create(
    identifier: $leavesIdentifier,
    persistentPropertyName: $leavesPersistentProperty,
    updatePropertyName: $leavesUpdateProperty,
    className: pocketmine\block\Leaves::class,
    factory: static fn(int $typeId): pocketmine\block\Leaves => new pocketmine\block\Leaves(
        new pocketmine\block\BlockIdentifier($typeId),
        "Integration Leaves",
        new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)),
        pocketmine\block\utils\LeavesType::OAK,
    ),
    palette: AxolotlBucketLabs\Customies\Block\BlockPalette::fullCube($leavesIdentifier),
    clientStateOrder: AxolotlBucketLabs\Customies\Block\LeavesBlockState::all(),
));
$buttonIdentifier = "consumer_a:integration_button";
$blocks->register(AxolotlBucketLabs\Customies\Block\ButtonBlockDefinitionFactory::create(
    identifier: $buttonIdentifier,
    facingPropertyName: "consumer_a:button_facing",
    pressedPropertyName: "consumer_a:button_pressed",
    className: pocketmine\block\StoneButton::class,
    factory: static fn(int $typeId): pocketmine\block\StoneButton => new pocketmine\block\StoneButton(
        new pocketmine\block\BlockIdentifier($typeId),
        "Integration Button",
        new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)),
    ),
    palette: AxolotlBucketLabs\Customies\Block\BlockPalette::fullCube($buttonIdentifier),
    clientStateOrder: AxolotlBucketLabs\Customies\Block\ButtonBlockState::all(),
));
$hopperIdentifier = "consumer_a:integration_hopper";
$blocks->register(AxolotlBucketLabs\Customies\Block\HopperBlockDefinitionFactory::create(
    identifier: $hopperIdentifier,
    facingPropertyName: "consumer_a:hopper_facing",
    poweredPropertyName: "consumer_a:hopper_powered",
    className: pocketmine\block\Hopper::class,
    factory: static fn(int $typeId): pocketmine\block\Hopper => new pocketmine\block\Hopper(
        new pocketmine\block\BlockIdentifier($typeId),
        "Integration Hopper",
        new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)),
    ),
    palette: AxolotlBucketLabs\Customies\Block\BlockPalette::fullCube($hopperIdentifier),
    clientStateOrder: AxolotlBucketLabs\Customies\Block\HopperBlockState::all(),
));
$furnaceIdentifier = "consumer_a:integration_furnace";
$blocks->register(AxolotlBucketLabs\Customies\Block\FurnaceBlockDefinitionFactory::create(
    identifier: $furnaceIdentifier,
    facingPropertyName: "consumer_a:furnace_facing",
    litPropertyName: "consumer_a:furnace_lit",
    className: pocketmine\block\Furnace::class,
    factory: static fn(int $typeId): pocketmine\block\Furnace => new pocketmine\block\Furnace(
        new pocketmine\block\BlockIdentifier($typeId),
        "Integration Furnace",
        new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)),
        pocketmine\crafting\FurnaceType::FURNACE,
    ),
    palette: AxolotlBucketLabs\Customies\Block\BlockPalette::fullCube($furnaceIdentifier),
    clientStateOrder: AxolotlBucketLabs\Customies\Block\FurnaceBlockState::all(),
));
$lanternIdentifier = "consumer_a:integration_lantern";
$blocks->register(AxolotlBucketLabs\Customies\Block\LanternBlockDefinitionFactory::create(
    identifier: $lanternIdentifier,
    hangingPropertyName: "consumer_a:lantern_hanging",
    className: pocketmine\block\Lantern::class,
    factory: static fn(int $typeId): pocketmine\block\Lantern => new pocketmine\block\Lantern(
        new pocketmine\block\BlockIdentifier($typeId),
        "Integration Lantern",
        new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)),
        15,
    ),
    palette: AxolotlBucketLabs\Customies\Block\BlockPalette::fullCube($lanternIdentifier),
    clientStateOrder: AxolotlBucketLabs\Customies\Block\LanternBlockState::all(),
));
$saplingIdentifier = "consumer_a:integration_sapling";
$blocks->register(AxolotlBucketLabs\Customies\Block\SaplingBlockDefinitionFactory::create(
    identifier: $saplingIdentifier,
    readyPropertyName: "consumer_a:sapling_ready",
    className: pocketmine\block\Sapling::class,
    factory: static fn(int $typeId): pocketmine\block\Sapling => new pocketmine\block\Sapling(
        new pocketmine\block\BlockIdentifier($typeId),
        "Integration Sapling",
        new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)),
        pocketmine\block\utils\SaplingType::OAK,
    ),
    palette: AxolotlBucketLabs\Customies\Block\BlockPalette::fullCube($saplingIdentifier),
    clientStateOrder: AxolotlBucketLabs\Customies\Block\SaplingBlockState::all(),
));
AxolotlBucketLabs\Customies\Examples\SaplingBlock\ExampleContent::register($blocks);
AxolotlBucketLabs\Customies\Examples\LeavesBlock\ExampleContent::register($blocks);
$pillarIdentifier = "consumer_a:integration_pillar";
$pillarAxisProperty = "consumer_a:pillar_axis";
$blocks->register(AxolotlBucketLabs\Customies\Block\PillarBlockDefinitionFactory::create(
    identifier: $pillarIdentifier,
    axisPropertyName: $pillarAxisProperty,
    className: pocketmine\block\SimplePillar::class,
    factory: static fn(int $typeId): pocketmine\block\SimplePillar => new pocketmine\block\SimplePillar(
        new pocketmine\block\BlockIdentifier($typeId),
        "Integration Pillar",
        new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)),
    ),
    palette: AxolotlBucketLabs\Customies\Block\BlockPalette::fullCube($pillarIdentifier),
    clientStateOrder: AxolotlBucketLabs\Customies\Block\PillarBlockState::all(),
));
$wallIdentifier = "consumer_a:integration_wall";
$wallPostProperty = "consumer_a:wall_post";
$wallNorthProperty = "consumer_a:wall_north";
$wallSouthProperty = "consumer_a:wall_south";
$wallWestProperty = "consumer_a:wall_west";
$wallEastProperty = "consumer_a:wall_east";
$blocks->register(AxolotlBucketLabs\Customies\Block\WallBlockDefinitionFactory::create(
    identifier: $wallIdentifier,
    postPropertyName: $wallPostProperty,
    northConnectionPropertyName: $wallNorthProperty,
    southConnectionPropertyName: $wallSouthProperty,
    westConnectionPropertyName: $wallWestProperty,
    eastConnectionPropertyName: $wallEastProperty,
    className: pocketmine\block\Wall::class,
    factory: static fn(int $typeId): pocketmine\block\Wall => new pocketmine\block\Wall(
        new pocketmine\block\BlockIdentifier($typeId),
        "Integration Wall",
        new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)),
    ),
    palette: AxolotlBucketLabs\Customies\Block\BlockPalette::fullCube($wallIdentifier),
    clientStateOrder: AxolotlBucketLabs\Customies\Block\WallBlockState::all(),
));
registerIntegrationBlock(
    $blocks,
    "consumer_b:shared_group_block",
    static fn(int $typeId) => new pocketmine\block\Block(new pocketmine\block\BlockIdentifier($typeId), "Shared Group Block", new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0))),
    static fn(pocketmine\block\Block $block) => pocketmine\data\bedrock\block\BlockStateData::current("consumer_b:shared_group_block", []),
    static fn(int $typeId, pocketmine\data\bedrock\block\convert\BlockStateReader $reader) => new pocketmine\block\Block(new pocketmine\block\BlockIdentifier($typeId), "Shared Group Block", new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0))),
    pocketmine\nbt\tag\CompoundTag::create()->setTag("components", pocketmine\nbt\tag\CompoundTag::create()),
    creativeInfo: $sharedCreativeInfo,
);
$sharedCreativeGroups = [];
foreach (pocketmine\inventory\CreativeInventory::getInstance()->getAllEntries() as $creativeEntry) {
    if ($creativeEntry->getCategory() === pocketmine\inventory\CreativeCategory::ITEMS && $creativeEntry->getGroup()?->getName() === $sharedCreativeGroupName) {
        $sharedCreativeGroups[] = $creativeEntry->getGroup();
    }
}
integrationAssert(count($sharedCreativeGroups) === 4, "Custom item and block registrations must retain the existing creative group");
foreach ($sharedCreativeGroups as $creativeGroup) {
    integrationAssert($creativeGroup === $nativeSharedCreativeGroup, "Custom item and block registrations with the same category and group name must reuse one CreativeGroup object");
}
$otherCategoryCreativeGroup = null;
foreach (pocketmine\inventory\CreativeInventory::getInstance()->getAllEntries() as $creativeEntry) {
    if ($creativeEntry->getCategory() === pocketmine\inventory\CreativeCategory::NATURE && $creativeEntry->getGroup()?->getName() === $sharedCreativeGroupName) {
        $otherCategoryCreativeGroup = $creativeEntry->getGroup();
        break;
    }
}
integrationAssert($otherCategoryCreativeGroup !== null && $otherCategoryCreativeGroup !== $nativeSharedCreativeGroup, "Creative group identity must be scoped to its category");
$block = $blocks->get("consumer_a:storage_block");
$optionalBlock = $blocks->tryGet("consumer_a:storage_block");
$anotherOptionalBlock = $blocks->tryGet("consumer_a:storage_block");
integrationAssert(
    $optionalBlock instanceof pocketmine\block\Block && $optionalBlock !== $anotherOptionalBlock && $optionalBlock->getTypeId() === $blockId,
    "Block registry optional lookup must return an independent registered block",
);
integrationAssert($blocks->tryGet("consumer_b:unknown_block") === null, "Block registry optional lookup must return null for an unknown identifier");
$blockStateData = pocketmine\world\format\io\GlobalBlockStateHandlers::getSerializer()->serialize($block->getStateId());
integrationAssert($blockStateData->getName() === "consumer_a:storage_block", "Custom block state must serialize with its stable identifier");
$blockStateId = pocketmine\world\format\io\GlobalBlockStateHandlers::getDeserializer()->deserialize($blockStateData);
integrationAssert(pocketmine\block\RuntimeBlockStateRegistry::getInstance()->fromStateId($blockStateId)->getTypeId() === $blockId, "Custom block state must resolve to its registered runtime type");
$blockItem = pocketmine\item\StringToItemParser::getInstance()->parse("consumer_a:storage_block");
integrationAssert($blockItem instanceof pocketmine\item\ItemBlock, "Block item identifier must parse through the shared item parser");

$duplicateBlockTypeId = null;
$duplicateBlockRejected = false;
try {
    registerIntegrationBlock(
        $blocks,
        "consumer_a:storage_block",
        static function (int $typeId) use (&$duplicateBlockTypeId): pocketmine\block\Block {
            $duplicateBlockTypeId = $typeId;
            return new pocketmine\block\Block(
                new pocketmine\block\BlockIdentifier($typeId),
                "Duplicate Storage Block",
                new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)),
            );
        },
        static fn(pocketmine\block\Block $block) => pocketmine\data\bedrock\block\BlockStateData::current("consumer_a:storage_block", []),
        static fn(int $typeId, pocketmine\data\bedrock\block\convert\BlockStateReader $reader) => new pocketmine\block\Block(
            new pocketmine\block\BlockIdentifier($typeId),
            "Duplicate Storage Block",
            new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)),
        ),
        pocketmine\nbt\tag\CompoundTag::create()->setTag("components", pocketmine\nbt\tag\CompoundTag::create()),
    );
} catch (InvalidArgumentException $exception) {
    $duplicateBlockRejected = str_contains($exception->getMessage(), "already exists");
}
integrationAssert($duplicateBlockRejected, "A duplicate block palette identifier must be rejected");
if ($duplicateBlockTypeId === null) {
    throw new RuntimeException("Duplicate block factory did not receive a type ID");
}
$duplicateRuntimeStateRegistered = false;
foreach (pocketmine\block\RuntimeBlockStateRegistry::getInstance()->getAllKnownStates() as $registeredBlockState) {
    if ($registeredBlockState->getTypeId() === $duplicateBlockTypeId) {
        $duplicateRuntimeStateRegistered = true;
        break;
    }
}
integrationAssert(!$duplicateRuntimeStateRegistered, "A rejected duplicate block must not enter the runtime state registry");
integrationAssert(
    !pocketmine\world\format\io\GlobalBlockStateHandlers::getSerializer()->isRegistered(new pocketmine\block\Block(
        new pocketmine\block\BlockIdentifier($duplicateBlockTypeId),
        "Duplicate Storage Block",
        new pocketmine\block\BlockTypeInfo(new pocketmine\block\BlockBreakInfo(1.0)),
    )),
    "A rejected duplicate block must not register a global state serializer",
);
$retainedStorageBlock = $blocks->get("consumer_a:storage_block");
integrationAssert($retainedStorageBlock->getTypeId() === $blockId, "A rejected duplicate block must leave the existing registry entry intact");

$retainedItemStateBlocks = [];
$itemStateBlockIdentifier = "consumer_b:item_stateful_block";
registerIntegrationBlock(
    $blocks,
    $itemStateBlockIdentifier,
    static function (int $typeId) use (&$retainedItemStateBlocks): IntegrationItemStateBlock {
        $block = new IntegrationItemStateBlock(new pocketmine\block\BlockIdentifier($typeId));
        $retainedItemStateBlocks[] = $block;
        return $block;
    },
    static fn(pocketmine\block\Block $block) => pocketmine\data\bedrock\block\BlockStateData::current(
        $itemStateBlockIdentifier,
        ["consumer_b:charged" => new pocketmine\nbt\tag\ByteTag($block instanceof IntegrationItemStateBlock && $block->isCharged() ? 1 : 0)],
    ),
    static function (int $typeId, pocketmine\data\bedrock\block\convert\BlockStateReader $reader): pocketmine\block\Block {
        return new IntegrationItemStateBlock(new pocketmine\block\BlockIdentifier($typeId), $reader->readBool("consumer_b:charged"));
    },
    pocketmine\nbt\tag\CompoundTag::create()
        ->setTag("components", pocketmine\nbt\tag\CompoundTag::create())
        ->setTag("properties", new pocketmine\nbt\tag\ListTag([
            pocketmine\nbt\tag\CompoundTag::create()
                ->setString("name", "consumer_b:charged")
                ->setTag("enum", new pocketmine\nbt\tag\ListTag([new pocketmine\nbt\tag\ByteTag(0), new pocketmine\nbt\tag\ByteTag(1)])),
        ])),
    clientStateOrder: [
        pocketmine\data\bedrock\block\BlockStateData::current($itemStateBlockIdentifier, ["consumer_b:charged" => new pocketmine\nbt\tag\ByteTag(0)]),
        pocketmine\data\bedrock\block\BlockStateData::current($itemStateBlockIdentifier, ["consumer_b:charged" => new pocketmine\nbt\tag\ByteTag(1)]),
    ],
);
$retainedItemStatePrototype = $retainedItemStateBlocks[0] ?? throw new LogicException("Item state block factory did not retain its prototype");
$retainedItemStatePrototype->setCharged(true);
$parsedItemStateBlock = pocketmine\item\StringToItemParser::getInstance()->parse($itemStateBlockIdentifier);
$parsedItemState = $parsedItemStateBlock instanceof pocketmine\item\ItemBlock ? $parsedItemStateBlock->getBlock() : null;
integrationAssert(
    $parsedItemState instanceof IntegrationItemStateBlock && !$parsedItemState->isCharged(),
    "Block item parser prototypes must be isolated from references retained by consumer factories",
);

$multiStateIdentifier = "consumer_b:stateful_block";
$multiStateProperties = new pocketmine\nbt\tag\ListTag([
    pocketmine\nbt\tag\CompoundTag::create()
        ->setString("name", "consumer_b:open")
        ->setTag("enum", new pocketmine\nbt\tag\ListTag([new pocketmine\nbt\tag\ByteTag(0), new pocketmine\nbt\tag\ByteTag(1)])),
]);
registerIntegrationBlock(
    $blocks,
    $multiStateIdentifier,
    static fn(int $typeId) => new IntegrationMultiStateBlock(new pocketmine\block\BlockIdentifier($typeId)),
    static fn(pocketmine\block\Block $block) => pocketmine\data\bedrock\block\BlockStateData::current($multiStateIdentifier, ["consumer_b:open" => new pocketmine\nbt\tag\ByteTag($block instanceof IntegrationMultiStateBlock && $block->isOpen() ? 1 : 0)]),
    static function (int $typeId, pocketmine\data\bedrock\block\convert\BlockStateReader $reader): pocketmine\block\Block {
        $block = new IntegrationMultiStateBlock(new pocketmine\block\BlockIdentifier($typeId));
        $block->setOpen($reader->readBool("consumer_b:open"));
        return $block;
    },
    pocketmine\nbt\tag\CompoundTag::create()
        ->setTag("components", pocketmine\nbt\tag\CompoundTag::create())
        ->setTag("properties", $multiStateProperties),
    clientStateOrder: [
        pocketmine\data\bedrock\block\BlockStateData::current($multiStateIdentifier, ["consumer_b:open" => new pocketmine\nbt\tag\ByteTag(1)]),
        pocketmine\data\bedrock\block\BlockStateData::current($multiStateIdentifier, ["consumer_b:open" => new pocketmine\nbt\tag\ByteTag(0)]),
    ],
);

$registerMultiStateBlock = static function (string $identifier, pocketmine\nbt\tag\CompoundTag $paletteData) use ($blocks): void {
    registerIntegrationBlock(
        $blocks,
        $identifier,
        static fn(int $typeId) => new IntegrationMultiStateBlock(new pocketmine\block\BlockIdentifier($typeId)),
        static fn(pocketmine\block\Block $block) => pocketmine\data\bedrock\block\BlockStateData::current($identifier, ["consumer_b:open" => new pocketmine\nbt\tag\ByteTag($block instanceof IntegrationMultiStateBlock && $block->isOpen() ? 1 : 0)]),
        static function (int $typeId, pocketmine\data\bedrock\block\convert\BlockStateReader $reader): pocketmine\block\Block {
            $block = new IntegrationMultiStateBlock(new pocketmine\block\BlockIdentifier($typeId));
            $block->setOpen($reader->readBool("consumer_b:open"));
            return $block;
        },
        $paletteData,
        clientStateOrder: [
            pocketmine\data\bedrock\block\BlockStateData::current($identifier, ["consumer_b:open" => new pocketmine\nbt\tag\ByteTag(1)]),
            pocketmine\data\bedrock\block\BlockStateData::current($identifier, ["consumer_b:open" => new pocketmine\nbt\tag\ByteTag(0)]),
        ],
    );
};

$registerSingleStateBlockWithValue = static function (string $identifier, pocketmine\nbt\tag\Tag $stateValue) use ($blocks): void {
    $propertyName = "consumer_b:value";
    registerIntegrationBlock(
        $blocks,
        $identifier,
        static fn(int $typeId) => new IntegrationSingleStateBlock(new pocketmine\block\BlockIdentifier($typeId)),
        static fn(pocketmine\block\Block $block) => pocketmine\data\bedrock\block\BlockStateData::current($identifier, [$propertyName => $stateValue]),
        static function (int $typeId, pocketmine\data\bedrock\block\convert\BlockStateReader $reader) use ($propertyName): pocketmine\block\Block {
            $reader->ignored($propertyName);
            return new IntegrationSingleStateBlock(new pocketmine\block\BlockIdentifier($typeId));
        },
        pocketmine\nbt\tag\CompoundTag::create()
            ->setTag("components", pocketmine\nbt\tag\CompoundTag::create())
            ->setTag("properties", new pocketmine\nbt\tag\ListTag([
                pocketmine\nbt\tag\CompoundTag::create()
                    ->setString("name", $propertyName)
                    ->setTag("enum", new pocketmine\nbt\tag\ListTag([$stateValue])),
            ])),
    );
};

$registerSingleStateBlockWithValue("consumer_b:integer_state_value", new pocketmine\nbt\tag\IntTag(42));
$registerSingleStateBlockWithValue("consumer_b:string_state_value", new pocketmine\nbt\tag\StringTag("north"));

$missingPalettePropertyRejected = false;
try {
    $registerMultiStateBlock(
        "consumer_b:missing_palette_property",
        pocketmine\nbt\tag\CompoundTag::create()->setTag("components", pocketmine\nbt\tag\CompoundTag::create()),
    );
} catch (InvalidArgumentException $exception) {
    $missingPalettePropertyRejected = str_contains($exception->getMessage(), "must exactly match every generated state");
}
integrationAssert($missingPalettePropertyRejected, "Custom block palette properties must declare every generated state property");

$missingPaletteEnumValueRejected = false;
try {
    $registerMultiStateBlock(
        "consumer_b:missing_palette_enum_value",
        pocketmine\nbt\tag\CompoundTag::create()
            ->setTag("components", pocketmine\nbt\tag\CompoundTag::create())
            ->setTag("properties", new pocketmine\nbt\tag\ListTag([
                pocketmine\nbt\tag\CompoundTag::create()
                    ->setString("name", "consumer_b:open")
                    ->setTag("enum", new pocketmine\nbt\tag\ListTag([new pocketmine\nbt\tag\ByteTag(1)])),
            ])),
    );
} catch (InvalidArgumentException $exception) {
    $missingPaletteEnumValueRejected = str_contains($exception->getMessage(), "is missing from the palette enum");
}
integrationAssert($missingPaletteEnumValueRejected, "Custom block palette enums must contain every generated state value");

$unusedPaletteEnumValueRejected = false;
try {
    $registerMultiStateBlock(
        "consumer_b:unused_palette_enum_value",
        pocketmine\nbt\tag\CompoundTag::create()
            ->setTag("components", pocketmine\nbt\tag\CompoundTag::create())
            ->setTag("properties", new pocketmine\nbt\tag\ListTag([
                pocketmine\nbt\tag\CompoundTag::create()
                    ->setString("name", "consumer_b:open")
                    ->setTag("enum", new pocketmine\nbt\tag\ListTag([
                        new pocketmine\nbt\tag\ByteTag(0),
                        new pocketmine\nbt\tag\ByteTag(1),
                        new pocketmine\nbt\tag\ByteTag(2),
                    ])),
            ])),
    );
} catch (InvalidArgumentException $exception) {
    $unusedPaletteEnumValueRejected = str_contains($exception->getMessage(), "more values than generated states");
}
integrationAssert($unusedPaletteEnumValueRejected, "Custom block palette enums must not contain unused state values");

$incompletePaletteCombinationRejected = false;
try {
    $partialCombinationIdentifier = "consumer_b:incomplete_palette_combination";
    $booleanEnum = static fn() => new pocketmine\nbt\tag\ListTag([new pocketmine\nbt\tag\ByteTag(0), new pocketmine\nbt\tag\ByteTag(1)]);
    registerIntegrationBlock(
        $blocks,
        $partialCombinationIdentifier,
        static fn(int $typeId) => new IntegrationPartialCombinationBlock(new pocketmine\block\BlockIdentifier($typeId)),
        static fn(pocketmine\block\Block $block) => pocketmine\data\bedrock\block\BlockStateData::current($partialCombinationIdentifier, [
            "consumer_b:open" => new pocketmine\nbt\tag\ByteTag($block instanceof IntegrationPartialCombinationBlock && $block->isOpen() ? 1 : 0),
            "consumer_b:powered" => new pocketmine\nbt\tag\ByteTag($block instanceof IntegrationPartialCombinationBlock && $block->isPowered() ? 1 : 0),
        ]),
        static function (int $typeId, pocketmine\data\bedrock\block\convert\BlockStateReader $reader): pocketmine\block\Block {
            $block = new IntegrationPartialCombinationBlock(new pocketmine\block\BlockIdentifier($typeId));
            $block->setStates($reader->readBool("consumer_b:open"), $reader->readBool("consumer_b:powered"));
            return $block;
        },
        pocketmine\nbt\tag\CompoundTag::create()
            ->setTag("components", pocketmine\nbt\tag\CompoundTag::create())
            ->setTag("properties", new pocketmine\nbt\tag\ListTag([
                pocketmine\nbt\tag\CompoundTag::create()->setString("name", "consumer_b:open")->setTag("enum", $booleanEnum()),
                pocketmine\nbt\tag\CompoundTag::create()->setString("name", "consumer_b:powered")->setTag("enum", $booleanEnum()),
            ])),
        clientStateOrder: [
            pocketmine\data\bedrock\block\BlockStateData::current($partialCombinationIdentifier, ["consumer_b:open" => new pocketmine\nbt\tag\ByteTag(0), "consumer_b:powered" => new pocketmine\nbt\tag\ByteTag(0)]),
            pocketmine\data\bedrock\block\BlockStateData::current($partialCombinationIdentifier, ["consumer_b:open" => new pocketmine\nbt\tag\ByteTag(1), "consumer_b:powered" => new pocketmine\nbt\tag\ByteTag(0)]),
            pocketmine\data\bedrock\block\BlockStateData::current($partialCombinationIdentifier, ["consumer_b:open" => new pocketmine\nbt\tag\ByteTag(0), "consumer_b:powered" => new pocketmine\nbt\tag\ByteTag(1)]),
        ],
    );
} catch (InvalidArgumentException $exception) {
    $incompletePaletteCombinationRejected = str_contains($exception->getMessage(), "state combinations");
}
integrationAssert($incompletePaletteCombinationRejected, "Custom block palettes must map every declared state combination to a runtime state");

$unsupportedPaletteEnumValueRejected = false;
try {
    $registerMultiStateBlock(
        "consumer_b:unsupported_palette_enum_value",
        pocketmine\nbt\tag\CompoundTag::create()
            ->setTag("components", pocketmine\nbt\tag\CompoundTag::create())
            ->setTag("properties", new pocketmine\nbt\tag\ListTag([
                pocketmine\nbt\tag\CompoundTag::create()
                    ->setString("name", "consumer_b:open")
                    ->setTag("enum", new pocketmine\nbt\tag\ListTag([pocketmine\nbt\tag\CompoundTag::create()])),
            ])),
    );
} catch (InvalidArgumentException $exception) {
    $unsupportedPaletteEnumValueRejected = str_contains($exception->getMessage(), "value type unsupported by Bedrock");
}
integrationAssert($unsupportedPaletteEnumValueRejected, "Custom block palette enums must use Bedrock-supported state value types");

foreach ([
    "short" => new pocketmine\nbt\tag\ShortTag(1),
    "byte_out_of_range" => new pocketmine\nbt\tag\ByteTag(2),
    "long" => new pocketmine\nbt\tag\LongTag(1),
    "float" => new pocketmine\nbt\tag\FloatTag(1.0),
    "double" => new pocketmine\nbt\tag\DoubleTag(1.0),
] as $case => $stateValue) {
    $unsupportedStateValueRejected = false;
    try {
        $registerSingleStateBlockWithValue("consumer_b:unsupported_state_$case", $stateValue);
    } catch (InvalidArgumentException $exception) {
        $unsupportedStateValueRejected = str_contains($exception->getMessage(), "value type unsupported by Bedrock");
    }
    integrationAssert($unsupportedStateValueRejected, "Block palette state values of type $case must be rejected by Bedrock schema validation");
}

$invalidDefaultRejected = false;
$invalidDefaultTypeId = null;
try {
    registerIntegrationBlock(
        $blocks,
        "consumer_b:invalid_default_block",
        static function (int $typeId) use (&$invalidDefaultTypeId): IntegrationInvalidDefaultBlock {
            $invalidDefaultTypeId = $typeId;
            return new IntegrationInvalidDefaultBlock(new pocketmine\block\BlockIdentifier($typeId));
        },
        static fn(pocketmine\block\Block $block) => pocketmine\data\bedrock\block\BlockStateData::current(
            "consumer_b:invalid_default_block",
            ["consumer_b:open" => new pocketmine\nbt\tag\ByteTag($block instanceof IntegrationInvalidDefaultBlock && $block->isOpen() ? 1 : 0)],
        ),
        static function (int $typeId, pocketmine\data\bedrock\block\convert\BlockStateReader $reader): pocketmine\block\Block {
            return new IntegrationInvalidDefaultBlock(new pocketmine\block\BlockIdentifier($typeId), $reader->readBool("consumer_b:open"));
        },
        pocketmine\nbt\tag\CompoundTag::create()->setTag("components", pocketmine\nbt\tag\CompoundTag::create()),
    );
} catch (InvalidArgumentException) {
    $invalidDefaultRejected = true;
}
integrationAssert($invalidDefaultRejected, "A custom block factory must return a registered state");
integrationAssert($invalidDefaultTypeId !== null, "Invalid block registration must reach default-state validation");
integrationAssert($blocks->tryGet("consumer_b:invalid_default_block") === null, "Rejected block registration must not enter the custom block registry");
integrationAssert(
    pocketmine\world\format\io\GlobalBlockStateHandlers::getDeserializer()->getDeserializerForId("consumer_b:invalid_default_block") === null,
    "Rejected block registration must not leave a global block state deserializer",
);
integrationAssert(
    pocketmine\item\StringToItemParser::getInstance()->parse("consumer_b:invalid_default_block") === null,
    "Rejected block registration must not leave a block item parser entry",
);
$invalidDefaultRuntimeStateRegistered = false;
foreach (pocketmine\block\RuntimeBlockStateRegistry::getInstance()->getAllKnownStates() as $registeredBlockState) {
    if ($registeredBlockState->getTypeId() === $invalidDefaultTypeId) {
        $invalidDefaultRuntimeStateRegistered = true;
        break;
    }
}
integrationAssert(!$invalidDefaultRuntimeStateRegistered, "Rejected block registration must not leave runtime states registered");

$entities = new AxolotlBucketLabs\Customies\Registry\EntityRegistry($contentRegistry);
$dialogueEntityFactory = static fn(pocketmine\world\World $world, pocketmine\nbt\tag\CompoundTag $nbt): pocketmine\entity\Entity => new IntegrationDialogueEntity(pocketmine\entity\EntityDataHelper::parseLocation($nbt, $world), $nbt);
$entityIdentifierMismatchRejected = false;
try {
    $entities->register(new AxolotlBucketLabs\Customies\Entity\EntityDefinition(
        identifier: "consumer_b:wrong_dialogue_entity",
        className: IntegrationDialogueEntity::class,
        factory: $dialogueEntityFactory,
        saveNames: ["consumer_b:wrong_dialogue_entity"],
    ));
} catch (InvalidArgumentException) {
    $entityIdentifierMismatchRejected = true;
}
integrationAssert($entityIdentifierMismatchRejected, "Registered entity identifiers must match the class network type identifier");
$duplicateSaveNamesRejected = false;
try {
    $entities->register(new AxolotlBucketLabs\Customies\Entity\EntityDefinition(
        identifier: "consumer_b:dialogue_entity",
        className: IntegrationDialogueEntity::class,
        factory: $dialogueEntityFactory,
        saveNames: ["consumer_b:dialogue_entity", "consumer_b:dialogue_entity"],
    ));
} catch (InvalidArgumentException) {
    $duplicateSaveNamesRejected = true;
}
integrationAssert($duplicateSaveNamesRejected, "Entity save names must not contain repeated aliases");
$entities->register(new AxolotlBucketLabs\Customies\Entity\EntityDefinition(
    identifier: "consumer_b:dialogue_entity",
    className: IntegrationDialogueEntity::class,
    factory: $dialogueEntityFactory,
    saveNames: ["consumer_b:dialogue_entity"],
));
$entities->register(new AxolotlBucketLabs\Customies\Entity\EntityDefinition(
    identifier: "consumer_b:factory_owner_entity",
    className: IntegrationFactoryOwnerEntity::class,
    factory: static fn(pocketmine\world\World $world, pocketmine\nbt\tag\CompoundTag $nbt): pocketmine\entity\Entity => (new ReflectionClass(IntegrationDialogueEntity::class))->newInstanceWithoutConstructor(),
    saveNames: ["consumer_b:factory_owner_entity"],
));
$wrongEntityClassRejected = false;
try {
    $uninitializedWorld = (new ReflectionClass(pocketmine\world\World::class))->newInstanceWithoutConstructor();
    pocketmine\entity\EntityFactory::getInstance()->createFromData($uninitializedWorld, pocketmine\nbt\tag\CompoundTag::create()->setString("identifier", "consumer_b:factory_owner_entity"));
} catch (UnexpectedValueException) {
    $wrongEntityClassRejected = true;
}
integrationAssert($wrongEntityClassRejected, "Entity deserialization factories must return their registered class");

AxolotlBucketLabs\Customies\Examples\CustomItems\ExampleContent::register($items);
AxolotlBucketLabs\Customies\Examples\CustomComponents\ExampleContent::register($items);
AxolotlBucketLabs\Customies\Examples\CustomBlocks\ExampleContent::register($blocks);
AxolotlBucketLabs\Customies\Examples\BlockPermutations\ExampleContent::register($blocks);
AxolotlBucketLabs\Customies\Examples\PillarBlock\ExampleContent::register($blocks);
AxolotlBucketLabs\Customies\Examples\SlabBlock\ExampleContent::register($blocks);
AxolotlBucketLabs\Customies\Examples\FenceBlock\ExampleContent::register($blocks);
AxolotlBucketLabs\Customies\Examples\StairBlock\ExampleContent::register($blocks);
AxolotlBucketLabs\Customies\Examples\DoorBlock\ExampleContent::register($blocks);
AxolotlBucketLabs\Customies\Examples\TrapdoorBlock\ExampleContent::register($blocks);
AxolotlBucketLabs\Customies\Examples\LadderBlock\ExampleContent::register($blocks);
AxolotlBucketLabs\Customies\Examples\ButtonBlock\ExampleContent::register($blocks);
AxolotlBucketLabs\Customies\Examples\LeverBlock\ExampleContent::register($blocks);
AxolotlBucketLabs\Customies\Examples\FenceGateBlock\ExampleContent::register($blocks);
AxolotlBucketLabs\Customies\Examples\LanternBlock\ExampleContent::register($blocks);
AxolotlBucketLabs\Customies\Examples\LightableBlock\ExampleContent::register($blocks);
AxolotlBucketLabs\Customies\Examples\NetherWartBlock\ExampleContent::register($blocks);
$netherWartBlock = $blocks->get(AxolotlBucketLabs\Customies\Examples\NetherWartBlock\ExampleContent::BLOCK_ID);
integrationAssert(
    $netherWartBlock instanceof AxolotlBucketLabs\Customies\Examples\NetherWartBlock\CustomNetherWart
        && $netherWartBlock->getMaxAge() === pocketmine\block\NetherWartPlant::MAX_AGE,
    "Nether Wart example must use the native ageable block and maximum age",
);
AxolotlBucketLabs\Customies\Examples\FlowerBlock\ExampleContent::register($blocks);
$dandelion = $blocks->get(AxolotlBucketLabs\Customies\Examples\FlowerBlock\ExampleContent::BLOCK_ID);
integrationAssert(
    $dandelion instanceof AxolotlBucketLabs\Customies\Examples\FlowerBlock\Dandelion
        && !$dandelion->isSolid()
        && $dandelion->canBeFlowedInto(),
    "Flower example must preserve the native flowable, non-solid block behavior",
);
AxolotlBucketLabs\Customies\Examples\GrassPathBlock\ExampleContent::register($blocks);
$grassPathBlock = $blocks->get(AxolotlBucketLabs\Customies\Examples\GrassPathBlock\ExampleContent::BLOCK_ID);
integrationAssert(
    $grassPathBlock instanceof AxolotlBucketLabs\Customies\Examples\GrassPathBlock\CustomGrassPath
        && $grassPathBlock->getSupportType(pocketmine\math\Facing::UP) === pocketmine\block\utils\SupportType::EDGE
        && $grassPathBlock->getSupportType(pocketmine\math\Facing::DOWN) === pocketmine\block\utils\SupportType::FULL,
    "Grass Path example must preserve the native upper-edge and lower-full support faces",
);
AxolotlBucketLabs\Customies\Examples\HopperBlock\ExampleContent::register($blocks);
$hopperBlock = $blocks->get(AxolotlBucketLabs\Customies\Examples\HopperBlock\ExampleContent::BLOCK_ID);
integrationAssert(
    $hopperBlock->getIdInfo()->getTileClass() === pocketmine\block\tile\Hopper::class
        && pocketmine\block\tile\TileFactory::getInstance()->isRegistered(pocketmine\block\tile\Hopper::class),
    "Custom hopper example must bind Axolotl-MP's registered hopper tile",
);
AxolotlBucketLabs\Customies\Examples\WallBlock\ExampleContent::register($blocks);
$wallBlock = $blocks->get(AxolotlBucketLabs\Customies\Examples\WallBlock\ExampleContent::BLOCK_ID);
integrationAssert(
    $wallBlock instanceof AxolotlBucketLabs\Customies\Examples\WallBlock\StoneWall,
    "Custom wall example must register its native Axolotl-MP Wall subclass",
);
AxolotlBucketLabs\Customies\Examples\FurnaceBlock\ExampleContent::register($blocks);
$furnaceBlock = $blocks->get(AxolotlBucketLabs\Customies\Examples\FurnaceBlock\ExampleContent::BLOCK_ID);
integrationAssert(
    $furnaceBlock->getIdInfo()->getTileClass() === pocketmine\block\tile\NormalFurnace::class
        && pocketmine\block\tile\TileFactory::getInstance()->isRegistered(pocketmine\block\tile\NormalFurnace::class),
    "Custom furnace example must bind Axolotl-MP's registered native furnace tile",
);
AxolotlBucketLabs\Customies\Examples\CustomTools\ExampleContent::register($items);
AxolotlBucketLabs\Customies\Examples\CustomWeapons\ExampleContent::register($items);
AxolotlBucketLabs\Customies\Examples\CustomArmor\ExampleContent::register($items);
AxolotlBucketLabs\Customies\Examples\CustomFood\ExampleContent::register($items);
AxolotlBucketLabs\Customies\Examples\CreativeInventory\ExampleContent::register($items, $blocks);
$exampleCraftingManager = new pocketmine\crafting\CraftingManager();
AxolotlBucketLabs\Customies\Examples\CraftingRecipes\ExampleContent::register($items, $exampleCraftingManager);
$exampleCraftingManager->getFurnaceRecipeManager(pocketmine\crafting\FurnaceType::BLAST_FURNACE)->register(
    AxolotlBucketLabs\Customies\Crafting\FurnaceRecipeFactory::fromIngredient(
        pocketmine\item\VanillaItems::RAW_IRON(),
        $items->get(AxolotlBucketLabs\Customies\Examples\CraftingRecipes\ExampleContent::ITEM_ID),
    ),
);
$exampleCraftingManager->registerPotionTypeRecipe(
    AxolotlBucketLabs\Customies\Crafting\PotionTypeRecipeFactory::fromItems(
        pocketmine\item\VanillaItems::POTION(),
        pocketmine\item\VanillaItems::GLOWSTONE_DUST(),
        $items->get(AxolotlBucketLabs\Customies\Examples\CraftingRecipes\ExampleContent::ITEM_ID),
    ),
);
$exampleCraftingManager->registerPotionContainerChangeRecipe(
    AxolotlBucketLabs\Customies\Crafting\PotionContainerChangeRecipeFactory::fromItems(
        pocketmine\item\VanillaItems::SPLASH_POTION(),
        pocketmine\item\VanillaItems::DRAGON_BREATH(),
        pocketmine\item\VanillaItems::LINGERING_POTION(),
    ),
);
AxolotlBucketLabs\Customies\Examples\SerializationAndPersistence\SerializationExampleContent::register($items);
AxolotlBucketLabs\Customies\Examples\CustomGeometry\GeometryExampleContent::register($items);
AxolotlBucketLabs\Customies\Examples\CustomEntities\EntityExampleContent::register($entities, $items);

$robotSpawnEgg = $items->get(AxolotlBucketLabs\Customies\Examples\CustomEntities\EntityExampleContent::SPAWN_EGG_ID);
integrationAssert($robotSpawnEgg instanceof pocketmine\item\SpawnEgg, "The custom entity example must register a native spawn egg item");

$consumerFixturePath = getenv("CUSTOMIES_CONSUMER_FIXTURE");
$consumerAutoloadPath = getenv("CUSTOMIES_CONSUMER_AUTOLOAD");
$consumerEntityIdentifiers = [];
if ($consumerFixturePath !== false || $consumerAutoloadPath !== false) {
    if ($consumerFixturePath === false || trim($consumerFixturePath) === "" || $consumerAutoloadPath === false || trim($consumerAutoloadPath) === "") {
        throw new RuntimeException("CUSTOMIES_CONSUMER_FIXTURE and CUSTOMIES_CONSUMER_AUTOLOAD must be set together");
    }
    if (!is_file($consumerAutoloadPath) || !is_file($consumerFixturePath)) {
        throw new RuntimeException("The configured consumer integration autoloader or fixture does not exist");
    }
    require_once $consumerAutoloadPath;
    customiesPrioritizeAxolotlAutoloaders();
    $consumerFixture = require $consumerFixturePath;
    if (!$consumerFixture instanceof AxolotlBucketLabs\Customies\Tests\Integration\ConsumerIntegrationFixture) {
        throw new RuntimeException("The consumer integration fixture must implement ConsumerIntegrationFixture");
    }
    $consumerEntityIdentifiers = $consumerFixture->register($items, $blocks, $entities);
}

$exampleFood = $items->get(AxolotlBucketLabs\Customies\Examples\CustomFood\ExampleContent::ITEM_ID);
if (!$exampleFood instanceof AxolotlBucketLabs\Customies\Examples\CustomFood\HardBiscuit) {
    throw new RuntimeException("The custom food example must create its documented food class");
}
integrationAssert($exampleFood->getFoodRestore() === 5 && $exampleFood->getSaturationRestore() === 6.0, "Custom food values must match the server item class");
integrationAssert($items->get(AxolotlBucketLabs\Customies\Examples\CustomTools\ExampleContent::ITEM_ID) instanceof pocketmine\item\Pickaxe, "The custom tool example must use native pickaxe behavior");
integrationAssert($items->get(AxolotlBucketLabs\Customies\Examples\CustomWeapons\ExampleContent::ITEM_ID) instanceof pocketmine\item\Sword, "The custom weapon example must use native sword behavior");
integrationAssert($items->get(AxolotlBucketLabs\Customies\Examples\CustomArmor\ExampleContent::ITEM_ID) instanceof pocketmine\item\Armor, "The custom armor example must use native armor behavior");

$pear = $items->get(AxolotlBucketLabs\Customies\Examples\SerializationAndPersistence\SerializationExampleContent::ITEM_ID);
if (!$pear instanceof AxolotlBucketLabs\Customies\Examples\SerializationAndPersistence\MarkedPear) {
    throw new RuntimeException("The persistence example factory returned an unexpected item class");
}
$pear->setQuality(5);
$savedPear = pocketmine\world\format\io\GlobalItemDataHandlers::getSerializer()->serializeType($pear);
$restoredPear = pocketmine\world\format\io\GlobalItemDataHandlers::getDeserializer()->deserializeType($savedPear);
integrationAssert($restoredPear instanceof AxolotlBucketLabs\Customies\Examples\SerializationAndPersistence\MarkedPear && $restoredPear->getQuality() === 5, "Custom item metadata must survive the example SavedItemData callbacks");

$exampleDie = $blocks->get(AxolotlBucketLabs\Customies\Examples\BlockPermutations\ExampleContent::BLOCK_ID);
if (!$exampleDie instanceof AxolotlBucketLabs\Customies\Examples\BlockPermutations\NumberedDie) {
    throw new RuntimeException("The block permutation example factory returned an unexpected block class");
}
$exampleLamp = $blocks->get(AxolotlBucketLabs\Customies\Examples\LightableBlock\ExampleContent::BLOCK_ID);
integrationAssert($exampleLamp instanceof AxolotlBucketLabs\Customies\Examples\LightableBlock\LampBlock, "The lightable block example must use Axolotl-MP's native redstone lamp");
$exampleSlab = $blocks->get(AxolotlBucketLabs\Customies\Examples\SlabBlock\ExampleContent::BLOCK_ID);
integrationAssert($exampleSlab instanceof AxolotlBucketLabs\Customies\Examples\SlabBlock\OakSlab, "The slab example must use Axolotl-MP's native slab behavior");
integrationAssert(count(iterator_to_array($exampleSlab->generateStatePermutations())) === 3, "The slab example must generate its bottom, top, and double states");
$exampleFence = $blocks->get(AxolotlBucketLabs\Customies\Examples\FenceBlock\ExampleContent::BLOCK_ID);
integrationAssert($exampleFence instanceof AxolotlBucketLabs\Customies\Examples\FenceBlock\OakFence, "The fence example must use Axolotl-MP's native fence behavior");
integrationAssert(count(iterator_to_array($exampleFence->generateStatePermutations())) === 16, "The fence example must generate every native horizontal connection state");
$exampleStair = $blocks->get(AxolotlBucketLabs\Customies\Examples\StairBlock\ExampleContent::BLOCK_ID);
integrationAssert($exampleStair instanceof AxolotlBucketLabs\Customies\Examples\StairBlock\OakStair, "The stair example must use Axolotl-MP's native stair behavior");
integrationAssert(count(iterator_to_array($exampleStair->generateStatePermutations())) === 40, "The stair example must generate every native facing, half, and corner state");
$exampleDoor = $blocks->get(AxolotlBucketLabs\Customies\Examples\DoorBlock\ExampleContent::BLOCK_ID);
integrationAssert($exampleDoor instanceof AxolotlBucketLabs\Customies\Examples\DoorBlock\OakDoor, "The door example must use Axolotl-MP's native door behavior");
integrationAssert(count(iterator_to_array($exampleDoor->generateStatePermutations())) === 32, "The door example must generate every native facing, half, hinge, and open state");
$exampleTrapdoor = $blocks->get(AxolotlBucketLabs\Customies\Examples\TrapdoorBlock\ExampleContent::BLOCK_ID);
integrationAssert($exampleTrapdoor instanceof AxolotlBucketLabs\Customies\Examples\TrapdoorBlock\OakTrapdoor, "The trapdoor example must use Axolotl-MP's native wooden trapdoor behavior");
integrationAssert(count(iterator_to_array($exampleTrapdoor->generateStatePermutations())) === 16, "The trapdoor example must generate every native facing, half, and open state");
$exampleLadder = $blocks->get(AxolotlBucketLabs\Customies\Examples\LadderBlock\ExampleContent::BLOCK_ID);
integrationAssert($exampleLadder instanceof AxolotlBucketLabs\Customies\Examples\LadderBlock\OakLadder, "The ladder example must use Axolotl-MP's native ladder behavior");
integrationAssert(count(iterator_to_array($exampleLadder->generateStatePermutations())) === 4, "The ladder example must generate all horizontal facing states");
$exampleButton = $blocks->get(AxolotlBucketLabs\Customies\Examples\ButtonBlock\ExampleContent::BLOCK_ID);
integrationAssert($exampleButton instanceof AxolotlBucketLabs\Customies\Examples\ButtonBlock\OakButton, "The button example must use Axolotl-MP's native wooden button behavior");
integrationAssert(count(iterator_to_array($exampleButton->generateStatePermutations())) === 12, "The button example must generate every native facing and pressed state");
$exampleLever = $blocks->get(AxolotlBucketLabs\Customies\Examples\LeverBlock\ExampleContent::BLOCK_ID);
integrationAssert($exampleLever instanceof AxolotlBucketLabs\Customies\Examples\LeverBlock\OakLever, "The lever example must use Axolotl-MP's native lever behavior");
integrationAssert(count(iterator_to_array($exampleLever->generateStatePermutations())) === 16, "The lever example must generate every native direction and activation state");
$exampleFenceGate = $blocks->get(AxolotlBucketLabs\Customies\Examples\FenceGateBlock\ExampleContent::BLOCK_ID);
integrationAssert($exampleFenceGate instanceof AxolotlBucketLabs\Customies\Examples\FenceGateBlock\OakFenceGate, "The fence gate example must use Axolotl-MP's native fence gate behavior");
integrationAssert(count(iterator_to_array($exampleFenceGate->generateStatePermutations())) === 16, "The fence gate example must generate every native facing, open, and in-wall state");
$exampleLantern = $blocks->get(AxolotlBucketLabs\Customies\Examples\LanternBlock\ExampleContent::BLOCK_ID);
integrationAssert($exampleLantern instanceof AxolotlBucketLabs\Customies\Examples\LanternBlock\OakLantern, "The lantern example must use Axolotl-MP's native lantern behavior");
integrationAssert(count(iterator_to_array($exampleLantern->generateStatePermutations())) === 2, "The lantern example must generate its floor and hanging states");
$exampleDieStates = array_values(iterator_to_array($exampleDie->generateStatePermutations()));
integrationAssert(count($exampleDieStates) === 2, "The numbered die must generate the two states declared by its client palette");

$exampleRecipes = $exampleCraftingManager->getCraftingRecipeIndex();
if (count($exampleRecipes) !== 3) {
    throw new RuntimeException("The crafting example must register one shaped and two shapeless recipes");
}
$exampleShapedRecipe = null;
$exampleShapelessRecipes = [];
foreach ($exampleRecipes as $exampleRecipe) {
    if ($exampleRecipe instanceof pocketmine\crafting\ShapedRecipe) {
        $exampleShapedRecipe = $exampleRecipe;
    } elseif ($exampleRecipe instanceof pocketmine\crafting\ShapelessRecipe) {
        $exampleShapelessRecipes[] = $exampleRecipe;
    }
}
if (!$exampleShapedRecipe instanceof pocketmine\crafting\ShapedRecipe || count($exampleShapelessRecipes) !== 2) {
    throw new RuntimeException("The crafting example must register native shaped and shapeless recipes");
}
$exampleRecipeResults = $exampleShapedRecipe->getResults();
$rodIdentifier = AxolotlBucketLabs\Customies\Examples\CraftingRecipes\ExampleContent::ITEM_ID;
integrationAssert(isset($exampleRecipeResults[0]) && $exampleRecipeResults[0]->getTypeId() === $items->get($rodIdentifier)->getTypeId(), "The crafting example must produce its registered custom item");
$exampleShapelessRecipe = $exampleShapelessRecipes[0];
$exampleShapelessResults = $exampleShapelessRecipe->getResults();
integrationAssert(isset($exampleShapelessResults[0]) && $exampleShapelessResults[0]->getTypeId() === $items->get($rodIdentifier)->getTypeId(), "The shapeless example must produce its registered custom item");
$tagRecipeIngredient = null;
foreach ($exampleShapelessRecipes as $recipe) {
    foreach ($recipe->getIngredientList() as $ingredient) {
        if ($ingredient instanceof pocketmine\crafting\TagWildcardRecipeIngredient && $ingredient->getTagName() === AxolotlBucketLabs\Customies\Item\ItemTagId::PLANKS) {
            $tagRecipeIngredient = $ingredient;
            break 2;
        }
    }
}
integrationAssert(
    $tagRecipeIngredient instanceof pocketmine\crafting\TagWildcardRecipeIngredient
        && $tagRecipeIngredient->accepts(pocketmine\block\VanillaBlocks::OAK_PLANKS()->asItem()),
    "The crafting example must include an item-tag recipe that matches vanilla planks",
);
$matchedFurnaceRecipe = $exampleCraftingManager->getFurnaceRecipeManager(pocketmine\crafting\FurnaceType::BLAST_FURNACE)->match(pocketmine\item\VanillaItems::RAW_IRON());
integrationAssert($matchedFurnaceRecipe !== null && $matchedFurnaceRecipe->getResult()->getTypeId() === $items->get($rodIdentifier)->getTypeId(), "The native furnace manager must match the factory recipe and return the custom result");
$matchedPotionRecipe = $exampleCraftingManager->matchBrewingRecipe(pocketmine\item\VanillaItems::POTION(), pocketmine\item\VanillaItems::GLOWSTONE_DUST());
integrationAssert($matchedPotionRecipe !== null && $matchedPotionRecipe->getResultFor(pocketmine\item\VanillaItems::POTION())?->getTypeId() === $items->get($rodIdentifier)->getTypeId(), "The native brewing matcher must match the factory recipe and return the custom result");
$matchedContainerRecipe = $exampleCraftingManager->matchBrewingRecipe(pocketmine\item\VanillaItems::SPLASH_POTION(), pocketmine\item\VanillaItems::DRAGON_BREATH());
integrationAssert($matchedContainerRecipe !== null && $matchedContainerRecipe->getResultFor(pocketmine\item\VanillaItems::SPLASH_POTION())?->getTypeId() === pocketmine\item\VanillaItems::LINGERING_POTION()->getTypeId(), "The native brewing matcher must match the container-change recipe and preserve the potion conversion");
pocketmine\timings\Timings::init();
$craftingDataPacket = pocketmine\network\mcpe\cache\CraftingDataCache::getInstance()->getCache($exampleCraftingManager);
integrationAssert(count($craftingDataPacket->shapedRecipes) === 1, "The custom shaped recipe must be included in the client crafting packet");
integrationAssert(count($craftingDataPacket->shapelessRecipes) === 3, "The custom shapeless and furnace recipes must be included in the client crafting packet");
$typeConverter = pocketmine\network\mcpe\convert\TypeConverter::getInstance();
$expectedCraftingOutputId = pocketmine\network\mcpe\convert\TypeConverter::getInstance()->getItemTypeDictionary()->fromStringId($rodIdentifier);
$furnacePacketRecipe = null;
foreach ($craftingDataPacket->shapelessRecipes as $packetRecipe) {
    if ($packetRecipe->getBlockName() === pocketmine\network\mcpe\protocol\types\recipe\FurnaceRecipeBlockName::BLAST_FURNACE) {
        $furnacePacketRecipe = $packetRecipe;
        break;
    }
}
integrationAssert($furnacePacketRecipe !== null && ($furnacePacketRecipe->getOutputs()[0] ?? null)?->getId() === $expectedCraftingOutputId, "The furnace packet recipe must target the custom item using the blast furnace recipe type");
$potionPacketRecipe = $craftingDataPacket->potionTypeRecipes[0] ?? null;
integrationAssert($potionPacketRecipe instanceof pocketmine\network\mcpe\protocol\types\recipe\PotionTypeRecipe && $potionPacketRecipe->getOutputItemId() === $expectedCraftingOutputId, "The potion packet recipe must target the registered custom item");
$containerPacketRecipe = $craftingDataPacket->potionContainerRecipes[0] ?? null;
$expectedContainerInputId = $typeConverter->getItemTypeDictionary()->fromStringId(pocketmine\world\format\io\GlobalItemDataHandlers::getSerializer()->serializeType(pocketmine\item\VanillaItems::SPLASH_POTION())->getName());
$expectedContainerIngredientId = $typeConverter->getItemTypeDictionary()->fromStringId(pocketmine\world\format\io\GlobalItemDataHandlers::getSerializer()->serializeType(pocketmine\item\VanillaItems::DRAGON_BREATH())->getName());
$expectedContainerOutputId = $typeConverter->getItemTypeDictionary()->fromStringId(pocketmine\world\format\io\GlobalItemDataHandlers::getSerializer()->serializeType(pocketmine\item\VanillaItems::LINGERING_POTION())->getName());
integrationAssert(
    $containerPacketRecipe instanceof pocketmine\network\mcpe\protocol\types\recipe\PotionContainerChangeRecipe
        && $containerPacketRecipe->getInputItemId() === $expectedContainerInputId
        && $containerPacketRecipe->getIngredientItemId() === $expectedContainerIngredientId
        && $containerPacketRecipe->getOutputItemId() === $expectedContainerOutputId,
    "The potion container-change packet recipe must preserve its input, ingredient, and output IDs",
);
$craftingPacketOutput = $craftingDataPacket->shapedRecipes[0]->getOutput()[0] ?? null;
integrationAssert($craftingPacketOutput instanceof pocketmine\network\mcpe\protocol\types\inventory\ItemStack && $craftingPacketOutput->getId() === $expectedCraftingOutputId, "Crafting packet output must use the registered custom item runtime ID");
$typeConverter = pocketmine\network\mcpe\convert\TypeConverter::getInstance();
$namedExactItem = pocketmine\item\VanillaItems::STICK();
$namedExactItem->setCustomName("Named stick");
$nativeNamedExactIngredient = new pocketmine\crafting\ExactRecipeIngredient($namedExactItem);
$namedExactWireDescriptor = $typeConverter->coreRecipeIngredientToNet($nativeNamedExactIngredient)->getDescriptor();
integrationAssert(
    $nativeNamedExactIngredient->accepts($namedExactItem)
        && !$nativeNamedExactIngredient->accepts(pocketmine\item\VanillaItems::STICK())
        && $namedExactWireDescriptor instanceof pocketmine\network\mcpe\protocol\types\recipe\StringIdMetaItemDescriptor
        && $namedExactWireDescriptor->getId() === pocketmine\world\format\io\GlobalItemDataHandlers::getSerializer()
            ->serializeType(pocketmine\item\VanillaItems::STICK())->getName(),
    "Axolotl-MP exact recipe matching can require named item NBT that the Bedrock item descriptor omits",
);
$wildcardRecipe = AxolotlBucketLabs\Customies\Crafting\ShapelessRecipeFactory::fromIngredients(
    [
        AxolotlBucketLabs\Customies\Crafting\RecipeIngredientFactory::byItemTag(AxolotlBucketLabs\Customies\Item\ItemTagId::PLANKS),
        AxolotlBucketLabs\Customies\Crafting\RecipeIngredientFactory::metadataWildcard(pocketmine\item\VanillaItems::IRON_PICKAXE()),
    ],
    [$items->get($rodIdentifier)],
);
$wildcardRecipeIngredients = $wildcardRecipe->getIngredientList();
$damagedIronPickaxe = pocketmine\item\VanillaItems::IRON_PICKAXE();
$damagedIronPickaxe->setDamage(3);
integrationAssert(
    $wildcardRecipeIngredients[0]->accepts(pocketmine\block\VanillaBlocks::OAK_PLANKS()->asItem())
        && $wildcardRecipeIngredients[1]->accepts($damagedIronPickaxe),
    "The native recipe matchers must accept a vanilla item tag and metadata wildcard",
);
$wildcardRecipeManager = new pocketmine\crafting\CraftingManager();
$wildcardRecipeManager->registerShapelessRecipe($wildcardRecipe);
$wildcardCraftingDataPacket = pocketmine\network\mcpe\cache\CraftingDataCache::getInstance()->getCache($wildcardRecipeManager);
$wildcardPacketInputs = $wildcardCraftingDataPacket->shapelessRecipes[0]->getInputs();
$tagIngredientDescriptor = $wildcardPacketInputs[0]->getDescriptor() ?? null;
$metadataWildcardDescriptor = $wildcardPacketInputs[1]->getDescriptor() ?? null;
integrationAssert(
    $tagIngredientDescriptor instanceof pocketmine\network\mcpe\protocol\types\recipe\TagItemDescriptor
        && $tagIngredientDescriptor->getTag() === AxolotlBucketLabs\Customies\Item\ItemTagId::PLANKS
        && $metadataWildcardDescriptor instanceof pocketmine\network\mcpe\protocol\types\recipe\StringIdMetaItemDescriptor
        && $metadataWildcardDescriptor->getId() === "minecraft:iron_pickaxe"
        && $metadataWildcardDescriptor->getMeta() === pocketmine\crafting\json\RecipeIngredientData::WILDCARD_META_VALUE,
    "CraftingDataPacket conversion must preserve item-tag and wildcard-metadata descriptors",
);
$wildcardCraftingPacketWriter = new pmmp\encoding\ByteBufferWriter();
$wildcardCraftingDataPacket->encode($wildcardCraftingPacketWriter);
$decodedWildcardCraftingDataPacket = new pocketmine\network\mcpe\protocol\CraftingDataPacket();
$decodedWildcardCraftingDataPacket->decode(new pmmp\encoding\ByteBufferReader($wildcardCraftingPacketWriter->getData()));
$decodedWildcardPacketInputs = $decodedWildcardCraftingDataPacket->shapelessRecipes[0]->getInputs();
$decodedTagDescriptor = $decodedWildcardPacketInputs[0]->getDescriptor() ?? null;
$decodedMetadataWildcardDescriptor = $decodedWildcardPacketInputs[1]->getDescriptor() ?? null;
integrationAssert(
    $decodedTagDescriptor instanceof pocketmine\network\mcpe\protocol\types\recipe\TagItemDescriptor
        && $decodedTagDescriptor->getTag() === AxolotlBucketLabs\Customies\Item\ItemTagId::PLANKS
        && $decodedMetadataWildcardDescriptor instanceof pocketmine\network\mcpe\protocol\types\recipe\StringIdMetaItemDescriptor
        && $decodedMetadataWildcardDescriptor->getId() === "minecraft:iron_pickaxe"
        && $decodedMetadataWildcardDescriptor->getMeta() === pocketmine\crafting\json\RecipeIngredientData::WILDCARD_META_VALUE,
    "CraftingDataPacket must round trip item-tag and wildcard-metadata ingredient descriptors",
);
foreach ([1, 2] as $count) {
    $customItemStack = clone $items->get($rodIdentifier);
    $customItemStack->setCount($count);
    $networkItemStack = $typeConverter->coreItemStackToNet($customItemStack);
    $restoredItemStack = $typeConverter->netItemStackToCore($networkItemStack);
    integrationAssert($restoredItemStack->getTypeId() === $customItemStack->getTypeId(), "Custom item inventory stacks must preserve their registered type");
    integrationAssert($restoredItemStack->getCount() === $count, "Custom item inventory stacks must preserve counts of one and multiple items");
}
$craftingPacketWriter = new pmmp\encoding\ByteBufferWriter();
$craftingDataPacket->encode($craftingPacketWriter);
$decodedCraftingDataPacket = new pocketmine\network\mcpe\protocol\CraftingDataPacket();
$decodedCraftingDataPacket->decode(new pmmp\encoding\ByteBufferReader($craftingPacketWriter->getData()));
$decodedCraftingOutput = $decodedCraftingDataPacket->shapedRecipes[0]->getOutput()[0] ?? null;
integrationAssert($decodedCraftingOutput instanceof pocketmine\network\mcpe\protocol\types\inventory\ItemStack && $decodedCraftingOutput->getId() === $expectedCraftingOutputId, "CraftingDataPacket must round trip the custom example recipe output over BedrockProtocol");
$decodedFurnacePacketRecipe = null;
foreach ($decodedCraftingDataPacket->shapelessRecipes as $packetRecipe) {
    if ($packetRecipe->getBlockName() === pocketmine\network\mcpe\protocol\types\recipe\FurnaceRecipeBlockName::BLAST_FURNACE) {
        $decodedFurnacePacketRecipe = $packetRecipe;
        break;
    }
}
integrationAssert($decodedFurnacePacketRecipe !== null && ($decodedFurnacePacketRecipe->getOutputs()[0] ?? null)?->getId() === $expectedCraftingOutputId, "CraftingDataPacket must preserve the factory furnace recipe output and recipe type");
$decodedPotionPacketRecipe = $decodedCraftingDataPacket->potionTypeRecipes[0] ?? null;
integrationAssert($decodedPotionPacketRecipe instanceof pocketmine\network\mcpe\protocol\types\recipe\PotionTypeRecipe && $decodedPotionPacketRecipe->getOutputItemId() === $expectedCraftingOutputId, "CraftingDataPacket must preserve the factory potion recipe output");
$decodedContainerPacketRecipe = $decodedCraftingDataPacket->potionContainerRecipes[0] ?? null;
integrationAssert(
    $decodedContainerPacketRecipe instanceof pocketmine\network\mcpe\protocol\types\recipe\PotionContainerChangeRecipe
        && $decodedContainerPacketRecipe->getInputItemId() === $expectedContainerInputId
        && $decodedContainerPacketRecipe->getIngredientItemId() === $expectedContainerIngredientId
        && $decodedContainerPacketRecipe->getOutputItemId() === $expectedContainerOutputId,
    "CraftingDataPacket must preserve potion container-change recipe IDs over BedrockProtocol",
);
$packetListener = new AxolotlBucketLabs\Customies\Integration\ContentPacketListener($contentRegistry);
$vanillaPaletteEntries = pocketmine\network\mcpe\cache\StaticPacketCache::getInstance()->getBlockPaletteEntries();
$levelSettings = new pocketmine\network\mcpe\protocol\types\LevelSettings();
$levelSettings->seed = -1;
$levelSettings->spawnSettings = new pocketmine\network\mcpe\protocol\types\SpawnSettings(
    pocketmine\network\mcpe\protocol\types\SpawnSettings::BIOME_TYPE_DEFAULT,
    "",
    pocketmine\network\mcpe\protocol\types\DimensionIds::OVERWORLD,
);
$levelSettings->worldGamemode = pocketmine\network\mcpe\protocol\types\GameMode::SURVIVAL;
$levelSettings->difficulty = 1;
$levelSettings->spawnPosition = new pocketmine\network\mcpe\protocol\types\BlockPosition(0, 64, 0);
$levelSettings->rainLevel = 0.0;
$levelSettings->lightningLevel = 0.0;
$levelSettings->commandsEnabled = true;
$levelSettings->experiments = new pocketmine\network\mcpe\protocol\types\Experiments([], false);
$startGame = pocketmine\network\mcpe\protocol\StartGamePacket::create(
    1,
    1,
    pocketmine\network\mcpe\protocol\types\GameMode::SURVIVAL,
    new pocketmine\math\Vector3(0, 64, 0),
    0.0,
    0.0,
    new pocketmine\network\mcpe\protocol\types\CacheableNbt(pocketmine\nbt\tag\CompoundTag::create()),
    $levelSettings,
    "",
    "Customies integration",
    "",
    false,
    new pocketmine\network\mcpe\protocol\types\PlayerMovementSettings(0, true),
    0,
    0,
    "",
    true,
    "Axolotl-MP integration test",
    Ramsey\Uuid\Uuid::fromString(Ramsey\Uuid\Uuid::NIL),
    false,
    false,
    new pocketmine\network\mcpe\protocol\types\NetworkPermissions(true),
    null,
    new pocketmine\network\mcpe\protocol\types\ServerTelemetryData("", "", "", ""),
    $vanillaPaletteEntries,
    0,
);
$resourcePackStack = pocketmine\network\mcpe\protocol\ResourcePackStackPacket::create(
    [],
    false,
    pocketmine\network\mcpe\protocol\ProtocolInfo::MINECRAFT_VERSION_NETWORK,
    new pocketmine\network\mcpe\protocol\types\Experiments([], false),
    false,
);
$vanillaActorPacket = pocketmine\network\mcpe\cache\StaticPacketCache::getInstance()->getAvailableActorIdentifiers();
$contentPacketEvent = new pocketmine\event\server\DataPacketSendEvent([], [$resourcePackStack, $startGame, $vanillaActorPacket]);
$packetListener->onDataPacketSend($contentPacketEvent);
$sentPackets = $contentPacketEvent->getPackets();
$sentResourcePackStack = $sentPackets[0] ?? null;
$sentStartGame = $sentPackets[1] ?? null;
$sentActorPacket = $sentPackets[2] ?? null;
if (!$sentResourcePackStack instanceof pocketmine\network\mcpe\protocol\ResourcePackStackPacket || !$sentStartGame instanceof pocketmine\network\mcpe\protocol\StartGamePacket || !$sentActorPacket instanceof pocketmine\network\mcpe\protocol\AvailableActorIdentifiersPacket) {
    throw new RuntimeException("Customies packet listener did not preserve the startup packet sequence");
}
integrationAssert($contentRegistry->isRegistrationClosed(), "Custom content registration must close before startup content packets are sent");
integrationAssert($sentResourcePackStack->experiments->getExperiments()["data_driven_items"] ?? false, "ResourcePackStackPacket must enable the data_driven_items experiment for registered content");
integrationAssert($sentStartGame->levelSettings->experiments->getExperiments()["data_driven_items"] ?? false, "StartGamePacket must enable the data_driven_items experiment for registered content");
$resourcePackStackWriter = new pmmp\encoding\ByteBufferWriter();
$sentResourcePackStack->encode($resourcePackStackWriter);
$decodedResourcePackStack = new pocketmine\network\mcpe\protocol\ResourcePackStackPacket();
$decodedResourcePackStack->decode(new pmmp\encoding\ByteBufferReader($resourcePackStackWriter->getData()));
integrationAssert($decodedResourcePackStack->experiments->getExperiments()["data_driven_items"] ?? false, "ResourcePackStackPacket must preserve the custom-content experiment through BedrockProtocol serialization");
$startGameWriter = new pmmp\encoding\ByteBufferWriter();
$sentStartGame->encode($startGameWriter);
$decodedStartGame = new pocketmine\network\mcpe\protocol\StartGamePacket();
$decodedStartGame->decode(new pmmp\encoding\ByteBufferReader($startGameWriter->getData()));
integrationAssert($decodedStartGame->levelSettings->experiments->getExperiments()["data_driven_items"] ?? false, "StartGamePacket must preserve the custom-content experiment through BedrockProtocol serialization");
$vanillaBlockNames = [];
$maxVanillaBlockId = 0;
foreach ($vanillaPaletteEntries as $entry) {
    $vanillaBlockNames[$entry->getName()] = true;
    $blockData = $entry->getStates()->getRoot()->getCompoundTag(BlockPaletteKey::VANILLA_BLOCK_DATA);
    if ($blockData !== null) {
        $maxVanillaBlockId = max($maxVanillaBlockId, $blockData->getInt(BlockPaletteKey::BLOCK_ID, -1));
    }
}
$customPaletteEntries = array_values(array_filter(
    $decodedStartGame->blockPalette,
    static fn(pocketmine\network\mcpe\protocol\types\BlockPaletteEntry $entry): bool => !isset($vanillaBlockNames[$entry->getName()]),
));
$customPaletteNames = array_map(static fn(pocketmine\network\mcpe\protocol\types\BlockPaletteEntry $entry): string => $entry->getName(), $customPaletteEntries);
$expectedCustomPaletteNames = $customPaletteNames;
usort($expectedCustomPaletteNames, static fn(string $left, string $right): int => strcmp(hash("fnv164", $left), hash("fnv164", $right)) ?: strcmp($left, $right));
integrationAssert($customPaletteNames === $expectedCustomPaletteNames, "StartGame custom block palette must use stable FNV-64 identifier ordering");
$firstCustomBlockId = max(10000, $maxVanillaBlockId + 1);
foreach ($customPaletteEntries as $offset => $entry) {
    $blockData = $entry->getStates()->getRoot()->getCompoundTag(BlockPaletteKey::VANILLA_BLOCK_DATA);
    integrationAssert($blockData?->getInt(BlockPaletteKey::BLOCK_ID, -1) === $firstCustomBlockId + $offset, "StartGame custom block IDs must be contiguous after the vanilla palette");
}
$decodedStartGameBlock = null;
foreach ($decodedStartGame->blockPalette as $entry) {
    if ($entry->getName() === "consumer_a:storage_block") {
        $decodedStartGameBlock = $entry;
        break;
    }
}
$decodedBlockData = $decodedStartGameBlock?->getStates()->getRoot()->getCompoundTag(BlockPaletteKey::VANILLA_BLOCK_DATA);
integrationAssert($decodedBlockData !== null && $decodedBlockData->getInt(BlockPaletteKey::BLOCK_ID, -1) >= $firstCustomBlockId, "StartGamePacket must preserve the custom block's assigned block ID through BedrockProtocol serialization");
$decodedSlabPaletteEntry = null;
foreach ($decodedStartGame->blockPalette as $entry) {
    if ($entry->getName() === $slabIdentifier) {
        $decodedSlabPaletteEntry = $entry;
        break;
    }
}
$decodedSlabProperties = $decodedSlabPaletteEntry?->getStates()->getRoot()
    ->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PROPERTIES, pocketmine\nbt\tag\CompoundTag::class);
$decodedSlabProperty = $decodedSlabProperties?->getValue()[0] ?? null;
integrationAssert(
    $decodedSlabProperty instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedSlabProperty->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:slab_type"
        && $decodedSlabProperty->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\StringTag::class)?->getAllValues() === [
            AxolotlBucketLabs\Customies\Block\SlabBlockDefinitionFactory::BOTTOM,
            AxolotlBucketLabs\Customies\Block\SlabBlockDefinitionFactory::TOP,
            AxolotlBucketLabs\Customies\Block\SlabBlockDefinitionFactory::DOUBLE,
        ],
    "StartGamePacket must include the typed palette states for a native slab archetype",
);
$decodedFurnacePaletteEntry = null;
foreach ($decodedStartGame->blockPalette as $entry) {
    if ($entry->getName() === $furnaceIdentifier) {
        $decodedFurnacePaletteEntry = $entry;
        break;
    }
}
$decodedFurnaceProperties = $decodedFurnacePaletteEntry?->getStates()->getRoot()
    ->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PROPERTIES, pocketmine\nbt\tag\CompoundTag::class)?->getValue();
$decodedFurnaceFacingProperty = $decodedFurnaceProperties[0] ?? null;
$decodedFurnaceLitProperty = $decodedFurnaceProperties[1] ?? null;
integrationAssert(
    count($decodedFurnaceProperties ?? []) === 2
        && $decodedFurnaceFacingProperty instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedFurnaceFacingProperty->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:furnace_facing"
        && $decodedFurnaceFacingProperty->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\StringTag::class)?->getAllValues() === [
            AxolotlBucketLabs\Customies\Block\HorizontalFacingStateValue::NORTH,
            AxolotlBucketLabs\Customies\Block\HorizontalFacingStateValue::EAST,
            AxolotlBucketLabs\Customies\Block\HorizontalFacingStateValue::SOUTH,
            AxolotlBucketLabs\Customies\Block\HorizontalFacingStateValue::WEST,
        ]
        && $decodedFurnaceLitProperty instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedFurnaceLitProperty->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:furnace_lit"
        && $decodedFurnaceLitProperty->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\ByteTag::class)?->getAllValues() === [0, 1],
    "StartGamePacket must include typed facing and lit properties for a native furnace archetype",
);
$decodedStairPaletteEntry = null;
foreach ($decodedStartGame->blockPalette as $entry) {
    if ($entry->getName() === $stairIdentifier) {
        $decodedStairPaletteEntry = $entry;
        break;
    }
}
$decodedStairProperties = $decodedStairPaletteEntry?->getStates()->getRoot()
    ->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PROPERTIES, pocketmine\nbt\tag\CompoundTag::class)?->getValue();
$decodedStairFacingProperty = $decodedStairProperties[0] ?? null;
$decodedStairUpsideDownProperty = $decodedStairProperties[1] ?? null;
$decodedStairCornerProperty = $decodedStairProperties[2] ?? null;
integrationAssert(
    count($decodedStairProperties ?? []) === 3
        && $decodedStairFacingProperty instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedStairFacingProperty->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:stair_facing"
        && $decodedStairFacingProperty->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\StringTag::class)?->getAllValues() === [
            AxolotlBucketLabs\Customies\Block\StairBlockDefinitionFactory::FACING_NORTH,
            AxolotlBucketLabs\Customies\Block\StairBlockDefinitionFactory::FACING_EAST,
            AxolotlBucketLabs\Customies\Block\StairBlockDefinitionFactory::FACING_SOUTH,
            AxolotlBucketLabs\Customies\Block\StairBlockDefinitionFactory::FACING_WEST,
        ]
        && $decodedStairUpsideDownProperty instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedStairUpsideDownProperty->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:stair_upside_down"
        && $decodedStairUpsideDownProperty->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\ByteTag::class)?->getAllValues() === [0, 1]
        && $decodedStairCornerProperty instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedStairCornerProperty->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:stair_corner"
        && $decodedStairCornerProperty->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\StringTag::class)?->getAllValues() === [
            AxolotlBucketLabs\Customies\Block\StairBlockDefinitionFactory::CORNER_NONE,
            AxolotlBucketLabs\Customies\Block\StairBlockDefinitionFactory::CORNER_INNER_LEFT,
            AxolotlBucketLabs\Customies\Block\StairBlockDefinitionFactory::CORNER_INNER_RIGHT,
            AxolotlBucketLabs\Customies\Block\StairBlockDefinitionFactory::CORNER_OUTER_LEFT,
            AxolotlBucketLabs\Customies\Block\StairBlockDefinitionFactory::CORNER_OUTER_RIGHT,
        ],
    "StartGamePacket must include typed facing, half, and corner states for a native stair archetype",
);
$decodedFencePaletteEntry = null;
foreach ($decodedStartGame->blockPalette as $entry) {
    if ($entry->getName() === $fenceIdentifier) {
        $decodedFencePaletteEntry = $entry;
        break;
    }
}
$decodedFenceProperties = $decodedFencePaletteEntry?->getStates()->getRoot()
    ->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PROPERTIES, pocketmine\nbt\tag\CompoundTag::class)?->getValue();
$expectedFencePropertyNames = [
    "consumer_a:fence_north",
    "consumer_a:fence_east",
    "consumer_a:fence_south",
    "consumer_a:fence_west",
];
$fencePropertiesAreValid = count($decodedFenceProperties ?? []) === count($expectedFencePropertyNames);
foreach ($expectedFencePropertyNames as $index => $propertyName) {
    $property = $decodedFenceProperties[$index] ?? null;
    $fencePropertiesAreValid = $fencePropertiesAreValid
        && $property instanceof pocketmine\nbt\tag\CompoundTag
        && $property->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === $propertyName
        && $property->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\ByteTag::class)?->getAllValues() === [0, 1];
}
integrationAssert(
    $fencePropertiesAreValid,
    "StartGamePacket must include four boolean connection states for a native fence archetype",
);
$decodedGlassPanePaletteEntry = null;
foreach ($decodedStartGame->blockPalette as $entry) {
    if ($entry->getName() === $glassPaneIdentifier) {
        $decodedGlassPanePaletteEntry = $entry;
        break;
    }
}
$decodedGlassPaneProperties = $decodedGlassPanePaletteEntry?->getStates()->getRoot()
    ->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PROPERTIES, pocketmine\nbt\tag\CompoundTag::class)?->getValue();
$glassPanePropertiesAreValid = count($decodedGlassPaneProperties ?? []) === 4;
foreach ([
    "consumer_a:glass_pane_north",
    "consumer_a:glass_pane_east",
    "consumer_a:glass_pane_south",
    "consumer_a:glass_pane_west",
] as $index => $propertyName) {
    $property = $decodedGlassPaneProperties[$index] ?? null;
    $glassPanePropertiesAreValid = $glassPanePropertiesAreValid
        && $property instanceof pocketmine\nbt\tag\CompoundTag
        && $property->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === $propertyName
        && $property->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\ByteTag::class)?->getAllValues() === [0, 1];
}
integrationAssert(
    $glassPanePropertiesAreValid,
    "StartGamePacket must include four boolean connection states for a native glass pane archetype",
);
$glassPaneExampleIdentifier = AxolotlBucketLabs\Customies\Examples\GlassPaneBlock\ExampleContent::BLOCK_ID;
$decodedGlassPaneExamplePaletteEntry = null;
foreach ($decodedStartGame->blockPalette as $entry) {
    if ($entry->getName() === $glassPaneExampleIdentifier) {
        $decodedGlassPaneExamplePaletteEntry = $entry;
        break;
    }
}
$glassPaneExampleRoot = $decodedGlassPaneExamplePaletteEntry?->getStates()->getRoot();
$glassPaneExampleComponents = $glassPaneExampleRoot?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS);
$glassPaneExampleMaterial = $glassPaneExampleComponents
    ?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::MATERIAL_INSTANCES)
    ?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::MATERIALS)
    ?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::WILDCARD_FACE);
$glassPaneExamplePermutations = $glassPaneExampleRoot?->getListTag(
    AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PERMUTATIONS,
    pocketmine\nbt\tag\CompoundTag::class,
);
$glassPaneExampleGeometryIdentifiers = [];
$glassPaneExamplePermutationsAreValid = $glassPaneExamplePermutations !== null;
foreach ($glassPaneExamplePermutations ?? [] as $permutation) {
    $geometry = $permutation->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS)
        ?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::GEOMETRY);
    $geometryIdentifier = $geometry?->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::GEOMETRY_IDENTIFIER) ?? "";
    $glassPaneExamplePermutationsAreValid = $glassPaneExamplePermutationsAreValid && $geometryIdentifier !== "";
    $glassPaneExampleGeometryIdentifiers[] = $geometryIdentifier;
}
integrationAssert(
    $glassPaneExampleMaterial?->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::RENDER_METHOD)
        === AxolotlBucketLabs\Customies\Block\BlockMaterialRenderMethod::ALPHA_TEST_SINGLE_SIDED
        && $glassPaneExampleMaterial->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::TEXTURE)
        === AxolotlBucketLabs\Customies\Examples\GlassPaneBlock\ExampleContent::TEXTURE
        && count($glassPaneExamplePermutations ?? []) === 16
        && $glassPaneExamplePermutationsAreValid
        && count(array_unique($glassPaneExampleGeometryIdentifiers)) === 16,
    "Glass pane example must register an alpha-tested material and 16 connected geometry permutations",
);
$decodedFenceGatePaletteEntry = null;
foreach ($decodedStartGame->blockPalette as $entry) {
    if ($entry->getName() === $fenceGateIdentifier) {
        $decodedFenceGatePaletteEntry = $entry;
        break;
    }
}
$decodedFenceGateProperties = $decodedFenceGatePaletteEntry?->getStates()->getRoot()
    ->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PROPERTIES, pocketmine\nbt\tag\CompoundTag::class)?->getValue();
$decodedFenceGateFacing = $decodedFenceGateProperties[0] ?? null;
$decodedFenceGateOpen = $decodedFenceGateProperties[1] ?? null;
$decodedFenceGateInWall = $decodedFenceGateProperties[2] ?? null;
integrationAssert(
    count($decodedFenceGateProperties ?? []) === 3
        && $decodedFenceGateFacing instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedFenceGateFacing->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:fence_gate_facing"
        && $decodedFenceGateFacing->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\StringTag::class)?->getAllValues() === [
            AxolotlBucketLabs\Customies\Block\FenceGateBlockDefinitionFactory::FACING_NORTH,
            AxolotlBucketLabs\Customies\Block\FenceGateBlockDefinitionFactory::FACING_EAST,
            AxolotlBucketLabs\Customies\Block\FenceGateBlockDefinitionFactory::FACING_SOUTH,
            AxolotlBucketLabs\Customies\Block\FenceGateBlockDefinitionFactory::FACING_WEST,
        ]
        && $decodedFenceGateOpen instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedFenceGateOpen->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:fence_gate_open"
        && $decodedFenceGateOpen->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\ByteTag::class)?->getAllValues() === [0, 1]
        && $decodedFenceGateInWall instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedFenceGateInWall->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:fence_gate_in_wall"
        && $decodedFenceGateInWall->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\ByteTag::class)?->getAllValues() === [0, 1],
    "StartGamePacket must include typed facing, open, and in-wall states for a native fence gate archetype",
);
$decodedDoorPaletteEntry = null;
foreach ($decodedStartGame->blockPalette as $entry) {
    if ($entry->getName() === $doorIdentifier) {
        $decodedDoorPaletteEntry = $entry;
        break;
    }
}
$decodedDoorProperties = $decodedDoorPaletteEntry?->getStates()->getRoot()
    ->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PROPERTIES, pocketmine\nbt\tag\CompoundTag::class)?->getValue();
$decodedDoorFacing = $decodedDoorProperties[0] ?? null;
$decodedDoorTop = $decodedDoorProperties[1] ?? null;
$decodedDoorHingeRight = $decodedDoorProperties[2] ?? null;
$decodedDoorOpen = $decodedDoorProperties[3] ?? null;
integrationAssert(
    count($decodedDoorProperties ?? []) === 4
        && $decodedDoorFacing instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedDoorFacing->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:door_facing"
        && $decodedDoorFacing->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\StringTag::class)?->getAllValues() === [
            AxolotlBucketLabs\Customies\Block\DoorBlockDefinitionFactory::FACING_NORTH,
            AxolotlBucketLabs\Customies\Block\DoorBlockDefinitionFactory::FACING_EAST,
            AxolotlBucketLabs\Customies\Block\DoorBlockDefinitionFactory::FACING_SOUTH,
            AxolotlBucketLabs\Customies\Block\DoorBlockDefinitionFactory::FACING_WEST,
        ]
        && $decodedDoorTop instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedDoorTop->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:door_top"
        && $decodedDoorTop->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\ByteTag::class)?->getAllValues() === [0, 1]
        && $decodedDoorHingeRight instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedDoorHingeRight->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:door_hinge_right"
        && $decodedDoorHingeRight->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\ByteTag::class)?->getAllValues() === [0, 1]
        && $decodedDoorOpen instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedDoorOpen->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:door_open"
        && $decodedDoorOpen->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\ByteTag::class)?->getAllValues() === [0, 1],
    "StartGamePacket must include typed facing, half, hinge, and open states for a native door archetype",
);
$decodedLadderPaletteEntry = null;
foreach ($decodedStartGame->blockPalette as $entry) {
    if ($entry->getName() === $ladderIdentifier) {
        $decodedLadderPaletteEntry = $entry;
        break;
    }
}
$decodedLadderFacing = $decodedLadderPaletteEntry?->getStates()->getRoot()
    ->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PROPERTIES, pocketmine\nbt\tag\CompoundTag::class)
    ?->getValue()[0] ?? null;
integrationAssert(
    $decodedLadderFacing instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedLadderFacing->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:ladder_facing"
        && $decodedLadderFacing->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\StringTag::class)?->getAllValues() === [
            AxolotlBucketLabs\Customies\Block\HorizontalFacingBlockDefinitionFactory::NORTH,
            AxolotlBucketLabs\Customies\Block\HorizontalFacingBlockDefinitionFactory::EAST,
            AxolotlBucketLabs\Customies\Block\HorizontalFacingBlockDefinitionFactory::SOUTH,
            AxolotlBucketLabs\Customies\Block\HorizontalFacingBlockDefinitionFactory::WEST,
        ],
    "StartGamePacket must include the four horizontal states for a native ladder archetype",
);
$decodedTrapdoorPaletteEntry = null;
foreach ($decodedStartGame->blockPalette as $entry) {
    if ($entry->getName() === $trapdoorIdentifier) {
        $decodedTrapdoorPaletteEntry = $entry;
        break;
    }
}
$decodedTrapdoorProperties = $decodedTrapdoorPaletteEntry?->getStates()->getRoot()
    ->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PROPERTIES, pocketmine\nbt\tag\CompoundTag::class)?->getValue();
$decodedTrapdoorFacing = $decodedTrapdoorProperties[0] ?? null;
$decodedTrapdoorTop = $decodedTrapdoorProperties[1] ?? null;
$decodedTrapdoorOpen = $decodedTrapdoorProperties[2] ?? null;
integrationAssert(
    count($decodedTrapdoorProperties ?? []) === 3
        && $decodedTrapdoorFacing instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedTrapdoorFacing->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:trapdoor_facing"
        && $decodedTrapdoorFacing->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\StringTag::class)?->getAllValues() === [
            AxolotlBucketLabs\Customies\Block\HorizontalFacingStateValue::NORTH,
            AxolotlBucketLabs\Customies\Block\HorizontalFacingStateValue::EAST,
            AxolotlBucketLabs\Customies\Block\HorizontalFacingStateValue::SOUTH,
            AxolotlBucketLabs\Customies\Block\HorizontalFacingStateValue::WEST,
        ]
        && $decodedTrapdoorTop instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedTrapdoorTop->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:trapdoor_top"
        && $decodedTrapdoorTop->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\ByteTag::class)?->getAllValues() === [0, 1]
        && $decodedTrapdoorOpen instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedTrapdoorOpen->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:trapdoor_open"
        && $decodedTrapdoorOpen->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\ByteTag::class)?->getAllValues() === [0, 1],
    "StartGamePacket must include typed facing, half, and open states for a native trapdoor archetype",
);
$decodedLeverPaletteEntry = null;
foreach ($decodedStartGame->blockPalette as $entry) {
    if ($entry->getName() === $leverIdentifier) {
        $decodedLeverPaletteEntry = $entry;
        break;
    }
}
$decodedLeverProperties = $decodedLeverPaletteEntry?->getStates()->getRoot()
    ->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PROPERTIES, pocketmine\nbt\tag\CompoundTag::class)?->getValue();
$decodedLeverDirection = $decodedLeverProperties[0] ?? null;
$decodedLeverActivated = $decodedLeverProperties[1] ?? null;
integrationAssert(
    count($decodedLeverProperties ?? []) === 2
        && $decodedLeverDirection instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedLeverDirection->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:lever_direction"
        && $decodedLeverDirection->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\StringTag::class)?->getAllValues() === [
            AxolotlBucketLabs\Customies\Block\LeverBlockDefinitionFactory::DIRECTION_UP_EAST_WEST,
            AxolotlBucketLabs\Customies\Block\LeverBlockDefinitionFactory::DIRECTION_UP_NORTH_SOUTH,
            AxolotlBucketLabs\Customies\Block\LeverBlockDefinitionFactory::DIRECTION_DOWN_EAST_WEST,
            AxolotlBucketLabs\Customies\Block\LeverBlockDefinitionFactory::DIRECTION_DOWN_NORTH_SOUTH,
            AxolotlBucketLabs\Customies\Block\LeverBlockDefinitionFactory::DIRECTION_NORTH,
            AxolotlBucketLabs\Customies\Block\LeverBlockDefinitionFactory::DIRECTION_EAST,
            AxolotlBucketLabs\Customies\Block\LeverBlockDefinitionFactory::DIRECTION_SOUTH,
            AxolotlBucketLabs\Customies\Block\LeverBlockDefinitionFactory::DIRECTION_WEST,
        ]
        && $decodedLeverActivated instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedLeverActivated->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:lever_activated"
        && $decodedLeverActivated->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\ByteTag::class)?->getAllValues() === [0, 1],
    "StartGamePacket must include the captured lever facing strings and boolean activation state",
);
$decodedAgeablePaletteEntry = null;
foreach ($decodedStartGame->blockPalette as $entry) {
    if ($entry->getName() === $ageableIdentifier) {
        $decodedAgeablePaletteEntry = $entry;
        break;
    }
}
$decodedAgeableProperties = $decodedAgeablePaletteEntry?->getStates()->getRoot()
    ->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PROPERTIES, pocketmine\nbt\tag\CompoundTag::class)?->getValue();
$decodedWheatGrowth = $decodedAgeableProperties[0] ?? null;
integrationAssert(
    count($decodedAgeableProperties ?? []) === 1
        && $decodedWheatGrowth instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedWheatGrowth->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:wheat_growth"
        && $decodedWheatGrowth->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\IntTag::class)?->getAllValues() === [0, 1, 2, 3, 4, 5, 6, 7],
    "StartGamePacket must include the ageable growth values as IntTags",
);
$decodedLeavesPaletteEntry = null;
foreach ($decodedStartGame->blockPalette as $entry) {
    if ($entry->getName() === $leavesIdentifier) {
        $decodedLeavesPaletteEntry = $entry;
        break;
    }
}
$decodedLeavesProperties = $decodedLeavesPaletteEntry?->getStates()->getRoot()
    ->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PROPERTIES, pocketmine\nbt\tag\CompoundTag::class)?->getValue();
$decodedLeavesPersistent = $decodedLeavesProperties[0] ?? null;
$decodedLeavesUpdate = $decodedLeavesProperties[1] ?? null;
integrationAssert(
    count($decodedLeavesProperties ?? []) === 2
        && $decodedLeavesPersistent instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedLeavesPersistent->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === $leavesPersistentProperty
        && $decodedLeavesPersistent->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\ByteTag::class)?->getAllValues() === [0, 1]
        && $decodedLeavesUpdate instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedLeavesUpdate->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === $leavesUpdateProperty
        && $decodedLeavesUpdate->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\ByteTag::class)?->getAllValues() === [0, 1],
    "StartGamePacket must include both leaf decay states as byte enums",
);
$decodedButtonPaletteEntry = null;
foreach ($decodedStartGame->blockPalette as $entry) {
    if ($entry->getName() === $buttonIdentifier) {
        $decodedButtonPaletteEntry = $entry;
        break;
    }
}
$decodedButtonProperties = $decodedButtonPaletteEntry?->getStates()->getRoot()
    ->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PROPERTIES, pocketmine\nbt\tag\CompoundTag::class)?->getValue();
$decodedButtonFacing = $decodedButtonProperties[0] ?? null;
$decodedButtonPressed = $decodedButtonProperties[1] ?? null;
integrationAssert(
    count($decodedButtonProperties ?? []) === 2
        && $decodedButtonFacing instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedButtonFacing->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:button_facing"
        && $decodedButtonFacing->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\IntTag::class)?->getAllValues() === [0, 1, 2, 3, 4, 5]
        && $decodedButtonPressed instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedButtonPressed->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:button_pressed"
        && $decodedButtonPressed->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\ByteTag::class)?->getAllValues() === [0, 1],
    "StartGamePacket must include the six-way button facing and byte pressed states",
);
$decodedHopperPaletteEntry = null;
foreach ($decodedStartGame->blockPalette as $entry) {
    if ($entry->getName() === $hopperIdentifier) {
        $decodedHopperPaletteEntry = $entry;
        break;
    }
}
$decodedHopperProperties = $decodedHopperPaletteEntry?->getStates()->getRoot()
    ->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PROPERTIES, pocketmine\nbt\tag\CompoundTag::class)?->getValue();
$decodedHopperFacing = $decodedHopperProperties[0] ?? null;
$decodedHopperPowered = $decodedHopperProperties[1] ?? null;
integrationAssert(
    count($decodedHopperProperties ?? []) === 2
        && $decodedHopperFacing instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedHopperFacing->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:hopper_facing"
        && $decodedHopperFacing->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\IntTag::class)?->getAllValues() === [0, 2, 3, 4, 5]
        && $decodedHopperPowered instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedHopperPowered->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:hopper_powered"
        && $decodedHopperPowered->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\ByteTag::class)?->getAllValues() === [0, 1],
    "StartGamePacket must include the hopper's five legal facing values and byte power state",
);
$decodedLanternPaletteEntry = null;
foreach ($decodedStartGame->blockPalette as $entry) {
    if ($entry->getName() === $lanternIdentifier) {
        $decodedLanternPaletteEntry = $entry;
        break;
    }
}
$decodedLanternProperties = $decodedLanternPaletteEntry?->getStates()->getRoot()
    ->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PROPERTIES, pocketmine\nbt\tag\CompoundTag::class)?->getValue();
$decodedLanternHanging = $decodedLanternProperties[0] ?? null;
integrationAssert(
    count($decodedLanternProperties ?? []) === 1
        && $decodedLanternHanging instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedLanternHanging->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:lantern_hanging"
        && $decodedLanternHanging->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\ByteTag::class)?->getAllValues() === [0, 1],
    "StartGamePacket must include the hanging lantern byte state",
);
$decodedSaplingPaletteEntry = null;
foreach ($decodedStartGame->blockPalette as $entry) {
    if ($entry->getName() === $saplingIdentifier) {
        $decodedSaplingPaletteEntry = $entry;
        break;
    }
}
$decodedSaplingProperties = $decodedSaplingPaletteEntry?->getStates()->getRoot()
    ->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PROPERTIES, pocketmine\nbt\tag\CompoundTag::class)?->getValue();
$decodedSaplingReady = $decodedSaplingProperties[0] ?? null;
integrationAssert(
    count($decodedSaplingProperties ?? []) === 1
        && $decodedSaplingReady instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedSaplingReady->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === "consumer_a:sapling_ready"
        && $decodedSaplingReady->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\ByteTag::class)?->getAllValues() === [0, 1],
    "StartGamePacket must include the sapling ready byte state",
);
$saplingExampleIdentifier = AxolotlBucketLabs\Customies\Examples\SaplingBlock\ExampleContent::BLOCK_ID;
$decodedSaplingExamplePaletteEntry = null;
foreach ($decodedStartGame->blockPalette as $entry) {
    if ($entry->getName() === $saplingExampleIdentifier) {
        $decodedSaplingExamplePaletteEntry = $entry;
        break;
    }
}
$saplingExampleRoot = $decodedSaplingExamplePaletteEntry?->getStates()->getRoot();
$saplingExampleProperties = $saplingExampleRoot?->getListTag(
    AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PROPERTIES,
    pocketmine\nbt\tag\CompoundTag::class,
)?->getValue();
$saplingExampleReady = $saplingExampleProperties[0] ?? null;
$saplingExampleComponents = $saplingExampleRoot?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS);
$saplingExampleGeometry = $saplingExampleComponents?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::GEOMETRY);
$saplingExampleMaterial = $saplingExampleComponents
    ?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::MATERIAL_INSTANCES)
    ?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::MATERIALS)
    ?->getCompoundTag(AxolotlBucketLabs\Customies\Examples\SaplingBlock\ExampleContent::MATERIAL);
$saplingExamplePermutations = $saplingExampleRoot?->getListTag(
    AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PERMUTATIONS,
    pocketmine\nbt\tag\CompoundTag::class,
);
$saplingExamplePermutationMaterial = $saplingExamplePermutations?->get(0)
    ?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS)
    ?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::MATERIAL_INSTANCES)
    ?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::MATERIALS)
    ?->getCompoundTag(AxolotlBucketLabs\Customies\Examples\SaplingBlock\ExampleContent::MATERIAL);
integrationAssert(
    count($saplingExampleProperties ?? []) === 1
        && $saplingExampleReady instanceof pocketmine\nbt\tag\CompoundTag
        && $saplingExampleReady->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME)
            === AxolotlBucketLabs\Customies\Examples\SaplingBlock\ExampleContent::READY_PROPERTY
        && $saplingExampleReady->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\ByteTag::class)?->getAllValues() === [0, 1]
        && $saplingExampleGeometry?->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::GEOMETRY_IDENTIFIER)
            === "geometry.saplingblock.oak_sapling"
        && $saplingExampleMaterial?->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::RENDER_METHOD)
            === AxolotlBucketLabs\Customies\Block\BlockMaterialRenderMethod::ALPHA_TEST_SINGLE_SIDED
        && $saplingExampleMaterial->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::TEXTURE)
            === AxolotlBucketLabs\Customies\Examples\SaplingBlock\ExampleContent::TEXTURE_UNREADY
        && count($saplingExamplePermutations ?? []) === 1
        && $saplingExamplePermutationMaterial?->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::TEXTURE)
            === AxolotlBucketLabs\Customies\Examples\SaplingBlock\ExampleContent::TEXTURE_READY,
    "Sapling example must register both ready states, custom geometry, and a conditional ready texture",
);
$leavesExampleIdentifier = AxolotlBucketLabs\Customies\Examples\LeavesBlock\ExampleContent::BLOCK_ID;
$decodedLeavesExamplePaletteEntry = null;
foreach ($decodedStartGame->blockPalette as $entry) {
    if ($entry->getName() === $leavesExampleIdentifier) {
        $decodedLeavesExamplePaletteEntry = $entry;
        break;
    }
}
$leavesExampleRoot = $decodedLeavesExamplePaletteEntry?->getStates()->getRoot();
$leavesExampleProperties = $leavesExampleRoot?->getListTag(
    AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PROPERTIES,
    pocketmine\nbt\tag\CompoundTag::class,
)?->getValue();
$expectedLeavesExamplePropertyNames = [
    AxolotlBucketLabs\Customies\Examples\LeavesBlock\ExampleContent::PERSISTENT_PROPERTY,
    AxolotlBucketLabs\Customies\Examples\LeavesBlock\ExampleContent::UPDATE_PROPERTY,
];
$leavesExamplePropertiesAreValid = count($leavesExampleProperties ?? []) === count($expectedLeavesExamplePropertyNames);
foreach ($expectedLeavesExamplePropertyNames as $index => $propertyName) {
    $property = $leavesExampleProperties[$index] ?? null;
    $leavesExamplePropertiesAreValid = $leavesExamplePropertiesAreValid
        && $property instanceof pocketmine\nbt\tag\CompoundTag
        && $property->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === $propertyName
        && $property->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\ByteTag::class)?->getAllValues() === [0, 1];
}
$leavesExampleMaterial = $leavesExampleRoot
    ?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS)
    ?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::MATERIAL_INSTANCES)
    ?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::MATERIALS)
    ?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::WILDCARD_FACE);
integrationAssert(
    $leavesExamplePropertiesAreValid
        && $leavesExampleMaterial?->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::RENDER_METHOD)
            === AxolotlBucketLabs\Customies\Block\BlockMaterialRenderMethod::ALPHA_TEST_SINGLE_SIDED
        && $leavesExampleMaterial->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::TEXTURE)
            === AxolotlBucketLabs\Customies\Examples\LeavesBlock\ExampleContent::TEXTURE,
    "Leaves example must register two boolean decay states and an alpha-tested texture",
);
$decodedWallPaletteEntry = null;
foreach ($decodedStartGame->blockPalette as $entry) {
    if ($entry->getName() === $wallIdentifier) {
        $decodedWallPaletteEntry = $entry;
        break;
    }
}
$decodedWallProperties = $decodedWallPaletteEntry?->getStates()->getRoot()
    ->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PROPERTIES, pocketmine\nbt\tag\CompoundTag::class)?->getValue();
$decodedWallPost = $decodedWallProperties[0] ?? null;
$decodedWallConnections = array_slice($decodedWallProperties ?? [], 1);
$expectedWallConnectionProperties = [
    $wallNorthProperty,
    $wallSouthProperty,
    $wallWestProperty,
    $wallEastProperty,
];
$wallConnectionPropertiesMatch = count($decodedWallConnections) === count($expectedWallConnectionProperties);
foreach ($expectedWallConnectionProperties as $index => $propertyName) {
    $property = $decodedWallConnections[$index] ?? null;
    $wallConnectionPropertiesMatch = $wallConnectionPropertiesMatch
        && $property instanceof pocketmine\nbt\tag\CompoundTag
        && $property->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === $propertyName
        && $property->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\StringTag::class)?->getAllValues() === [
            AxolotlBucketLabs\Customies\Block\WallBlockDefinitionFactory::CONNECTION_NONE,
            AxolotlBucketLabs\Customies\Block\WallBlockDefinitionFactory::CONNECTION_SHORT,
            AxolotlBucketLabs\Customies\Block\WallBlockDefinitionFactory::CONNECTION_TALL,
        ];
}
integrationAssert(
    count($decodedWallProperties ?? []) === 5
        && $decodedWallPost instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedWallPost->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === $wallPostProperty
        && $decodedWallPost->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\ByteTag::class)?->getAllValues() === [0, 1]
        && $wallConnectionPropertiesMatch,
    "StartGamePacket must include the wall post byte and four string connection states",
);
$decodedPillarPaletteEntry = null;
foreach ($decodedStartGame->blockPalette as $entry) {
    if ($entry->getName() === $pillarIdentifier) {
        $decodedPillarPaletteEntry = $entry;
        break;
    }
}
$decodedPillarProperties = $decodedPillarPaletteEntry?->getStates()->getRoot()
    ->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PROPERTIES, pocketmine\nbt\tag\CompoundTag::class)?->getValue();
$decodedPillarAxis = $decodedPillarProperties[0] ?? null;
integrationAssert(
    count($decodedPillarProperties ?? []) === 1
        && $decodedPillarAxis instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedPillarAxis->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::NAME) === $pillarAxisProperty
        && $decodedPillarAxis->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENUM, pocketmine\nbt\tag\StringTag::class)?->getAllValues() === [
            AxolotlBucketLabs\Customies\Block\PillarBlockDefinitionFactory::AXIS_X,
            AxolotlBucketLabs\Customies\Block\PillarBlockDefinitionFactory::AXIS_Y,
            AxolotlBucketLabs\Customies\Block\PillarBlockDefinitionFactory::AXIS_Z,
        ],
    "StartGamePacket must include the pillar axis as the x, y, z string state",
);
$decodedTaggedBlock = null;
foreach ($decodedStartGame->blockPalette as $entry) {
    if ($entry->getName() === $taggedBlockIdentifier) {
        $decodedTaggedBlock = $entry;
        break;
    }
}
$decodedBlockTags = $decodedTaggedBlock?->getStates()->getRoot()->getListTag("blockTags", pocketmine\nbt\tag\StringTag::class);
integrationAssert(
    $decodedBlockTags?->getAllValues() === ["minecraft:is_pickaxe_item_destructible", "example:custom_block_tag"],
    "StartGamePacket must preserve captured block palette tags through BedrockProtocol serialization",
);
$decodedMaterialInstances = $decodedTaggedBlock?->getStates()->getRoot()
    ->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS)
    ?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::MATERIAL_INSTANCES);
$decodedMaterialMappings = $decodedMaterialInstances?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::MAPPINGS);
$decodedSmallMaterial = $decodedMaterialInstances?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::MATERIALS)
    ?->getCompoundTag("small");
integrationAssert(
    $decodedMaterialMappings instanceof pocketmine\nbt\tag\CompoundTag
        && count($decodedMaterialMappings) === 0
        && $decodedSmallMaterial?->getTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::AMBIENT_OCCLUSION) instanceof pocketmine\nbt\tag\FloatTag
        && $decodedSmallMaterial->getTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PACKED_BOOLS) instanceof pocketmine\nbt\tag\ByteTag
        && $decodedSmallMaterial->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::RENDER_METHOD) === AxolotlBucketLabs\Customies\Block\BlockMaterialRenderMethod::ALPHA_TEST_SINGLE_SIDED
        && $decodedSmallMaterial->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::TEXTURE) === "integration:small"
        && $decodedSmallMaterial->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::TINT_METHOD) === AxolotlBucketLabs\Customies\Block\BlockMaterialTintMethod::NONE,
    "StartGamePacket must preserve captured material instance structure and tag types",
);
$decodedPermutations = $decodedTaggedBlock?->getStates()->getRoot()
    ->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PERMUTATIONS, pocketmine\nbt\tag\CompoundTag::class);
$decodedPermutation = $decodedPermutations?->get(0);
$decodedPermutationComponents = $decodedPermutation?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS);
$decodedPermutationGeometry = $decodedPermutationComponents?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::GEOMETRY);
$decodedTransformation = $decodedPermutationComponents?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::TRANSFORMATION);
$decodedPermutationMaterials = $decodedPermutationComponents?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::MATERIAL_INSTANCES);
$decodedPermutationMaterialMappings = $decodedPermutationMaterials?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::MAPPINGS);
$decodedLargePermutationMaterial = $decodedPermutationMaterials?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::MATERIALS)
    ?->getCompoundTag("large");
integrationAssert(
    $decodedPermutations !== null
        && count($decodedPermutations) === 1
        && $decodedPermutation?->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::CONDITION) === "query.block_state('growth') == 0 && query.block_state('minecraft:cardinal_direction') == 'south'"
        && $decodedPermutationGeometry !== null
        && count($decodedPermutationGeometry) === 10
        && $decodedPermutationGeometry->getTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::GEOMETRY_IDENTIFIER) instanceof pocketmine\nbt\tag\StringTag
        && $decodedPermutationGeometry->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::GEOMETRY_IDENTIFIER) === "geometry.integration_growth"
        && $decodedPermutationGeometry->getTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::CULLING) instanceof pocketmine\nbt\tag\StringTag
        && $decodedPermutationGeometry->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::CULLING) === "integration:culling_growth"
        && $decodedPermutationGeometry->getTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::UV_LOCK) instanceof pocketmine\nbt\tag\ByteTag
        && $decodedPermutationGeometry->getByte(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::UV_LOCK) === 0
        && $decodedTransformation?->getTag(AxolotlBucketLabs\Customies\Block\BlockTransformationKey::ROTATION_Y) instanceof pocketmine\nbt\tag\IntTag
        && $decodedTransformation->getInt(AxolotlBucketLabs\Customies\Block\BlockTransformationKey::ROTATION_Y) === 2
        && $decodedTransformation->getTag(AxolotlBucketLabs\Customies\Block\BlockTransformationKey::TRANSLATION_X) instanceof pocketmine\nbt\tag\FloatTag
        && $decodedTransformation->getFloat(AxolotlBucketLabs\Customies\Block\BlockTransformationKey::TRANSLATION_X) === 0.0
        && $decodedTransformation->getTag(AxolotlBucketLabs\Customies\Block\BlockTransformationKey::HAS_JSON_VERSION_BEFORE_VALIDATION) instanceof pocketmine\nbt\tag\ByteTag
        && $decodedTransformation->getByte(AxolotlBucketLabs\Customies\Block\BlockTransformationKey::HAS_JSON_VERSION_BEFORE_VALIDATION) === 0
        && $decodedPermutationMaterialMappings instanceof pocketmine\nbt\tag\CompoundTag
        && count($decodedPermutationMaterialMappings) === 0
        && $decodedLargePermutationMaterial?->getTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::RENDER_METHOD) instanceof pocketmine\nbt\tag\StringTag
        && $decodedLargePermutationMaterial->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::RENDER_METHOD) === AxolotlBucketLabs\Customies\Block\BlockMaterialRenderMethod::OPAQUE
        && $decodedLargePermutationMaterial->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::TEXTURE) === "integration:large",
    "StartGamePacket must preserve captured block permutation conditions, geometry, materials, and component tag types",
);
$decodedMiningValue = $decodedTaggedBlock?->getStates()->getRoot()
    ->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS)
    ?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::DESTRUCTIBLE_BY_MINING)
    ?->getTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::VALUE);
integrationAssert(
    $decodedMiningValue instanceof pocketmine\nbt\tag\FloatTag
        && abs($decodedMiningValue->getValue() - 1.8) < 0.000001,
    "StartGamePacket must preserve the captured mining value as a FloatTag",
);
$decodedRedstoneConductivity = $decodedTaggedBlock?->getStates()->getRoot()
    ->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS)
    ?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::REDSTONE_CONDUCTIVITY);
integrationAssert(
    $decodedRedstoneConductivity?->getTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ALLOWS_WIRE_TO_STEP_DOWN) instanceof pocketmine\nbt\tag\ByteTag
        && $decodedRedstoneConductivity->getByte(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ALLOWS_WIRE_TO_STEP_DOWN) === 1
        && $decodedRedstoneConductivity->getTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::REDSTONE_CONDUCTOR) instanceof pocketmine\nbt\tag\ByteTag
        && $decodedRedstoneConductivity->getByte(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::REDSTONE_CONDUCTOR) === 0,
    "StartGamePacket must preserve captured redstone conductivity byte fields",
);
$decodedPrecipitationBehavior = $decodedTaggedBlock?->getStates()->getRoot()
    ->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS)
    ?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::PRECIPITATION_INTERACTIONS)
    ?->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PRECIPITATION_BEHAVIOR);
integrationAssert(
    $decodedPrecipitationBehavior === AxolotlBucketLabs\Customies\Block\BlockPrecipitationBehavior::SNOWLOGGING->value,
    "StartGamePacket must preserve the captured precipitation behavior string",
);
$decodedDestructionParticles = $decodedTaggedBlock?->getStates()->getRoot()
    ->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS)
    ?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::DESTRUCTION_PARTICLES);
integrationAssert(
    $decodedDestructionParticles?->getTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PARTICLE_COUNT) instanceof pocketmine\nbt\tag\IntTag
        && $decodedDestructionParticles->getInt(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PARTICLE_COUNT) === 48
        && $decodedDestructionParticles->getTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::TEXTURE) instanceof pocketmine\nbt\tag\StringTag
        && $decodedDestructionParticles->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::TEXTURE) === ""
        && $decodedDestructionParticles->getTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::TINT_METHOD) instanceof pocketmine\nbt\tag\StringTag
        && $decodedDestructionParticles->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::TINT_METHOD) === "none",
    "StartGamePacket must preserve captured destruction particle field types and values",
);
$decodedConnectionRule = $decodedTaggedBlock?->getStates()->getRoot()
    ->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS)
    ?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::CONNECTION_RULE);
integrationAssert(
    $decodedConnectionRule?->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ACCEPTS_CONNECTIONS_FROM) === "none"
        && $decodedConnectionRule->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENABLED_DIRECTIONS, pocketmine\nbt\tag\StringTag::class)?->getAllValues()
            === ["south", "north", "east", "west"],
    "StartGamePacket must preserve the captured connection rule target and directions",
);
$decodedReplaceable = $decodedTaggedBlock?->getStates()->getRoot()
    ->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS)
    ?->getTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::REPLACEABLE);
integrationAssert(
    $decodedReplaceable instanceof pocketmine\nbt\tag\CompoundTag && count($decodedReplaceable) === 0,
    "StartGamePacket must preserve the captured empty replaceable component",
);
$decodedSelectionBox = $decodedTaggedBlock?->getStates()->getRoot()
    ->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS)
    ?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::SELECTION_BOX);
integrationAssert(
    $decodedSelectionBox?->getTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENABLED) instanceof pocketmine\nbt\tag\ByteTag
        && $decodedSelectionBox->getByte(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENABLED) === 1
        && $decodedSelectionBox->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ORIGIN, pocketmine\nbt\tag\FloatTag::class)?->getAllValues() === [-5.0, 8.0, 1.0]
        && $decodedSelectionBox->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::SIZE, pocketmine\nbt\tag\FloatTag::class)?->getAllValues() === [10.0, 3.0, 7.0],
    "StartGamePacket must preserve the captured selection box byte and float lists",
);
$decodedCollisionBoxComponent = $decodedTaggedBlock?->getStates()->getRoot()
    ->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS)
    ?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::COLLISION_BOX);
$decodedCollisionBoxes = $decodedCollisionBoxComponent?->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::BOXES, pocketmine\nbt\tag\CompoundTag::class);
$decodedCollisionBox = $decodedCollisionBoxes?->getValue()[0] ?? null;
$decodedCollisionBoxValues = [];
foreach ([
    AxolotlBucketLabs\Customies\Block\BlockPaletteKey::MIN_X => 3.0,
    AxolotlBucketLabs\Customies\Block\BlockPaletteKey::MAX_X => 13.0,
    AxolotlBucketLabs\Customies\Block\BlockPaletteKey::MIN_Y => 4.0,
    AxolotlBucketLabs\Customies\Block\BlockPaletteKey::MAX_Y => 11.0,
    AxolotlBucketLabs\Customies\Block\BlockPaletteKey::MIN_Z => 9.0,
    AxolotlBucketLabs\Customies\Block\BlockPaletteKey::MAX_Z => 16.0,
] as $key => $expectedValue) {
    $value = $decodedCollisionBox instanceof pocketmine\nbt\tag\CompoundTag ? $decodedCollisionBox->getTag($key) : null;
    $decodedCollisionBoxValues[$key] = $value instanceof pocketmine\nbt\tag\FloatTag ? $value->getValue() : null;
}
integrationAssert(
    $decodedCollisionBoxComponent?->getTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENABLED) instanceof pocketmine\nbt\tag\ByteTag
        && $decodedCollisionBoxComponent->getByte(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ENABLED) === 1
        && $decodedCollisionBoxes?->getTagType() === pocketmine\nbt\NBT::TAG_Compound
        && $decodedCollisionBoxValues === [
            AxolotlBucketLabs\Customies\Block\BlockPaletteKey::MIN_X => 3.0,
            AxolotlBucketLabs\Customies\Block\BlockPaletteKey::MAX_X => 13.0,
            AxolotlBucketLabs\Customies\Block\BlockPaletteKey::MIN_Y => 4.0,
            AxolotlBucketLabs\Customies\Block\BlockPaletteKey::MAX_Y => 11.0,
            AxolotlBucketLabs\Customies\Block\BlockPaletteKey::MIN_Z => 9.0,
            AxolotlBucketLabs\Customies\Block\BlockPaletteKey::MAX_Z => 16.0,
        ],
    "StartGamePacket must preserve the captured collision box float compounds",
);
$decodedLiquidDetection = $decodedTaggedBlock?->getStates()->getRoot()
    ->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS)
    ?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::LIQUID_DETECTION);
$decodedLiquidRules = $decodedLiquidDetection?->getListTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::DETECTION_RULES, pocketmine\nbt\tag\CompoundTag::class);
$decodedLiquidRule = $decodedLiquidRules?->getValue()[0] ?? null;
integrationAssert(
    $decodedLiquidRules?->getTagType() === pocketmine\nbt\NBT::TAG_Compound
        && $decodedLiquidRule instanceof pocketmine\nbt\tag\CompoundTag
        && $decodedLiquidRule->getTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::CAN_CONTAIN_LIQUID) instanceof pocketmine\nbt\tag\ByteTag
        && $decodedLiquidRule->getByte(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::CAN_CONTAIN_LIQUID) === 1
        && $decodedLiquidRule->getTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::LIQUID_TYPE) instanceof pocketmine\nbt\tag\StringTag
        && $decodedLiquidRule->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::LIQUID_TYPE) === "water"
        && $decodedLiquidRule->getTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ON_LIQUID_TOUCHES) instanceof pocketmine\nbt\tag\StringTag
        && $decodedLiquidRule->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::ON_LIQUID_TOUCHES) === "blocking",
    "StartGamePacket must preserve the captured liquid detection rule and list type",
);
$decodedSupportShape = $decodedTaggedBlock?->getStates()->getRoot()
    ->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS)
    ?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::SUPPORT)
    ?->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::SHAPE);
integrationAssert(
    $decodedSupportShape === "stair",
    "StartGamePacket must preserve the captured support shape component through BedrockProtocol serialization",
);
$decodedGeometry = $decodedTaggedBlock?->getStates()->getRoot()
    ->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS)
    ?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::GEOMETRY);
$decodedGeometryBoneVisibility = $decodedGeometry?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::BONE_VISIBILITY);
integrationAssert(
    $decodedGeometryBoneVisibility instanceof pocketmine\nbt\tag\CompoundTag
        && count($decodedGeometryBoneVisibility) === 0
        && $decodedGeometry->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::GEOMETRY_IDENTIFIER) === "geometry.integration_tagged_block"
        && $decodedGeometry->getTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::UV_LOCK) instanceof pocketmine\nbt\tag\ByteTag
        && $decodedGeometry->getByte(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::UV_LOCK) === 0,
    "StartGamePacket must preserve captured custom geometry fields and tag types",
);
$registeredItemPacket = pocketmine\network\mcpe\protocol\ItemRegistryPacket::create(pocketmine\network\mcpe\convert\TypeConverter::getInstance()->getItemTypeDictionary()->getEntries());
$registeredItemWriter = new pmmp\encoding\ByteBufferWriter();
$registeredItemPacket->encode($registeredItemWriter);
$decodedRegisteredItemPacket = new pocketmine\network\mcpe\protocol\ItemRegistryPacket();
$decodedRegisteredItemPacket->decode(new pmmp\encoding\ByteBufferReader($registeredItemWriter->getData()));
$decodedRegisteredItemIds = [];
foreach ($decodedRegisteredItemPacket->getEntries() as $entry) {
    $decodedRegisteredItemIds[$entry->getStringId()] = $entry;
}
$decodedRegisteredComponentItem = $decodedRegisteredItemIds["consumer_a:food"] ?? null;
integrationAssert($decodedRegisteredComponentItem instanceof pocketmine\network\mcpe\protocol\types\ItemTypeEntry && $decodedRegisteredComponentItem->isComponentBased(), "ItemRegistryPacket must preserve registered component items through BedrockProtocol serialization");
$decodedRegisteredLegacyItem = $decodedRegisteredItemIds[$legacyFoodIdentifier] ?? null;
integrationAssert(
    $decodedRegisteredLegacyItem instanceof pocketmine\network\mcpe\protocol\types\ItemTypeEntry
        && !$decodedRegisteredLegacyItem->isComponentBased()
        && $decodedRegisteredLegacyItem->getVersion() === AxolotlBucketLabs\Customies\Item\ItemVersion::LEGACY->value
        && $decodedRegisteredLegacyItem->getNumericId() === $legacyFoodId,
    "ItemRegistryPacket must preserve registered legacy item entries",
);
$decodedLegacyFood = $decodedRegisteredLegacyItem?->getComponentNbt()->getRoot()->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemDataKey::COMPONENTS)?->getCompoundTag(AxolotlBucketLabs\Customies\Item\ItemComponentId::FOOD);
integrationAssert($decodedLegacyFood?->getInt(AxolotlBucketLabs\Customies\Item\ItemDataKey::NUTRITION) === 4, "ItemRegistryPacket must preserve legacy item component data");
integrationAssert(isset($decodedRegisteredItemIds["consumer_a:storage_block"]), "ItemRegistryPacket must preserve registered custom block items through BedrockProtocol serialization");
$lateItemRegistrationRejected = false;
try {
    registerIntegrationItem($items, "consumer_b:late_item", static fn(int $typeId) => new IntegrationFoodItem($typeId));
} catch (LogicException) {
    $lateItemRegistrationRejected = true;
}
integrationAssert($lateItemRegistrationRejected, "Custom content registration must fail after Customies closes its startup registration window");
integrationAssert($items->tryGet("consumer_b:late_item") === null, "Late registration must not add an item after registry closure");
$actorPacket = $sentActorPacket;
$actorPacketWriter = new pmmp\encoding\ByteBufferWriter();
$actorPacket->encode($actorPacketWriter);
$decodedActorPacket = new pocketmine\network\mcpe\protocol\AvailableActorIdentifiersPacket();
$decodedActorPacket->decode(new pmmp\encoding\ByteBufferReader($actorPacketWriter->getData()));
$actorPacket = $decodedActorPacket;
$actorList = $actorPacket->identifiers->getRoot()->getListTag("idlist");
if ($actorList === null) {
    throw new RuntimeException("AvailableActorIdentifiersPacket did not contain an idlist");
}
$foundActor = false;
foreach ($actorList as $entry) {
    if ($entry instanceof pocketmine\nbt\tag\CompoundTag && $entry->getString("id", "") === "consumer_b:dialogue_entity") {
        $foundActor = true;
    }
}
integrationAssert($foundActor, "Custom entity identifier must be included in AvailableActorIdentifiersPacket");
$conflictingActorRoot = clone $vanillaActorPacket->identifiers->getRoot();
$conflictingActorList = $conflictingActorRoot->getListTag("idlist");
if ($conflictingActorList === null) {
    throw new RuntimeException("Vanilla actor identifier data did not contain an idlist");
}
$conflictingActorList = clone $conflictingActorList;
$conflictingActorList->push(pocketmine\nbt\tag\CompoundTag::create()->setString("id", "consumer_b:dialogue_entity")->setInt("rid", 20000));
$conflictingActorRoot->setTag("idlist", $conflictingActorList);
$actorPacketConflictRejected = false;
try {
    $contentRegistry->appendActorIdentifiers(pocketmine\network\mcpe\protocol\AvailableActorIdentifiersPacket::create(new pocketmine\network\mcpe\protocol\types\CacheableNbt($conflictingActorRoot)));
} catch (LogicException) {
    $actorPacketConflictRejected = true;
}
integrationAssert($actorPacketConflictRejected, "Custom entity registration must reject identifiers already contributed by another startup packet listener");
$foundExampleActor = false;
foreach ($actorList as $entry) {
    if ($entry instanceof pocketmine\nbt\tag\CompoundTag && $entry->getString("id", "") === AxolotlBucketLabs\Customies\Examples\CustomEntities\EntityExampleContent::ENTITY_ID) {
        $foundExampleActor = true;
        integrationAssert($entry->getString("bid", "") === "", "Omitted behavior identifiers must retain the empty Bedrock actor field");
    }
}
integrationAssert($foundExampleActor, "The custom robot identifier must be included in AvailableActorIdentifiersPacket");
foreach ($consumerEntityIdentifiers as $consumerEntityIdentifier) {
    $foundConsumerActor = false;
    foreach ($actorList as $entry) {
        if ($entry instanceof pocketmine\nbt\tag\CompoundTag && $entry->getString("id", "") === $consumerEntityIdentifier) {
            $foundConsumerActor = true;
            break;
        }
    }
    integrationAssert($foundConsumerActor, "Consumer entity identifier $consumerEntityIdentifier must be included in AvailableActorIdentifiersPacket");
}
$workerLogger = new pocketmine\utils\MainLogger(null, false, "Customies integration", new DateTimeZone("UTC"));
$workerClassLoader = new pocketmine\thread\ThreadSafeClassLoader();
$workerClassLoader->addPath("AxolotlBucketLabs\\Customies", dirname(__DIR__, 2) . "/src");
$workerClassLoader->addPath("AxolotlBucketLabs\\Customies\\Tests\\Integration", __DIR__);
$workerPool = new pocketmine\scheduler\AsyncPool(1, 256, $workerClassLoader, $workerLogger, new pocketmine\snooze\SleeperHandler());
try {
    $workerContentRegistry = new AxolotlBucketLabs\Customies\Integration\ContentRegistry($workerPool);
    $workerBlockRegistry = new AxolotlBucketLabs\Customies\Registry\BlockRegistry(new AxolotlBucketLabs\Customies\Registry\CreativeGroupRegistry(), $workerContentRegistry);
    $workerBlockIdentifier = "customies_test:worker_block";
    $workerBlockTypeId = $workerBlockRegistry->register(new AxolotlBucketLabs\Customies\Block\BlockDefinition(
        identifier: $workerBlockIdentifier,
        factory: static fn(int $typeId): AxolotlBucketLabs\Customies\Tests\Integration\WorkerIntegrationBlock => new AxolotlBucketLabs\Customies\Tests\Integration\WorkerIntegrationBlock(new pocketmine\block\BlockIdentifier($typeId)),
        palette: AxolotlBucketLabs\Customies\Block\BlockPalette::fromNbt(pocketmine\nbt\tag\CompoundTag::create()->setTag("components", pocketmine\nbt\tag\CompoundTag::create())),
    ));
    $workerBlock = $workerBlockRegistry->get($workerBlockIdentifier);
    $runWorkerProbe = static function (AxolotlBucketLabs\Customies\Tests\Integration\WorkerBlockRegistrationProbeTask $task) use ($workerPool): void {
        $workerPool->submitTask($task);
        $workerDeadline = microtime(true) + 20.0;
        while (!$task->isFinished() && microtime(true) < $workerDeadline) {
            $workerPool->collectTasks();
            usleep(10000);
        }
        $workerPool->collectTasks();
        integrationAssert($task->isFinished() && $task->getResult() === true, "Official Axolotl-MP worker must receive custom block states, persistence handlers, and network palette mappings");
    };
    $runWorkerProbe(new AxolotlBucketLabs\Customies\Tests\Integration\WorkerBlockRegistrationProbeTask(
        $workerBlockTypeId,
        [$workerBlock->getStateId()],
        $workerBlockIdentifier,
        null,
    ));

    $workerPermutationIdentifier = "customies_test:worker_permutation_block";
    $workerPowerProperty = "customies_test:powered";
    $workerPowerStates = [
        pocketmine\data\bedrock\block\BlockStateData::current($workerPermutationIdentifier, [$workerPowerProperty => new pocketmine\nbt\tag\ByteTag(0)]),
        pocketmine\data\bedrock\block\BlockStateData::current($workerPermutationIdentifier, [$workerPowerProperty => new pocketmine\nbt\tag\ByteTag(1)]),
    ];
    $powerProperty = pocketmine\nbt\tag\CompoundTag::create()
        ->setString("name", $workerPowerProperty)
        ->setTag("enum", new pocketmine\nbt\tag\ListTag([new pocketmine\nbt\tag\ByteTag(0), new pocketmine\nbt\tag\ByteTag(1)]));
    $workerPermutationPalette = pocketmine\nbt\tag\CompoundTag::create()
        ->setTag("components", pocketmine\nbt\tag\CompoundTag::create())
        ->setTag("properties", new pocketmine\nbt\tag\ListTag([$powerProperty]));
    $workerPermutationTypeId = $workerBlockRegistry->register(new AxolotlBucketLabs\Customies\Block\BlockDefinition(
        identifier: $workerPermutationIdentifier,
        factory: static fn(int $typeId): AxolotlBucketLabs\Customies\Tests\Integration\WorkerPermutationIntegrationBlock => new AxolotlBucketLabs\Customies\Tests\Integration\WorkerPermutationIntegrationBlock(new pocketmine\block\BlockIdentifier($typeId)),
        serializeState: static function (pocketmine\block\Block $block) use ($workerPermutationIdentifier, $workerPowerProperty): pocketmine\data\bedrock\block\BlockStateData {
            if (!$block instanceof AxolotlBucketLabs\Customies\Tests\Integration\WorkerPermutationIntegrationBlock) {
                throw new LogicException("Worker permutation serializer received the wrong block type");
            }
            return pocketmine\data\bedrock\block\BlockStateData::current($workerPermutationIdentifier, [$workerPowerProperty => new pocketmine\nbt\tag\ByteTag($block->isPowered() ? 1 : 0)]);
        },
        deserializeState: static function (int $typeId, pocketmine\data\bedrock\block\convert\BlockStateReader $reader) use ($workerPowerProperty): pocketmine\block\Block {
            $block = new AxolotlBucketLabs\Customies\Tests\Integration\WorkerPermutationIntegrationBlock(new pocketmine\block\BlockIdentifier($typeId));
            $block->setPowered($reader->readBool($workerPowerProperty));
            return $block;
        },
        palette: AxolotlBucketLabs\Customies\Block\BlockPalette::fromNbt($workerPermutationPalette),
        clientStateOrder: $workerPowerStates,
    ));
    $workerPermutationPrototype = $workerBlockRegistry->get($workerPermutationIdentifier);
    if (!$workerPermutationPrototype instanceof AxolotlBucketLabs\Customies\Tests\Integration\WorkerPermutationIntegrationBlock) {
        throw new RuntimeException("Worker permutation block has an unexpected class");
    }
    $workerPoweredState = clone $workerPermutationPrototype;
    $workerPoweredState->setPowered(true);
    $runWorkerProbe(new AxolotlBucketLabs\Customies\Tests\Integration\WorkerBlockRegistrationProbeTask(
        $workerPermutationTypeId,
        [$workerPermutationPrototype->getStateId(), $workerPoweredState->getStateId()],
        $workerPermutationIdentifier,
        $workerPowerProperty,
    ));
} finally {
    $workerPool->shutdown();
}

$paletteEntries = $sentStartGame->blockPalette;
$foundBlockPalette = false;
$foundExampleBlockPalette = false;
$foundRedDiePalette = false;
$foundPillarExamplePalette = false;
$foundSlabExamplePalette = false;
$foundFenceExamplePalette = false;
$fencePaletteEntry = null;
$foundStairExamplePalette = false;
$stairPaletteEntry = null;
$foundDoorExamplePalette = false;
$doorPaletteEntry = null;
$foundTrapdoorExamplePalette = false;
$trapdoorPaletteEntry = null;
$foundLadderExamplePalette = false;
$ladderPaletteEntry = null;
$foundButtonExamplePalette = false;
$buttonPaletteEntry = null;
$foundLeverExamplePalette = false;
$leverPaletteEntry = null;
$foundFenceGateExamplePalette = false;
$fenceGatePaletteEntry = null;
$foundLanternExamplePalette = false;
$foundLightableExamplePalette = false;
foreach ($paletteEntries as $entry) {
    if ($entry->getName() === "consumer_a:storage_block") {
        $foundBlockPalette = true;
    }
    if ($entry->getName() === AxolotlBucketLabs\Customies\Examples\BlockPermutations\ExampleContent::BLOCK_ID) {
        $foundExampleBlockPalette = true;
    }
    if ($entry->getName() === AxolotlBucketLabs\Customies\Examples\CustomBlocks\ExampleContent::BLOCK_ID) {
        $foundRedDiePalette = true;
    }
    if ($entry->getName() === AxolotlBucketLabs\Customies\Examples\PillarBlock\ExampleContent::BLOCK_ID) {
        $foundPillarExamplePalette = true;
    }
    if ($entry->getName() === AxolotlBucketLabs\Customies\Examples\SlabBlock\ExampleContent::BLOCK_ID) {
        $foundSlabExamplePalette = true;
    }
    if ($entry->getName() === AxolotlBucketLabs\Customies\Examples\FenceBlock\ExampleContent::BLOCK_ID) {
        $foundFenceExamplePalette = true;
        $fencePaletteEntry = $entry;
    }
    if ($entry->getName() === AxolotlBucketLabs\Customies\Examples\StairBlock\ExampleContent::BLOCK_ID) {
        $foundStairExamplePalette = true;
        $stairPaletteEntry = $entry;
    }
    if ($entry->getName() === AxolotlBucketLabs\Customies\Examples\DoorBlock\ExampleContent::BLOCK_ID) {
        $foundDoorExamplePalette = true;
        $doorPaletteEntry = $entry;
    }
    if ($entry->getName() === AxolotlBucketLabs\Customies\Examples\TrapdoorBlock\ExampleContent::BLOCK_ID) {
        $foundTrapdoorExamplePalette = true;
        $trapdoorPaletteEntry = $entry;
    }
    if ($entry->getName() === AxolotlBucketLabs\Customies\Examples\LadderBlock\ExampleContent::BLOCK_ID) {
        $foundLadderExamplePalette = true;
        $ladderPaletteEntry = $entry;
    }
    if ($entry->getName() === AxolotlBucketLabs\Customies\Examples\ButtonBlock\ExampleContent::BLOCK_ID) {
        $foundButtonExamplePalette = true;
        $buttonPaletteEntry = $entry;
    }
    if ($entry->getName() === AxolotlBucketLabs\Customies\Examples\LeverBlock\ExampleContent::BLOCK_ID) {
        $foundLeverExamplePalette = true;
        $leverPaletteEntry = $entry;
    }
    if ($entry->getName() === AxolotlBucketLabs\Customies\Examples\FenceGateBlock\ExampleContent::BLOCK_ID) {
        $foundFenceGateExamplePalette = true;
        $fenceGatePaletteEntry = $entry;
    }
    if ($entry->getName() === AxolotlBucketLabs\Customies\Examples\LanternBlock\ExampleContent::BLOCK_ID) {
        $foundLanternExamplePalette = true;
    }
    if ($entry->getName() === AxolotlBucketLabs\Customies\Examples\LightableBlock\ExampleContent::BLOCK_ID) {
        $foundLightableExamplePalette = true;
    }
}
integrationAssert($foundBlockPalette, "Custom block palette entry must be included in StartGame data");
integrationAssert($foundExampleBlockPalette && $foundRedDiePalette, "Both independent example block palette entries must be included in StartGame data");
integrationAssert($foundPillarExamplePalette, "The native pillar example palette entry must be included in StartGame data");
integrationAssert($foundSlabExamplePalette, "The native slab example palette entry must be included in StartGame data");
integrationAssert($foundFenceExamplePalette, "The native fence example palette entry must be included in StartGame data");
integrationAssert($foundStairExamplePalette, "The native stair example palette entry must be included in StartGame data");
integrationAssert($foundDoorExamplePalette, "The native door example palette entry must be included in StartGame data");
integrationAssert($foundTrapdoorExamplePalette, "The native trapdoor example palette entry must be included in StartGame data");
integrationAssert($foundLadderExamplePalette, "The native ladder example palette entry must be included in StartGame data");
integrationAssert($foundButtonExamplePalette, "The native button example palette entry must be included in StartGame data");
integrationAssert($foundLeverExamplePalette, "The native lever example palette entry must be included in StartGame data");
integrationAssert($foundFenceGateExamplePalette, "The native fence gate example palette entry must be included in StartGame data");
integrationAssert($foundLanternExamplePalette, "The native lantern example palette entry must be included in StartGame data");
integrationAssert($foundLightableExamplePalette, "The native lightable example palette entry must be included in StartGame data");

if ($fencePaletteEntry === null) {
    throw new RuntimeException("The native fence example palette entry is missing from StartGame data");
}
$fencePaletteStates = $fencePaletteEntry->getStates()->getRoot();
$fencePermutations = $fencePaletteStates->getListTag(
    AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PERMUTATIONS,
    pocketmine\nbt\tag\CompoundTag::class,
);
integrationAssert($fencePermutations !== null && count($fencePermutations) === 16, "The fence palette must include each native connection geometry permutation");
$fenceGeometryIdentifiers = [];
foreach ($fencePermutations ?? [] as $permutation) {
    $components = $permutation->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS);
    $geometry = $components?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::GEOMETRY);
    if ($geometry === null) {
        throw new RuntimeException("Each fence connection permutation must select a geometry");
    }
    $fenceGeometryIdentifiers[] = $geometry->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::GEOMETRY_IDENTIFIER, "");
}
integrationAssert(count(array_unique($fenceGeometryIdentifiers)) === 16, "Each native fence connection combination must select a distinct geometry variant");

if ($stairPaletteEntry === null) {
    throw new RuntimeException("The native stair example palette entry is missing from StartGame data");
}
$stairPermutations = $stairPaletteEntry->getStates()->getRoot()->getListTag(
    AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PERMUTATIONS,
    pocketmine\nbt\tag\CompoundTag::class,
);
integrationAssert($stairPermutations !== null && count($stairPermutations) === 40, "The stair palette must include all native facing, half, and corner geometry permutations");
$stairGeometryIdentifiers = [];
foreach ($stairPermutations ?? [] as $permutation) {
    $components = $permutation->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS);
    $geometry = $components?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::GEOMETRY);
    if ($geometry === null) {
        throw new RuntimeException("Each stair state permutation must select a geometry");
    }
    $stairGeometryIdentifiers[] = $geometry->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::GEOMETRY_IDENTIFIER, "");
}
integrationAssert(count(array_unique($stairGeometryIdentifiers)) === 40, "Each native stair state combination must select a distinct geometry variant");

if ($doorPaletteEntry === null) {
    throw new RuntimeException("The native door example palette entry is missing from StartGame data");
}
$doorPermutations = $doorPaletteEntry->getStates()->getRoot()->getListTag(
    AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PERMUTATIONS,
    pocketmine\nbt\tag\CompoundTag::class,
);
integrationAssert($doorPermutations !== null && count($doorPermutations) === 32, "The door palette must include all native facing, half, hinge, and open state permutations");
$doorGeometryIdentifiers = [];
foreach ($doorPermutations ?? [] as $permutation) {
    $components = $permutation->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS);
    $geometry = $components?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::GEOMETRY);
    if ($geometry === null) {
        throw new RuntimeException("Each door state permutation must select a geometry");
    }
    $doorGeometryIdentifiers[] = $geometry->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::GEOMETRY_IDENTIFIER, "");
}
integrationAssert(count(array_unique($doorGeometryIdentifiers)) === 16, "The door palette must reuse 16 facing, hinge, and open geometry variants across both halves");

if ($trapdoorPaletteEntry === null) {
    throw new RuntimeException("The native trapdoor example palette entry is missing from StartGame data");
}
$trapdoorPermutations = $trapdoorPaletteEntry->getStates()->getRoot()->getListTag(
    AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PERMUTATIONS,
    pocketmine\nbt\tag\CompoundTag::class,
);
integrationAssert($trapdoorPermutations !== null && count($trapdoorPermutations) === 16, "The trapdoor palette must include all native facing, half, and open state permutations");
$trapdoorGeometryIdentifiers = [];
foreach ($trapdoorPermutations ?? [] as $permutation) {
    $components = $permutation->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS);
    $geometry = $components?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::GEOMETRY);
    if ($geometry === null) {
        throw new RuntimeException("Each trapdoor state permutation must select a geometry");
    }
    $trapdoorGeometryIdentifiers[] = $geometry->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::GEOMETRY_IDENTIFIER, "");
}
integrationAssert(count(array_unique($trapdoorGeometryIdentifiers)) === 16, "Each native trapdoor state combination must select a distinct geometry variant");

if ($ladderPaletteEntry === null) {
    throw new RuntimeException("The native ladder example palette entry is missing from StartGame data");
}
$ladderPermutations = $ladderPaletteEntry->getStates()->getRoot()->getListTag(
    AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PERMUTATIONS,
    pocketmine\nbt\tag\CompoundTag::class,
);
integrationAssert($ladderPermutations !== null && count($ladderPermutations) === 4, "The ladder palette must include all horizontal facing geometry permutations");
$ladderGeometryIdentifiers = [];
foreach ($ladderPermutations ?? [] as $permutation) {
    $components = $permutation->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS);
    $geometry = $components?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::GEOMETRY);
    if ($geometry === null) {
        throw new RuntimeException("Each ladder facing permutation must select a geometry");
    }
    $ladderGeometryIdentifiers[] = $geometry->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::GEOMETRY_IDENTIFIER, "");
}
integrationAssert(count(array_unique($ladderGeometryIdentifiers)) === 4, "Each native ladder facing must select a distinct geometry variant");

if ($buttonPaletteEntry === null) {
    throw new RuntimeException("The native button example palette entry is missing from StartGame data");
}
$buttonPermutations = $buttonPaletteEntry->getStates()->getRoot()->getListTag(
    AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PERMUTATIONS,
    pocketmine\nbt\tag\CompoundTag::class,
);
integrationAssert($buttonPermutations !== null && count($buttonPermutations) === 12, "The button palette must include all native facing and pressed state permutations");
$buttonGeometryIdentifiers = [];
foreach ($buttonPermutations ?? [] as $permutation) {
    $components = $permutation->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS);
    $geometry = $components?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::GEOMETRY);
    if ($geometry === null) {
        throw new RuntimeException("Each button state permutation must select a geometry");
    }
    $buttonGeometryIdentifiers[] = $geometry->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::GEOMETRY_IDENTIFIER, "");
}
integrationAssert(count(array_unique($buttonGeometryIdentifiers)) === 12, "Each native button facing and pressed state must select a distinct geometry variant");

if ($leverPaletteEntry === null) {
    throw new RuntimeException("The native lever example palette entry is missing from StartGame data");
}
$leverPermutations = $leverPaletteEntry->getStates()->getRoot()->getListTag(
    AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PERMUTATIONS,
    pocketmine\nbt\tag\CompoundTag::class,
);
integrationAssert($leverPermutations !== null && count($leverPermutations) === 16, "The lever palette must include all native direction and activation state permutations");
$leverGeometryIdentifiers = [];
foreach ($leverPermutations ?? [] as $permutation) {
    $components = $permutation->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS);
    $geometry = $components?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::GEOMETRY);
    if ($geometry === null) {
        throw new RuntimeException("Each lever state permutation must select a geometry");
    }
    $leverGeometryIdentifiers[] = $geometry->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::GEOMETRY_IDENTIFIER, "");
}
integrationAssert(count(array_unique($leverGeometryIdentifiers)) === 16, "Each native lever direction and activation state must select a distinct geometry variant");

if ($fenceGatePaletteEntry === null) {
    throw new RuntimeException("The native fence gate example palette entry is missing from StartGame data");
}
$fenceGatePermutations = $fenceGatePaletteEntry->getStates()->getRoot()->getListTag(
    AxolotlBucketLabs\Customies\Block\BlockPaletteKey::PERMUTATIONS,
    pocketmine\nbt\tag\CompoundTag::class,
);
integrationAssert($fenceGatePermutations !== null && count($fenceGatePermutations) === 16, "The fence gate palette must include all native facing, open, and in-wall state permutations");
$fenceGateGeometryIdentifiers = [];
foreach ($fenceGatePermutations ?? [] as $permutation) {
    $components = $permutation->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::COMPONENTS);
    $geometry = $components?->getCompoundTag(AxolotlBucketLabs\Customies\Block\BlockComponentId::GEOMETRY);
    if ($geometry === null) {
        throw new RuntimeException("Each fence gate state permutation must select a geometry");
    }
    $fenceGateGeometryIdentifiers[] = $geometry->getString(AxolotlBucketLabs\Customies\Block\BlockPaletteKey::GEOMETRY_IDENTIFIER, "");
}
integrationAssert(count(array_unique($fenceGateGeometryIdentifiers)) === 16, "Each native fence gate state must select a distinct geometry variant");

$blockStateDictionary = pocketmine\network\mcpe\convert\TypeConverter::getInstance()->getBlockTranslator()->getBlockStateDictionary();
$exampleDieMetadata = [];
foreach ($exampleDieStates as $state) {
    $networkId = $blockStateDictionary->lookupStateIdFromData(pocketmine\world\format\io\GlobalBlockStateHandlers::getSerializer()->serialize($state->getStateId()));
    $exampleDieMetadata[] = $networkId !== null ? $blockStateDictionary->getMetaFromStateId($networkId) : null;
}
integrationAssert($exampleDieMetadata === [0, 1], "The numbered die client state order must map uncharged and charged states to metadata zero and one");
$openState = $blocks->get($multiStateIdentifier);
if (!$openState instanceof IntegrationMultiStateBlock) {
    throw new RuntimeException("The registered multi-state block has an unexpected class");
}
$openState->setOpen(true);
$openNetworkId = $blockStateDictionary->lookupStateIdFromData(pocketmine\world\format\io\GlobalBlockStateHandlers::getSerializer()->serialize($openState->getStateId()));
$closedNetworkId = $blockStateDictionary->lookupStateIdFromData(pocketmine\world\format\io\GlobalBlockStateHandlers::getSerializer()->serialize($blocks->get($multiStateIdentifier)->getStateId()));
integrationAssert($openNetworkId !== null && $blockStateDictionary->getMetaFromStateId($openNetworkId) === 0, "The first client state must map to metadata zero");
integrationAssert($closedNetworkId !== null && $blockStateDictionary->getMetaFromStateId($closedNetworkId) === 1, "The second client state must map to metadata one");

if (!$blockItem instanceof pocketmine\item\ItemBlock) {
    throw new RuntimeException("The block parser did not return a block item");
}
[$blockNetworkId, $blockMeta, $blockRuntimeId] = pocketmine\network\mcpe\convert\TypeConverter::getInstance()->getItemTranslator()->toNetworkId($blockItem);
$decodedBlockItem = pocketmine\network\mcpe\convert\TypeConverter::getInstance()->getItemTranslator()->fromNetworkId(
    $blockNetworkId,
    $blockMeta,
    $blockRuntimeId ?? pocketmine\network\mcpe\convert\ItemTranslator::NO_BLOCK_RUNTIME_ID,
);
integrationAssert($decodedBlockItem instanceof pocketmine\item\ItemBlock && $decodedBlockItem->getBlock()->getTypeId() === $blockId, "Custom block item must round trip through network item translation");

echo "PASS: independent example registrations, consumer interoperability, creative groups, crafting, custom item persistence, block states and item translation, entity and palette registration, async worker block registration", PHP_EOL;
