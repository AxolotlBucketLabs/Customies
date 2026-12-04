<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Shared;

use AxolotlBucketLabs\Customies\Block\BlockConnectionTarget;
use AxolotlBucketLabs\Customies\Block\BlockTypeTagSet;
use AxolotlBucketLabs\Customies\Item\WearableSlot;
use AxolotlBucketLabs\Customies\Block\BlockDefinition;
use AxolotlBucketLabs\Customies\Block\BlockComponentId;
use AxolotlBucketLabs\Customies\Block\BlockLiquidDetectionRule;
use AxolotlBucketLabs\Customies\Block\BlockLiquidTouchBehavior;
use AxolotlBucketLabs\Customies\Block\BlockLiquidType;
use AxolotlBucketLabs\Customies\Block\BlockMaterialInstance;
use AxolotlBucketLabs\Customies\Block\BlockMaterialRenderMethod;
use AxolotlBucketLabs\Customies\Block\BlockMaterialTintMethod;
use AxolotlBucketLabs\Customies\Block\BlockPermutation;
use AxolotlBucketLabs\Customies\Block\BlockConnectionDirection;
use AxolotlBucketLabs\Customies\Block\BlockParticleTintMethod;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\BlockPaletteCollisionBox;
use AxolotlBucketLabs\Customies\Block\BlockPaletteKey;
use AxolotlBucketLabs\Customies\Block\BlockPrecipitationBehavior;
use AxolotlBucketLabs\Customies\Block\BlockSupportShape;
use AxolotlBucketLabs\Customies\Block\BlockStateCondition;
use AxolotlBucketLabs\Customies\Block\BlockTransformation;
use AxolotlBucketLabs\Customies\Block\BlockTransformationKey;
use AxolotlBucketLabs\Customies\Block\BlockTagId;
use AxolotlBucketLabs\Customies\Entity\EntityDefinition;
use AxolotlBucketLabs\Customies\Item\ItemComponentId;
use AxolotlBucketLabs\Customies\Item\ItemComponents;
use AxolotlBucketLabs\Customies\Item\ItemDataKey;
use AxolotlBucketLabs\Customies\Item\ItemDefinition;
use AxolotlBucketLabs\Customies\Item\ItemUseAnimation;
use AxolotlBucketLabs\Customies\Item\LegacyItemComponents;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use pocketmine\block\Block;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\BlockTypeTags;
use pocketmine\entity\Entity;
use pocketmine\math\Vector3;
use pocketmine\nbt\NBT;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\FloatTag;
use pocketmine\nbt\tag\IntTag;
use pocketmine\nbt\tag\StringTag;
use pocketmine\item\Item;

final class DefinitionsTest extends TestCase
{
    public function testItemComponentsBuildBedrockRegistryEnvelope(): void
    {
        $components = ItemComponents::create()
            ->icon("test:pearl")
            ->maxStackSize(16)
            ->food(2, 0.3, true)
            ->useModifiers(1.6)
            ->useAnimation(ItemUseAnimation::EAT)
            ->wearable(WearableSlot::ARMOR_CHEST);

        $data = $components->toItemData("test:pearl", 1234);
        self::assertSame("test:pearl", $data->getString("name"));
        self::assertSame(1234, $data->getInt("id"));

        $componentData = $data->getCompoundTag("components");
        self::assertNotNull($componentData);
        self::assertSame(16, $componentData->getCompoundTag("minecraft:max_stack_size")?->getByte("value"));
        self::assertSame("eat", $componentData->getCompoundTag("minecraft:use_animation")?->getString("value"));
        self::assertSame("slot.armor.chest", $componentData->getCompoundTag("minecraft:wearable")?->getString("slot"));
        self::assertSame(
            ItemComponents::DEFAULT_MOVEMENT_MODIFIER,
            $componentData->getCompoundTag("minecraft:use_modifiers")?->getFloat("movement_modifier"),
        );

        $itemProperties = $componentData->getCompoundTag("item_properties");
        self::assertNotNull($itemProperties);
        self::assertSame(16, $itemProperties->getInt("max_stack_size"));
        self::assertSame(1, $itemProperties->getInt("use_animation"));
        self::assertSame(32, $itemProperties->getInt("use_duration"));
        self::assertSame(1, $itemProperties->getByte("can_destroy_in_creative"));
        $icon = $itemProperties->getCompoundTag("minecraft:icon");
        self::assertNotNull($icon);
        $textures = $icon->getCompoundTag("textures");
        self::assertNotNull($textures);
        self::assertSame("test:pearl", $textures->getString("default"));

        $food = $componentData->getCompoundTag("minecraft:food");
        self::assertNotNull($food);
        self::assertSame(2, $food->getInt("nutrition"));
        self::assertSame(1, $food->getByte("can_always_eat"));
        self::assertNotNull($food->getCompoundTag("using_converts_to"));
    }

    public function testItemComponentsRejectInvalidAndRepeatedValues(): void
    {
        self::expectException(InvalidArgumentException::class);
        ItemComponents::create()->maxStackSize(0);
    }

    public function testItemComponentsRejectRepeatedComponentIdentifiers(): void
    {
        self::expectException(InvalidArgumentException::class);
        ItemComponents::create()->glint()->glint(false);
    }

    public function testLegacyItemComponentsBuildVersionZeroPayload(): void
    {
        $data = LegacyItemComponents::create()
            ->food(
                nutrition: 5,
                saturationModifier: 0.6,
                cooldownType: "food",
                cooldownTime: 4,
                usingConvertsTo: "bowl",
            )
            ->stackedByData()
            ->useDuration(32)
            ->maxStackSize(1)
            ->toNetworkData(nativeMaxStackSize: 64);

        $components = $data->getCompoundTag(ItemDataKey::COMPONENTS);
        self::assertNotNull($components);
        $food = $components->getCompoundTag(ItemComponentId::FOOD);
        self::assertNotNull($food);
        self::assertSame(5, $food->getInt(ItemDataKey::NUTRITION));
        self::assertSame(0.6, $food->getFloat(ItemDataKey::SATURATION_MODIFIER));
        self::assertSame("bowl", $food->getString(ItemDataKey::USING_CONVERTS_TO));
        self::assertSame(1, $components->getByte(ItemComponentId::STACKED_BY_DATA));
        self::assertSame(32, $components->getInt(ItemComponentId::USE_DURATION));
        self::assertSame(1, $components->getInt(ItemComponentId::MAX_STACK_SIZE));
        self::assertNull($components->getTag(ItemDataKey::ITEM_PROPERTIES));
        self::assertNull($data->getTag(ItemDataKey::NAME));
        self::assertNull($data->getTag(ItemDataKey::ID));
    }

    public function testLegacyFoodRejectsSparseUseRange(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Legacy food use range must be a list of exactly three values");
        $this->withLegacyFoodRangeUnchecked([1 => 8.0, 2 => 8.0, 3 => 8.0]);
    }

    public function testLegacyFoodRejectsNonNumericUseRangeValues(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Legacy food use range values must be integers or floats");
        $this->withLegacyFoodRangeUnchecked([8.0, 8.0, "invalid"]);
    }

    public function testLegacyItemUseDurationRejectsValuesOutsideIntTagRange(): void
    {
        $this->expectException(InvalidArgumentException::class);
        LegacyItemComponents::create()->useDuration(PHP_INT_MAX);
    }

    public function testLegacyFoodRejectsNutritionOutsideIntTagRange(): void
    {
        $this->expectException(InvalidArgumentException::class);
        LegacyItemComponents::create()->food(PHP_INT_MAX, 0.5);
    }

    public function testLegacyFoodRejectsCooldownTimeOutsideIntTagRange(): void
    {
        $this->expectException(InvalidArgumentException::class);
        LegacyItemComponents::create()->food(5, 0.5, cooldownTime: PHP_INT_MAX);
    }

    public function testLegacyFoodRejectsOnUseActionOutsideIntTagRange(): void
    {
        $this->expectException(InvalidArgumentException::class);
        LegacyItemComponents::create()->food(5, 0.5, onUseAction: PHP_INT_MIN);
    }

    public function testLegacyItemComponentsRejectStackSizesAboveNativeMaximum(): void
    {
        $this->expectException(InvalidArgumentException::class);
        LegacyItemComponents::create()
            ->maxStackSize(16)
            ->toNetworkData(nativeMaxStackSize: 1);
    }

    public function testItemUseMovementModifierCannotExceedBedrockRange(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ItemComponents::create()->useModifiers(1.0, ItemComponents::MAX_MOVEMENT_MODIFIER + 0.01);
    }

    public function testKnownUseAnimationsSerializeTheirBedrockIdentifiers(): void
    {
        $animations = [
            [ItemUseAnimation::NONE, 0],
            [ItemUseAnimation::EAT, 1],
            [ItemUseAnimation::DRINK, 2],
            [ItemUseAnimation::BLOCK, 3],
            [ItemUseAnimation::BOW, 4],
            [ItemUseAnimation::CAMERA, 5],
            [ItemUseAnimation::SPEAR, 6],
            [ItemUseAnimation::CROSSBOW, 9],
            [ItemUseAnimation::SPYGLASS, 10],
            [ItemUseAnimation::BRUSH, 12],
        ];
        foreach ($animations as [$animation, $networkId]) {
            $data = ItemComponents::create()
                ->useAnimation($animation)
                ->toItemData("test:item", 1234);

            $components = $data->getCompoundTag("components");
            self::assertNotNull($components);
            $itemProperties = $components->getCompoundTag("item_properties");
            $useAnimation = $components->getCompoundTag("minecraft:use_animation");
            self::assertNotNull($itemProperties);
            self::assertNotNull($useAnimation);
            self::assertSame($networkId, $itemProperties->getInt("use_animation"));
            self::assertSame($animation->value, $useAnimation->getString("value"));
        }
    }

    public function testMaximumItemUseMovementModifierIsAccepted(): void
    {
        $data = ItemComponents::create()
            ->useModifiers(1.0, ItemComponents::MAX_MOVEMENT_MODIFIER)
            ->toItemData("test:item", 1234);

        self::assertSame(
            ItemComponents::MAX_MOVEMENT_MODIFIER,
            $data->getCompoundTag("components")?->getCompoundTag("minecraft:use_modifiers")?->getFloat("movement_modifier"),
        );
    }

    public function testItemComponentsCloneInputTags(): void
    {
        $value = CompoundTag::create()->setTag("flag", new ByteTag(1));
        $components = ItemComponents::create()->component("test:custom", $value);
        $value->setTag("flag", new ByteTag(0));

        $data = $components->toItemData("test:item", 1234);
        $custom = $data->getCompoundTag("components")?->getCompoundTag("test:custom");
        self::assertNotNull($custom);
        self::assertSame(1, $custom->getByte("flag"));
    }

    public function testSimpleDefinitionsKeepTheCommonCaseSmall(): void
    {
        $block = new BlockDefinition(
            "test:block",
            static fn(int $typeId): Block => throw new \LogicException("Not invoked by the definition"),
            BlockPalette::fullCube("test:block"),
        );
        self::assertNull($block->serializeState);
        self::assertNull($block->deserializeState);
        self::assertNull($block->clientStateOrder);
        $fullCube = BlockDefinition::fullCube(
            identifier: "test:full_cube",
            factory: static fn(int $typeId): Block => throw new \LogicException("Not invoked by the definition"),
        );
        self::assertSame(
            "test:full_cube",
            $fullCube->palette->toNbt()->getCompoundTag("components")
                ?->getCompoundTag("minecraft:material_instances")
                ?->getCompoundTag("*")
                ?->getString("texture"),
        );

        $entity = new EntityDefinition(identifier: "test:entity", className: Entity::class);
        self::assertSame(["test:entity"], $entity->saveNames);
        self::assertNull($entity->behaviorIdentifier);
        self::assertNull((new EntityDefinition(identifier: "test:entity", className: Entity::class, behaviorIdentifier: ""))->behaviorIdentifier);

        $item = new ItemDefinition(
            identifier: "test:item",
            factory: static fn(int $typeId): Item => throw new \LogicException("Not invoked by the definition"),
            components: ItemComponents::create()->icon("test:item"),
        );
        self::assertNotNull($item->components);

        $simpleItem = ItemDefinition::simple(
            identifier: "test:simple_item",
            factory: static fn(int $typeId): Item => throw new \LogicException("Not invoked by the definition"),
        );
        self::assertInstanceOf(ItemComponents::class, $simpleItem->components);
        self::assertSame(
            "test:simple_item",
            $simpleItem->components->toItemData("test:simple_item", 1234)
                ->getCompoundTag(ItemDataKey::COMPONENTS)
                ?->getCompoundTag(ItemDataKey::ITEM_PROPERTIES)
                ?->getCompoundTag("minecraft:icon")
                ?->getCompoundTag("textures")
                ?->getString("default"),
        );
        $legacyItem = ItemDefinition::legacy(
            identifier: "test:legacy",
            factory: static fn(int $typeId): Item => throw new \LogicException("Not invoked by the definition"),
            components: LegacyItemComponents::create()->useDuration(32),
        );
        self::assertInstanceOf(LegacyItemComponents::class, $legacyItem->components);
    }

    public function testBlockDefinitionBuildsCustomGeometryPalette(): void
    {
        $definition = BlockDefinition::customGeometry(
            identifier: "test:flower",
            factory: static fn(int $typeId): Block => throw new \LogicException("Not invoked by the definition"),
            geometryIdentifier: "geometry.test.flower",
            materials: [
                "flower" => BlockMaterialInstance::alphaTestSingleSided("test:flower"),
            ],
            culling: "test:culling.flower",
        );
        $components = $definition->palette->toNbt()->getCompoundTag(BlockPaletteKey::COMPONENTS);
        $geometry = $components?->getCompoundTag(BlockComponentId::GEOMETRY);
        $materials = $components?->getCompoundTag(BlockComponentId::MATERIAL_INSTANCES)
            ?->getCompoundTag(BlockPaletteKey::MATERIALS);

        self::assertSame("test:flower", $definition->identifier);
        self::assertNull($definition->serializeState);
        self::assertNull($definition->deserializeState);
        self::assertSame("geometry.test.flower", $geometry?->getString(BlockPaletteKey::GEOMETRY_IDENTIFIER));
        self::assertSame("test:culling.flower", $geometry->getString(BlockPaletteKey::CULLING));
        self::assertSame(
            "test:flower",
            $materials?->getCompoundTag("flower")?->getString(BlockPaletteKey::TEXTURE),
        );
    }

    public function testFullCubeFacesPaletteBuildsStatePropertyEnums(): void
    {
        $palette = BlockPalette::fullCubeFaces(
            "test:top",
            "test:bottom",
            "test:north",
            "test:south",
            "test:east",
            "test:west",
        )->withStateProperties(["test:powered" => [new ByteTag(0), new ByteTag(1)]]);
        $mutatedData = $palette->toNbt();
        $mutatedData->setString("test:mutable_copy", "changed");
        $data = $palette->toNbt();
        self::assertNull($data->getTag("test:mutable_copy"));
        self::assertSame(
            "test:top",
            $data->getCompoundTag("components")
                ?->getCompoundTag("minecraft:material_instances")
                ?->getCompoundTag("up")
                ?->getString("texture"),
        );
        $properties = $data->getListTag("properties", CompoundTag::class);
        self::assertNotNull($properties);
        $propertyValues = $properties->getValue();
        $property = $propertyValues[0];
        self::assertInstanceOf(CompoundTag::class, $property);
        self::assertSame("test:powered", $property->getString("name"));
        $enum = $property->getListTag("enum", ByteTag::class);
        self::assertNotNull($enum);
        $enumValues = $enum->getValue();
        $firstEnumValue = $enumValues[0];
        self::assertInstanceOf(ByteTag::class, $firstEnumValue);
        self::assertSame(0, $firstEnumValue->getValue());
    }

    public function testBlockPaletteRejectsSparseStatePropertyValues(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Block state property test:powered values must be a list of NBT tags");
        $this->withStatePropertiesUnchecked(["test:powered" => [1 => new ByteTag(1)]]);
    }

    public function testBlockPaletteRejectsNonTagStatePropertyValues(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Block state property test:powered values must contain only NBT tags");
        $this->withStatePropertiesUnchecked(["test:powered" => ["not-a-tag"]]);
    }

    public function testBlockPaletteRejectsMixedStatePropertyTagTypes(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Block state property test:powered values must use one NBT tag type");
        $this->withStatePropertiesUnchecked(["test:powered" => [new ByteTag(1), new StringTag("on")]]);
    }

    public function testBlockPaletteRejectsNonStringStatePropertyNames(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Block state property names must be strings");
        $this->withStatePropertiesUnchecked([[new ByteTag(1)]]);
    }

    public function testBlockPaletteBuildsCapturedStringTagList(): void
    {
        $palette = BlockPalette::fullCube("test:block")
            ->withBlockTags(
                BlockTagId::PICKAXE_ITEM_DESTRUCTIBLE,
                BlockTagId::SHEARS_ITEM_DESTRUCTIBLE,
                "example:custom_tag",
            );
        $blockTags = $palette->toNbt()->getListTag(BlockPaletteKey::BLOCK_TAGS, StringTag::class);

        self::assertNotNull($blockTags);
        self::assertSame([
            "minecraft:is_pickaxe_item_destructible",
            "minecraft:is_shears_item_destructible",
            "example:custom_tag",
        ], $blockTags->getAllValues());
    }

    public function testBlockPaletteBuildsCapturedMaterialInstances(): void
    {
        $component = BlockPalette::fullCube("test:block")
            ->withMaterialInstances([
                "small" => new BlockMaterialInstance(
                    texture: "test:block_small",
                    renderMethod: BlockMaterialRenderMethod::ALPHA_TEST_SINGLE_SIDED,
                    ambientOcclusion: 0.0,
                    packedBools: 5,
                    tintMethod: BlockMaterialTintMethod::NONE,
                ),
            ])
            ->toNbt()
            ->getCompoundTag(BlockPaletteKey::COMPONENTS)
            ?->getCompoundTag(BlockComponentId::MATERIAL_INSTANCES);
        $mappings = $component?->getCompoundTag(BlockPaletteKey::MAPPINGS);
        $materials = $component?->getCompoundTag(BlockPaletteKey::MATERIALS);
        $small = $materials?->getCompoundTag("small");

        self::assertNotNull($component);
        self::assertNotNull($mappings);
        self::assertCount(0, $mappings);
        self::assertNotNull($materials);
        self::assertNotNull($small);
        self::assertInstanceOf(FloatTag::class, $small->getTag(BlockPaletteKey::AMBIENT_OCCLUSION));
        self::assertInstanceOf(ByteTag::class, $small->getTag(BlockPaletteKey::PACKED_BOOLS));
        self::assertInstanceOf(StringTag::class, $small->getTag(BlockPaletteKey::RENDER_METHOD));
        self::assertInstanceOf(StringTag::class, $small->getTag(BlockPaletteKey::TEXTURE));
        self::assertInstanceOf(StringTag::class, $small->getTag(BlockPaletteKey::TINT_METHOD));
        self::assertSame(0.0, $small->getFloat(BlockPaletteKey::AMBIENT_OCCLUSION));
        self::assertSame(5, $small->getByte(BlockPaletteKey::PACKED_BOOLS));
        self::assertSame(BlockMaterialRenderMethod::ALPHA_TEST_SINGLE_SIDED, $small->getString(BlockPaletteKey::RENDER_METHOD));
        self::assertSame("test:block_small", $small->getString(BlockPaletteKey::TEXTURE));
        self::assertSame(BlockMaterialTintMethod::NONE, $small->getString(BlockPaletteKey::TINT_METHOD));
    }

    public function testBlockPaletteBuildsCustomGeometryWithNamedMaterials(): void
    {
        $palette = BlockPalette::customGeometry(
            geometryIdentifier: "geometry.test.flower",
            materials: [
                "flower" => BlockMaterialInstance::alphaTestSingleSided("test:flower"),
            ],
            culling: "test:culling.flower",
        );
        $components = $palette->toNbt()->getCompoundTag(BlockPaletteKey::COMPONENTS);
        $geometry = $components?->getCompoundTag(BlockComponentId::GEOMETRY);
        $materialComponent = $components?->getCompoundTag(BlockComponentId::MATERIAL_INSTANCES);
        $materials = $materialComponent?->getCompoundTag(BlockPaletteKey::MATERIALS);
        $flower = $materials?->getCompoundTag("flower");

        self::assertNotNull($components);
        self::assertCount(2, $components);
        self::assertNotNull($geometry);
        self::assertSame("geometry.test.flower", $geometry->getString(BlockPaletteKey::GEOMETRY_IDENTIFIER));
        self::assertSame("test:culling.flower", $geometry->getString(BlockPaletteKey::CULLING));
        self::assertNotNull($materialComponent?->getCompoundTag(BlockPaletteKey::MAPPINGS));
        self::assertNull($materialComponent->getTag(BlockPaletteKey::WILDCARD_FACE));
        self::assertNotNull($flower);
        self::assertSame("test:flower", $flower->getString(BlockPaletteKey::TEXTURE));
        self::assertSame(
            BlockMaterialRenderMethod::ALPHA_TEST_SINGLE_SIDED,
            $flower->getString(BlockPaletteKey::RENDER_METHOD),
        );
    }

    public function testBlockPaletteRejectsEmptyMaterialMap(): void
    {
        $this->expectException(InvalidArgumentException::class);
        BlockPalette::fullCube("test:block")->withMaterialInstances([]);
    }

    public function testBlockPaletteRejectsEmptyMaterialName(): void
    {
        $this->expectException(InvalidArgumentException::class);
        BlockPalette::fullCube("test:block")->withMaterialInstances([
            " " => new BlockMaterialInstance("test:texture", BlockMaterialRenderMethod::OPAQUE),
        ]);
    }

    public function testBlockPaletteRejectsNonStringMaterialNames(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Block material names must be strings");
        $this->withMaterialInstancesUnchecked([new BlockMaterialInstance("test:texture", BlockMaterialRenderMethod::OPAQUE)]);
    }

    public function testBlockPaletteRejectsNonMaterialInstanceValues(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Block material maps must contain only BlockMaterialInstance values");
        $this->withMaterialInstancesUnchecked(["small" => "not-a-material"]);
    }

    public function testBlockMaterialInstanceRejectsNonFiniteAmbientOcclusion(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new BlockMaterialInstance("test:texture", BlockMaterialRenderMethod::OPAQUE, ambientOcclusion: INF);
    }

    public function testBlockMaterialInstanceRejectsPackedBoolsAboveNbtByteRange(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new BlockMaterialInstance("test:texture", BlockMaterialRenderMethod::OPAQUE, packedBools: 128);
    }

    public function testBlockMaterialInstanceRejectsPackedBoolsBelowNbtByteRange(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new BlockMaterialInstance("test:texture", BlockMaterialRenderMethod::OPAQUE, packedBools: -129);
    }

    public function testBlockMaterialInstanceProvidesCapturedRenderMethodFactories(): void
    {
        self::assertSame(
            BlockMaterialRenderMethod::OPAQUE,
            BlockMaterialInstance::opaque("test:opaque")->toNbt()->getString(BlockPaletteKey::RENDER_METHOD),
        );
        self::assertSame(
            BlockMaterialRenderMethod::ALPHA_TEST_SINGLE_SIDED,
            BlockMaterialInstance::alphaTestSingleSided("test:cutout")->toNbt()->getString(BlockPaletteKey::RENDER_METHOD),
        );
    }

    public function testBlockPaletteBuildsCapturedPermutations(): void
    {
        $permutation = BlockPermutation::when(BlockStateCondition::allOf(
            BlockStateCondition::equals("growth", 0),
            BlockStateCondition::equals("minecraft:cardinal_direction", "south"),
        ))->withTransformation(new BlockTransformation(rotationY: 2));
        $palette = BlockPalette::fullCube("test:block")->withPermutations($permutation);
        $permutations = $palette->toNbt()->getListTag(BlockPaletteKey::PERMUTATIONS, CompoundTag::class);
        $decodedPermutation = $permutations?->get(0);
        $components = $decodedPermutation?->getCompoundTag(BlockPaletteKey::COMPONENTS);
        $transformation = $components?->getCompoundTag(BlockComponentId::TRANSFORMATION);

        self::assertNotNull($permutations);
        self::assertCount(1, $permutations);
        self::assertSame(
            "query.block_state('growth') == 0 && query.block_state('minecraft:cardinal_direction') == 'south'",
            $decodedPermutation?->getString(BlockPaletteKey::CONDITION),
        );
        self::assertInstanceOf(IntTag::class, $transformation?->getTag(BlockTransformationKey::ROTATION_Y));
        self::assertSame(2, $transformation->getInt(BlockTransformationKey::ROTATION_Y));
    }

    public function testBlockPermutationBuildsCapturedMaterialInstances(): void
    {
        $component = BlockPermutation::when(BlockStateCondition::equals("growth", 1))
            ->withMaterialInstances([
                "large" => new BlockMaterialInstance(
                    texture: "test:large",
                    renderMethod: BlockMaterialRenderMethod::ALPHA_TEST_SINGLE_SIDED,
                    ambientOcclusion: 0.0,
                    packedBools: 5,
                    tintMethod: BlockMaterialTintMethod::NONE,
                ),
            ])
            ->toNbt()
            ->getCompoundTag(BlockPaletteKey::COMPONENTS)
            ?->getCompoundTag(BlockComponentId::MATERIAL_INSTANCES);
        $mappings = $component?->getCompoundTag(BlockPaletteKey::MAPPINGS);
        $large = $component?->getCompoundTag(BlockPaletteKey::MATERIALS)
            ?->getCompoundTag("large");

        self::assertNotNull($component);
        self::assertNotNull($mappings);
        self::assertCount(0, $mappings);
        self::assertNotNull($large);
        self::assertInstanceOf(FloatTag::class, $large->getTag(BlockPaletteKey::AMBIENT_OCCLUSION));
        self::assertInstanceOf(ByteTag::class, $large->getTag(BlockPaletteKey::PACKED_BOOLS));
        self::assertInstanceOf(StringTag::class, $large->getTag(BlockPaletteKey::RENDER_METHOD));
        self::assertInstanceOf(StringTag::class, $large->getTag(BlockPaletteKey::TEXTURE));
        self::assertInstanceOf(StringTag::class, $large->getTag(BlockPaletteKey::TINT_METHOD));
        self::assertSame(0.0, $large->getFloat(BlockPaletteKey::AMBIENT_OCCLUSION));
        self::assertSame(5, $large->getByte(BlockPaletteKey::PACKED_BOOLS));
        self::assertSame(BlockMaterialRenderMethod::ALPHA_TEST_SINGLE_SIDED, $large->getString(BlockPaletteKey::RENDER_METHOD));
        self::assertSame("test:large", $large->getString(BlockPaletteKey::TEXTURE));
        self::assertSame(BlockMaterialTintMethod::NONE, $large->getString(BlockPaletteKey::TINT_METHOD));
    }

    public function testBlockPermutationBuildsCapturedCustomGeometryComponent(): void
    {
        $geometry = BlockPermutation::when(BlockStateCondition::equals("slab_type", "top"))
            ->withCustomGeometry("geometry.example.slab_top", "example:culling.slab_top")
            ->toNbt()
            ->getCompoundTag(BlockPaletteKey::COMPONENTS)
            ?->getCompoundTag(BlockComponentId::GEOMETRY);

        self::assertNotNull($geometry);
        self::assertCount(10, $geometry);
        $boneVisibility = $geometry->getCompoundTag(BlockPaletteKey::BONE_VISIBILITY);
        self::assertNotNull($boneVisibility);
        self::assertCount(0, $boneVisibility);
        foreach ([
            BlockPaletteKey::CULLING => "example:culling.slab_top",
            BlockPaletteKey::CULLING_LAYER => BlockPaletteKey::DEFAULT_CULLING_LAYER,
            BlockPaletteKey::CULLING_SHAPE => "",
            BlockPaletteKey::GEOMETRY_IDENTIFIER => "geometry.example.slab_top",
        ] as $key => $value) {
            self::assertInstanceOf(StringTag::class, $geometry->getTag($key));
            self::assertSame($value, $geometry->getString($key));
        }
        foreach ([
            BlockPaletteKey::IGNORE_GEOMETRY_FOR_IS_SOLID,
            BlockPaletteKey::IS_V1_FULLBLOCK,
            BlockPaletteKey::NEEDS_LEGACY_TOP_ROTATION,
            BlockPaletteKey::USE_BLOCK_TYPE_LIGHT_ABSORPTION,
            BlockPaletteKey::UV_LOCK,
        ] as $key) {
            self::assertInstanceOf(ByteTag::class, $geometry->getTag($key));
            self::assertSame(0, $geometry->getByte($key));
        }
    }

    public function testBlockPermutationRejectsInvalidCustomGeometryCullingIdentifier(): void
    {
        $this->expectException(InvalidArgumentException::class);
        BlockPermutation::when(BlockStateCondition::equals("slab_type", "top"))
            ->withCustomGeometry("geometry.example.slab_top", "bad culling id");
    }

    public function testBlockTransformationBuildsCapturedMixedWidthFields(): void
    {
        $transformation = (new BlockTransformation(
            rotationY: 2,
            rotationPivotX: 0.5,
            scaleX: 1.5,
            scalePivotY: 0.25,
            translationZ: -0.5,
        ))->toNbt();

        self::assertInstanceOf(IntTag::class, $transformation->getTag(BlockTransformationKey::ROTATION_X));
        self::assertInstanceOf(IntTag::class, $transformation->getTag(BlockTransformationKey::ROTATION_Y));
        self::assertInstanceOf(IntTag::class, $transformation->getTag(BlockTransformationKey::ROTATION_Z));
        self::assertSame(2, $transformation->getInt(BlockTransformationKey::ROTATION_Y));

        foreach ([
            BlockTransformationKey::ROTATION_PIVOT_X,
            BlockTransformationKey::ROTATION_PIVOT_Y,
            BlockTransformationKey::ROTATION_PIVOT_Z,
            BlockTransformationKey::SCALE_X,
            BlockTransformationKey::SCALE_Y,
            BlockTransformationKey::SCALE_Z,
            BlockTransformationKey::SCALE_PIVOT_X,
            BlockTransformationKey::SCALE_PIVOT_Y,
            BlockTransformationKey::SCALE_PIVOT_Z,
            BlockTransformationKey::TRANSLATION_X,
            BlockTransformationKey::TRANSLATION_Y,
            BlockTransformationKey::TRANSLATION_Z,
        ] as $key) {
            self::assertInstanceOf(FloatTag::class, $transformation->getTag($key));
        }

        self::assertSame(0.5, $transformation->getFloat(BlockTransformationKey::ROTATION_PIVOT_X));
        self::assertSame(1.5, $transformation->getFloat(BlockTransformationKey::SCALE_X));
        self::assertSame(0.25, $transformation->getFloat(BlockTransformationKey::SCALE_PIVOT_Y));
        self::assertSame(-0.5, $transformation->getFloat(BlockTransformationKey::TRANSLATION_Z));
        self::assertInstanceOf(
            ByteTag::class,
            $transformation->getTag(BlockTransformationKey::HAS_JSON_VERSION_BEFORE_VALIDATION),
        );
        self::assertSame(
            BlockTransformation::OBSERVED_HAS_JSON_VERSION_BEFORE_VALIDATION,
            $transformation->getByte(BlockTransformationKey::HAS_JSON_VERSION_BEFORE_VALIDATION),
        );
    }

    public function testBlockTransformationIdentityUsesUnitScale(): void
    {
        $transformation = BlockTransformation::identity()->toNbt();

        self::assertSame(0, $transformation->getInt(BlockTransformationKey::ROTATION_X));
        self::assertSame(0, $transformation->getInt(BlockTransformationKey::ROTATION_Y));
        self::assertSame(0, $transformation->getInt(BlockTransformationKey::ROTATION_Z));
        self::assertSame(1.0, $transformation->getFloat(BlockTransformationKey::SCALE_X));
        self::assertSame(1.0, $transformation->getFloat(BlockTransformationKey::SCALE_Y));
        self::assertSame(1.0, $transformation->getFloat(BlockTransformationKey::SCALE_Z));
    }

    public function testBlockTransformationRejectsNonFiniteFloatValues(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new BlockTransformation(translationX: INF);
    }

    public function testBlockTransformationRejectsRotationAboveNbtIntRange(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new BlockTransformation(rotationX: 2147483648);
    }

    public function testBlockTransformationRejectsRotationBelowNbtIntRange(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new BlockTransformation(rotationZ: -2147483649);
    }

    public function testBlockPermutationSnapshotsComponentNbt(): void
    {
        $component = CompoundTag::create()->setInt("RY", 2);
        $permutation = BlockPermutation::when(BlockStateCondition::equals("growth", 0))
            ->withComponent(BlockComponentId::TRANSFORMATION, $component);
        $component->setInt("RY", 3);

        self::assertSame(
            2,
            $permutation->toNbt()->getCompoundTag(BlockPaletteKey::COMPONENTS)
                ?->getCompoundTag(BlockComponentId::TRANSFORMATION)
                ?->getInt("RY"),
        );
    }

    public function testBlockStateConditionRejectsUnsupportedLiteralCharacters(): void
    {
        $this->expectException(InvalidArgumentException::class);
        BlockStateCondition::equals("state", "quoted'value");
    }

    public function testBlockStateConditionBuildsBooleanEqualityTerms(): void
    {
        self::assertSame(
            "query.block_state('example:lit') == true",
            BlockStateCondition::equals("example:lit", true)->toMolang(),
        );
        self::assertSame(
            "query.block_state('example:lit') == false",
            BlockStateCondition::equals("example:lit", false)->toMolang(),
        );
    }

    public function testBlockStateConditionRequiresTermsForAllOf(): void
    {
        $this->expectException(InvalidArgumentException::class);
        BlockStateCondition::allOf();
    }

    public function testBlockPaletteRejectsEmptyPermutationList(): void
    {
        $this->expectException(InvalidArgumentException::class);
        BlockPalette::fullCube("test:block")->withPermutations();
    }

    public function testBlockPaletteRejectsRepeatedPermutationList(): void
    {
        $palette = BlockPalette::fullCube("test:block")
            ->withPermutations(BlockPermutation::when(BlockStateCondition::equals("growth", 0)));

        $this->expectException(InvalidArgumentException::class);
        $palette->withPermutations(BlockPermutation::when(BlockStateCondition::equals("growth", 1)));
    }

    public function testBlockPermutationRejectsRepeatedComponent(): void
    {
        $permutation = BlockPermutation::when(BlockStateCondition::equals("growth", 0))
            ->withComponent(BlockComponentId::TRANSFORMATION, CompoundTag::create());

        $this->expectException(InvalidArgumentException::class);
        $permutation->withComponent(BlockComponentId::TRANSFORMATION, CompoundTag::create());
    }

    public function testBlockPaletteRejectsEmptyTagList(): void
    {
        $this->expectException(InvalidArgumentException::class);
        BlockPalette::fullCube("test:block")->withBlockTags();
    }

    public function testBlockPaletteRejectsDuplicateTags(): void
    {
        $this->expectException(InvalidArgumentException::class);
        BlockPalette::fullCube("test:block")->withBlockTags("example:custom_tag", "example:custom_tag");
    }

    public function testBlockPaletteRejectsInvalidTagIdentifiers(): void
    {
        $this->expectException(InvalidArgumentException::class);
        BlockPalette::fullCube("test:block")->withBlockTags("not_namespaced");
    }

    public function testBlockPaletteBuildsCapturedSupportShapeComponent(): void
    {
        $components = BlockPalette::fullCube("test:block")
            ->supportShape(BlockSupportShape::STAIR)
            ->toNbt()
            ->getCompoundTag(BlockPaletteKey::COMPONENTS);

        self::assertSame(BlockSupportShape::STAIR->value, $components?->getCompoundTag(BlockComponentId::SUPPORT)?->getString(BlockPaletteKey::SHAPE));
    }

    public function testBlockPaletteReplacesGeometryWithCapturedCompound(): void
    {
        $palette = BlockPalette::fullCube("test:block")->withCustomGeometry("geometry.test_block");
        $data = $palette->toNbt();
        $components = $data->getCompoundTag(BlockPaletteKey::COMPONENTS);
        $geometry = $components?->getCompoundTag(BlockComponentId::GEOMETRY);
        $boneVisibility = $geometry?->getCompoundTag(BlockPaletteKey::BONE_VISIBILITY);

        self::assertNotNull($geometry);
        self::assertCount(10, $geometry);
        self::assertNotNull($boneVisibility);
        self::assertCount(0, $boneVisibility);
        self::assertSame("", $geometry->getString(BlockPaletteKey::CULLING));
        self::assertSame(BlockPaletteKey::DEFAULT_CULLING_LAYER, $geometry->getString(BlockPaletteKey::CULLING_LAYER));
        self::assertSame("", $geometry->getString(BlockPaletteKey::CULLING_SHAPE));
        self::assertSame("geometry.test_block", $geometry->getString(BlockPaletteKey::GEOMETRY_IDENTIFIER));
        foreach ([
            BlockPaletteKey::IGNORE_GEOMETRY_FOR_IS_SOLID,
            BlockPaletteKey::IS_V1_FULLBLOCK,
            BlockPaletteKey::NEEDS_LEGACY_TOP_ROTATION,
            BlockPaletteKey::USE_BLOCK_TYPE_LIGHT_ABSORPTION,
            BlockPaletteKey::UV_LOCK,
        ] as $key) {
            self::assertInstanceOf(ByteTag::class, $geometry->getTag($key));
            self::assertSame(0, $geometry->getByte($key));
        }
        self::assertSame("test:block", $components?->getCompoundTag(BlockComponentId::MATERIAL_INSTANCES)
            ?->getCompoundTag(BlockPaletteKey::WILDCARD_FACE)
            ?->getString(BlockPaletteKey::TEXTURE));
    }

    public function testBlockPaletteRejectsEmptyCustomGeometryIdentifier(): void
    {
        $this->expectException(InvalidArgumentException::class);
        BlockPalette::fullCube("test:block")->withCustomGeometry("  ");
    }

    public function testBlockPaletteBuildsCapturedDestructibleByMiningFloat(): void
    {
        $components = BlockPalette::fullCube("test:block")
            ->destructibleByMining(1.8)
            ->toNbt()
            ->getCompoundTag(BlockPaletteKey::COMPONENTS);
        $value = $components?->getCompoundTag(BlockComponentId::DESTRUCTIBLE_BY_MINING)?->getTag(BlockPaletteKey::VALUE);

        self::assertInstanceOf(FloatTag::class, $value);
        self::assertEqualsWithDelta(1.8, $value->getValue(), 0.000001);
    }

    public function testBlockPaletteRejectsRepeatedDestructibleByMiningComponent(): void
    {
        $palette = BlockPalette::fullCube("test:block")->destructibleByMining(1.8);

        $this->expectException(InvalidArgumentException::class);
        $palette->destructibleByMining(2.0);
    }

    public function testBlockPaletteBuildsCapturedRedstoneConductivityByteTags(): void
    {
        $component = BlockPalette::fullCube("test:block")
            ->redstoneConductivity(true, false)
            ->toNbt()
            ->getCompoundTag(BlockPaletteKey::COMPONENTS)
            ?->getCompoundTag(BlockComponentId::REDSTONE_CONDUCTIVITY);

        self::assertNotNull($component);
        self::assertInstanceOf(ByteTag::class, $component->getTag(BlockPaletteKey::ALLOWS_WIRE_TO_STEP_DOWN));
        self::assertInstanceOf(ByteTag::class, $component->getTag(BlockPaletteKey::REDSTONE_CONDUCTOR));
        self::assertSame(1, $component->getByte(BlockPaletteKey::ALLOWS_WIRE_TO_STEP_DOWN));
        self::assertSame(0, $component->getByte(BlockPaletteKey::REDSTONE_CONDUCTOR));
    }

    public function testBlockPaletteRejectsRepeatedRedstoneConductivityComponent(): void
    {
        $palette = BlockPalette::fullCube("test:block")->redstoneConductivity(true, false);

        $this->expectException(InvalidArgumentException::class);
        $palette->redstoneConductivity(false, true);
    }

    public function testBlockPaletteBuildsCapturedPrecipitationInteractionString(): void
    {
        $component = BlockPalette::fullCube("test:block")
            ->precipitationInteractions(BlockPrecipitationBehavior::SNOWLOGGING)
            ->toNbt()
            ->getCompoundTag(BlockPaletteKey::COMPONENTS)
            ?->getCompoundTag(BlockComponentId::PRECIPITATION_INTERACTIONS) ?? CompoundTag::create();

        self::assertInstanceOf(StringTag::class, $component->getTag(BlockPaletteKey::PRECIPITATION_BEHAVIOR));
        self::assertSame("snowlogging", $component->getString(BlockPaletteKey::PRECIPITATION_BEHAVIOR));
    }

    public function testBlockPaletteRejectsRepeatedPrecipitationInteractionComponent(): void
    {
        $palette = BlockPalette::fullCube("test:block")
            ->precipitationInteractions(BlockPrecipitationBehavior::NONE);

        $this->expectException(InvalidArgumentException::class);
        $palette->precipitationInteractions(BlockPrecipitationBehavior::SNOWLOGGING);
    }

    public function testBlockPaletteBuildsCapturedDestructionParticleFields(): void
    {
        $component = BlockPalette::fullCube("test:block")
            ->destructionParticles(48, "", BlockParticleTintMethod::NONE)
            ->toNbt()
            ->getCompoundTag(BlockPaletteKey::COMPONENTS)
            ?->getCompoundTag(BlockComponentId::DESTRUCTION_PARTICLES) ?? CompoundTag::create();

        self::assertInstanceOf(IntTag::class, $component->getTag(BlockPaletteKey::PARTICLE_COUNT));
        self::assertInstanceOf(StringTag::class, $component->getTag(BlockPaletteKey::TEXTURE));
        self::assertInstanceOf(StringTag::class, $component->getTag(BlockPaletteKey::TINT_METHOD));
        self::assertSame(48, $component->getInt(BlockPaletteKey::PARTICLE_COUNT));
        self::assertSame("", $component->getString(BlockPaletteKey::TEXTURE));
        self::assertSame("none", $component->getString(BlockPaletteKey::TINT_METHOD));
    }

    public function testBlockPaletteRejectsRepeatedDestructionParticleComponent(): void
    {
        $palette = BlockPalette::fullCube("test:block")
            ->destructionParticles(48, "", BlockParticleTintMethod::NONE);

        $this->expectException(InvalidArgumentException::class);
        $palette->destructionParticles(48, "other", BlockParticleTintMethod::NONE);
    }

    public function testBlockPaletteBuildsCapturedConnectionRule(): void
    {
        $component = BlockPalette::fullCube("test:block")
            ->connectionRule(
                BlockConnectionTarget::NONE,
                BlockConnectionDirection::SOUTH,
                BlockConnectionDirection::NORTH,
                BlockConnectionDirection::EAST,
                BlockConnectionDirection::WEST,
            )
            ->toNbt()
            ->getCompoundTag(BlockPaletteKey::COMPONENTS)
            ?->getCompoundTag(BlockComponentId::CONNECTION_RULE) ?? CompoundTag::create();
        $directions = $component->getListTag(BlockPaletteKey::ENABLED_DIRECTIONS, StringTag::class);

        self::assertSame("none", $component->getString(BlockPaletteKey::ACCEPTS_CONNECTIONS_FROM));
        self::assertNotNull($directions);
        self::assertSame(["south", "north", "east", "west"], $directions->getAllValues());
    }

    public function testBlockPaletteRejectsDuplicateConnectionDirections(): void
    {
        $this->expectException(InvalidArgumentException::class);
        BlockPalette::fullCube("test:block")->connectionRule(
            BlockConnectionTarget::NONE,
            BlockConnectionDirection::NORTH,
            BlockConnectionDirection::NORTH,
        );
    }

    public function testBlockPaletteBuildsCapturedEmptyReplaceableComponent(): void
    {
        $component = BlockPalette::fullCube("test:block")
            ->replaceable()
            ->toNbt()
            ->getCompoundTag(BlockPaletteKey::COMPONENTS)
            ?->getTag(BlockComponentId::REPLACEABLE);

        self::assertInstanceOf(CompoundTag::class, $component);
        self::assertCount(0, $component);
    }

    public function testBlockPaletteRejectsRepeatedReplaceableComponent(): void
    {
        $palette = BlockPalette::fullCube("test:block")->replaceable();

        $this->expectException(InvalidArgumentException::class);
        $palette->replaceable();
    }

    public function testBlockPaletteBuildsCapturedSelectionBox(): void
    {
        $component = BlockPalette::fullCube("test:block")
            ->selectionBox(true, new Vector3(-5.0, 8.0, 1.0), new Vector3(10.0, 3.0, 7.0))
            ->toNbt()
            ->getCompoundTag(BlockPaletteKey::COMPONENTS)
            ?->getCompoundTag(BlockComponentId::SELECTION_BOX);

        self::assertNotNull($component);
        self::assertInstanceOf(ByteTag::class, $component->getTag(BlockPaletteKey::ENABLED));
        self::assertSame(1, $component->getByte(BlockPaletteKey::ENABLED));
        self::assertSame([-5.0, 8.0, 1.0], $component->getListTag(BlockPaletteKey::ORIGIN, FloatTag::class)?->getAllValues());
        self::assertSame([10.0, 3.0, 7.0], $component->getListTag(BlockPaletteKey::SIZE, FloatTag::class)?->getAllValues());
    }

    public function testBlockPaletteRejectsRepeatedSelectionBoxComponent(): void
    {
        $palette = BlockPalette::fullCube("test:block")
            ->selectionBox(true, new Vector3(-5.0, 8.0, 1.0), new Vector3(10.0, 3.0, 7.0));

        $this->expectException(InvalidArgumentException::class);
        $palette->selectionBox(false, new Vector3(0.0, 0.0, 0.0), new Vector3(16.0, 16.0, 16.0));
    }

    public function testBlockPaletteBuildsCapturedCollisionBox(): void
    {
        $component = BlockPalette::fullCube("test:block")
            ->collisionBox(true, new BlockPaletteCollisionBox(
                new Vector3(3.0, 4.0, 9.0),
                new Vector3(13.0, 11.0, 16.0),
            ))
            ->toNbt()
            ->getCompoundTag(BlockPaletteKey::COMPONENTS)
            ?->getCompoundTag(BlockComponentId::COLLISION_BOX);

        self::assertNotNull($component);
        self::assertInstanceOf(ByteTag::class, $component->getTag(BlockPaletteKey::ENABLED));
        self::assertSame(1, $component->getByte(BlockPaletteKey::ENABLED));
        $boxes = $component->getListTag(BlockPaletteKey::BOXES, CompoundTag::class);
        self::assertNotNull($boxes);
        self::assertSame(NBT::TAG_Compound, $boxes->getTagType());
        self::assertCount(1, $boxes);
        $box = $boxes->getValue()[0];
        self::assertInstanceOf(CompoundTag::class, $box);

        foreach ([
            BlockPaletteKey::MIN_X => 3.0,
            BlockPaletteKey::MAX_X => 13.0,
            BlockPaletteKey::MIN_Y => 4.0,
            BlockPaletteKey::MAX_Y => 11.0,
            BlockPaletteKey::MIN_Z => 9.0,
            BlockPaletteKey::MAX_Z => 16.0,
        ] as $key => $value) {
            self::assertInstanceOf(FloatTag::class, $box->getTag($key));
            self::assertSame($value, $box->getFloat($key));
        }
    }

    public function testBlockPaletteBuildsCapturedEmptyCollisionBoxList(): void
    {
        $component = BlockPalette::fullCube("test:block")
            ->collisionBox(false)
            ->toNbt()
            ->getCompoundTag(BlockPaletteKey::COMPONENTS)
            ?->getCompoundTag(BlockComponentId::COLLISION_BOX);

        self::assertNotNull($component);
        self::assertSame(0, $component->getByte(BlockPaletteKey::ENABLED));
        $boxes = $component->getListTag(BlockPaletteKey::BOXES);
        self::assertNotNull($boxes);
        self::assertSame(NBT::TAG_End, $boxes->getTagType());
        self::assertCount(0, $boxes);
    }

    public function testBlockPaletteRejectsRepeatedCollisionBoxComponent(): void
    {
        $palette = BlockPalette::fullCube("test:block")->collisionBox(false);

        $this->expectException(InvalidArgumentException::class);
        $palette->collisionBox(true);
    }

    public function testBlockPaletteCollisionBoxRejectsReversedBounds(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new BlockPaletteCollisionBox(new Vector3(5.0, 0.0, 0.0), new Vector3(4.0, 1.0, 1.0));
    }

    public function testBlockPaletteBuildsCapturedLiquidDetectionRule(): void
    {
        $component = BlockPalette::fullCube("test:block")
            ->liquidDetection(new BlockLiquidDetectionRule(
                canContainLiquid: true,
                liquidType: BlockLiquidType::WATER,
                onLiquidTouches: BlockLiquidTouchBehavior::BLOCKING,
                stopsLiquidFromDirection: false,
                useLiquidClipping: false,
            ))
            ->toNbt()
            ->getCompoundTag(BlockPaletteKey::COMPONENTS)
            ?->getCompoundTag(BlockComponentId::LIQUID_DETECTION);

        self::assertNotNull($component);
        $rules = $component->getListTag(BlockPaletteKey::DETECTION_RULES, CompoundTag::class);
        self::assertNotNull($rules);
        self::assertCount(1, $rules);
        $rule = $rules->getValue()[0];
        self::assertInstanceOf(CompoundTag::class, $rule);

        self::assertInstanceOf(ByteTag::class, $rule->getTag(BlockPaletteKey::CAN_CONTAIN_LIQUID));
        self::assertInstanceOf(StringTag::class, $rule->getTag(BlockPaletteKey::LIQUID_TYPE));
        self::assertInstanceOf(StringTag::class, $rule->getTag(BlockPaletteKey::ON_LIQUID_TOUCHES));
        self::assertInstanceOf(ByteTag::class, $rule->getTag(BlockPaletteKey::STOPS_LIQUID_FROM_DIRECTION));
        self::assertInstanceOf(ByteTag::class, $rule->getTag(BlockPaletteKey::USE_LIQUID_CLIPPING));
        self::assertSame(1, $rule->getByte(BlockPaletteKey::CAN_CONTAIN_LIQUID));
        self::assertSame("water", $rule->getString(BlockPaletteKey::LIQUID_TYPE));
        self::assertSame("blocking", $rule->getString(BlockPaletteKey::ON_LIQUID_TOUCHES));
        self::assertSame(0, $rule->getByte(BlockPaletteKey::STOPS_LIQUID_FROM_DIRECTION));
        self::assertSame(0, $rule->getByte(BlockPaletteKey::USE_LIQUID_CLIPPING));
    }

    public function testBlockPaletteRequiresLiquidDetectionRules(): void
    {
        $this->expectException(InvalidArgumentException::class);
        BlockPalette::fullCube("test:block")->liquidDetection();
    }

    public function testBlockPaletteBuildsCapturedPoppedLiquidDetectionRule(): void
    {
        $rule = BlockPalette::fullCube("test:block")
            ->liquidDetection(new BlockLiquidDetectionRule(
                canContainLiquid: false,
                liquidType: BlockLiquidType::WATER,
                onLiquidTouches: BlockLiquidTouchBehavior::POPPED,
                stopsLiquidFromDirection: false,
                useLiquidClipping: false,
            ))
            ->toNbt()
            ->getCompoundTag(BlockPaletteKey::COMPONENTS)
            ?->getCompoundTag(BlockComponentId::LIQUID_DETECTION)
            ?->getListTag(BlockPaletteKey::DETECTION_RULES, CompoundTag::class)
            ?->getValue()[0] ?? null;

        self::assertInstanceOf(CompoundTag::class, $rule);
        self::assertSame(0, $rule->getByte(BlockPaletteKey::CAN_CONTAIN_LIQUID));
        self::assertSame("popped", $rule->getString(BlockPaletteKey::ON_LIQUID_TOUCHES));
    }

    public function testBlockPaletteRejectsRepeatedSupportShapeComponent(): void
    {
        $palette = BlockPalette::fromNbt(CompoundTag::create()->setTag(
            BlockPaletteKey::COMPONENTS,
            CompoundTag::create()->setTag(
                BlockComponentId::SUPPORT,
                CompoundTag::create()->setString(BlockPaletteKey::SHAPE, BlockSupportShape::STAIR->value),
            ),
        ));

        $this->expectException(InvalidArgumentException::class);
        $palette->supportShape(BlockSupportShape::STAIR);
    }

    public function testBlockPaletteAddsAndClonesGenericComponents(): void
    {
        $value = CompoundTag::create()->setString("value", "before");
        $palette = BlockPalette::fullCube("test:block")->withComponent("example:custom", $value);
        $value->setString("value", "after");

        self::assertSame(
            "before",
            $palette->toNbt()->getCompoundTag(BlockPaletteKey::COMPONENTS)
                ?->getCompoundTag("example:custom")
                ?->getString("value"),
        );
        self::assertNull(BlockPalette::fullCube("test:block")->toNbt()
            ->getCompoundTag(BlockPaletteKey::COMPONENTS)
            ?->getTag("example:custom"));
    }

    public function testBlockPaletteRejectsRepeatedGenericComponents(): void
    {
        $palette = BlockPalette::fullCube("test:block")
            ->withComponent("example:custom", CompoundTag::create());

        $this->expectException(InvalidArgumentException::class);
        $palette->withComponent("example:custom", CompoundTag::create());
    }

    public function testBlockPaletteRejectsInvalidComponentIdentifiers(): void
    {
        $this->expectException(InvalidArgumentException::class);
        BlockPalette::fullCube("test:block")->withComponent("not_namespaced", CompoundTag::create());
    }

    public function testBlockTypeTagSetBuildsNativeBlockTypeInfoTags(): void
    {
        $tags = BlockTypeTagSet::of(BlockTypeTags::DIRT, "example:custom_soil");
        $extendedTags = $tags->with("minecraft:is_pickaxe_item_destructible");
        $typeInfo = new BlockTypeInfo(new BlockBreakInfo(1.0), $extendedTags->toArray());

        self::assertSame([BlockTypeTags::DIRT, "example:custom_soil"], $tags->toArray());
        self::assertSame([
            BlockTypeTags::DIRT,
            "example:custom_soil",
            "minecraft:is_pickaxe_item_destructible",
        ], $typeInfo->getTypeTags());
    }

    public function testBlockTypeTagSetRejectsDuplicateTags(): void
    {
        $this->expectException(InvalidArgumentException::class);
        BlockTypeTagSet::of("example:soil", "example:soil");
    }

    public function testBlockTypeTagSetRejectsInvalidIdentifiers(): void
    {
        $this->expectException(InvalidArgumentException::class);
        BlockTypeTagSet::of("not_namespaced");
    }

    public function testDefinitionsRejectHalfConfiguredSerialization(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new ItemDefinition(
            identifier: "test:item",
            factory: static fn(int $typeId): Item => throw new \LogicException("Not invoked by the definition"),
            serializeData: static fn(Item $item): \pocketmine\data\bedrock\item\SavedItemData => throw new \LogicException("Not invoked"),
        );
    }

    /** @param mixed $properties */
    private function withStatePropertiesUnchecked(mixed $properties): void
    {
        (new ReflectionMethod(BlockPalette::class, "withStateProperties"))->invoke(
            BlockPalette::fullCube("test:block"),
            $properties,
        );
    }

    /** @param mixed $materials */
    private function withMaterialInstancesUnchecked(mixed $materials): void
    {
        (new ReflectionMethod(BlockPalette::class, "withMaterialInstances"))->invoke(
            BlockPalette::fullCube("test:block"),
            $materials,
        );
    }

    /** @param mixed $values */
    private function withLegacyFoodRangeUnchecked(mixed $values): void
    {
        (new ReflectionMethod(LegacyItemComponents::class, "food"))->invoke(
            LegacyItemComponents::create(),
            5,
            0.5,
            false,
            "",
            0,
            "",
            -1,
            $values,
        );
    }
}
