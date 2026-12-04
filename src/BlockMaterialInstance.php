<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use InvalidArgumentException;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\FloatTag;
use pocketmine\nbt\tag\StringTag;

use function is_finite;

/**
 * Builds one material entry from the BedrockData custom block captures.
 * The meaning of packed_bools is intentionally left opaque.
 *
 * @see https://github.com/AxolotlBucketLabs/BedrockData/blob/latest-stable/data/versions/stable/1.26.66.1/registry/Data_Blocks/custom_blocks_nbt/shelf_mushroom.nbt
 */
final readonly class BlockMaterialInstance
{
    private const MIN_PACKED_BOOLS = -128;
    private const MAX_PACKED_BOOLS = 127;

    public function __construct(
        public string $texture,
        public string $renderMethod,
        public ?float $ambientOcclusion = null,
        public ?int $packedBools = null,
        public ?string $tintMethod = null,
    ) {
        if (trim($texture) === "") {
            throw new InvalidArgumentException("Block material texture cannot be empty");
        }
        if (trim($renderMethod) === "") {
            throw new InvalidArgumentException("Block material render method cannot be empty");
        }
        if ($ambientOcclusion !== null && !is_finite($ambientOcclusion)) {
            throw new InvalidArgumentException("Block material ambient occlusion must be finite");
        }
        if ($packedBools !== null && ($packedBools < self::MIN_PACKED_BOOLS || $packedBools > self::MAX_PACKED_BOOLS)) {
            throw new InvalidArgumentException("Block material packed_bools must fit a signed NBT byte");
        }
        if ($tintMethod !== null && trim($tintMethod) === "") {
            throw new InvalidArgumentException("Block material tint method cannot be empty");
        }
    }

    public static function opaque(string $texture): self
    {
        return new self($texture, BlockMaterialRenderMethod::OPAQUE);
    }

    public static function alphaTestSingleSided(string $texture): self
    {
        return new self($texture, BlockMaterialRenderMethod::ALPHA_TEST_SINGLE_SIDED);
    }

    public function toNbt(): CompoundTag
    {
        $tag = CompoundTag::create()
            ->setString(BlockPaletteKey::RENDER_METHOD, $this->renderMethod)
            ->setString(BlockPaletteKey::TEXTURE, $this->texture);
        if ($this->ambientOcclusion !== null) {
            $tag->setTag(BlockPaletteKey::AMBIENT_OCCLUSION, new FloatTag($this->ambientOcclusion));
        }
        if ($this->packedBools !== null) {
            $tag->setTag(BlockPaletteKey::PACKED_BOOLS, new ByteTag($this->packedBools));
        }
        if ($this->tintMethod !== null) {
            $tag->setTag(BlockPaletteKey::TINT_METHOD, new StringTag($this->tintMethod));
        }
        return $tag;
    }
}
