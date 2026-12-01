<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests;

use AxolotlBucketLabs\Customies\BlockDefinition;
use AxolotlBucketLabs\Customies\BlockPalette;
use AxolotlBucketLabs\Customies\EntityDefinition;
use AxolotlBucketLabs\Customies\ItemComponents;
use AxolotlBucketLabs\Customies\ItemDefinition;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use pocketmine\block\Block;
use pocketmine\entity\Entity;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\item\Item;

final class DefinitionsTest extends TestCase{
	public function testItemComponentsBuildBedrockRegistryEnvelope(): void{
		$components = ItemComponents::create()
			->icon("test:pearl")
			->maxStackSize(16)
			->food(2, 0.3, true)
			->useModifiers(1.6)
			->useAnimation("eat");

		$data = $components->toItemData("test:pearl", 1234);
		self::assertSame("test:pearl", $data->getString("name"));
		self::assertSame(1234, $data->getInt("id"));

		$componentData = $data->getCompoundTag("components");
		self::assertNotNull($componentData);
		self::assertSame(16, $componentData->getInt("minecraft:max_stack_size"));
		self::assertSame("eat", $componentData->getString("minecraft:use_animation"));

		$itemProperties = $componentData->getCompoundTag("item_properties");
		self::assertNotNull($itemProperties);
		$icon = $itemProperties->getCompoundTag("minecraft:icon");
		self::assertNotNull($icon);
		$textures = $icon->getCompoundTag("textures");
		self::assertNotNull($textures);
		self::assertSame("test:pearl", $textures->getString("default"));

		$food = $componentData->getCompoundTag("minecraft:food");
		self::assertNotNull($food);
		self::assertSame(2, $food->getInt("nutrition"));
		self::assertSame(1, $food->getByte("can_always_eat"));
	}

	public function testItemComponentsRejectInvalidAndRepeatedValues(): void{
		self::expectException(InvalidArgumentException::class);
		ItemComponents::create()->maxStackSize(0);
	}

	public function testItemComponentsRejectRepeatedComponentIdentifiers(): void{
		self::expectException(InvalidArgumentException::class);
		ItemComponents::create()->glint()->glint(false);
	}

	public function testItemComponentsCloneInputTags(): void{
		$value = CompoundTag::create()->setTag("flag", new ByteTag(1));
		$components = ItemComponents::create()->component("test:custom", $value);
		$value->setTag("flag", new ByteTag(0));

		$data = $components->toItemData("test:item", 1234);
		$custom = $data->getCompoundTag("components")?->getCompoundTag("test:custom");
		self::assertNotNull($custom);
		self::assertSame(1, $custom->getByte("flag"));
	}

	public function testSimpleDefinitionsKeepTheCommonCaseSmall(): void{
		$block = new BlockDefinition(
			"test:block",
			static fn(int $typeId) : Block => throw new \LogicException("Not invoked by the definition"),
			BlockPalette::fullCube("test:block")
		);
		self::assertNull($block->serializeState);
		self::assertNull($block->deserializeState);
		self::assertNull($block->clientStateOrder);

		$entity = new EntityDefinition("test:entity", Entity::class);
		self::assertSame(["test:entity"], $entity->saveNames);
		self::assertSame("", $entity->behaviorIdentifier);

		$item = new ItemDefinition(
			identifier: "test:item",
			factory: static fn(int $typeId) : Item => throw new \LogicException("Not invoked by the definition"),
			components: ItemComponents::create()->icon("test:item")
		);
		self::assertNotNull($item->components);
	}

	public function testDefinitionsRejectHalfConfiguredSerialization(): void{
		$this->expectException(InvalidArgumentException::class);
		new ItemDefinition(
			identifier: "test:item",
			factory: static fn(int $typeId) : Item => throw new \LogicException("Not invoked by the definition"),
			serializeData: static fn(Item $item) : \pocketmine\data\bedrock\item\SavedItemData => throw new \LogicException("Not invoked")
		);
	}
}
