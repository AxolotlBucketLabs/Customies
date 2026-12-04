<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Crafting;

use AxolotlBucketLabs\Customies\Item\ItemTagId;
use AxolotlBucketLabs\Customies\Crafting\RecipeIngredientFactory;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use pocketmine\crafting\MetaWildcardRecipeIngredient;
use pocketmine\crafting\TagWildcardRecipeIngredient;
use pocketmine\block\VanillaBlocks;
use pocketmine\item\VanillaItems;

final class RecipeIngredientFactoryTest extends TestCase
{
    public function testItemTagIngredientUsesAxolotlTagMatching(): void
    {
        $ingredient = RecipeIngredientFactory::byItemTag(ItemTagId::PLANKS);

        self::assertInstanceOf(TagWildcardRecipeIngredient::class, $ingredient);
        self::assertTrue($ingredient->accepts(VanillaBlocks::OAK_PLANKS()->asItem()));
        self::assertFalse($ingredient->accepts(VanillaBlocks::DIRT()->asItem()));
    }

    public function testItemTagRequiresNamespacedIdentifier(): void
    {
        $this->expectException(InvalidArgumentException::class);
        RecipeIngredientFactory::byItemTag("planks");
    }

    public function testMetadataWildcardMatchesSameItemTypeWithDifferentDamage(): void
    {
        $ingredient = RecipeIngredientFactory::metadataWildcard(VanillaItems::IRON_PICKAXE());
        $damagedPickaxe = VanillaItems::IRON_PICKAXE();
        $damagedPickaxe->setDamage(3);

        self::assertInstanceOf(MetaWildcardRecipeIngredient::class, $ingredient);
        self::assertTrue($ingredient->accepts($damagedPickaxe));
        self::assertFalse($ingredient->accepts(VanillaItems::DIAMOND_PICKAXE()));
    }

    public function testMetadataWildcardRejectsEmptyItem(): void
    {
        $this->expectException(InvalidArgumentException::class);
        RecipeIngredientFactory::metadataWildcard(VanillaItems::AIR());
    }

    public function testExactIngredientRejectsNamedItemNbt(): void
    {
        $item = VanillaItems::STICK();
        $item->setCustomName("Named stick");

        $this->expectException(InvalidArgumentException::class);
        RecipeIngredientFactory::exact($item);
    }
}
