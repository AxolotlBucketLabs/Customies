<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomEntities;

use AxolotlBucketLabs\Customies\registry\EntityRegistry;
use pocketmine\entity\Entity;
use pocketmine\entity\EntityDataHelper;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\world\World;

final class EntityExampleContent{
	public const ENTITY_ID = "customentities:robot";

	public static function register(EntityRegistry $entities) : void{
		$entities->register(
			self::ENTITY_ID,
			"",
			RobotEntity::class,
			static fn(World $world, CompoundTag $nbt) : Entity => new RobotEntity(EntityDataHelper::parseLocation($nbt, $world), $nbt),
			[self::ENTITY_ID]
		);
	}
}
