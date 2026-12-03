<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\integration;

use ReflectionNamedType;
use ReflectionException;
use ReflectionProperty;
use pocketmine\data\bedrock\item\BlockItemIdMap;
use pocketmine\data\bedrock\item\ItemSerializer;
use pocketmine\entity\EntityFactory;
use pocketmine\network\mcpe\convert\BlockStateDictionary;
use pocketmine\network\mcpe\convert\BlockTranslator;
use pocketmine\network\mcpe\protocol\serializer\ItemTypeDictionary;

final class AxolotlInternalProperties
{
    /** @return array<array-key, mixed> */
    public static function readArray(object $target, string $name): array
    {
        $property = self::property($target, $name, "array", nullable: false);
        $value = $property->getValue($target);
        if (!is_array($value)) {
            throw new \UnexpectedValueException(get_debug_type($target) . "::$name must contain an array");
        }
        return $value;
    }

    public static function assertArrayProperty(object $target, string $name): void
    {
        self::property($target, $name, "array", nullable: false);
    }

    public static function assertProperty(object $target, string $name, string $type, bool $nullable = false): void
    {
        self::property($target, $name, $type, $nullable);
    }

    public static function write(object $target, string $name, mixed $value, string $type, bool $nullable = false): void
    {
        self::property($target, $name, $type, $nullable)->setValue($target, $value);
    }

    private static function property(object $target, string $name, string $type, bool $nullable): ReflectionProperty
    {
        try {
            $property = match (true) {
                $target instanceof BlockItemIdMap => new ReflectionProperty(BlockItemIdMap::class, $name),
                $target instanceof ItemSerializer => new ReflectionProperty(ItemSerializer::class, $name),
                $target instanceof EntityFactory => new ReflectionProperty(EntityFactory::class, $name),
                $target instanceof BlockStateDictionary => new ReflectionProperty(BlockStateDictionary::class, $name),
                $target instanceof BlockTranslator => new ReflectionProperty(BlockTranslator::class, $name),
                $target instanceof ItemTypeDictionary => new ReflectionProperty(ItemTypeDictionary::class, $name),
                default => throw new \LogicException("Unsupported Axolotl-MP internal class " . get_debug_type($target)),
            };
        } catch (ReflectionException $exception) {
            throw new \LogicException("Unsupported Axolotl-MP internals: " . get_debug_type($target) . "::$name is unavailable", 0, $exception);
        }
        $nativeType = $property->getType();
        if (!$nativeType instanceof ReflectionNamedType || $nativeType->getName() !== $type || $nativeType->allowsNull() !== $nullable) {
            throw new \LogicException("Unsupported Axolotl-MP internals: " . get_debug_type($target) . "::$name has an unexpected type");
        }
        return $property;
    }
}
