<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use pocketmine\inventory\CreativeCategory;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\FloatTag;
use pocketmine\nbt\tag\IntTag;
use pocketmine\nbt\tag\StringTag;
use pocketmine\nbt\tag\Tag;
use InvalidArgumentException;

final class ItemComponents{
	public const MIN_STACK_SIZE = 1;
	public const MAX_STACK_SIZE = 99;
	public const DEFAULT_STACK_SIZE = 64;
	public const MAX_MOVEMENT_MODIFIER = 1.0;
	public const DEFAULT_MOVEMENT_MODIFIER = 0.35;

	private function __construct(
		private CompoundTag $components,
		private CompoundTag $itemProperties
	){}

	public static function create() : self{
		return new self(new CompoundTag(), new CompoundTag());
	}

	public function icon(string $textureKey) : self{
		if(trim($textureKey) === ""){
			throw new \InvalidArgumentException("Item icon texture key cannot be empty");
		}
		return $this->itemProperty("minecraft:icon", CompoundTag::create()
			->setTag("textures", CompoundTag::create()->setString("default", $textureKey)));
	}

	public function maxStackSize(int $size) : self{
		if($size < self::MIN_STACK_SIZE || $size > self::MAX_STACK_SIZE){
			throw new \InvalidArgumentException("Item max stack size must be between " . self::MIN_STACK_SIZE . " and " . self::MAX_STACK_SIZE);
		}
		return $this->itemProperty("max_stack_size", new IntTag($size));
	}

	public function maxDurability(int $durability, ?int $damageChanceMin = null, ?int $damageChanceMax = null) : self{
		if($durability < 1){
			throw new \InvalidArgumentException("Item max durability must be positive");
		}
		if(($damageChanceMin === null) !== ($damageChanceMax === null)){
			throw new InvalidArgumentException("Item damage chance minimum and maximum must be supplied together");
		}

		$component = CompoundTag::create()->setInt("max_durability", $durability);
		if($damageChanceMin !== null && $damageChanceMax !== null){
			if($damageChanceMin < 0 || $damageChanceMax > 100 || $damageChanceMin > $damageChanceMax){
				throw new InvalidArgumentException("Item damage chance must be an ordered range between 0 and 100");
			}
			$component->setTag("damage_chance", CompoundTag::create()
				->setInt("min", $damageChanceMin)
				->setInt("max", $damageChanceMax));
		}
		return $this->component("minecraft:durability", $component);
	}

	public function attackDamage(int $damage) : self{
		if($damage < 0 || $damage > 127){
			throw new InvalidArgumentException("Item attack damage must fit the Bedrock network byte range 0-127");
		}
		return $this
			->itemProperty("damage", new IntTag($damage))
			->component("minecraft:damage", CompoundTag::create()->setTag("value", new ByteTag($damage)));
	}

	public function canDestroyInCreative(bool $enabled = true) : self{
		return $this
			->itemProperty("can_destroy_in_creative", new ByteTag($enabled ? 1 : 0))
			->component("minecraft:can_destroy_in_creative", CompoundTag::create()
				->setTag("value", new ByteTag($enabled ? 1 : 0)));
	}

	public function digger(DiggerComponent $digger) : self{
		return $this->component("minecraft:digger", $digger->toTag());
	}

	public function throwable(
		bool $doSwingAnimation = false,
		float $launchPowerScale = 1.0,
		float $maxDrawDuration = 0.0,
		float $maxLaunchPower = 1.0,
		float $minDrawDuration = 0.0,
		bool $scalePowerByDrawDuration = false
	) : self{
		if(!is_finite($launchPowerScale) || $launchPowerScale < 0 || !is_finite($maxDrawDuration) || $maxDrawDuration < 0 || !is_finite($maxLaunchPower) || $maxLaunchPower < 0 || !is_finite($minDrawDuration) || $minDrawDuration < 0 || $minDrawDuration > $maxDrawDuration){
			throw new InvalidArgumentException("Throwable values must be finite, non-negative, and use an ordered draw-duration range");
		}
		return $this->component("minecraft:throwable", CompoundTag::create()
			->setTag("do_swing_animation", new ByteTag($doSwingAnimation ? 1 : 0))
			->setTag("launch_power_scale", new FloatTag($launchPowerScale))
			->setTag("max_draw_duration", new FloatTag($maxDrawDuration))
			->setTag("max_launch_power", new FloatTag($maxLaunchPower))
			->setTag("min_draw_duration", new FloatTag($minDrawDuration))
			->setTag("scale_power_by_draw_duration", new ByteTag($scalePowerByDrawDuration ? 1 : 0)));
	}

	public function glint(bool $enabled = true) : self{
		return $this
			->itemProperty("foil", new ByteTag($enabled ? 1 : 0))
			->component("minecraft:glint", CompoundTag::create()
				->setTag("value", new ByteTag($enabled ? 1 : 0)));
	}

	public function handEquipped(bool $enabled = true) : self{
		return $this->itemProperty("hand_equipped", new ByteTag($enabled ? 1 : 0));
	}

	public function useAnimation(ItemUseAnimation $animation) : self{
		return $this
			->itemProperty("use_animation", new IntTag($animation->networkId()))
			->component("minecraft:use_animation", CompoundTag::create()
				->setString("value", $animation->value));
	}

	public function wearable(WearableSlot $slot, int $protection = 0) : self{
		if($protection < 0){
			throw new InvalidArgumentException("Item wearable protection value must be non-negative");
		}
		$components = $this;
		if($components->itemProperties->getTag("max_stack_size") === null){
			$components = $components->maxStackSize(self::MIN_STACK_SIZE);
		}
		return $components->component("minecraft:wearable", CompoundTag::create()
			->setInt("protection", $protection)
			->setString("slot", $slot->value));
	}

	public function food(int $nutrition, float $saturationModifier, bool $canAlwaysEat = false) : self{
		if($nutrition < 0 || !is_finite($saturationModifier) || $saturationModifier < 0){
			throw new \InvalidArgumentException("Food nutrition and saturation modifier must be non-negative");
		}
		return $this->component("minecraft:food", CompoundTag::create()
			->setInt("nutrition", $nutrition)
			->setFloat("saturation_modifier", $saturationModifier)
			->setTag("can_always_eat", new ByteTag($canAlwaysEat ? 1 : 0))
			->setTag("using_converts_to", CompoundTag::create()));
	}

	public function useModifiers(float $duration, float $movementModifier = self::DEFAULT_MOVEMENT_MODIFIER) : self{
		if(!is_finite($duration) || $duration <= 0 || !is_finite($movementModifier) || $movementModifier < 0 || $movementModifier > self::MAX_MOVEMENT_MODIFIER){
			throw new \InvalidArgumentException("Item use duration must be positive and movement modifier must be between 0 and " . self::MAX_MOVEMENT_MODIFIER);
		}
		return $this
			->itemProperty("use_duration", new IntTag((int) ($duration * 20)))
			->component("minecraft:use_modifiers", CompoundTag::create()
				->setTag("use_duration", new FloatTag($duration))
				->setTag("movement_modifier", new FloatTag($movementModifier)));
	}

	public function component(string $identifier, Tag $value) : self{
		Identifier::assertValid($identifier, allowVanillaNamespace: true);
		if($identifier === "minecraft:icon" || $identifier === "item_properties"){
			throw new \InvalidArgumentException("Item icons and the item_properties compound must be registered with their dedicated methods");
		}
		return $this->withTag($this->components, $identifier, $value);
	}

	public function itemProperty(string $identifier, Tag $value) : self{
		if(preg_match('/^[a-z0-9_.-]+$/D', $identifier) !== 1){
			Identifier::assertValid($identifier, allowVanillaNamespace: true);
		}
		if($identifier === "item_properties"){
			throw new \InvalidArgumentException("The item_properties compound is managed by Customies");
		}
		return $this->withTag($this->itemProperties, $identifier, $value);
	}

	public function toItemData(
		string $identifier,
		int $typeId,
		?int $nativeMaxStackSize = null,
		?CreativeInventoryInfo $creativeInfo = null
	) : CompoundTag{
		Identifier::assertValid($identifier);
		$components = clone $this->components;
		$itemProperties = clone $this->itemProperties;
		$stackSize = $itemProperties->getTag("max_stack_size");
		$networkStackSize = $components->getTag("minecraft:max_stack_size");
		$networkStackSizeValue = null;
		if($networkStackSize !== null){
			if(!$networkStackSize instanceof CompoundTag){
				throw new InvalidArgumentException("The minecraft:max_stack_size component must be a compound");
			}
			$networkStackSizeTag = $networkStackSize->getTag("value");
			if(!$networkStackSizeTag instanceof ByteTag || $networkStackSizeTag->getValue() < self::MIN_STACK_SIZE || $networkStackSizeTag->getValue() > self::MAX_STACK_SIZE){
				throw new InvalidArgumentException("The minecraft:max_stack_size component must contain a byte value between " . self::MIN_STACK_SIZE . " and " . self::MAX_STACK_SIZE);
			}
			$networkStackSizeValue = $networkStackSizeTag->getValue();
		}
		if($stackSize === null){
			$stackSizeValue = $networkStackSizeValue ?? $nativeMaxStackSize ?? self::DEFAULT_STACK_SIZE;
			if($stackSizeValue < self::MIN_STACK_SIZE || $stackSizeValue > self::MAX_STACK_SIZE){
				throw new InvalidArgumentException("Native item max stack size must be between " . self::MIN_STACK_SIZE . " and " . self::MAX_STACK_SIZE);
			}
		}elseif(!$stackSize instanceof IntTag || $stackSize->getValue() < self::MIN_STACK_SIZE || $stackSize->getValue() > self::MAX_STACK_SIZE){
			throw new InvalidArgumentException("Item max stack size component must be an integer between " . self::MIN_STACK_SIZE . " and " . self::MAX_STACK_SIZE);
		}else{
			$stackSizeValue = $stackSize->getValue();
		}
		if($networkStackSizeValue !== null && $networkStackSizeValue !== $stackSizeValue){
			throw new InvalidArgumentException("Item max stack size property conflicts with the minecraft:max_stack_size component");
		}
		if($nativeMaxStackSize !== null && $stackSizeValue > $nativeMaxStackSize){
			throw new InvalidArgumentException("Item max stack size cannot exceed the registered item's native max stack size");
		}
		$itemProperties->setInt("max_stack_size", $stackSizeValue);
		if($networkStackSize === null){
			$components->setTag("minecraft:max_stack_size", CompoundTag::create()
				->setTag("value", new ByteTag($stackSizeValue)));
		}
		self::synchronizeBooleanPropertyAndComponent($itemProperties, $components, "can_destroy_in_creative", "minecraft:can_destroy_in_creative", true);
		self::synchronizeBooleanPropertyAndComponent($itemProperties, $components, "foil", "minecraft:glint", null);
		if($creativeInfo !== null){
			$itemProperties->setInt("creative_category", match($creativeInfo->category){
				CreativeCategory::CONSTRUCTION => 1,
				CreativeCategory::NATURE => 2,
				CreativeCategory::EQUIPMENT => 3,
				CreativeCategory::ITEMS => 4
			});
			$itemProperties->setString("creative_group", $creativeInfo->groupName ?? "none");
		}
		if($itemProperties->getValue() !== []){
			$components->setTag("item_properties", $itemProperties);
		}
		return CompoundTag::create()
			->setTag("components", $components)
			->setInt("id", $typeId)
			->setString("name", $identifier);
	}

	private function withTag(CompoundTag $target, string $name, Tag $value) : self{
		if($target->getTag($name) !== null){
			throw new \InvalidArgumentException("Item component $name is already defined");
		}
		$copy = clone $this;
		$destination = $target === $this->components ? $copy->components : $copy->itemProperties;
		$destination->setTag($name, clone $value);
		return $copy;
	}

	private static function synchronizeBooleanPropertyAndComponent(
		CompoundTag $itemProperties,
		CompoundTag $components,
		string $propertyName,
		string $componentName,
		?bool $default
	) : void{
		$property = $itemProperties->getTag($propertyName);
		$componentTag = $components->getTag($componentName);
		if($componentTag !== null && !$componentTag instanceof CompoundTag){
			throw new InvalidArgumentException("Item component $componentName must be a compound");
		}
		$componentValue = $componentTag instanceof CompoundTag ? $componentTag->getTag("value") : null;
		if($property !== null && !$property instanceof ByteTag){
			throw new InvalidArgumentException("Item property $propertyName must be a byte value");
		}
		if($componentTag instanceof CompoundTag && !$componentValue instanceof ByteTag){
			throw new InvalidArgumentException("Item component $componentName must contain a byte value");
		}
		if($property === null && $componentValue === null && $default === null){
			return;
		}
		if($property instanceof ByteTag && $componentValue instanceof ByteTag && ($property->getValue() !== 0) !== ($componentValue->getValue() !== 0)){
			throw new InvalidArgumentException("Item property $propertyName conflicts with component $componentName");
		}
		$enabled = match(true){
			$property instanceof ByteTag => $property->getValue() !== 0,
			$componentValue instanceof ByteTag => $componentValue->getValue() !== 0,
			$default !== null => $default,
			default => throw new \LogicException("A default or a boolean item value is required")
		};
		if(!$property instanceof ByteTag){
			$itemProperties->setTag($propertyName, new ByteTag($enabled ? 1 : 0));
		}
		if(!$componentTag instanceof CompoundTag){
			$components->setTag($componentName, CompoundTag::create()
				->setTag("value", new ByteTag($enabled ? 1 : 0)));
		}
	}

	public function __clone() : void{
		$this->components = clone $this->components;
		$this->itemProperties = clone $this->itemProperties;
	}
}
