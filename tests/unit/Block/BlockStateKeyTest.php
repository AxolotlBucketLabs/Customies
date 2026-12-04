<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Block;

use AxolotlBucketLabs\Customies\Internal\BlockStateKey;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\nbt\tag\IntTag;
use PHPUnit\Framework\TestCase;

final class BlockStateKeyTest extends TestCase
{
    public function testKeyIncludesTheBlockNameAndEncodedProperties(): void
    {
        $state = BlockStateData::current("example:lamp", ["example:lit" => new IntTag(1)]);
        $sameState = BlockStateData::current("example:lamp", ["example:lit" => new IntTag(1)]);
        $differentName = BlockStateData::current("example:lantern", ["example:lit" => new IntTag(1)]);
        $differentValue = BlockStateData::current("example:lamp", ["example:lit" => new IntTag(0)]);

        self::assertSame(BlockStateKey::encode($state), BlockStateKey::encode($sameState));
        self::assertNotSame(BlockStateKey::encode($state), BlockStateKey::encode($differentName));
        self::assertNotSame(BlockStateKey::encode($state), BlockStateKey::encode($differentValue));
    }
}
