<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\registry;

use AxolotlBucketLabs\Customies\EntityDefinition;
use AxolotlBucketLabs\Customies\Identifier;
use AxolotlBucketLabs\Customies\integration\AxolotlInternalProperties;
use AxolotlBucketLabs\Customies\integration\ContentRegistry;
use pocketmine\entity\Entity;
use pocketmine\entity\EntityFactory;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\world\World;

use function array_key_exists;
use function class_exists;

final class EntityRegistry
{
    public function __construct(private ContentRegistry $contentRegistry) {}

    /**
     * @template TEntity of Entity
     * @param EntityDefinition<TEntity> $definition
     * @devtools-allow-dynamic-class $className
     */
    public function register(EntityDefinition $definition): void
    {
        $identifier = $definition->identifier;
        $behaviorIdentifier = $definition->behaviorIdentifier;
        $className = $definition->className;
        $creationFunction = $definition->factory;
        $saveNames = $definition->saveNames;
        Identifier::assertValid($identifier);
        if ($behaviorIdentifier !== null) {
            Identifier::assertValid($behaviorIdentifier, allowVanillaNamespace: true);
        }
        $saveNames = self::validateSaveNames($saveNames);
        $seenSaveNames = [];
        foreach ($saveNames as $saveName) {
            Identifier::assertValid($saveName);
            if (isset($seenSaveNames[$saveName])) {
                throw new \InvalidArgumentException("Entity save name $saveName is repeated");
            }
            $seenSaveNames[$saveName] = true;
        }

        $this->contentRegistry->assertRegistrationOpen();
        $entityFactory = EntityFactory::getInstance();
        if (!class_exists($className)) {
            throw new \InvalidArgumentException("Entity class $className is not loadable");
        }
        if (!is_subclass_of($className, Entity::class)) {
            throw new \InvalidArgumentException("Entity class $className must extend " . Entity::class);
        }
        if ($entityFactory->isRegistered($className)) {
            throw new \InvalidArgumentException("Entity class $className is already registered");
        }
        $entityFactoryCreationFunction = static function (World $world, CompoundTag $nbt) use ($creationFunction, $className): Entity {
            $entity = $creationFunction($world, $nbt);
            if (get_class($entity) !== $className) {
                throw new \UnexpectedValueException("Entity factory for $className must return that exact entity class");
            }
            return $entity;
        };
        $networkTypeId = call_user_func([$className, "getNetworkTypeId"]);
        if ($networkTypeId !== $identifier) {
            throw new \InvalidArgumentException("Entity class $className must use $identifier as its network type identifier");
        }
        $this->contentRegistry->assertActorAvailable($identifier);
        $factoryNames = AxolotlInternalProperties::readArray($entityFactory, "creationFuncs");
        foreach ($saveNames as $saveName) {
            if (array_key_exists($saveName, $factoryNames)) {
                throw new \InvalidArgumentException("Entity save name $saveName is already registered");
            }
        }

        $entityFactory->register($className, $entityFactoryCreationFunction, $saveNames);
        $this->contentRegistry->registerActor($identifier, $behaviorIdentifier);
    }

    /**
     * @return non-empty-list<string>
     */
    private static function validateSaveNames(mixed $saveNames): array
    {
        if (!is_array($saveNames) || !array_is_list($saveNames) || $saveNames === []) {
            throw new \InvalidArgumentException("Entity save names must be a non-empty list");
        }
        $validatedSaveNames = [];
        foreach ($saveNames as $saveName) {
            if (!is_string($saveName)) {
                throw new \InvalidArgumentException("Entity save names must be strings");
            }
            $validatedSaveNames[] = $saveName;
        }
        return $validatedSaveNames;
    }
}
