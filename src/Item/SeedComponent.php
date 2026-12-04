<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Item;

use AxolotlBucketLabs\Customies\Identifier;
use InvalidArgumentException;
use pocketmine\nbt\NBT;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\ListTag;
use pocketmine\nbt\tag\StringTag;

use function array_is_list;
use function in_array;
use function is_string;
use function trim;

/**
 * Builds the captured seed item component payload.
 *
 * @see https://github.com/AxolotlBucketLabs/BedrockData/blob/latest-stable/data/versions/stable/1.26.66.1/registry/Data_Items/custom_items_nbt/beetroot_seeds.nbt
 */
final readonly class SeedComponent
{
    /** @var list<string> */
    private array $plantAt;

    /** @param array<array-key, mixed> $plantAt */
    public function __construct(
        public string $cropResult,
        array $plantAt,
        public string $plantAtFace = SeedPlantingFace::UP,
        public bool $plantAtAnySolidSurface = false,
    ) {
        Identifier::assertValid($cropResult, allowVanillaNamespace: true);
        if (!array_is_list($plantAt)) {
            throw new InvalidArgumentException("Seed plant-at blocks must be a list of identifiers");
        }
        if (trim($plantAtFace) === "") {
            throw new InvalidArgumentException("Seed plant-at face cannot be empty");
        }

        $validatedPlantAt = [];
        foreach ($plantAt as $blockName) {
            if (!is_string($blockName)) {
                throw new InvalidArgumentException("Seed plant-at blocks must contain only identifiers");
            }
            Identifier::assertValid($blockName, allowVanillaNamespace: true);
            if (in_array($blockName, $validatedPlantAt, true)) {
                throw new InvalidArgumentException("Seed plant-at block $blockName is already defined");
            }
            $validatedPlantAt[] = $blockName;
        }

        $this->plantAt = $validatedPlantAt;
    }

    public function toTag(): CompoundTag
    {
        return CompoundTag::create()
            ->setTag(ItemDataKey::CROP_RESULT, new StringTag($this->cropResult))
            ->setTag(ItemDataKey::PLANT_AT, new ListTag(array_map(
                static fn(string $blockName): StringTag => new StringTag($blockName),
                $this->plantAt,
            ), NBT::TAG_String))
            ->setTag(ItemDataKey::PLANT_AT_ANY_SOLID_SURFACE, new ByteTag((int) $this->plantAtAnySolidSurface))
            ->setTag(ItemDataKey::PLANT_AT_FACE, new StringTag($this->plantAtFace));
    }
}
