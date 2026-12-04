<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use InvalidArgumentException;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\FloatTag;
use pocketmine\nbt\tag\ListTag;
use pocketmine\nbt\tag\StringTag;
use pocketmine\nbt\tag\Tag;
use pocketmine\nbt\NBT;

use function array_is_list;
use function is_finite;

final class BlockPalette
{
    private function __construct(private CompoundTag $data) {}

    public static function fullCube(string $textureKey): self
    {
        if (trim($textureKey) === "") {
            throw new InvalidArgumentException("Block texture key cannot be empty");
        }
        return new self(CompoundTag::create()
            ->setTag(BlockPaletteKey::COMPONENTS, CompoundTag::create()
                ->setString(BlockComponentId::GEOMETRY, BlockPaletteKey::FULL_BLOCK_GEOMETRY)
                ->setTag(BlockComponentId::MATERIAL_INSTANCES, CompoundTag::create()
                    ->setTag(BlockPaletteKey::WILDCARD_FACE, self::material($textureKey, BlockPaletteKey::OPAQUE_RENDER_METHOD)))));
    }

    public static function fullCubeFaces(
        string $up,
        string $down,
        string $north,
        string $south,
        string $east,
        string $west,
        string $renderMethod = BlockPaletteKey::OPAQUE_RENDER_METHOD,
    ): self {
        foreach ([$up, $down, $north, $south, $east, $west] as $textureKey) {
            if (trim($textureKey) === "") {
                throw new InvalidArgumentException("Block face texture key cannot be empty");
            }
        }
        if (trim($renderMethod) === "") {
            throw new InvalidArgumentException("Block render method cannot be empty");
        }
        $materials = CompoundTag::create()
            ->setTag(BlockPaletteKey::FACE_UP, self::material($up, $renderMethod))
            ->setTag(BlockPaletteKey::FACE_DOWN, self::material($down, $renderMethod))
            ->setTag(BlockPaletteKey::FACE_NORTH, self::material($north, $renderMethod))
            ->setTag(BlockPaletteKey::FACE_SOUTH, self::material($south, $renderMethod))
            ->setTag(BlockPaletteKey::FACE_EAST, self::material($east, $renderMethod))
            ->setTag(BlockPaletteKey::FACE_WEST, self::material($west, $renderMethod));
        return new self(CompoundTag::create()
            ->setTag(BlockPaletteKey::COMPONENTS, CompoundTag::create()
                ->setString(BlockComponentId::GEOMETRY, BlockPaletteKey::FULL_BLOCK_GEOMETRY)
                ->setTag(BlockComponentId::MATERIAL_INSTANCES, $materials)));
    }

    /**
     * Replaces material instances with the captured mappings and materials structure.
     * The captured mappings compound is empty. Use fromNbt() and withComponent() for custom mappings.
     *
     * @param array<string, BlockMaterialInstance> $materials
     */
    public function withMaterialInstances(array $materials): self
    {
        $materialTags = self::materialDefinitions($materials);

        $data = clone $this->data;
        $components = $data->getCompoundTag(BlockPaletteKey::COMPONENTS);
        if ($components === null) {
            throw new InvalidArgumentException("Block palette data must include a components compound");
        }
        $components->setTag(BlockComponentId::MATERIAL_INSTANCES, CompoundTag::create()
            ->setTag(BlockPaletteKey::MAPPINGS, CompoundTag::create())
            ->setTag(BlockPaletteKey::MATERIALS, $materialTags));

        return new self($data);
    }

    private static function materialDefinitions(mixed $materials): CompoundTag
    {
        if (!is_array($materials) || $materials === []) {
            throw new InvalidArgumentException("Block material instances must be a nonempty name-to-instance map");
        }

        $definitions = CompoundTag::create();
        foreach ($materials as $name => $material) {
            if (!is_string($name)) {
                throw new InvalidArgumentException("Block material names must be strings");
            }
            if (trim($name) === "") {
                throw new InvalidArgumentException("Block material names must be nonempty strings");
            }
            if (!$material instanceof BlockMaterialInstance) {
                throw new InvalidArgumentException("Block material maps must contain only BlockMaterialInstance values");
            }
            $definitions->setTag($name, $material->toNbt());
        }

        return $definitions;
    }

    /**
     * Adds captured root-level block permutations in the supplied order.
     *
     * @throws InvalidArgumentException If no permutations are supplied or this palette already has permutations.
     */
    public function withPermutations(BlockPermutation ...$permutations): self
    {
        if ($permutations === []) {
            throw new InvalidArgumentException("At least one block permutation is required");
        }
        if ($this->data->getTag(BlockPaletteKey::PERMUTATIONS) !== null) {
            throw new InvalidArgumentException("Block palette permutations are already defined");
        }

        $data = clone $this->data;
        $data->setTag(BlockPaletteKey::PERMUTATIONS, new ListTag(array_map(
            static fn(BlockPermutation $permutation): CompoundTag => $permutation->toNbt(),
            $permutations,
        ), NBT::TAG_Compound));

        return new self($data);
    }

    /**
     * @param array<string, list<Tag>> $properties
     */
    public function withStateProperties(array $properties): self
    {
        if ($this->data->getTag(BlockPaletteKey::PROPERTIES) !== null) {
            throw new InvalidArgumentException("Block palette state properties are already defined");
        }
        $paletteProperties = self::statePropertyDefinitions($properties);
        $data = clone $this->data;
        $data->setTag(BlockPaletteKey::PROPERTIES, new ListTag($paletteProperties));
        return new self($data);
    }

    /**
     * @return list<CompoundTag>
     */
    private static function statePropertyDefinitions(mixed $properties): array
    {
        if (!is_array($properties) || $properties === []) {
            throw new InvalidArgumentException("At least one block state property is required");
        }

        $definitions = [];
        foreach ($properties as $name => $values) {
            if (!is_string($name)) {
                throw new InvalidArgumentException("Block state property names must be strings");
            }
            Identifier::assertValid($name, allowVanillaNamespace: true);
            if (!is_array($values) || !array_is_list($values)) {
                throw new InvalidArgumentException("Block state property $name values must be a list of NBT tags");
            }
            if ($values === []) {
                throw new InvalidArgumentException("Block state property $name must have a nonempty list of values");
            }

            $enumValues = [];
            $tagType = null;
            foreach ($values as $value) {
                if (!$value instanceof Tag) {
                    throw new InvalidArgumentException("Block state property $name values must contain only NBT tags");
                }
                if ($tagType !== null && $value->getType() !== $tagType) {
                    throw new InvalidArgumentException("Block state property $name values must use one NBT tag type");
                }
                $tagType = $value->getType();
                $enumValues[] = clone $value;
            }

            $definitions[] = CompoundTag::create()
                ->setString(BlockPaletteKey::NAME, $name)
                ->setTag(BlockPaletteKey::ENUM, new ListTag($enumValues));
        }

        return $definitions;
    }

    public function withBlockTags(string ...$tags): self
    {
        if ($tags === []) {
            throw new InvalidArgumentException("At least one block palette tag is required");
        }
        if ($this->data->getTag(BlockPaletteKey::BLOCK_TAGS) !== null) {
            throw new InvalidArgumentException("Block palette tags are already defined");
        }
        foreach ($tags as $tag) {
            Identifier::assertValid($tag, allowVanillaNamespace: true);
        }
        if (count(array_unique($tags)) !== count($tags)) {
            throw new InvalidArgumentException("Block palette tags must be unique");
        }

        $data = clone $this->data;
        $data->setTag(BlockPaletteKey::BLOCK_TAGS, new ListTag(array_map(
            static fn(string $tag): StringTag => new StringTag($tag),
            $tags,
        )));
        return new self($data);
    }

    public function supportShape(BlockSupportShape $shape): self
    {
        return $this->withComponent(
            BlockComponentId::SUPPORT,
            CompoundTag::create()->setString(BlockPaletteKey::SHAPE, $shape->value),
        );
    }

    /**
     * Replaces the geometry component with the protocol 2225 compound captured for minecraft:red_shrub.
     * The resource-pack geometry identifier is caller-defined. Client rendering is unverified.
     *
     * @see https://github.com/Falcon-MC/BedrockData/blob/e3b35bcf5853a1f6def4d4f2aa661e20c8af1849/data/2225/block_definitions.nbt
     */
    public function withCustomGeometry(string $geometryIdentifier): self
    {
        if (trim($geometryIdentifier) === "") {
            throw new InvalidArgumentException("Block geometry identifier cannot be empty");
        }

        $data = clone $this->data;
        $components = $data->getCompoundTag(BlockPaletteKey::COMPONENTS);
        if ($components === null) {
            throw new InvalidArgumentException("Block palette data must include a components compound");
        }

        $components->setTag(BlockComponentId::GEOMETRY, CompoundTag::create()
            ->setTag(BlockPaletteKey::BONE_VISIBILITY, CompoundTag::create())
            ->setString(BlockPaletteKey::CULLING, "")
            ->setString(BlockPaletteKey::CULLING_LAYER, BlockPaletteKey::DEFAULT_CULLING_LAYER)
            ->setString(BlockPaletteKey::CULLING_SHAPE, "")
            ->setString(BlockPaletteKey::GEOMETRY_IDENTIFIER, $geometryIdentifier)
            ->setByte(BlockPaletteKey::IGNORE_GEOMETRY_FOR_IS_SOLID, 0)
            ->setByte(BlockPaletteKey::IS_V1_FULLBLOCK, 0)
            ->setByte(BlockPaletteKey::NEEDS_LEGACY_TOP_ROTATION, 0)
            ->setByte(BlockPaletteKey::USE_BLOCK_TYPE_LIGHT_ABSORPTION, 0)
            ->setByte(BlockPaletteKey::UV_LOCK, 0));

        return new self($data);
    }

    /**
     * Writes the protocol 2225 FloatTag captured for minecraft:destructible_by_mining.value.
     *
     * @see https://github.com/Falcon-MC/BedrockData/blob/e3b35bcf5853a1f6def4d4f2aa661e20c8af1849/data/2225/block_definitions.nbt
     */
    public function destructibleByMining(float $value): self
    {
        if (!is_finite($value)) {
            throw new InvalidArgumentException("Block mining value must be finite");
        }

        return $this->withComponent(
            BlockComponentId::DESTRUCTIBLE_BY_MINING,
            CompoundTag::create()->setFloat(BlockPaletteKey::VALUE, $value),
        );
    }

    /**
     * Writes the protocol 2225 ByteTag fields captured for minecraft:redstone_conductivity.
     *
     * @see https://github.com/Falcon-MC/BedrockData/blob/e3b35bcf5853a1f6def4d4f2aa661e20c8af1849/data/2225/block_definitions.nbt
     */
    public function redstoneConductivity(bool $allowsWireToStepDown, bool $redstoneConductor): self
    {
        return $this->withComponent(
            BlockComponentId::REDSTONE_CONDUCTIVITY,
            CompoundTag::create()
                ->setByte(BlockPaletteKey::ALLOWS_WIRE_TO_STEP_DOWN, (int) $allowsWireToStepDown)
                ->setByte(BlockPaletteKey::REDSTONE_CONDUCTOR, (int) $redstoneConductor),
        );
    }

    public function precipitationInteractions(BlockPrecipitationBehavior $behavior): self
    {
        return $this->withComponent(
            BlockComponentId::PRECIPITATION_INTERACTIONS,
            CompoundTag::create()->setString(BlockPaletteKey::PRECIPITATION_BEHAVIOR, $behavior->value),
        );
    }

    /**
     * Writes the protocol 2225 field types captured for minecraft:destruction_particles.
     *
     * @see https://github.com/Falcon-MC/BedrockData/blob/e3b35bcf5853a1f6def4d4f2aa661e20c8af1849/data/2225/block_definitions.nbt
     */
    public function destructionParticles(int $particleCount, string $texture, BlockParticleTintMethod $tintMethod): self
    {
        return $this->withComponent(
            BlockComponentId::DESTRUCTION_PARTICLES,
            CompoundTag::create()
                ->setInt(BlockPaletteKey::PARTICLE_COUNT, $particleCount)
                ->setString(BlockPaletteKey::TEXTURE, $texture)
                ->setString(BlockPaletteKey::TINT_METHOD, $tintMethod->value),
        );
    }

    public function connectionRule(string $acceptsConnectionsFrom, BlockConnectionDirection ...$enabledDirections): self
    {
        if (trim($acceptsConnectionsFrom) === "") {
            throw new InvalidArgumentException("Block connection target cannot be empty");
        }
        if (count(array_unique(array_map(
            static fn(BlockConnectionDirection $direction): string => $direction->value,
            $enabledDirections,
        ))) !== count($enabledDirections)) {
            throw new InvalidArgumentException("Block connection directions must be unique");
        }

        return $this->withComponent(
            BlockComponentId::CONNECTION_RULE,
            CompoundTag::create()
                ->setString(BlockPaletteKey::ACCEPTS_CONNECTIONS_FROM, $acceptsConnectionsFrom)
                ->setTag(BlockPaletteKey::ENABLED_DIRECTIONS, new ListTag(array_map(
                    static fn(BlockConnectionDirection $direction): StringTag => new StringTag($direction->value),
                    $enabledDirections,
                ), NBT::TAG_String)),
        );
    }

    /**
     * Writes the empty minecraft:replaceable compound captured for protocol 2225.
     *
     * @see https://github.com/Falcon-MC/BedrockData/blob/e3b35bcf5853a1f6def4d4f2aa661e20c8af1849/data/2225/block_definitions.nbt
     */
    public function replaceable(): self
    {
        return $this->withComponent(BlockComponentId::REPLACEABLE, CompoundTag::create());
    }

    /**
     * Writes the captured byte flag and three-float origin and size lists.
     *
     * @see https://github.com/Falcon-MC/BedrockData/blob/e3b35bcf5853a1f6def4d4f2aa661e20c8af1849/data/2225/block_definitions.nbt
     */
    public function selectionBox(bool $enabled, Vector3 $origin, Vector3 $size): self
    {
        return $this->withComponent(
            BlockComponentId::SELECTION_BOX,
            CompoundTag::create()
                ->setByte(BlockPaletteKey::ENABLED, (int) $enabled)
                ->setTag(BlockPaletteKey::ORIGIN, self::vectorList($origin))
                ->setTag(BlockPaletteKey::SIZE, self::vectorList($size)),
        );
    }

    /**
     * Writes the captured collision enable flag and min/max float boxes without coordinate scaling.
     *
     * @see https://github.com/Falcon-MC/BedrockData/blob/e3b35bcf5853a1f6def4d4f2aa661e20c8af1849/data/2225/block_definitions.nbt
     */
    public function collisionBox(bool $enabled, BlockPaletteCollisionBox ...$boxes): self
    {
        return $this->withComponent(
            BlockComponentId::COLLISION_BOX,
            CompoundTag::create()
                ->setByte(BlockPaletteKey::ENABLED, (int) $enabled)
                ->setTag(BlockPaletteKey::BOXES, new ListTag(array_map(
                    static fn(BlockPaletteCollisionBox $box): CompoundTag => CompoundTag::create()
                        ->setFloat(BlockPaletteKey::MIN_X, $box->minX)
                        ->setFloat(BlockPaletteKey::MAX_X, $box->maxX)
                        ->setFloat(BlockPaletteKey::MIN_Y, $box->minY)
                        ->setFloat(BlockPaletteKey::MAX_Y, $box->maxY)
                        ->setFloat(BlockPaletteKey::MIN_Z, $box->minZ)
                        ->setFloat(BlockPaletteKey::MAX_Z, $box->maxZ),
                    $boxes,
                ))),
        );
    }

    public function liquidDetection(BlockLiquidDetectionRule ...$rules): self
    {
        if ($rules === []) {
            throw new InvalidArgumentException("At least one block liquid detection rule is required");
        }

        return $this->withComponent(
            BlockComponentId::LIQUID_DETECTION,
            CompoundTag::create()->setTag(BlockPaletteKey::DETECTION_RULES, new ListTag(array_map(
                static fn(BlockLiquidDetectionRule $rule): CompoundTag => $rule->toNbt(),
                $rules,
            ), NBT::TAG_Compound)),
        );
    }

    public function withComponent(string $identifier, Tag $value): self
    {
        Identifier::assertValid($identifier, allowVanillaNamespace: true);

        $data = clone $this->data;
        $components = $data->getCompoundTag(BlockPaletteKey::COMPONENTS);
        if ($components === null) {
            throw new InvalidArgumentException("Block palette data must include a components compound");
        }
        if ($components->getTag($identifier) !== null) {
            throw new InvalidArgumentException("Block palette component $identifier is already defined");
        }
        $components->setTag($identifier, clone $value);

        return new self($data);
    }

    public static function fromNbt(CompoundTag $data): self
    {
        if ($data->getCompoundTag(BlockPaletteKey::COMPONENTS) === null) {
            throw new InvalidArgumentException("Block palette data must include a components compound");
        }
        return new self(clone $data);
    }

    public function toNbt(): CompoundTag
    {
        return clone $this->data;
    }

    private static function material(string $textureKey, string $renderMethod): CompoundTag
    {
        return CompoundTag::create()
            ->setString(BlockPaletteKey::TEXTURE, $textureKey)
            ->setString(BlockPaletteKey::RENDER_METHOD, $renderMethod);
    }

    private static function vectorList(Vector3 $vector): ListTag
    {
        $coordinates = [$vector->x, $vector->y, $vector->z];
        foreach ($coordinates as $coordinate) {
            if (!is_finite((float) $coordinate)) {
                throw new InvalidArgumentException("Block palette vector coordinates must be finite");
            }
        }

        return new ListTag(array_map(
            static fn(float|int $coordinate): FloatTag => new FloatTag((float) $coordinate),
            $coordinates,
        ), NBT::TAG_Float);
    }
}
