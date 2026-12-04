<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Crafting;

use AxolotlBucketLabs\Customies\Crafting\PotionContainerChangeRecipeFactory;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use pocketmine\crafting\ExactRecipeIngredient;
use pocketmine\crafting\PotionContainerChangeRecipe;
use pocketmine\item\Potion;
use pocketmine\item\PotionType;
use pocketmine\item\SplashPotion;
use pocketmine\item\VanillaItems;
use pocketmine\world\format\io\GlobalItemDataHandlers;

final class PotionContainerChangeRecipeFactoryTest extends TestCase
{
    public function testCreatesExactContainerChangeRecipeAndPreservesInputState(): void
    {
        $input = VanillaItems::POTION()->setType(PotionType::WATER);
        $ingredient = VanillaItems::GUNPOWDER();
        $output = VanillaItems::SPLASH_POTION();
        $recipe = PotionContainerChangeRecipeFactory::fromItems($input, $ingredient, $output);

        self::assertInstanceOf(PotionContainerChangeRecipe::class, $recipe);
        self::assertSame(GlobalItemDataHandlers::getSerializer()->serializeType($input)->getName(), $recipe->getInputItemId());
        self::assertInstanceOf(ExactRecipeIngredient::class, $recipe->getIngredient());
        self::assertTrue($recipe->getIngredient()->accepts($ingredient));
        self::assertFalse($recipe->getIngredient()->accepts(VanillaItems::SUGAR()));
        self::assertSame(GlobalItemDataHandlers::getSerializer()->serializeType($output)->getName(), $recipe->getOutputItemId());

        $result = $recipe->getResultFor($input);
        self::assertInstanceOf(SplashPotion::class, $result);
        self::assertSame(PotionType::WATER, $result->getType());
    }

    public function testDoesNotMatchAnUnrelatedInputItem(): void
    {
        $recipe = PotionContainerChangeRecipeFactory::fromItems(
            VanillaItems::POTION(),
            VanillaItems::GUNPOWDER(),
            VanillaItems::SPLASH_POTION(),
        );

        self::assertNull($recipe->getResultFor(VanillaItems::GLASS_BOTTLE()));
    }

    public function testRejectsEmptyInput(): void
    {
        $this->expectException(InvalidArgumentException::class);
        PotionContainerChangeRecipeFactory::fromItems(VanillaItems::AIR(), VanillaItems::GUNPOWDER(), VanillaItems::SPLASH_POTION());
    }

    public function testRejectsEmptyIngredient(): void
    {
        $this->expectException(InvalidArgumentException::class);
        PotionContainerChangeRecipeFactory::fromItems(VanillaItems::POTION(), VanillaItems::AIR(), VanillaItems::SPLASH_POTION());
    }

    public function testRejectsEmptyOutput(): void
    {
        $this->expectException(InvalidArgumentException::class);
        PotionContainerChangeRecipeFactory::fromItems(VanillaItems::POTION(), VanillaItems::GUNPOWDER(), VanillaItems::AIR());
    }
}
