<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\internal;

use AxolotlBucketLabs\Customies\BlockPaletteKey;
use AxolotlBucketLabs\Customies\Identifier;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\IntTag;
use pocketmine\nbt\tag\ListTag;
use pocketmine\nbt\tag\StringTag;
use pocketmine\nbt\tag\Tag;
use pocketmine\network\mcpe\convert\BlockStateDictionaryEntry;

final class BlockPaletteStateValidator
{
    private function __construct() {}

    /**
     * @param list<BlockStateData> $generatedStates
     * @param array<string, BlockStateData> $stateKeys
     * @return list<BlockStateData>
     */
    public static function validateClientStateOrder(mixed $clientStateOrder, string $identifier, array $generatedStates, array $stateKeys): array
    {
        if (!is_array($clientStateOrder) || !array_is_list($clientStateOrder) || count($clientStateOrder) !== count($generatedStates)) {
            throw new \InvalidArgumentException("Client state order for $identifier must list every generated state exactly once");
        }

        $states = [];
        $orderedKeys = [];
        foreach ($clientStateOrder as $clientState) {
            if (!$clientState instanceof BlockStateData || $clientState->getName() !== $identifier) {
                throw new \InvalidArgumentException("Client state order entries must be BlockStateData named $identifier");
            }
            $key = $clientState->getName() . "\0" . BlockStateDictionaryEntry::encodeStateProperties($clientState->getStates());
            if (!isset($stateKeys[$key]) || isset($orderedKeys[$key])) {
                throw new \InvalidArgumentException("Client state order for $identifier contains an unknown or repeated state");
            }
            $orderedKeys[$key] = true;
            $states[] = $stateKeys[$key];
        }

        return $states;
    }

    /**
     * @param list<BlockStateData> $generatedStates
     */
    public static function validatePaletteStateProperties(string $identifier, array $generatedStates, CompoundTag $paletteData): void
    {
        $propertiesTag = $paletteData->getTag(BlockPaletteKey::PROPERTIES);
        if ($propertiesTag !== null && !$propertiesTag instanceof ListTag) {
            throw new \InvalidArgumentException("Block palette properties for $identifier must be a list");
        }

        $stateCount = count($generatedStates);
        $paletteProperties = [];
        if ($propertiesTag instanceof ListTag) {
            foreach ($propertiesTag as $property) {
                if (!$property instanceof CompoundTag) {
                    throw new \InvalidArgumentException("Block palette properties for $identifier must contain compounds");
                }
                $nameTag = $property->getTag(BlockPaletteKey::NAME);
                $enumTag = $property->getTag(BlockPaletteKey::ENUM);
                if (!$nameTag instanceof StringTag || !$enumTag instanceof ListTag || count($enumTag) === 0) {
                    throw new \InvalidArgumentException("Each block palette property for $identifier must have a name and nonempty enum list");
                }
                $name = $nameTag->getValue();
                Identifier::assertValid($name, allowVanillaNamespace: true);
                if (count($enumTag) > $stateCount) {
                    throw new \InvalidArgumentException("Block palette property $name has more values than generated states for $identifier");
                }
                if (isset($paletteProperties[$name])) {
                    throw new \InvalidArgumentException("Block palette property $name is repeated for $identifier");
                }

                $enumValues = [];
                foreach ($enumTag as $enumValue) {
                    if (!self::isBedrockBlockStateValue($enumValue)) {
                        throw new \InvalidArgumentException("Block palette property $name has a value type unsupported by Bedrock for $identifier");
                    }
                    $valueKey = BlockStateDictionaryEntry::encodeStateProperties([BlockPaletteKey::VALUE => $enumValue]);
                    if (isset($enumValues[$valueKey])) {
                        throw new \InvalidArgumentException("Block palette property $name repeats an enum value for $identifier");
                    }
                    $enumValues[$valueKey] = false;
                }
                $paletteProperties[$name] = $enumValues;
            }
        }

        $expectedPropertyNames = array_keys($paletteProperties);
        sort($expectedPropertyNames, SORT_STRING);
        foreach ($generatedStates as $state) {
            $stateProperties = $state->getStates();
            $statePropertyNames = array_keys($stateProperties);
            sort($statePropertyNames, SORT_STRING);
            if ($statePropertyNames !== $expectedPropertyNames) {
                throw new \InvalidArgumentException("Block palette properties for $identifier must exactly match every generated state");
            }
            foreach ($stateProperties as $name => $value) {
                $valueKey = BlockStateDictionaryEntry::encodeStateProperties([BlockPaletteKey::VALUE => $value]);
                if (!array_key_exists($valueKey, $paletteProperties[$name])) {
                    throw new \InvalidArgumentException("Block state value for property $name is missing from the palette enum for $identifier");
                }
                $paletteProperties[$name][$valueKey] = true;
            }
        }

        foreach ($paletteProperties as $name => $enumValues) {
            foreach ($enumValues as $used) {
                if (!$used) {
                    throw new \InvalidArgumentException("Block palette enum value for property $name is not generated by $identifier");
                }
            }
        }

        $expectedCombinationCount = 1;
        foreach ($paletteProperties as $enumValues) {
            $enumValueCount = count($enumValues);
            if ($expectedCombinationCount > intdiv($stateCount, $enumValueCount)) {
                throw new \InvalidArgumentException("Block palette properties for $identifier define more state combinations than generated states");
            }
            $expectedCombinationCount *= $enumValueCount;
        }
        if ($expectedCombinationCount !== $stateCount) {
            throw new \InvalidArgumentException("Block palette properties for $identifier do not define every generated state combination");
        }
    }

    private static function isBedrockBlockStateValue(Tag $value): bool
    {
        return ($value instanceof ByteTag && ($value->getValue() === 0 || $value->getValue() === 1))
            || $value instanceof IntTag
            || $value instanceof StringTag;
    }
}
