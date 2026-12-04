# Supported capabilities

This page describes Customies' server API and client data boundaries. Bedrock Add-On features are not automatically available through network packets.

## Requirements

- Official Axolotl-MP stable at the revision pinned by the [build workflow](../../.github/workflows/build.yml).
- PHP 8.4.
- Bedrock integration target 1.26.60, protocol 2225.

Customies uses the official server's public APIs and guarded adapters for private registration structures that do not have public extension points. The adapters check property types and fail with an explicit compatibility error if server internals change. Do not substitute a modified server build.

## API support

| Capability | Customies behavior | Consumer requirements and limits |
| --- | --- | --- |
| Custom items | Registers namespaced IDs, item factories, parsers, serializers, and optional component data. | Axolotl-MP assigns numeric IDs. Keep identifiers stable for saved data. Typed helpers cover selected fields. Extension methods accept raw NBT and validate the outer shape, not every component schema. |
| Item components | Builds data-driven item payloads through typed helpers and provides raw component and item-property escape hatches. | Component data enables the `data_driven_items` experiment in startup settings. Add-On JSON is not a network schema. Client components do not implement server gameplay. A protocol 2225 ItemRegistry capture contained only `protection` and `slot` in the custom armor's `minecraft:wearable` compound. It does not prove how clients treat guessed fields. |
| Legacy items | Builds a typed legacy item payload and registers it through the native item packet path. | Client presentation and legacy animation behavior remain unverified. |
| Custom blocks | Registers block IDs, state serializers, deserializers, placeable item mappings, and palette entries. `BlockStateSchema`, `HorizontalFacingBlockDefinitionFactory`, `HorizontalConnectableBlockDefinitionFactory`, `SlabBlockDefinitionFactory`, `StairBlockDefinitionFactory`, `FenceBlockDefinitionFactory`, `FenceGateBlockDefinitionFactory`, `DoorBlockDefinitionFactory`, `TrapdoorBlockDefinitionFactory`, `LeverBlockDefinitionFactory`, `ButtonBlockDefinitionFactory`, `HopperBlockDefinitionFactory`, `FurnaceBlockDefinitionFactory`, `LanternBlockDefinitionFactory`, `CropBlockDefinitionFactory`, `AgeableBlockDefinitionFactory`, `LeavesBlockDefinitionFactory`, `SaplingBlockDefinitionFactory`, `PillarBlockDefinitionFactory`, and `WallBlockDefinitionFactory` cover typed scalar state and selected native archetypes. | Keep server behavior and client palette data aligned. Axolotl-MP's internal state ID supports at most 2,048 states per block. The furnace helper maps facing and lit state only and does not register a custom furnace tile. Client rendering and interaction for these archetypes are not verified. |
| Block components, traits, and tags | Provides typed helpers for selected captured palette components, a generic palette NBT extension, server runtime tags, and client palette `blockTags`. | These tag domains are separate. Customies does not provide a complete Nexly-style trait system. Client palette data does not set server collision, friction, or interaction behavior. |
| Custom entities | Registers actor identifiers and Axolotl-MP entity factories. `EntitySpawnEggFactory` builds a native spawn egg item. | The consumer supplies server behavior and a matching client entity definition for visuals. Customies does not implement behavior-pack AI, component groups, events, filters, or entity-property synchronization. |
| Player skin composition | Not provided by Customies. | Axolotl-MP's legacy `Skin` value and adapter do not preserve Persona fields. The adapter setter is global, so a consumer that replaces it must coordinate with other plugins and preserve both player-list and skin-update data. Bedrock carries custom geometry in skin packets, but that does not provide Customies with a stable appearance API. |
| Custom block entities | Customies does not provide a block-entity registry. | Axolotl-MP's `TileFactory` can register server-side tile classes and persistence names. It does not provide Customies with a custom client block-actor registration or rendering contract. |
| Custom enchantments | Customies does not provide a custom enchantment API. | Axolotl-MP exposes `EnchantmentIdMap` and `AvailableEnchantmentRegistry` for server-side extensions. Enchantment IDs are global numeric values that consumers must coordinate. Customies does not guarantee that a client displays unknown enchantment IDs or names. |
| Creative inventory | Adds item or block entries through `CreativeInventoryInfo`, reusing native groups or declaring a custom group. | Custom group names need resource-pack localization. Share a group with the same category and group key. |
| Crafting | Provides shaped, shapeless, furnace, potion type, and potion container-change factories, plus exact, item-tag, and metadata-wildcard ingredients around Axolotl-MP's recipe managers and packet paths. | Item tags match using Axolotl-MP's tag map. Metadata wildcard relies on a server-internal compatibility class. Bedrock recipe inputs cannot express exact matching on arbitrary custom item NBT. Retail-client recipe display remains unverified. |
| Custom crafting stations | Not supported. | Bedrock recipe data has a station tag, but official Axolotl-MP does not expose station-tagged recipe registration or validate the open station when it processes a recipe request. |
| Custom armor trims | Not supported end to end. | BedrockProtocol defines trim packets and recipe data, but Axolotl-MP does not expose a custom trim registry, synchronization lifecycle, or smithing transaction integration. |
| Native item behavior | Custom items can use Axolotl-MP classes such as `Food`, `Pickaxe`, `Sword`, `Armor`, and `Durable`. | Server behavior comes from the PHP item class. A client component does not implement server behavior. In Axolotl-PM 5.51.3, `ArmorTypeInfo` toughness is not used by the damage calculation, and worn armor is not included in the knockback-resistance attribute. Consumers must implement those stats server-side. |
| Resource packs | The repository packages its 14 example packs. | Consumers create and distribute their own resource packs. Customies does not generate consumer packs or load behavior packs. |

See the [public API reference](api.md), the [Nexly migration guide](../guides/nexly-migration.md), and the [independent examples](../../examples/README.md) for registration details.
