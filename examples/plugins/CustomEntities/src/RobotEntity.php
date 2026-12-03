<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomEntities;

use pocketmine\entity\Entity;
use pocketmine\entity\EntityDataHelper;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Location;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\world\World;

final class RobotEntity extends Entity
{
    private const SAVE_KEY_SERIAL = "CustomiesRobotSerial";

    public const SAMPLE_SERIAL = "sample-robot";

    public function __construct(Location $location, ?CompoundTag $nbt = null, private string $serial = self::SAMPLE_SERIAL)
    {
        parent::__construct($location, $nbt);
        $this->setNameTag("Robot " . $this->serial);
        $this->setNameTagVisible();
    }

    public static function getNetworkTypeId(): string
    {
        return EntityExampleContent::ENTITY_ID;
    }

    public static function fromSavedData(World $world, CompoundTag $nbt): self
    {
        return new self(
            EntityDataHelper::parseLocation($nbt, $world),
            $nbt,
            $nbt->getString(self::SAVE_KEY_SERIAL, self::SAMPLE_SERIAL),
        );
    }

    public function saveNBT(): CompoundTag
    {
        return parent::saveNBT()->setString(self::SAVE_KEY_SERIAL, $this->serial);
    }

    protected function getInitialSizeInfo(): EntitySizeInfo
    {
        return new EntitySizeInfo(1.7, 0.9);
    }

    protected function getInitialDragMultiplier(): float
    {
        return 0.0;
    }

    protected function getInitialGravity(): float
    {
        return 0.0;
    }
}
