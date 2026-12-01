<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests;

use AxolotlBucketLabs\Customies\DiggerComponent;
use AxolotlBucketLabs\Customies\DiggerDestroySpeed;
use AxolotlBucketLabs\Customies\ItemComponents;
use AxolotlBucketLabs\Customies\WearableSlot;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use pocketmine\nbt\tag\CompoundTag;

final class ItemComponentsTest extends TestCase{
	public function testWearableDefaultsToOneItemPerStack(): void{
		$components = ItemComponents::create()
			->wearable(WearableSlot::ARMOR_HEAD)
			->toItemData("test:helmet", 45)
			->getCompoundTag("components");

		self::assertNotNull($components);
		self::assertSame(1, $components->getInt("minecraft:max_stack_size"));
		self::assertSame("slot.armor.head", $components->getCompoundTag("minecraft:wearable")?->getString("slot"));
	}

	public function testTypedToolHelpersBuildExpectedBedrockTags(): void{
		$data = ItemComponents::create()
			->attackDamage(7)
			->canDestroyInCreative(false)
			->throwable(
				doSwingAnimation: true,
				launchPowerScale: 1.5,
				maxDrawDuration: 2.0,
				maxLaunchPower: 1.5,
				minDrawDuration: 0.25,
				scalePowerByDrawDuration: true
			)
			->maxDurability(130, damageChanceMin: 100, damageChanceMax: 100)
			->digger(new DiggerComponent(
				destroySpeeds: [
					DiggerDestroySpeed::forBlock("minecraft:stone", 12),
					DiggerDestroySpeed::matchingTags(["stone", "metal"], 8)
				],
				useEfficiency: true
			))
			->toItemData("test:tool", 45);

		$components = $data->getCompoundTag("components");
		self::assertNotNull($components);
		self::assertSame(7, $components->getInt("minecraft:damage"));
		self::assertSame(0, $components->getByte("minecraft:can_destroy_in_creative"));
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
			$entries[1]->getCompoundTag("block")?->getString("tags")
		);
		self::assertSame(8, $entries[1]->getInt("speed"));
	}

	public function testMaximumDurabilityKeepsItsSimpleDefaultShape(): void{
		$durability = ItemComponents::create()
			->maxDurability(250)
			->toItemData("test:tool", 46)
			->getCompoundTag("components")
			?->getCompoundTag("minecraft:durability");

		self::assertNotNull($durability);
		self::assertSame(250, $durability->getInt("max_durability"));
		self::assertNull($durability->getTag("damage_chance"));
	}

	public function testDamageChanceRangeRequiresBothOrderedPercentageBounds(): void{
		$this->expectException(InvalidArgumentException::class);
		ItemComponents::create()->maxDurability(10, damageChanceMin: 80);
	}

	public function testDiggerRequiresAtLeastOneDestroySpeed(): void{
		$this->expectException(InvalidArgumentException::class);
		self::assertInstanceOf(DiggerComponent::class, new DiggerComponent([]));
	}

	public function testDiggerRejectsValuesOutsideItsTypedList(): void{
		$this->expectException(InvalidArgumentException::class);
		self::assertInstanceOf(DiggerComponent::class, new DiggerComponent(["minecraft:stone"]));
	}

	public function testDiggerTagFactoryBuildsMolangQueryFromTypedTags(): void{
		$tagQuery = DiggerDestroySpeed::matchingTags(["stone", "metal"], 8)
			->toTag()
			->getCompoundTag("block")
			?->getString("tags");

		self::assertSame("query.any_tag('stone', 'metal')", $tagQuery);
	}

	public function testThrowableRejectsInvalidDrawDurationRange(): void{
		$this->expectException(InvalidArgumentException::class);
		ItemComponents::create()->throwable(maxDrawDuration: 1, minDrawDuration: 2);
	}
}
