<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Entity;

use InvalidArgumentException;
use pocketmine\entity\Entity;
use pocketmine\entity\Location;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\SpawnEgg;
use pocketmine\math\Vector3;
use pocketmine\world\World;

final class EntitySpawnEggFactory
{
    /**
     * @param \Closure(Location) : Entity $createEntity
     * @return \Closure(int) : SpawnEgg
     */
    public static function forEntity(string $displayName, \Closure $createEntity): \Closure
    {
        if (trim($displayName) === "") {
            throw new InvalidArgumentException("Spawn egg display name cannot be empty");
        }

        return static fn(int $typeId): SpawnEgg => new class (new ItemIdentifier($typeId), $displayName, $createEntity) extends SpawnEgg {
            /**
             * @param \Closure(Location) : Entity $createEntity
             */
            public function __construct(ItemIdentifier $identifier, string $displayName, private \Closure $createEntity)
            {
                parent::__construct($identifier, $displayName);
            }

            protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity
            {
                return ($this->createEntity)(Location::fromObject($pos, $world, $yaw, $pitch));
            }
        };
    }
}
