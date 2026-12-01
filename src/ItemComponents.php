<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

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
		return $this->component("minecraft:max_stack_size", new IntTag($size));
	}

	public function maxDurability(int $durability) : self{
		if($durability < 1){
			throw new \InvalidArgumentException("Item max durability must be positive");
		}
		return $this->component("minecraft:durability", CompoundTag::create()->setInt("max_durability", $durability));
	}

	public function glint(bool $enabled = true) : self{
		return $this->component("minecraft:glint", new ByteTag($enabled ? 1 : 0));
	}

	public function handEquipped(bool $enabled = true) : self{
		return $this->component("minecraft:hand_equipped", new ByteTag($enabled ? 1 : 0));
	}

	public function useAnimation(string $animation) : self{
		if(trim($animation) === ""){
			throw new InvalidArgumentException("Item use animation cannot be empty");
		}
		return $this->component("minecraft:use_animation", new StringTag($animation));
	}

	public function wearable(WearableSlot $slot, int $protection = 0) : self{
		if($protection < 0){
			throw new InvalidArgumentException("Item wearable protection value must be non-negative");
		}
		return $this->component("minecraft:wearable", CompoundTag::create()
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
			->setTag("can_always_eat", new ByteTag($canAlwaysEat ? 1 : 0)));
	}

	public function useModifiers(float $duration, float $movementModifier = self::DEFAULT_MOVEMENT_MODIFIER) : self{
		if(!is_finite($duration) || $duration <= 0 || !is_finite($movementModifier) || $movementModifier < 0 || $movementModifier > self::MAX_MOVEMENT_MODIFIER){
			throw new \InvalidArgumentException("Item use duration must be positive and movement modifier must be between 0 and " . self::MAX_MOVEMENT_MODIFIER);
		}
		return $this->component("minecraft:use_modifiers", CompoundTag::create()
			->setTag("use_duration", new FloatTag($duration))
			->setTag("movement_modifier", new FloatTag($movementModifier)));
	}

	public function component(string $identifier, Tag $value) : self{
		Identifier::assertValid($identifier, allowVanillaNamespace: true);
		if($identifier === "minecraft:icon" || $identifier === "item_properties"){
			throw new \InvalidArgumentException("Item icons and item properties must be registered with itemProperty()");
		}
		return $this->withTag($this->components, $identifier, $value);
	}

	public function itemProperty(string $identifier, Tag $value) : self{
		Identifier::assertValid($identifier, allowVanillaNamespace: true);
		if($identifier === "item_properties"){
			throw new \InvalidArgumentException("The item_properties compound is managed by Customies");
		}
		return $this->withTag($this->itemProperties, $identifier, $value);
	}

	public function toItemData(string $identifier, int $typeId) : CompoundTag{
		Identifier::assertValid($identifier);
		$components = clone $this->components;
		if($this->itemProperties->getValue() !== []){
			$components->setTag("item_properties", clone $this->itemProperties);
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

	public function __clone() : void{
		$this->components = clone $this->components;
		$this->itemProperties = clone $this->itemProperties;
	}
}
