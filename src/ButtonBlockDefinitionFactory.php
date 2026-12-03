<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use InvalidArgumentException;
use pocketmine\block\Button;

/**
 * Builds a state schema for Axolotl-MP's native button behavior.
 * The caller supplies the client state order declared by the resource pack.
 */
final class ButtonBlockDefinitionFactory
{
    public const VANILLA_STATE_FACING_DIRECTION = "facing_direction";
    public const VANILLA_STATE_PRESSED = "button_pressed_bit";

    public const FACING_DOWN = AnyFacingStateValue::DOWN;
    public const FACING_UP = AnyFacingStateValue::UP;
    public const FACING_NORTH = AnyFacingStateValue::NORTH;
    public const FACING_SOUTH = AnyFacingStateValue::SOUTH;
    public const FACING_WEST = AnyFacingStateValue::WEST;
    public const FACING_EAST = AnyFacingStateValue::EAST;

    private function __construct() {}

    /**
     * @template TButton of Button
     * @param class-string<TButton> $className
     * @param \Closure(int): TButton $factory
     * @param list<ButtonBlockState> $clientStateOrder
     * @return BlockDefinition<TButton>
     */
    public static function create(
        string $identifier,
        string $facingPropertyName,
        string $pressedPropertyName,
        string $className,
        \Closure $factory,
        BlockPalette $palette,
        array $clientStateOrder,
        ?CreativeInventoryInfo $creativeInfo = null,
    ): BlockDefinition {
        $clientStateOrder = self::validateClientStateOrder($clientStateOrder);

        $schema = BlockStateSchema::create($identifier, $className, $factory)
            ->integer(
                $facingPropertyName,
                [
                    self::FACING_DOWN,
                    self::FACING_UP,
                    self::FACING_NORTH,
                    self::FACING_SOUTH,
                    self::FACING_WEST,
                    self::FACING_EAST,
                ],
                static fn(Button $button): int => AnyFacingStateValue::fromNativeFacing($button->getFacing()),
                static function (Button $button, int $value): void {
                    $button->setFacing(AnyFacingStateValue::toNativeFacing($value));
                },
            )
            ->boolean(
                $pressedPropertyName,
                static fn(Button $button): bool => $button->isPressed(),
                static function (Button $button, bool $pressed): void {
                    $button->setPressed($pressed);
                },
            )
            ->clientStateOrder(array_map(
                static fn(ButtonBlockState $state): array => [
                    $facingPropertyName => AnyFacingStateValue::fromNativeFacing($state->facing),
                    $pressedPropertyName => $state->pressed,
                ],
                $clientStateOrder,
            ));

        return $schema->definition($palette, $creativeInfo);
    }

    /**
     * @return non-empty-list<ButtonBlockState>
     */
    private static function validateClientStateOrder(mixed $clientStateOrder): array
    {
        if (!is_array($clientStateOrder) || !array_is_list($clientStateOrder) || count($clientStateOrder) !== 12) {
            throw new InvalidArgumentException("Button client state order must contain all 12 facing and pressed combinations");
        }

        $validated = [];
        $states = [];
        foreach ($clientStateOrder as $state) {
            if (!$state instanceof ButtonBlockState) {
                throw new InvalidArgumentException("Button client state order must contain ButtonBlockState values");
            }
            $key = $state->facing . ":" . (int) $state->pressed;
            if (isset($states[$key])) {
                throw new InvalidArgumentException("Button client state order must contain each combination exactly once");
            }
            $states[$key] = true;
            $validated[] = $state;
        }

        return $validated;
    }
}
