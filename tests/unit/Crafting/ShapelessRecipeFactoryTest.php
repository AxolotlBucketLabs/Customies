<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Crafting;

use AxolotlBucketLabs\Customies\Crafting\ShapelessRecipeFactory;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use pocketmine\block\VanillaBlocks;
use pocketmine\crafting\CraftingGrid;
use pocketmine\crafting\ExactRecipeIngredient;
use pocketmine\crafting\ShapelessRecipe;
use pocketmine\crafting\ShapelessRecipeType;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

final class ShapelessRecipeFactoryTest extends TestCase
{
    public function testConvertsItemsAndBlocksAndPreservesNativeIngredients(): void
    {
        $nativeIngredient = new ExactRecipeIngredient(VanillaItems::EMERALD());
        $recipe = ShapelessRecipeFactory::fromIngredients(
            [VanillaItems::STICK(), VanillaBlocks::STONE(), $nativeIngredient],
            [VanillaItems::DIAMOND()],
        );

        self::assertInstanceOf(ShapelessRecipe::class, $recipe);
        self::assertSame(ShapelessRecipeType::CRAFTING, $recipe->getType());
        self::assertSame(3, $recipe->getIngredientCount());
        $ingredients = $recipe->getIngredientList();
        self::assertInstanceOf(ExactRecipeIngredient::class, $ingredients[0] ?? null);
        $blockIngredient = $ingredients[1] ?? null;
        self::assertInstanceOf(ExactRecipeIngredient::class, $blockIngredient);
        self::assertSame(VanillaBlocks::STONE()->asItem()->getTypeId(), $blockIngredient->getItem()->getTypeId());
        self::assertSame($nativeIngredient, $ingredients[2] ?? null);
        self::assertTrue($recipe->matchesCraftingGrid($this->craftingGrid([
            1 => VanillaItems::EMERALD(),
            4 => VanillaBlocks::STONE()->asItem(),
            7 => VanillaItems::STICK(),
        ])));
    }

    public function testPreservesNativeRecipeType(): void
    {
        $recipe = ShapelessRecipeFactory::fromIngredients(
            [VanillaItems::IRON_INGOT()],
            [VanillaItems::IRON_NUGGET()],
            ShapelessRecipeType::STONECUTTER,
        );

        self::assertSame(ShapelessRecipeType::STONECUTTER, $recipe->getType());
    }

    public function testRejectsEmptyIngredientList(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ShapelessRecipeFactory::fromIngredients([], [VanillaItems::DIAMOND()]);
    }

    public function testRejectsMoreThanNineIngredients(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ShapelessRecipeFactory::fromIngredients(
            array_fill(0, 10, VanillaItems::STICK()),
            [VanillaItems::DIAMOND()],
        );
    }

    public function testRejectsAirIngredient(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ShapelessRecipeFactory::fromIngredients([VanillaItems::AIR()], [VanillaItems::DIAMOND()]);
    }

    public function testRejectsMultiCountIngredient(): void
    {
        $stackedIngredient = VanillaItems::STICK();
        $stackedIngredient->setCount(2);

        $this->expectException(InvalidArgumentException::class);
        ShapelessRecipeFactory::fromIngredients([$stackedIngredient], [VanillaItems::DIAMOND()]);
    }

    public function testRejectsEmptyResults(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ShapelessRecipeFactory::fromIngredients([VanillaItems::STICK()], []);
    }

    public function testRejectsSparseResults(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->invokeFactory("fromIngredients", [[VanillaItems::STICK()], [1 => VanillaItems::DIAMOND()]]);
    }

    public function testRejectsNonItemResults(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->invokeFactory("fromIngredients", [[VanillaItems::STICK()], ["not-an-item"]]);
    }

    /** @param array<int, Item> $itemsBySlot */
    private function craftingGrid(array $itemsBySlot): CraftingGrid
    {
        $grid = new class (CraftingGrid::SIZE_BIG) extends CraftingGrid {};
        foreach ($itemsBySlot as $slot => $item) {
            $grid->setItem($slot, $item);
        }
        return $grid;
    }

    /** @param list<mixed> $arguments */
    private function invokeFactory(string $method, array $arguments): mixed
    {
        return (new ReflectionMethod(ShapelessRecipeFactory::class, $method))->invokeArgs(null, $arguments);
    }
}
