<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use pocketmine\nbt\tag\CompoundTag;

final class BlockPalette{
	private function __construct(private CompoundTag $data){}

	public static function fullCube(string $textureKey) : self{
		if(trim($textureKey) === ""){
			throw new \InvalidArgumentException("Block texture key cannot be empty");
		}
		return new self(CompoundTag::create()
			->setTag("components", CompoundTag::create()
				->setString("minecraft:geometry", "minecraft:geometry.full_block")
				->setTag("minecraft:material_instances", CompoundTag::create()
					->setTag("*", CompoundTag::create()
						->setString("texture", $textureKey)
						->setString("render_method", "opaque")))));
	}

	public static function fromNbt(CompoundTag $data) : self{
		if($data->getCompoundTag("components") === null){
			throw new \InvalidArgumentException("Block palette data must include a components compound");
		}
		return new self(clone $data);
	}

	public function toNbt() : CompoundTag{
		return clone $this->data;
	}
}
