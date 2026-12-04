<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Entity;

use AxolotlBucketLabs\Customies\Entity\EntitySpawnEggFactory;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use pocketmine\entity\Entity;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Location;
use pocketmine\item\SpawnEgg;
use pocketmine\math\Vector3;
use pocketmine\world\World;
use ReflectionClass;
use ReflectionMethod;

final class EntitySpawnEggTestEntity extends Entity
{
    public static function getNetworkTypeId(): string
    {
        return "customies:test_spawn_egg_entity";
    }

    protected function getInitialSizeInfo(): EntitySizeInfo
    {
        return new EntitySizeInfo(1.0, 1.0);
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

final class EntitySpawnEggFactoryTest extends TestCase
{
    public function testCreatesSpawnEggAndPassesSpawnLocationToEntityFactory(): void
    {
        $entity = (new ReflectionClass(EntitySpawnEggTestEntity::class))->newInstanceWithoutConstructor();
        (new \ReflectionProperty(Entity::class, "closed"))->setValue($entity, true);
        $receivedLocation = null;
        $factory = EntitySpawnEggFactory::forEntity(
            "Robot Egg",
            static function (Location $location) use ($entity, &$receivedLocation): Entity {
                $receivedLocation = $location;
                return $entity;
            },
        );

        $item = $factory(9000);
        self::assertInstanceOf(SpawnEgg::class, $item);
        self::assertSame("Robot Egg", $item->getName());

        $world = (new ReflectionClass(World::class))->newInstanceWithoutConstructor();
        $spawn = new Vector3(12.5, 65.0, -4.25);
        $yaw = 135.0;
        $pitch = 0.0;
        $createEntity = new ReflectionMethod($item, "createEntity");
        self::assertSame($entity, $createEntity->invoke($item, $world, $spawn, $yaw, $pitch));
        self::assertInstanceOf(Location::class, $receivedLocation);
        self::assertSame($world, $receivedLocation->getWorld());
        self::assertSame($spawn->x, $receivedLocation->x);
        self::assertSame($spawn->y, $receivedLocation->y);
        self::assertSame($spawn->z, $receivedLocation->z);
        self::assertSame($yaw, $receivedLocation->yaw);
        self::assertSame($pitch, $receivedLocation->pitch);
    }

    public function testRejectsEmptyDisplayName(): void
    {
        $this->expectException(InvalidArgumentException::class);
        EntitySpawnEggFactory::forEntity("  ", static fn(Location $location): Entity => throw new \LogicException());
    }
}
