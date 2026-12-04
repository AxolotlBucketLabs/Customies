<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests;

use AxolotlBucketLabs\Customies\internal\NonEmptyTypedList;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use stdClass;

final class NonEmptyTypedListTest extends TestCase
{
    public function testReturnsAListOfTheExpectedType(): void
    {
        $value = new stdClass();

        self::assertSame([$value], NonEmptyTypedList::validate([$value], stdClass::class, "Example states"));
    }

    public function testRejectsAnEmptyList(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Example states must be a nonempty list");

        NonEmptyTypedList::validate([], stdClass::class, "Example states");
    }

    public function testRejectsAnAssociativeArray(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Example states must be a nonempty list");

        NonEmptyTypedList::validate(["first" => new stdClass()], stdClass::class, "Example states");
    }

    public function testReportsTheExpectedTypeForAnInvalidValue(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Example states must contain stdClass values");

        NonEmptyTypedList::validate([new \DateTimeImmutable()], stdClass::class, "Example states");
    }
}
