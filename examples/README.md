# Customies examples

Each example is a standalone plugin and, when needed, a matching resource pack. Install only the example you want to study. See [`catalog.json`](catalog.json) for the machine-readable list.

```mermaid
flowchart LR
    Plugin["Example plugin"] -->|registers identifiers and server behavior| Server["Customies on Axolotl-MP"]
    Pack["Matching resource pack"] -->|provides client visuals| Client["Bedrock client"]
    Plugin -.->|identifiers must match| Pack
```

## Examples

| Capability | Plugin | Resource pack | Demonstrates |
| --- | --- | --- | --- |
| Items | [CustomItems](plugins/CustomItems/README.md) | [CustomItems_RP](packs/CustomItems_RP/README.md) | Data-driven item ID and icon. |
| Legacy items | [LegacyItem](plugins/LegacyItem/README.md) | None | Legacy item version and typed legacy fields. |
| Components | [CustomComponents](plugins/CustomComponents/README.md) | [CustomComponents_RP](packs/CustomComponents_RP/README.md) | Glint and hand-equipped item components. |
| Blocks | [CustomBlocks](plugins/CustomBlocks/README.md) | [CustomBlocks_RP](packs/CustomBlocks_RP/README.md) | Full-cube block, block item, and texture. |
| Block states | [BlockPermutations](plugins/BlockPermutations/README.md) | [BlockPermutations_RP](packs/BlockPermutations_RP/README.md) | Boolean state serialization and client state order. |
| Pillar blocks | [PillarBlock](plugins/PillarBlock/README.md) | [PillarBlock_RP](packs/PillarBlock_RP/README.md) | Native pillar axis placement and typed client state mapping. |
| Slab blocks | [SlabBlock](plugins/SlabBlock/README.md) | [SlabBlock_RP](packs/SlabBlock_RP/README.md) | Native slab placement, merging, and bottom, top, and double client geometry. |
| Fence blocks | [FenceBlock](plugins/FenceBlock/README.md) | [FenceBlock_RP](packs/FenceBlock_RP/README.md) | Native fence connections mapped to all 16 client geometry states. |
| Wall blocks | [WallBlock](plugins/WallBlock/README.md) | [WallBlock_RP](packs/WallBlock_RP/README.md) | Native wall states mapped to 16 short-connection geometry variants. |
| Hopper blocks | [HopperBlock](plugins/HopperBlock/README.md) | [HopperBlock_RP](packs/HopperBlock_RP/README.md) | Native hopper state and openable tile inventory, without item transfer. |
| Glass pane blocks | [GlassPaneBlock](plugins/GlassPaneBlock/README.md) | [GlassPaneBlock_RP](packs/GlassPaneBlock_RP/README.md) | Native thin-block connections mapped to 16 alpha-tested geometry states. |
| Stair blocks | [StairBlock](plugins/StairBlock/README.md) | [StairBlock_RP](packs/StairBlock_RP/README.md) | Native stair placement, corner updates, and 40 client geometry states. |
| Door blocks | [DoorBlock](plugins/DoorBlock/README.md) | [DoorBlock_RP](packs/DoorBlock_RP/README.md) | Native two-half doors with 32 state permutations and 16 geometry variants. |
| Trapdoor blocks | [TrapdoorBlock](plugins/TrapdoorBlock/README.md) | [TrapdoorBlock_RP](packs/TrapdoorBlock_RP/README.md) | Native trapdoor placement and 16 facing, half, and open geometry states. |
| Ladder blocks | [LadderBlock](plugins/LadderBlock/README.md) | [LadderBlock_RP](packs/LadderBlock_RP/README.md) | Native support and climbing with four directional geometry variants. |
| Button blocks | [ButtonBlock](plugins/ButtonBlock/README.md) | [ButtonBlock_RP](packs/ButtonBlock_RP/README.md) | Native redstone timing with 12 facing and pressed geometry states. |
| Lever blocks | [LeverBlock](plugins/LeverBlock/README.md) | [LeverBlock_RP](packs/LeverBlock_RP/README.md) | Native redstone state with 16 facing and activation geometry states. |
| Fence gates | [FenceGateBlock](plugins/FenceGateBlock/README.md) | [FenceGateBlock_RP](packs/FenceGateBlock_RP/README.md) | Native gate behavior with 16 facing, open, and in-wall permutations. |
| Lantern blocks | [LanternBlock](plugins/LanternBlock/README.md) | [LanternBlock_RP](packs/LanternBlock_RP/README.md) | Native floor and hanging states with conditional client geometry. |
| Furnace blocks | [FurnaceBlock](plugins/FurnaceBlock/README.md) | [FurnaceBlock_RP](packs/FurnaceBlock_RP/README.md) | Native furnace tile binding with typed facing and lit states. |
| Crop blocks | [CropBlock](plugins/CropBlock/README.md) | [CropBlock_RP](packs/CropBlock_RP/README.md) | Native crop growth, age state mapping, and captured material permutations. |
| Nether wart | [NetherWartBlock](plugins/NetherWartBlock/README.md) | [NetherWartBlock_RP](packs/NetherWartBlock_RP/README.md) | Generic ageable factory with native support, growth, and mature drops. |
| Flower blocks | [FlowerBlock](plugins/FlowerBlock/README.md) | [FlowerBlock_RP](packs/FlowerBlock_RP/README.md) | Native flowable flower behavior with a custom cutout model and texture. |
| Grass path | [GrassPathBlock](plugins/GrassPathBlock/README.md) | [GrassPathBlock_RP](packs/GrassPathBlock_RP/README.md) | Native lowered collision shape, support, dirt drops, and conversion behavior. |
| Sapling blocks | [SaplingBlock](plugins/SaplingBlock/README.md) | [SaplingBlock_RP](packs/SaplingBlock_RP/README.md) | Native readiness, fertilizer growth, and a conditional cutout material. |
| Leaves blocks | [LeavesBlock](plugins/LeavesBlock/README.md) | [LeavesBlock_RP](packs/LeavesBlock_RP/README.md) | Native persistent and decay flags with alpha-tested foliage. |
| Lightable blocks | [LightableBlock](plugins/LightableBlock/README.md) | None | Native redstone lamp behavior and typed lit-state serialization. |
| Entities | [CustomEntities](plugins/CustomEntities/README.md) | [CustomEntities_RP](packs/CustomEntities_RP/README.md) | Server entity, spawn egg factory, and client model. |
| Tools | [CustomTools](plugins/CustomTools/README.md) | [CustomTools_RP](packs/CustomTools_RP/README.md) | Native pickaxe behavior and durability. |
| Weapons | [CustomWeapons](plugins/CustomWeapons/README.md) | [CustomWeapons_RP](packs/CustomWeapons_RP/README.md) | Native sword behavior and durability. |
| Armor | [CustomArmor](plugins/CustomArmor/README.md) | [CustomArmor_RP](packs/CustomArmor_RP/README.md) | Native armor behavior and client attachable. |
| Food | [CustomFood](plugins/CustomFood/README.md) | [CustomFood_RP](packs/CustomFood_RP/README.md) | Server food values and the vanilla Miscellaneous Foods group. |
| Creative inventory | [CreativeInventory](plugins/CreativeInventory/README.md) | [CreativeInventory_RP](packs/CreativeInventory_RP/README.md) | Custom group, explicit icon, and shared item/block registration. |
| Recipes | [CraftingRecipes](plugins/CraftingRecipes/README.md) | [CraftingRecipes_RP](packs/CraftingRecipes_RP/README.md) | Shaped and shapeless recipes with exact-item and item-tag ingredients. |
| Persistence | [SerializationAndPersistence](plugins/SerializationAndPersistence/README.md) | [SerializationAndPersistence_RP](packs/SerializationAndPersistence_RP/README.md) | Custom item data serialization. |
| Geometry | [CustomGeometry](plugins/CustomGeometry/README.md) | [CustomGeometry_RP](packs/CustomGeometry_RP/README.md) | Item attachable and 3D model. |

## Build an example

Follow the [example build guide](../docs/guides/examples.md). Each plugin and pack README gives focused installation steps and feature details.
