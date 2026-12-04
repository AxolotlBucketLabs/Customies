<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Unit;

use AxolotlBucketLabs\Customies\internal\ItemResultValidator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use pocketmine\item\VanillaItems;
use UnexpectedValueException;

final class ItemResultValidatorTest extends TestCase
{
    public function testFactoryResultAcceptsTheAssignedItemType(): void
    {
        $item = VanillaItems::STICK();

        self::assertSame($item, ItemResultValidator::assertFactoryResult($item, $item->getTypeId()));
    }

    public function testFactoryResultRejectsValuesThatAreNotItems(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Item factory must return an Item using the assigned type ID");

        ItemResultValidator::assertFactoryResult(new \stdClass(), 1);
    }

    public function testRoundTripResultRejectsTheWrongItemClass(): void
    {
        $item = VanillaItems::STICK();
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Custom item deserializer must restore the registered item class and type ID");

        ItemResultValidator::assertRoundTripResult($item, $item->getTypeId(), \DateTimeImmutable::class);
    }

    public function testRuntimeDeserializerResultReportsAnUnexpectedValue(): void
    {
        $item = VanillaItems::STICK();
        $this->expectException(UnexpectedValueException::class);
        $this->expectExceptionMessage("Custom item deserializer must return the registered item class and type ID");

        ItemResultValidator::assertRuntimeDeserializerResult($item, $item->getTypeId(), \DateTimeImmutable::class);
    }
}
