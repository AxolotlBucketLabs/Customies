<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\crafting;

use AxolotlBucketLabs\Customies\Identifier;
use pocketmine\block\Block;
use pocketmine\crafting\ExactRecipeIngredient;
use pocketmine\crafting\MetaWildcardRecipeIngredient;
use pocketmine\crafting\RecipeIngredient;
use pocketmine\crafting\TagWildcardRecipeIngredient;
use pocketmine\item\Item;
use pocketmine\world\format\io\GlobalItemDataHandlers;

final class RecipeIngredientFactory
{
    public static function exact(Item|Block $source): ExactRecipeIngredient
    {
        $item = $source instanceof Block ? $source->asItem() : $source;
        if ($item->hasNamedTag()) {
            throw new \InvalidArgumentException("Exact recipe ingredients cannot require named item NBT because Bedrock recipe descriptors cannot represent it");
        }

        return new ExactRecipeIngredient($item);
    }

    /** Creates an ingredient matched by an Axolotl-MP item tag. */
    public static function byItemTag(string $tag): RecipeIngredient
    {
        Identifier::assertValid($tag, allowVanillaNamespace: true);

        return new TagWildcardRecipeIngredient($tag);
    }

    /**
     * Creates an ingredient matched by item ID, ignoring metadata.
     *
     * Axolotl-MP marks this wildcard matching implementation as an internal compatibility hack.
     */
    public static function metadataWildcard(Item $item): RecipeIngredient
    {
        if ($item->isNull()) {
            throw new \InvalidArgumentException("Metadata wildcard ingredients must use a nonempty item");
        }

        $itemId = GlobalItemDataHandlers::getSerializer()->serializeType($item)->getName();

        return new MetaWildcardRecipeIngredient($itemId);
    }
}
