<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Block;

use AxolotlBucketLabs\Customies\Internal\BlockResultValidator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use pocketmine\block\VanillaBlocks;
use UnexpectedValueException;

final class BlockResultValidatorTest extends TestCase
{
    public function testFactoryResultAcceptsTheAssignedBlockType(): void
    {
        $block = VanillaBlocks::STONE();

        self::assertSame($block, BlockResultValidator::assertFactoryResult($block, $block->getTypeId()));
    }

    public function testFactoryResultRejectsValuesThatAreNotBlocks(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Block factory must return a Block using the assigned type ID");

        BlockResultValidator::assertFactoryResult(new \stdClass(), 1);
    }

    public function testStateDeserializerResultRejectsTheWrongBlockTypeId(): void
    {
        $block = VanillaBlocks::STONE();
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Block state deserializer must return the registered block type");

        BlockResultValidator::assertStateDeserializerResult($block, $block->getTypeId() + 1);
    }

    public function testWorkerFactoryResultReportsUnexpectedValues(): void
    {
        $this->expectException(UnexpectedValueException::class);
        $this->expectExceptionMessage("Worker block factory for test:worker returned an invalid block");

        BlockResultValidator::assertWorkerFactoryResult(new \stdClass(), 1, "test:worker");
    }

    public function testWorkerDeserializerResultReportsUnexpectedValues(): void
    {
        $block = VanillaBlocks::STONE();
        $this->expectException(UnexpectedValueException::class);
        $this->expectExceptionMessage("Worker block deserializer for test:worker returned an invalid block");

        BlockResultValidator::assertWorkerDeserializerResult($block, $block->getTypeId() + 1, "test:worker");
    }
}
