<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Shared;

use AxolotlBucketLabs\Customies\Internal\NonEmptyTypedList;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class ExampleTypedListValue {}

final class NonEmptyTypedListTest extends TestCase
{
    public function testReturnsAListOfTheExpectedType(): void
    {
        $value = new ExampleTypedListValue();

        self::assertSame([$value], NonEmptyTypedList::validate([$value], ExampleTypedListValue::class, "Example states"));
    }

    public function testRejectsAnEmptyList(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Example states must be a nonempty list");

        NonEmptyTypedList::validate([], ExampleTypedListValue::class, "Example states");
    }

    public function testRejectsAnAssociativeArray(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Example states must be a nonempty list");

        NonEmptyTypedList::validate(["first" => new ExampleTypedListValue()], ExampleTypedListValue::class, "Example states");
    }

    public function testReportsTheExpectedTypeForAnInvalidValue(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Example states must contain ExampleTypedListValue values");

        NonEmptyTypedList::validate([new \DateTimeImmutable()], ExampleTypedListValue::class, "Example states");
    }
}
