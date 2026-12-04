<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Shared;

use AxolotlBucketLabs\Customies\Identifier;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class IdentifierTest extends TestCase
{
    public function testAcceptsNamespacedIdentifiers(): void
    {
        foreach (["example:item", "example:sub/item", "a.b-c_1:path.name-2"] as $identifier) {
            Identifier::assertValid($identifier);
            self::addToAssertionCount(1);
        }
    }

    public function testCanExplicitlyAllowTheVanillaNamespace(): void
    {
        Identifier::assertValid("minecraft:stone", true);
        self::addToAssertionCount(1);
    }

    public function testRejectsInvalidIdentifiers(): void
    {
        foreach (["", "item", ":item", "example:", "Example:item", "minecraft:stone", "example:two//parts", "example:space name"] as $identifier) {
            try {
                Identifier::assertValid($identifier);
            } catch (InvalidArgumentException) {
                self::addToAssertionCount(1);
                continue;
            }

            self::fail("Expected $identifier to be rejected");
        }
    }
}
