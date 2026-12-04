<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Crafting;

use AxolotlBucketLabs\Customies\Crafting\PotionTypeRecipeFactory;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use pocketmine\crafting\ExactRecipeIngredient;
use pocketmine\crafting\PotionTypeRecipe;
use pocketmine\item\VanillaItems;

final class PotionTypeRecipeFactoryTest extends TestCase
{
    public function testCreatesExactNativePotionRecipe(): void
    {
        $input = VanillaItems::POTION();
        $ingredient = VanillaItems::GLOWSTONE_DUST();
        $output = VanillaItems::DIAMOND();
        $recipe = PotionTypeRecipeFactory::fromItems($input, $ingredient, $output);

        self::assertInstanceOf(PotionTypeRecipe::class, $recipe);
        self::assertInstanceOf(ExactRecipeIngredient::class, $recipe->getInput());
        self::assertInstanceOf(ExactRecipeIngredient::class, $recipe->getIngredient());
        self::assertTrue($recipe->getInput()->accepts($input));
        self::assertTrue($recipe->getIngredient()->accepts($ingredient));
        self::assertSame($output->getTypeId(), $recipe->getResultFor($input)?->getTypeId());
    }

    public function testRejectsEmptyInput(): void
    {
        $this->expectException(InvalidArgumentException::class);
        PotionTypeRecipeFactory::fromItems(VanillaItems::AIR(), VanillaItems::GLOWSTONE_DUST(), VanillaItems::DIAMOND());
    }

    public function testRejectsEmptyIngredient(): void
    {
        $this->expectException(InvalidArgumentException::class);
        PotionTypeRecipeFactory::fromItems(VanillaItems::POTION(), VanillaItems::AIR(), VanillaItems::DIAMOND());
    }

    public function testRejectsEmptyOutput(): void
    {
        $this->expectException(InvalidArgumentException::class);
        PotionTypeRecipeFactory::fromItems(VanillaItems::POTION(), VanillaItems::GLOWSTONE_DUST(), VanillaItems::AIR());
    }
}
