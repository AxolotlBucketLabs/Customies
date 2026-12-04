<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use AxolotlBucketLabs\Customies\internal\NbtTagRange;
use pocketmine\inventory\CreativeCategory;
use pocketmine\nbt\NBT;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\FloatTag;
use pocketmine\nbt\tag\IntTag;
use pocketmine\nbt\tag\ListTag;
use pocketmine\nbt\tag\ShortTag;
use pocketmine\nbt\tag\StringTag;
use pocketmine\nbt\tag\Tag;
use pocketmine\color\Color;
use pocketmine\inventory\ArmorInventory;
use pocketmine\item\Armor;
use pocketmine\item\Durable;
use pocketmine\item\Food;
use pocketmine\item\Tool;
use pocketmine\network\mcpe\protocol\CreativeContentPacket;
use pocketmine\Server;
use InvalidArgumentException;

final class ItemComponents
{
    public const MIN_STACK_SIZE = 1;
    public const MAX_STACK_SIZE = 99;
    public const DEFAULT_STACK_SIZE = 64;
    public const MIN_ENCHANTABLE_VALUE = 0;
    public const MAX_ENCHANTABLE_VALUE = 127;
    public const MIN_COMPOSTING_CHANCE = 1;
    public const MAX_COMPOSTING_CHANCE = 100;
    public const MAX_MOVEMENT_MODIFIER = 1.0;
    public const DEFAULT_MOVEMENT_MODIFIER = 0.35;
    private const SATURATION_RESTORE_PER_NUTRITION = 2.0;

    private function __construct(
        private CompoundTag $components,
        private CompoundTag $itemProperties,
    ) {}

    public static function create(): self
    {
        return new self(new CompoundTag(), new CompoundTag());
    }

    public static function forFood(Food $food): self
    {
        $nutrition = $food->getFoodRestore();
        $saturationRestore = $food->getSaturationRestore();
        if ($nutrition < 0 || !is_finite($saturationRestore) || $saturationRestore < 0) {
            throw new InvalidArgumentException("Native food nutrition and saturation must be non-negative and finite");
        }
        if ($nutrition === 0 && $saturationRestore > 0) {
            throw new InvalidArgumentException("Cannot derive food saturation with positive saturation and zero nutrition");
        }

        $saturationModifier = $nutrition === 0
            ? 0.0
            : $saturationRestore / ($nutrition * self::SATURATION_RESTORE_PER_NUTRITION);

        return self::create()->food($nutrition, $saturationModifier, !$food->requiresHunger());
    }

    public static function forArmor(Armor $armor): self
    {
        $slot = match ($armor->getArmorSlot()) {
            ArmorInventory::SLOT_HEAD => WearableSlot::ARMOR_HEAD,
            ArmorInventory::SLOT_CHEST => WearableSlot::ARMOR_CHEST,
            ArmorInventory::SLOT_LEGS => WearableSlot::ARMOR_LEGS,
            ArmorInventory::SLOT_FEET => WearableSlot::ARMOR_FEET,
            default => throw new InvalidArgumentException("Native armor uses unsupported wearable slot " . $armor->getArmorSlot()),
        };

        return self::forDurable($armor)->wearable($slot, $armor->getDefensePoints());
    }

    public static function forDurable(Durable $item): self
    {
        $components = self::create()->maxDurability($item->getMaxDurability());
        return $item->isFireProof() ? $components->fireResistant() : $components;
    }

    public static function forTool(Tool $tool): self
    {
        return self::forDurable($tool)->attackDamage($tool->getAttackPoints());
    }

    public function icon(string $textureKey): self
    {
        if (trim($textureKey) === "") {
            throw new \InvalidArgumentException("Item icon texture key cannot be empty");
        }
        return $this->itemProperty(ItemPropertyId::ICON, CompoundTag::create()
            ->setTag(ItemDataKey::TEXTURES, CompoundTag::create()->setString(ItemDataKey::DEFAULT, $textureKey)));
    }

    public function blockPlacer(
        string $blockIdentifier,
        bool $alignedPlacement = false,
        bool $canUseBlockAsIcon = true,
        bool $replaceBlockItem = false,
    ): self {
        Identifier::assertValid($blockIdentifier, allowVanillaNamespace: true);
        return $this->component(ItemComponentId::BLOCK_PLACER, CompoundTag::create()
            ->setTag(ItemDataKey::ALIGNED_PLACEMENT, new ByteTag($alignedPlacement ? 1 : 0))
            ->setTag(ItemDataKey::BLOCK, new StringTag($blockIdentifier))
            ->setTag(ItemDataKey::CAN_USE_BLOCK_AS_ICON, new ByteTag($canUseBlockAsIcon ? 1 : 0))
            ->setTag(ItemDataKey::REPLACE_BLOCK_ITEM, new ByteTag($replaceBlockItem ? 1 : 0))
            ->setTag(ItemDataKey::USE_ON, new ListTag([], NBT::TAG_End)));
    }

    public function blockReference(string $blockIdentifier): self
    {
        Identifier::assertValid($blockIdentifier, allowVanillaNamespace: true);
        return $this->component(ItemComponentId::BLOCK, new StringTag($blockIdentifier));
    }

    public function maxStackSize(int $size): self
    {
        if ($size < self::MIN_STACK_SIZE || $size > self::MAX_STACK_SIZE) {
            throw new \InvalidArgumentException("Item max stack size must be between " . self::MIN_STACK_SIZE . " and " . self::MAX_STACK_SIZE);
        }
        return $this->itemProperty(ItemPropertyId::MAX_STACK_SIZE, new IntTag($size));
    }

    public function miningSpeed(float $speed): self
    {
        if (!is_finite($speed) || $speed < 0) {
            throw new InvalidArgumentException("Item mining speed must be finite and non-negative");
        }
        return $this->itemProperty(ItemPropertyId::MINING_SPEED, new FloatTag($speed));
    }

    public function frameCount(int $frames): self
    {
        NbtTagRange::assertInt($frames, "Item frame count");
        return $this->itemProperty(ItemPropertyId::FRAME_COUNT, new IntTag($frames));
    }

    public function allowOffHand(bool $enabled = true): self
    {
        return $this->itemProperty(ItemPropertyId::ALLOW_OFF_HAND, new ByteTag($enabled ? 1 : 0));
    }

    public function liquidClipped(bool $enabled = true): self
    {
        return $this->itemProperty(ItemPropertyId::LIQUID_CLIPPED, new ByteTag($enabled ? 1 : 0));
    }

    public function shouldDespawn(bool $enabled = true): self
    {
        return $this->itemProperty(ItemPropertyId::SHOULD_DESPAWN, new ByteTag($enabled ? 1 : 0));
    }

    public function stackedByData(bool $enabled = true): self
    {
        return $this->itemProperty(ItemPropertyId::STACKED_BY_DATA, new ByteTag($enabled ? 1 : 0));
    }

    /** @param array<array-key, mixed> $tags */
    public function itemTags(array $tags): self
    {
        if (!array_is_list($tags)) {
            throw new InvalidArgumentException("Item tags must be a list of namespaced identifiers");
        }

        $tagNames = [];
        foreach ($tags as $tag) {
            if (!is_string($tag)) {
                throw new InvalidArgumentException("Item tags must contain only namespaced identifiers");
            }
            Identifier::assertValid($tag, allowVanillaNamespace: true);
            if (in_array($tag, $tagNames, true)) {
                throw new InvalidArgumentException("Item tag $tag is already defined");
            }
            $tagNames[] = $tag;
        }

        $componentTags = [];
        $registryTags = [];
        foreach ($tagNames as $tagName) {
            $componentTags[] = new StringTag($tagName);
            $registryTags[] = new StringTag($tagName);
        }

        $components = $this->component(
            ItemComponentId::TAGS,
            CompoundTag::create()->setTag(ItemDataKey::TAGS, new ListTag($componentTags, NBT::TAG_String)),
        );
        return $components->withTag(
            $components->components,
            ItemDataKey::ITEM_TAGS,
            new ListTag($registryTags, NBT::TAG_String),
        );
    }

    public function enchantable(string $slot, int $value): self
    {
        if (preg_match('/^[a-z0-9_.-]+$/D', $slot) !== 1) {
            throw new InvalidArgumentException("Item enchantable slot must be a lowercase token");
        }
        if ($value < self::MIN_ENCHANTABLE_VALUE || $value > self::MAX_ENCHANTABLE_VALUE) {
            throw new InvalidArgumentException("Item enchantable value must be between " . self::MIN_ENCHANTABLE_VALUE . " and " . self::MAX_ENCHANTABLE_VALUE);
        }

        return $this
            ->itemProperty(ItemPropertyId::ENCHANTABLE_SLOT, new StringTag($slot))
            ->itemProperty(ItemPropertyId::ENCHANTABLE_VALUE, new IntTag($value))
            ->component(ItemComponentId::ENCHANTABLE, CompoundTag::create()
                ->setTag(ItemDataKey::SLOT, new StringTag($slot))
                ->setTag(ItemDataKey::VALUE, new ByteTag($value)));
    }

    public function cooldown(string $category, float $duration, string $type): self
    {
        if (trim($category) === "" || trim($type) === "") {
            throw new InvalidArgumentException("Item cooldown category and type must be non-empty strings");
        }
        if (!is_finite($duration) || $duration < 0) {
            throw new InvalidArgumentException("Item cooldown duration must be finite and non-negative");
        }

        return $this->component(ItemComponentId::COOLDOWN, CompoundTag::create()
            ->setTag(ItemDataKey::CATEGORY, new StringTag($category))
            ->setTag(ItemDataKey::DURATION, new FloatTag($duration))
            ->setTag(ItemDataKey::TYPE, new StringTag($type)));
    }

    public function displayName(string $value): self
    {
        if (trim($value) === "") {
            throw new InvalidArgumentException("Item display name value cannot be empty");
        }
        return $this->component(ItemComponentId::DISPLAY_NAME, CompoundTag::create()
            ->setTag(ItemDataKey::VALUE, new StringTag($value)));
    }

    public function fuel(float $duration): self
    {
        if (!is_finite($duration) || $duration < 0) {
            throw new InvalidArgumentException("Item fuel duration must be finite and non-negative");
        }
        return $this->component(ItemComponentId::FUEL, CompoundTag::create()
            ->setTag(ItemDataKey::DURATION, new FloatTag($duration)));
    }

    public function compostable(int $chance): self
    {
        if ($chance < self::MIN_COMPOSTING_CHANCE || $chance > self::MAX_COMPOSTING_CHANCE) {
            throw new InvalidArgumentException("Item composting chance must be between " . self::MIN_COMPOSTING_CHANCE . " and " . self::MAX_COMPOSTING_CHANCE);
        }
        return $this->component(ItemComponentId::COMPOSTABLE, CompoundTag::create()
            ->setTag(ItemDataKey::COMPOSTING_CHANCE, new ByteTag($chance)));
    }

    public function dyeable(Color $defaultColor): self
    {
        return $this->component(ItemComponentId::DYEABLE, CompoundTag::create()
            ->setTag(ItemDataKey::DEFAULT_COLOR, new ListTag([
                new IntTag($defaultColor->getR()),
                new IntTag($defaultColor->getG()),
                new IntTag($defaultColor->getB()),
            ], NBT::TAG_Int)));
    }

    public function bundleInteraction(int $numViewableSlots): self
    {
        if ($numViewableSlots < 0) {
            throw new InvalidArgumentException("Bundle viewable slot count must be non-negative");
        }
        NbtTagRange::assertInt($numViewableSlots, "Bundle viewable slot count");
        return $this->component(ItemComponentId::BUNDLE_INTERACTION, CompoundTag::create()
            ->setInt(ItemDataKey::NUM_VIEWABLE_SLOTS, $numViewableSlots));
    }

    public function storageWeightLimit(int $maxWeightLimit): self
    {
        if ($maxWeightLimit < 0) {
            throw new InvalidArgumentException("Item storage weight limit must be non-negative");
        }
        NbtTagRange::assertInt($maxWeightLimit, "Item storage weight limit");
        return $this->component(ItemComponentId::STORAGE_WEIGHT_LIMIT, CompoundTag::create()
            ->setInt(ItemDataKey::MAX_WEIGHT_LIMIT, $maxWeightLimit));
    }

    public function storageWeightModifier(int $weightInStorageItem): self
    {
        if ($weightInStorageItem < 0) {
            throw new InvalidArgumentException("Item storage weight modifier must be non-negative");
        }
        NbtTagRange::assertInt($weightInStorageItem, "Item storage weight modifier");
        return $this->component(ItemComponentId::STORAGE_WEIGHT_MODIFIER, CompoundTag::create()
            ->setInt(ItemDataKey::WEIGHT_IN_STORAGE_ITEM, $weightInStorageItem));
    }

    /**
     * @param array<array-key, mixed> $allowedItems
     * @param array<array-key, mixed> $bannedItems
     */
    public function storageItem(
        int $maxSlots,
        bool $allowNestedStorageItems,
        array $allowedItems = [],
        array $bannedItems = [],
    ): self {
        if ($maxSlots < 0) {
            throw new InvalidArgumentException("Item storage slot count must be non-negative");
        }
        NbtTagRange::assertInt($maxSlots, "Item storage slot count");

        return $this->component(ItemComponentId::STORAGE_ITEM, CompoundTag::create()
            ->setTag(ItemDataKey::ALLOW_NESTED_STORAGE_ITEMS, new ByteTag($allowNestedStorageItems ? 1 : 0))
            ->setTag(ItemDataKey::ALLOWED_ITEMS, self::itemDescriptorList($allowedItems, "allowed"))
            ->setTag(ItemDataKey::BANNED_ITEMS, self::itemDescriptorList($bannedItems, "banned"))
            ->setInt(ItemDataKey::MAX_SLOTS, $maxSlots));
    }

    public function repairable(RepairItem ...$repairItems): self
    {
        if ($repairItems === []) {
            throw new InvalidArgumentException("Item repair data must contain at least one repair entry");
        }

        $repairItemTags = [];
        foreach ($repairItems as $repairItem) {
            $repairItemTags[] = $repairItem->toTag();
        }

        return $this->component(ItemComponentId::REPAIRABLE, CompoundTag::create()
            ->setTag(ItemDataKey::REPAIR_ITEMS, new ListTag($repairItemTags, NBT::TAG_Compound)));
    }

    /** @param array<array-key, mixed> $plantAt */
    public function seed(
        string $cropResult,
        array $plantAt,
        string $plantAtFace = SeedPlantingFace::UP,
        bool $plantAtAnySolidSurface = false,
    ): self {
        Identifier::assertValid($cropResult, allowVanillaNamespace: true);
        if (!array_is_list($plantAt)) {
            throw new InvalidArgumentException("Seed plant-at blocks must be a list of identifiers");
        }
        if (trim($plantAtFace) === "") {
            throw new InvalidArgumentException("Seed plant-at face cannot be empty");
        }

        $plantAtTags = [];
        foreach ($plantAt as $blockName) {
            if (!is_string($blockName)) {
                throw new InvalidArgumentException("Seed plant-at blocks must contain only identifiers");
            }
            Identifier::assertValid($blockName, allowVanillaNamespace: true);
            if (in_array($blockName, $plantAtTags, true)) {
                throw new InvalidArgumentException("Seed plant-at block $blockName is already defined");
            }
            $plantAtTags[] = $blockName;
        }

        $plantAtBlockTags = [];
        foreach ($plantAtTags as $blockName) {
            $plantAtBlockTags[] = new StringTag($blockName);
        }

        return $this->component(ItemComponentId::SEED, CompoundTag::create()
            ->setTag(ItemDataKey::CROP_RESULT, new StringTag($cropResult))
            ->setTag(ItemDataKey::PLANT_AT, new ListTag($plantAtBlockTags, NBT::TAG_String))
            ->setTag(ItemDataKey::PLANT_AT_ANY_SOLID_SURFACE, new ByteTag($plantAtAnySolidSurface ? 1 : 0))
            ->setTag(ItemDataKey::PLANT_AT_FACE, new StringTag($plantAtFace)));
    }

    public function fireResistant(bool $enabled = true): self
    {
        return $this->component(ItemComponentId::FIRE_RESISTANT, CompoundTag::create()
            ->setTag(ItemDataKey::VALUE, new ByteTag($enabled ? 1 : 0)));
    }

    public function maxDurability(int $durability, ?int $damageChanceMin = null, ?int $damageChanceMax = null): self
    {
        if ($durability < 1) {
            throw new \InvalidArgumentException("Item max durability must be positive");
        }
        NbtTagRange::assertInt($durability, "Item max durability");
        if (($damageChanceMin === null) !== ($damageChanceMax === null)) {
            throw new InvalidArgumentException("Item damage chance minimum and maximum must be supplied together");
        }

        $component = CompoundTag::create()->setInt(ItemDataKey::MAX_DURABILITY, $durability);
        if ($damageChanceMin !== null && $damageChanceMax !== null) {
            if ($damageChanceMin < 0 || $damageChanceMax > 100 || $damageChanceMin > $damageChanceMax) {
                throw new InvalidArgumentException("Item damage chance must be an ordered range between 0 and 100");
            }
            $component->setTag(ItemDataKey::DAMAGE_CHANCE, CompoundTag::create()
                ->setInt(ItemDataKey::MIN, $damageChanceMin)
                ->setInt(ItemDataKey::MAX, $damageChanceMax));
        }
        return $this->component(ItemComponentId::DURABILITY, $component);
    }

    public function attackDamage(int $damage): self
    {
        if ($damage < 0 || $damage > 32767) {
            throw new InvalidArgumentException("Item attack damage must be between 0 and 32767");
        }
        return $this
            ->itemProperty(ItemPropertyId::DAMAGE, new IntTag($damage))
            ->component(ItemComponentId::DAMAGE, CompoundTag::create()->setTag(ItemDataKey::VALUE, new ShortTag($damage)));
    }

    public function canDestroyInCreative(bool $enabled = true): self
    {
        return $this
            ->itemProperty(ItemPropertyId::CAN_DESTROY_IN_CREATIVE, new ByteTag($enabled ? 1 : 0))
            ->component(ItemComponentId::CAN_DESTROY_IN_CREATIVE, CompoundTag::create()
                ->setTag(ItemDataKey::VALUE, new ByteTag($enabled ? 1 : 0)));
    }

    public function digger(DiggerComponent $digger): self
    {
        return $this->component(ItemComponentId::DIGGER, $digger->toTag());
    }

    public function projectile(string $projectileEntity, float $minimumCriticalPower): self
    {
        if (trim($projectileEntity) === "") {
            throw new InvalidArgumentException("Projectile entity value cannot be empty");
        }
        if (!is_finite($minimumCriticalPower)) {
            throw new InvalidArgumentException("Projectile minimum critical power must be finite");
        }
        return $this->component(ItemComponentId::PROJECTILE, CompoundTag::create()
            ->setTag(ItemDataKey::MINIMUM_CRITICAL_POWER, new FloatTag($minimumCriticalPower))
            ->setTag(ItemDataKey::PROJECTILE_ENTITY, new StringTag($projectileEntity)));
    }

    public function publisherOnUseOn(bool $autoSucceedOnClient): self
    {
        return $this->component(ItemComponentId::PUBLISHER_ON_USE_ON, CompoundTag::create()
            ->setTag(ItemDataKey::AUTO_SUCCEED_ON_CLIENT, new ByteTag($autoSucceedOnClient ? 1 : 0)));
    }

    public function piercingWeapon(ItemFloatRange $reach, ItemFloatRange $creativeReach, float $hitboxMargin): self
    {
        if (!is_finite($hitboxMargin) || $hitboxMargin < 0) {
            throw new InvalidArgumentException("Piercing weapon hitbox margin must be finite and non-negative");
        }
        return $this->component(ItemComponentId::PIERCING_WEAPON, CompoundTag::create()
            ->setTag(ItemDataKey::CREATIVE_REACH, $creativeReach->toTag())
            ->setTag(ItemDataKey::HITBOX_MARGIN, new FloatTag($hitboxMargin))
            ->setTag(ItemDataKey::REACH, $reach->toTag()));
    }

    public function kineticWeapon(KineticWeaponComponent $kineticWeapon): self
    {
        return $this->component(ItemComponentId::KINETIC_WEAPON, $kineticWeapon->toTag());
    }

    public function camera(CameraComponent $camera): self
    {
        return $this->component(ItemComponentId::CAMERA, $camera->toTag());
    }

    public function record(int $comparatorSignal, float $duration, string $soundEvent): self
    {
        NbtTagRange::assertInt($comparatorSignal, "Record comparator signal");
        if (!is_finite($duration) || $duration < 0) {
            throw new InvalidArgumentException("Record duration must be finite and non-negative");
        }
        if (trim($soundEvent) === "") {
            throw new InvalidArgumentException("Record sound event cannot be empty");
        }
        return $this->component(ItemComponentId::RECORD, CompoundTag::create()
            ->setTag(ItemDataKey::COMPARATOR_SIGNAL, new IntTag($comparatorSignal))
            ->setTag(ItemDataKey::DURATION, new FloatTag($duration))
            ->setTag(ItemDataKey::SOUND_EVENT, new StringTag($soundEvent)));
    }

    public function swingDuration(float $duration): self
    {
        if (!is_finite($duration) || $duration < 0) {
            throw new InvalidArgumentException("Item swing duration must be finite and non-negative");
        }
        return $this->component(ItemComponentId::SWING_DURATION, CompoundTag::create()
            ->setTag(ItemDataKey::VALUE, new FloatTag($duration)));
    }

    public function swingSounds(string $attackHit, string $attackMiss): self
    {
        if (trim($attackHit) === "" || trim($attackMiss) === "") {
            throw new InvalidArgumentException("Item swing sound events cannot be empty");
        }
        return $this->component(ItemComponentId::SWING_SOUNDS, CompoundTag::create()
            ->setTag(ItemDataKey::ATTACK_HIT, new StringTag($attackHit))
            ->setTag(ItemDataKey::ATTACK_MISS, new StringTag($attackMiss)));
    }

    public function throwable(
        bool $doSwingAnimation = false,
        float $launchPowerScale = 1.0,
        float $maxDrawDuration = 0.0,
        float $maxLaunchPower = 1.0,
        float $minDrawDuration = 0.0,
        bool $scalePowerByDrawDuration = false,
    ): self {
        if (!is_finite($launchPowerScale) || $launchPowerScale < 0 || !is_finite($maxDrawDuration) || $maxDrawDuration < 0 || !is_finite($maxLaunchPower) || $maxLaunchPower < 0 || !is_finite($minDrawDuration) || $minDrawDuration < 0 || $minDrawDuration > $maxDrawDuration) {
            throw new InvalidArgumentException("Throwable values must be finite, non-negative, and use an ordered draw-duration range");
        }
        return $this->component(ItemComponentId::THROWABLE, CompoundTag::create()
            ->setTag(ItemDataKey::DO_SWING_ANIMATION, new ByteTag($doSwingAnimation ? 1 : 0))
            ->setTag(ItemDataKey::LAUNCH_POWER_SCALE, new FloatTag($launchPowerScale))
            ->setTag(ItemDataKey::MAX_DRAW_DURATION, new FloatTag($maxDrawDuration))
            ->setTag(ItemDataKey::MAX_LAUNCH_POWER, new FloatTag($maxLaunchPower))
            ->setTag(ItemDataKey::MIN_DRAW_DURATION, new FloatTag($minDrawDuration))
            ->setTag(ItemDataKey::SCALE_POWER_BY_DRAW_DURATION, new ByteTag($scalePowerByDrawDuration ? 1 : 0)));
    }

    public function glint(bool $enabled = true): self
    {
        return $this
            ->itemProperty(ItemPropertyId::FOIL, new ByteTag($enabled ? 1 : 0))
            ->component(ItemComponentId::GLINT, CompoundTag::create()
                ->setTag(ItemDataKey::VALUE, new ByteTag($enabled ? 1 : 0)));
    }

    public function handEquipped(bool $enabled = true): self
    {
        return $this->itemProperty(ItemPropertyId::HAND_EQUIPPED, new ByteTag($enabled ? 1 : 0));
    }

    public function useAnimation(ItemUseAnimation $animation): self
    {
        return $this
            ->itemProperty(ItemPropertyId::USE_ANIMATION, new IntTag($animation->networkId()))
            ->component(ItemComponentId::USE_ANIMATION, CompoundTag::create()
                ->setString(ItemDataKey::VALUE, $animation->value));
    }

    public function wearable(WearableSlot $slot, int $protection = 0): self
    {
        if ($protection < 0) {
            throw new InvalidArgumentException("Item wearable protection value must be non-negative");
        }
        NbtTagRange::assertInt($protection, "Item wearable protection");
        $components = $this;
        if ($components->itemProperties->getTag(ItemPropertyId::MAX_STACK_SIZE) === null) {
            $components = $components->maxStackSize(self::MIN_STACK_SIZE);
        }
        return $components->component(ItemComponentId::WEARABLE, CompoundTag::create()
            ->setInt(ItemDataKey::PROTECTION, $protection)
            ->setString(ItemDataKey::SLOT, $slot->value));
    }

    public function food(int $nutrition, float $saturationModifier, bool $canAlwaysEat = false): self
    {
        if ($nutrition < 0 || !is_finite($saturationModifier) || $saturationModifier < 0) {
            throw new \InvalidArgumentException("Food nutrition and saturation modifier must be non-negative");
        }
        NbtTagRange::assertInt($nutrition, "Food nutrition");
        return $this->component(ItemComponentId::FOOD, CompoundTag::create()
            ->setInt(ItemDataKey::NUTRITION, $nutrition)
            ->setFloat(ItemDataKey::SATURATION_MODIFIER, $saturationModifier)
            ->setTag(ItemDataKey::CAN_ALWAYS_EAT, new ByteTag($canAlwaysEat ? 1 : 0))
            ->setTag(ItemDataKey::USING_CONVERTS_TO, CompoundTag::create()));
    }

    public function useModifiers(
        float $duration,
        float $movementModifier = self::DEFAULT_MOVEMENT_MODIFIER,
        ?bool $emitVibrations = null,
        ?string $startSound = null,
        ?string $startUsing = null,
    ): self {
        if (!is_finite($duration) || $duration <= 0 || !is_finite($movementModifier) || $movementModifier < 0 || $movementModifier > self::MAX_MOVEMENT_MODIFIER) {
            throw new \InvalidArgumentException("Item use duration must be positive and movement modifier must be between 0 and " . self::MAX_MOVEMENT_MODIFIER);
        }
        if ($startSound !== null && trim($startSound) === "") {
            throw new InvalidArgumentException("Item use start sound cannot be empty");
        }
        if ($startUsing !== null && trim($startUsing) === "") {
            throw new InvalidArgumentException("Item use start mode cannot be empty");
        }
        $useDurationTicks = NbtTagRange::intFromFloat(
            $duration * Server::TARGET_TICKS_PER_SECOND,
            "Item use duration in ticks",
        );
        $useModifiers = CompoundTag::create()
            ->setTag(ItemDataKey::USE_DURATION, new FloatTag($duration))
            ->setTag(ItemDataKey::MOVEMENT_MODIFIER, new FloatTag($movementModifier));
        if ($emitVibrations !== null) {
            $useModifiers->setTag(ItemDataKey::EMIT_VIBRATIONS, new ByteTag($emitVibrations ? 1 : 0));
        }
        if ($startSound !== null) {
            $useModifiers->setString(ItemDataKey::START_SOUND, $startSound);
        }
        if ($startUsing !== null) {
            $useModifiers->setString(ItemDataKey::START_USING, $startUsing);
        }
        return $this
            ->itemProperty(ItemPropertyId::USE_DURATION, new IntTag($useDurationTicks))
            ->component(ItemComponentId::USE_MODIFIERS, $useModifiers);
    }

    public function component(string $identifier, Tag $value): self
    {
        Identifier::assertValid($identifier, allowVanillaNamespace: true);
        if ($identifier === ItemPropertyId::ICON || $identifier === ItemDataKey::ITEM_PROPERTIES) {
            throw new \InvalidArgumentException("Item icons and the item_properties compound must be registered with their dedicated methods");
        }
        return $this->withTag($this->components, $identifier, $value);
    }

    public function itemProperty(string $identifier, Tag $value): self
    {
        if (preg_match('/^[a-z0-9_.-]+$/D', $identifier) !== 1) {
            Identifier::assertValid($identifier, allowVanillaNamespace: true);
        }
        if ($identifier === ItemDataKey::ITEM_PROPERTIES) {
            throw new \InvalidArgumentException("The item_properties compound is managed by Customies");
        }
        return $this->withTag($this->itemProperties, $identifier, $value);
    }

    public function toItemData(
        string $identifier,
        int $typeId,
        ?int $nativeMaxStackSize = null,
        ?CreativeInventoryInfo $creativeInfo = null,
    ): CompoundTag {
        Identifier::assertValid($identifier);
        $blockPlacer = $this->components->getCompoundTag(ItemComponentId::BLOCK_PLACER);
        if ($blockPlacer !== null && $blockPlacer->getByte(ItemDataKey::REPLACE_BLOCK_ITEM) === 1 && $blockPlacer->getString(ItemDataKey::BLOCK) !== $identifier) {
            throw new InvalidArgumentException("A block placer with replaceBlockItem enabled must use the block identifier as the item identifier");
        }
        $components = clone $this->components;
        $itemProperties = clone $this->itemProperties;
        $stackSize = $itemProperties->getTag(ItemPropertyId::MAX_STACK_SIZE);
        $networkStackSize = $components->getTag(ItemComponentId::MAX_STACK_SIZE);
        $networkStackSizeValue = null;
        if ($networkStackSize !== null) {
            if (!$networkStackSize instanceof CompoundTag) {
                throw new InvalidArgumentException("The minecraft:max_stack_size component must be a compound");
            }
            $networkStackSizeTag = $networkStackSize->getTag(ItemDataKey::VALUE);
            if (!$networkStackSizeTag instanceof ByteTag || $networkStackSizeTag->getValue() < self::MIN_STACK_SIZE || $networkStackSizeTag->getValue() > self::MAX_STACK_SIZE) {
                throw new InvalidArgumentException("The minecraft:max_stack_size component must contain a byte value between " . self::MIN_STACK_SIZE . " and " . self::MAX_STACK_SIZE);
            }
            $networkStackSizeValue = $networkStackSizeTag->getValue();
        }
        if ($stackSize === null) {
            $stackSizeValue = $networkStackSizeValue ?? $nativeMaxStackSize ?? self::DEFAULT_STACK_SIZE;
            if ($stackSizeValue < self::MIN_STACK_SIZE || $stackSizeValue > self::MAX_STACK_SIZE) {
                throw new InvalidArgumentException("Native item max stack size must be between " . self::MIN_STACK_SIZE . " and " . self::MAX_STACK_SIZE);
            }
        } elseif (!$stackSize instanceof IntTag || $stackSize->getValue() < self::MIN_STACK_SIZE || $stackSize->getValue() > self::MAX_STACK_SIZE) {
            throw new InvalidArgumentException("Item max stack size component must be an integer between " . self::MIN_STACK_SIZE . " and " . self::MAX_STACK_SIZE);
        } else {
            $stackSizeValue = $stackSize->getValue();
        }
        if ($networkStackSizeValue !== null && $networkStackSizeValue !== $stackSizeValue) {
            throw new InvalidArgumentException("Item max stack size property conflicts with the minecraft:max_stack_size component");
        }
        if ($nativeMaxStackSize !== null && $stackSizeValue > $nativeMaxStackSize) {
            throw new InvalidArgumentException("Item max stack size cannot exceed the registered item's native max stack size");
        }
        $itemProperties->setInt(ItemPropertyId::MAX_STACK_SIZE, $stackSizeValue);
        if ($networkStackSize === null) {
            $components->setTag(ItemComponentId::MAX_STACK_SIZE, CompoundTag::create()
                ->setTag(ItemDataKey::VALUE, new ByteTag($stackSizeValue)));
        }
        self::synchronizeBooleanPropertyAndComponent($itemProperties, $components, ItemPropertyId::CAN_DESTROY_IN_CREATIVE, ItemComponentId::CAN_DESTROY_IN_CREATIVE, true);
        self::synchronizeBooleanPropertyAndComponent($itemProperties, $components, ItemPropertyId::FOIL, ItemComponentId::GLINT, null);
        self::synchronizeBooleanPropertyAndComponent($itemProperties, $components, ItemPropertyId::HAND_EQUIPPED, ItemComponentId::HAND_EQUIPPED, null);
        if ($creativeInfo !== null) {
            $itemProperties->setInt(ItemPropertyId::CREATIVE_CATEGORY, match ($creativeInfo->category) {
                CreativeCategory::CONSTRUCTION => CreativeContentPacket::CATEGORY_CONSTRUCTION,
                CreativeCategory::NATURE => CreativeContentPacket::CATEGORY_NATURE,
                CreativeCategory::EQUIPMENT => CreativeContentPacket::CATEGORY_EQUIPMENT,
                CreativeCategory::ITEMS => CreativeContentPacket::CATEGORY_ITEMS,
            });
            $itemProperties->setString(ItemPropertyId::CREATIVE_GROUP, $creativeInfo->groupName ?? "none");
        }
        if ($itemProperties->getValue() !== []) {
            $components->setTag(ItemDataKey::ITEM_PROPERTIES, $itemProperties);
        }
        return CompoundTag::create()
            ->setTag(ItemDataKey::COMPONENTS, $components)
            ->setInt(ItemDataKey::ID, $typeId)
            ->setString(ItemDataKey::NAME, $identifier);
    }

    private function withTag(CompoundTag $target, string $name, Tag $value): self
    {
        if ($target->getTag($name) !== null) {
            throw new \InvalidArgumentException("Item component $name is already defined");
        }
        $copy = clone $this;
        $destination = $target === $this->components ? $copy->components : $copy->itemProperties;
        $destination->setTag($name, clone $value);
        return $copy;
    }

    /** @param array<array-key, mixed> $itemNames */
    private static function itemDescriptorList(array $itemNames, string $filterName): ListTag
    {
        if (!array_is_list($itemNames)) {
            throw new InvalidArgumentException("Storage $filterName items must be a list of identifiers");
        }

        $itemTags = [];
        $validatedItemNames = [];
        foreach ($itemNames as $itemName) {
            if (!is_string($itemName)) {
                throw new InvalidArgumentException("Storage $filterName items must contain only identifiers");
            }
            Identifier::assertValid($itemName, allowVanillaNamespace: true);
            if (in_array($itemName, $validatedItemNames, true)) {
                throw new InvalidArgumentException("Storage $filterName item $itemName is already defined");
            }
            $validatedItemNames[] = $itemName;
            $itemTags[] = CompoundTag::create()->setString(ItemDataKey::NAME, $itemName);
        }

        return new ListTag($itemTags, $itemTags === [] ? NBT::TAG_End : NBT::TAG_Compound);
    }

    private static function synchronizeBooleanPropertyAndComponent(
        CompoundTag $itemProperties,
        CompoundTag $components,
        string $propertyName,
        string $componentName,
        ?bool $default,
    ): void {
        $property = $itemProperties->getTag($propertyName);
        $componentTag = $components->getTag($componentName);
        if ($componentTag !== null && !$componentTag instanceof CompoundTag) {
            throw new InvalidArgumentException("Item component $componentName must be a compound");
        }
        $componentValue = $componentTag instanceof CompoundTag ? $componentTag->getTag(ItemDataKey::VALUE) : null;
        if ($property !== null && !$property instanceof ByteTag) {
            throw new InvalidArgumentException("Item property $propertyName must be a byte value");
        }
        if ($componentTag instanceof CompoundTag && !$componentValue instanceof ByteTag) {
            throw new InvalidArgumentException("Item component $componentName must contain a byte value");
        }
        if ($property === null && $componentValue === null && $default === null) {
            return;
        }
        if ($property instanceof ByteTag && $componentValue instanceof ByteTag && ($property->getValue() !== 0) !== ($componentValue->getValue() !== 0)) {
            throw new InvalidArgumentException("Item property $propertyName conflicts with component $componentName");
        }
        $enabled = match (true) {
            $property instanceof ByteTag => $property->getValue() !== 0,
            $componentValue instanceof ByteTag => $componentValue->getValue() !== 0,
            $default !== null => $default,
            default => throw new \LogicException("A default or a boolean item value is required"),
        };
        if (!$property instanceof ByteTag) {
            $itemProperties->setTag($propertyName, new ByteTag($enabled ? 1 : 0));
        }
        if (!$componentTag instanceof CompoundTag) {
            $components->setTag($componentName, CompoundTag::create()
                ->setTag(ItemDataKey::VALUE, new ByteTag($enabled ? 1 : 0)));
        }
    }

    public function __clone(): void
    {
        $this->components = clone $this->components;
        $this->itemProperties = clone $this->itemProperties;
    }
}
