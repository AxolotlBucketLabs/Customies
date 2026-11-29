<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\registry;

use AxolotlBucketLabs\Customies\Identifier;
use pocketmine\entity\Entity;
use pocketmine\entity\EntityFactory;
use pocketmine\network\mcpe\convert\DynamicContentRegistry;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\world\World;

final class EntityRegistry{
	/**
	 * @param class-string<Entity> $className
	 * @param \Closure(World, CompoundTag) : Entity $creationFunction
	 * @param list<string> $saveNames
	 */
	public function register(
		string $identifier,
		string $behaviorIdentifier,
		string $className,
		\Closure $creationFunction,
		array $saveNames
	) : void{
		Identifier::assertValid($identifier);
		if($behaviorIdentifier !== ""){
			Identifier::assertValid($behaviorIdentifier, allowVanillaNamespace: true);
		}
		if(!array_is_list($saveNames) || $saveNames === []){
			throw new \InvalidArgumentException("Entity save names must be a non-empty list");
		}
		$seenSaveNames = [];
		foreach($saveNames as $saveName){
			if(!is_string($saveName)){
				throw new \InvalidArgumentException("Entity save names must be strings");
			}
			Identifier::assertValid($saveName);
			if(isset($seenSaveNames[$saveName])){
				throw new \InvalidArgumentException("Entity save name $saveName is repeated");
			}
			$seenSaveNames[$saveName] = true;
		}

		$dynamicContent = DynamicContentRegistry::getInstance();
		$dynamicContent->assertRegistrationOpen();
		$entityFactory = EntityFactory::getInstance();
		$entityFactoryCreationFunction = static function(World $world, CompoundTag $nbt) use ($creationFunction, $className) : Entity{
			$entity = $creationFunction($world, $nbt);
			if(get_class($entity) !== $className){
				throw new \UnexpectedValueException("Entity factory for $className must return that exact entity class");
			}
			return $entity;
		};
		$entityFactory->validateRegistration($className, $entityFactoryCreationFunction, $saveNames);
		$networkTypeId = call_user_func([$className, "getNetworkTypeId"]);
		if($networkTypeId !== $identifier){
			throw new \InvalidArgumentException("Entity class $className must use $identifier as its network type identifier");
		}
		$dynamicContent->validateActorIdentifier($identifier);

		$dynamicContent->registerActorIdentifier($identifier, $behaviorIdentifier);
		$entityFactory->register($className, $entityFactoryCreationFunction, $saveNames);
	}
}
