<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Entity;

use AxolotlBucketLabs\Customies\Internal\EntityResultValidator;
use PHPUnit\Framework\TestCase;
use pocketmine\entity\Entity;

final class EntityResultValidatorTest extends TestCase
{
    public function testRejectsFactoryOutputThatIsNotAnEntity(): void
    {
        $this->expectException(\UnexpectedValueException::class);
        $this->expectExceptionMessage("Entity factory for " . Entity::class . " must return that exact entity class");

        EntityResultValidator::assertEntity("not an entity", Entity::class);
    }
}
