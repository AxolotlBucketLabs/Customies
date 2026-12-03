<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomEntities;

use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\EntityDefinition;
use AxolotlBucketLabs\Customies\entity\EntitySpawnEggFactory;
use AxolotlBucketLabs\Customies\ItemComponents;
use AxolotlBucketLabs\Customies\ItemDefinition;
use AxolotlBucketLabs\Customies\registry\EntityRegistry;
use AxolotlBucketLabs\Customies\registry\ItemRegistry;
use pocketmine\entity\Location;
use pocketmine\inventory\CreativeCategory;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\world\World;

final class EntityExampleContent
{
    public const ENTITY_ID = "customentities:robot";
    public const SPAWN_EGG_ID = "customentities:robot_spawn_egg";

    public static function register(EntityRegistry $entities, ItemRegistry $items): void
    {
        $entities->register(new EntityDefinition(
            identifier: self::ENTITY_ID,
            className: RobotEntity::class,
            factory: static fn(World $world, CompoundTag $nbt): RobotEntity => RobotEntity::fromSavedData($world, $nbt),
        ));

        $items->register(new ItemDefinition(
            identifier: self::SPAWN_EGG_ID,
            factory: EntitySpawnEggFactory::forEntity(
                "Robot Spawn Egg",
                static fn(Location $location): RobotEntity => new RobotEntity($location),
            ),
            components: ItemComponents::create()->icon(self::SPAWN_EGG_ID),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::ITEMS),
        ));
    }
}
