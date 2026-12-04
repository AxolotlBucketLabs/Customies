<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use InvalidArgumentException;
use pocketmine\math\Vector3;

use function is_finite;

final class BlockPaletteCollisionBox
{
    public readonly float $minX;
    public readonly float $maxX;
    public readonly float $minY;
    public readonly float $maxY;
    public readonly float $minZ;
    public readonly float $maxZ;

    public function __construct(Vector3 $min, Vector3 $max)
    {
        $coordinates = [$min->x, $max->x, $min->y, $max->y, $min->z, $max->z];
        foreach ($coordinates as $coordinate) {
            if (!is_finite((float) $coordinate)) {
                throw new InvalidArgumentException("Block palette collision box coordinates must be finite");
            }
        }
        if ($min->x > $max->x || $min->y > $max->y || $min->z > $max->z) {
            throw new InvalidArgumentException("Block palette collision box minimum cannot exceed its maximum");
        }

        $this->minX = (float) $min->x;
        $this->maxX = (float) $max->x;
        $this->minY = (float) $min->y;
        $this->maxY = (float) $max->y;
        $this->minZ = (float) $min->z;
        $this->maxZ = (float) $max->z;
    }
}
