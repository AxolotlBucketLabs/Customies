# Customies examples

Each plugin and resource pack focuses on one public Customies workflow. Install only the pair you want to study. The machine-readable list is in `catalog.json`.

```mermaid
flowchart LR
    Plugin["Example plugin"] -->|registers server IDs and behavior| Server["Customies on Axolotl-MP"]
    Pack["Matching resource pack"] -->|provides client visuals| Client["Bedrock client"]
    Plugin -.->|identifiers must match| Pack
```

## Plugins and packs

- [CustomItems plugin](plugins/CustomItems/README.md) with [CustomItems_RP](packs/CustomItems_RP/README.md). Registers a data-driven item with a 16×16 icon.
- [CustomComponents plugin](plugins/CustomComponents/README.md) with [CustomComponents_RP](packs/CustomComponents_RP/README.md). Adds the Bedrock glint and hand-equipped components to an item.
- [CustomBlocks plugin](plugins/CustomBlocks/README.md) with [CustomBlocks_RP](packs/CustomBlocks_RP/README.md). Registers a full cube block and block item with a sample texture.
- [BlockPermutations plugin](plugins/BlockPermutations/README.md) with [BlockPermutations_RP](packs/BlockPermutations_RP/README.md). Registers a Boolean charged state and six per-face textures.
- [CustomEntities plugin](plugins/CustomEntities/README.md) with [CustomEntities_RP](packs/CustomEntities_RP/README.md). Registers a server entity and adapts Microsoft's sample robot model and wheel animation.
- [CustomTools plugin](plugins/CustomTools/README.md) with [CustomTools_RP](packs/CustomTools_RP/README.md). Implements an Iron Wrench using Axolotl-MP's native pickaxe behavior.
- [CustomWeapons plugin](plugins/CustomWeapons/README.md) with [CustomWeapons_RP](packs/CustomWeapons_RP/README.md). Registers an Amethyst Sword with server-side sword behavior.
- [CustomArmor plugin](plugins/CustomArmor/README.md) with [CustomArmor_RP](packs/CustomArmor_RP/README.md). Registers chest armor with an inventory icon and client armor attachable.
- [CustomFood plugin](plugins/CustomFood/README.md) with [CustomFood_RP](packs/CustomFood_RP/README.md). Registers a food item with a sample icon and server food values.
- [CreativeInventory plugin](plugins/CreativeInventory/README.md) with [CreativeInventory_RP](packs/CreativeInventory_RP/README.md). Adds an item to a named creative group with a client translation.
- [CraftingRecipes plugin](plugins/CraftingRecipes/README.md) with [CraftingRecipes_RP](packs/CraftingRecipes_RP/README.md). Registers a shaped recipe that produces a custom item.
- [SerializationAndPersistence plugin](plugins/SerializationAndPersistence/README.md) with [SerializationAndPersistence_RP](packs/SerializationAndPersistence_RP/README.md). Stores a custom quality value in SavedItemData and restores it during item deserialization.
- [CustomGeometry plugin](plugins/CustomGeometry/README.md) with [CustomGeometry_RP](packs/CustomGeometry_RP/README.md). Maps an item to Microsoft's wrench attachable, 3D geometry, and model texture.

## Build and validate

From the repository root, run:

```powershell
composer run lint:examples
composer run build:examples
composer run test:resource-pack
```

Each pair has a standalone README with installation instructions, source attribution, behavior notes, and validation limits. Real Bedrock client visuals are not verified by static or server loader checks.
