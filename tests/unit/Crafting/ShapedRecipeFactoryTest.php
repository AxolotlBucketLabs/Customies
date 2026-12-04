<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Crafting;

use AxolotlBucketLabs\Customies\Crafting\ShapedRecipeFactory;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use pocketmine\crafting\CraftingGrid;
use pocketmine\crafting\ExactRecipeIngredient;
use pocketmine\crafting\ShapedRecipe;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;
use pocketmine\block\VanillaBlocks;
use InvalidArgumentException;

final class ShapedRecipeFactoryTest extends TestCase
{
    public function testConvertsItemsBlocksAndNativeIngredientsAndTrimsAirBorders(): void
    {
        $nativeIngredient = new ExactRecipeIngredient(VanillaItems::EMERALD());
        $recipe = ShapedRecipeFactory::fromGrid([
            [VanillaItems::AIR(), VanillaBlocks::STONE(), null],
            [VanillaBlocks::AIR(), null, VanillaItems::AIR()],
            [null, $nativeIngredient, VanillaItems::AIR()],
        ], [VanillaItems::DIAMOND()]);

        self::assertInstanceOf(ShapedRecipe::class, $recipe);
        self::assertSame(1, $recipe->getWidth());
        self::assertSame(3, $recipe->getHeight());
        $blockIngredient = $recipe->getIngredient(0, 0);
        self::assertInstanceOf(ExactRecipeIngredient::class, $blockIngredient);
        self::assertSame(VanillaBlocks::STONE()->asItem()->getTypeId(), $blockIngredient->getItem()->getTypeId());
        self::assertNull($recipe->getIngredient(0, 1));
        self::assertTrue($recipe->getIngredient(0, 2)?->accepts(VanillaItems::EMERALD()) ?? false);
    }

    public function testCreatesRecipeFromPatternAndTrimsEmptyBorders(): void
    {
        $recipe = ShapedRecipeFactory::fromPattern(
            [" A ", " S ", " S "],
            [
                "A" => VanillaItems::AMETHYST_SHARD(),
                "S" => VanillaItems::STICK(),
            ],
            [VanillaItems::DIAMOND()],
        );

        self::assertSame(1, $recipe->getWidth());
        self::assertSame(3, $recipe->getHeight());
        self::assertTrue($recipe->matchesCraftingGrid($this->craftingGrid([
            1 => VanillaItems::AMETHYST_SHARD(),
            4 => VanillaItems::STICK(),
            7 => VanillaItems::STICK(),
        ])));
    }

    public function testPatternTrimsEmptyOuterRows(): void
    {
        $recipe = ShapedRecipeFactory::fromPattern(
            ["   ", " A ", "   "],
            ["A" => VanillaItems::STICK()],
            [VanillaItems::DIAMOND()],
        );

        self::assertSame(["A"], $recipe->getShape());
    }

    public function testPatternRejectsMissingAndUnusedSymbols(): void
    {
        try {
            ShapedRecipeFactory::fromPattern(["AB"], ["A" => VanillaItems::STICK()], [VanillaItems::DIAMOND()]);
            self::fail("Expected missing ingredient symbol to be rejected");
        } catch (InvalidArgumentException $exception) {
            self::assertStringContainsString("has no ingredient mapping", $exception->getMessage());
        }

        try {
            ShapedRecipeFactory::fromPattern(["A "], [
                "A" => VanillaItems::STICK(),
                "B" => VanillaItems::IRON_INGOT(),
            ], [VanillaItems::DIAMOND()]);
            self::fail("Expected unused ingredient symbol to be rejected");
        } catch (InvalidArgumentException $exception) {
            self::assertStringContainsString("does not appear in the pattern", $exception->getMessage());
        }
    }

    public function testPatternUsesSpacesForEmptyCellsInsteadOfAirSymbols(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Shaped recipe symbols cannot use air as an ingredient. Use a space for an empty slot in the pattern.");
        ShapedRecipeFactory::fromPattern(["A"], ["A" => VanillaItems::AIR()], [VanillaItems::DIAMOND()]);
    }

    public function testPreservesNativeMatchingAndMirroringSemantics(): void
    {
        $recipe = ShapedRecipeFactory::fromGrid([
            [VanillaItems::COPPER_INGOT(), VanillaItems::COPPER_INGOT(), VanillaItems::AIR()],
            [VanillaItems::STICK(), VanillaItems::COPPER_INGOT(), VanillaItems::AIR()],
            [VanillaItems::STICK(), null, VanillaItems::AIR()],
        ], [VanillaItems::IRON_PICKAXE()]);

        $directGrid = $this->craftingGrid([
            0 => VanillaItems::COPPER_INGOT(),
            1 => VanillaItems::COPPER_INGOT(),
            3 => VanillaItems::STICK(),
            4 => VanillaItems::COPPER_INGOT(),
            6 => VanillaItems::STICK(),
        ]);
        $mirroredGrid = $this->craftingGrid([
            0 => VanillaItems::COPPER_INGOT(),
            1 => VanillaItems::COPPER_INGOT(),
            3 => VanillaItems::COPPER_INGOT(),
            4 => VanillaItems::STICK(),
            7 => VanillaItems::STICK(),
        ]);

        self::assertTrue($recipe->matchesCraftingGrid($directGrid));
        self::assertTrue($recipe->matchesCraftingGrid($mirroredGrid));
    }

    public function testFullThreeByThreeGridTrimsBordersAndKeepsPlacementFlexible(): void
    {
        $recipe = ShapedRecipeFactory::fromGrid([
            [VanillaItems::AIR(), VanillaItems::AIR(), VanillaItems::AIR()],
            [VanillaItems::AIR(), VanillaItems::STICK(), VanillaItems::AIR()],
            [VanillaItems::AIR(), VanillaItems::IRON_INGOT(), VanillaItems::AIR()],
        ], [VanillaItems::DIAMOND()]);

        self::assertSame(1, $recipe->getWidth());
        self::assertSame(2, $recipe->getHeight());
        self::assertTrue($recipe->matchesCraftingGrid($this->craftingGrid([
            1 => VanillaItems::STICK(),
            4 => VanillaItems::IRON_INGOT(),
        ])));
        self::assertTrue($recipe->matchesCraftingGrid($this->craftingGrid([
            4 => VanillaItems::STICK(),
            7 => VanillaItems::IRON_INGOT(),
        ])));
    }

    public function testRejectsRaggedAndEmptyIngredientGrids(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ShapedRecipeFactory::fromGrid([
            [VanillaItems::STICK()],
            [VanillaItems::STICK(), VanillaItems::STICK()],
        ], [VanillaItems::DIAMOND()]);
    }

    public function testRejectsGridsWithoutIngredients(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ShapedRecipeFactory::fromGrid([
            [VanillaItems::AIR(), VanillaItems::AIR(), VanillaItems::AIR()],
            [VanillaItems::AIR(), VanillaItems::AIR(), VanillaItems::AIR()],
            [VanillaItems::AIR(), VanillaItems::AIR(), VanillaItems::AIR()],
        ], [VanillaItems::DIAMOND()]);
    }

    public function testRejectsEmptyResults(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ShapedRecipeFactory::fromGrid([[VanillaItems::STICK()]], []);
    }

    public function testRejectsEmptyResultItems(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ShapedRecipeFactory::fromGrid([[VanillaItems::STICK()]], [VanillaItems::AIR()]);
    }

    public function testRejectsSparsePatternRows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->invokeFactory("fromPattern", [[1 => "A"], ["A" => VanillaItems::STICK()], [VanillaItems::DIAMOND()]]);
    }

    public function testRejectsSparseGridRows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->invokeFactory("fromGrid", [[[1 => VanillaItems::STICK()]], [VanillaItems::DIAMOND()]]);
    }

    public function testRejectsSparseGrid(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->invokeFactory("fromGrid", [[1 => [VanillaItems::STICK()]], [VanillaItems::DIAMOND()]]);
    }

    public function testRejectsNonItemResults(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->invokeFactory("fromGrid", [[[VanillaItems::STICK()]], ["not-an-item"]]);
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
        return (new ReflectionMethod(ShapedRecipeFactory::class, $method))->invokeArgs(null, $arguments);
    }
}
