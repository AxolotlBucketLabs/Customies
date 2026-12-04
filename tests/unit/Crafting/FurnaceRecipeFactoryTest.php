<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Crafting;

use AxolotlBucketLabs\Customies\Crafting\FurnaceRecipeFactory;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use pocketmine\block\VanillaBlocks;
use pocketmine\crafting\ExactRecipeIngredient;
use pocketmine\crafting\FurnaceRecipe;
use pocketmine\item\VanillaItems;

final class FurnaceRecipeFactoryTest extends TestCase
{
    public function testConvertsItemsAndBlocksAndPreservesNativeIngredients(): void
    {
        $itemRecipe = FurnaceRecipeFactory::fromIngredient(VanillaItems::RAW_IRON(), VanillaItems::IRON_INGOT());
        self::assertInstanceOf(FurnaceRecipe::class, $itemRecipe);
        self::assertTrue($itemRecipe->getInput()->accepts(VanillaItems::RAW_IRON()));
        self::assertSame(VanillaItems::IRON_INGOT()->getTypeId(), $itemRecipe->getResult()->getTypeId());

        $blockRecipe = FurnaceRecipeFactory::fromIngredient(VanillaBlocks::SAND(), VanillaItems::EMERALD());
        self::assertTrue($blockRecipe->getInput()->accepts(VanillaBlocks::SAND()->asItem()));

        $nativeIngredient = new ExactRecipeIngredient(VanillaItems::RAW_GOLD());
        $nativeRecipe = FurnaceRecipeFactory::fromIngredient($nativeIngredient, VanillaItems::GOLD_INGOT());
        self::assertSame($nativeIngredient, $nativeRecipe->getInput());
    }

    public function testRejectsEmptyItemIngredient(): void
    {
        $this->expectException(InvalidArgumentException::class);
        FurnaceRecipeFactory::fromIngredient(VanillaItems::AIR(), VanillaItems::IRON_INGOT());
    }

    public function testRejectsEmptyBlockIngredient(): void
    {
        $this->expectException(InvalidArgumentException::class);
        FurnaceRecipeFactory::fromIngredient(VanillaBlocks::AIR(), VanillaItems::IRON_INGOT());
    }

    public function testRejectsEmptyResult(): void
    {
        $this->expectException(InvalidArgumentException::class);
        FurnaceRecipeFactory::fromIngredient(VanillaItems::RAW_IRON(), VanillaItems::AIR());
    }
}
