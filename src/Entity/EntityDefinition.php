<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Entity;

use pocketmine\entity\Entity;
use pocketmine\entity\EntityDataHelper;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\world\World;

/**
 * @template TEntity of Entity
 */
final class EntityDefinition
{
    /**
     * @param class-string<TEntity> $className
     * @param (\Closure(World, CompoundTag) : TEntity)|null $factory
     * @param non-empty-list<string>|null $saveNames
     */
    public function __construct(
        public readonly string $identifier,
        public readonly string $className,
        ?string $behaviorIdentifier = null,
        ?\Closure $factory = null,
        ?array $saveNames = null,
    ) {
        $this->behaviorIdentifier = $behaviorIdentifier !== "" ? $behaviorIdentifier : null;
        $this->factory = $factory ?? static fn(World $world, CompoundTag $nbt): Entity => self::createDefaultEntity($className, $world, $nbt);
        $this->saveNames = $saveNames ?? [$identifier];
    }

    public readonly ?string $behaviorIdentifier;

    /**
     * @var \Closure(World, CompoundTag) : TEntity
     */
    public readonly \Closure $factory;

    /**
     * @var non-empty-list<string>
     */
    public readonly array $saveNames;

    /**
     * @template TDefaultEntity of Entity
     * @param class-string<TDefaultEntity> $className
     * @return TDefaultEntity
     * @devtools-allow-dynamic-class $className
     */
    private static function createDefaultEntity(string $className, World $world, CompoundTag $nbt): Entity
    {
        if (!class_exists($className)) {
            throw new \InvalidArgumentException("Entity class $className is not loadable");
        }
        if (!is_subclass_of($className, Entity::class)) {
            throw new \InvalidArgumentException("Entity class $className must extend " . Entity::class);
        }
        return new $className(EntityDataHelper::parseLocation($nbt, $world), $nbt);
    }
}
