# Bedrock custom content: runtime model and verified boundaries

Customies spans the Bedrock protocol, Axolotl-MP runtime registries, and client resource packs. This guide explains those boundaries and separates source or client observations from Add-On documentation.

## Protocol baseline and evidence

The Axolotl-MP source baseline for this analysis targets Minecraft `1.26.60` and protocol `2225`. The tested source revision was not publicly fetchable when reviewed. Its exact SHA is retained in the [maintenance review log](maintenance/review-log.md). A Windows Bedrock `1.26.65` client also reported protocol `2225`. Mojang's changelog records no packet changes between `1.26.60` and `1.26.65`, so that client was suitable for the packet-level smoke test, but this does not establish compatibility with every client build using protocol 2225. See the [Mojang protocol changelog](https://mojang.github.io/bedrock-protocol-docs/changelog/) for version details.

The primary wire references are Mojang's versioned [ItemRegistryPacket](https://mojang.github.io/bedrock-protocol-docs/1.26.60/packets/item-registry-packet/), [AvailableActorIdentifiersPacket](https://mojang.github.io/bedrock-protocol-docs/1.26.60/packets/available-actor-identifiers-packet/), and [StartGamePacket](https://mojang.github.io/bedrock-protocol-docs/1.26.60/packets/start-game-packet/) specifications. Their generated schemas mark some NBT payloads as unknown. The Axolotl source and client probe therefore remain necessary evidence for those fields.

## Three separate content systems

Custom content crosses three boundaries:

1. **Server runtime.** Axolotl-MP assigns runtime IDs, translates items and block states, saves world data, applies block collision and gameplay logic, and creates entity instances.
2. **Protocol registries.** The server advertises item component data, block palette entries and states, and entity identifiers. These packets let the client associate network IDs with content definitions.
3. **Client packs.** Resource packs provide textures, geometry, materials, animations, render controllers, and localization. Behavior packs provide data-driven client or world behavior. Customies does not generate either pack.

Microsoft's Add-On documentation describes JSON components and pack assets. That is useful for understanding client behavior, but the `ItemRegistryPacket` schema describes its component payload as unknown NBT. Add-On JSON must not be assumed to be a valid wire payload without an explicit conversion and a client test. The official [item component reference](https://learn.microsoft.com/en-us/minecraft/creator/reference/content/itemreference/examples/itemcomponentlist?view=minecraft-bedrock-stable) also marks internal and deprecated components as unsuitable for custom content.

Axolotl-MP currently advertises resource packs with `hasAddons: false` and `hasScripts: false`. A separately supplied resource pack can provide client assets, but Customies cannot make a behavior pack or script pack participate in the server session through its current API. Microsoft documents that a custom entity's behavior definition and appearance are split between behavior and resource packs in [creating a new entity type](https://learn.microsoft.com/en-us/minecraft/creator/documents/introductiontoaddentity?view=minecraft-bedrock-stable).

## Login and registration lifecycle

Content must be registered during plugin `STARTUP`, before Axolotl-MP closes `DynamicContentRegistry` at the first pre-spawn handshake. A late registration cannot safely change registries that clients have already received.

For the reviewed protocol, Axolotl-MP sends `StartGamePacket`, then immediately sends `ItemRegistryPacket`, followed by actor identifiers and other world data. Mojang documents the item registry packet as immediately following Start Game for primary clients. Resource pack negotiation occurs earlier in login. Axolotl marks data-driven content with the `data_driven_items` experiment in the start-game settings.

This sequence shows the resource pack exchange and the custom-content packets. It omits unrelated packets sent during login and pre-spawn.

```mermaid
sequenceDiagram
    participant Client as Bedrock client
    participant Packs as ResourcePacksPacketHandler
    participant PreSpawn as PreSpawnPacketHandler
    participant Dynamic as DynamicContentRegistry

    Packs->>Client: ResourcePacksInfoPacket
    Client->>Packs: SEND_PACKS and chunk requests
    Packs-->>Client: Pack metadata and requested chunks
    Client->>Packs: HAVE_ALL_PACKS
    Packs->>Client: ResourcePackStackPacket
    Client->>Packs: COMPLETED
    Packs->>PreSpawn: Advance session after COMPLETED
    PreSpawn->>Dynamic: closeRegistration()
    PreSpawn->>Client: StartGamePacket with block palette and experiments
    PreSpawn->>Client: ItemRegistryPacket
    PreSpawn->>Client: AvailableActorIdentifiersPacket
```

The creative inventory is a separate server-to-client content list. Registering an item in `ItemRegistryPacket` does not by itself put it in creative inventory. `CreativeInventoryInfo` controls server creative listing, while item component data and client pack assets control the client's presentation and behavior.

## Items

The protocol's item entry carries a namespaced identifier, a signed 16-bit item ID, a component-based flag, an item version, and component NBT. The documented versions are `0` for legacy, `1` for data-driven, and `2` for none. Customies uses version `1` when a component-data factory is supplied and version `0` otherwise. Axolotl-MP rejects IDs that cannot fit the signed 16-bit packet field and checks for duplicate IDs and identifiers before registering an item.

Customies passes component NBT through to the server's item registry entry. It validates the root `name`, `id`, and `components` fields, then snapshots the returned NBT so later mutation by a plugin cannot alter the registered packet data. It does not currently provide a typed builder for every client component. The packet schema does not define the component NBT structure, and a generic builder would imply schema guarantees the protocol source does not provide.

Client item components do not update Axolotl-MP's server item rules. `minecraft:max_stack_size` does not change `Item::getMaxStackSize()`, so a custom item that advertises a smaller stack must also override that server method. Likewise, cooldown component data does not enforce a server cooldown. The plugin or item implementation must use Axolotl-MP's cooldown API. `Player::resetItemCooldown()` updates the server timer and sends `PlayerStartItemCooldownPacket` through the network session. This distinction explains the legacy stack-size reports [#53](https://github.com/CustomiesDevs/Customies/issues/53) and [#107](https://github.com/CustomiesDevs/Customies/issues/107), and clarifies the cooldown note in [#97](https://github.com/CustomiesDevs/Customies/issues/97).

Persistent item identity comes from the namespaced identifier, not the allocated numeric ID. Customies uses Axolotl-MP's `SavedItemData` handlers and registers parser, serializer, deserializer, network translator, and optional creative entry together. For extra item state that is not already stored in the item's named NBT or durability, the caller must supply paired serialize and deserialize callbacks. Customies validates the default item's round trip at registration.

An icon key alone is not a texture. The resource pack must define and ship the referenced texture. Microsoft documents the resource-pack `item_texture.json` mapping in [How to Add Custom Items](https://learn.microsoft.com/en-us/minecraft/creator/documents/addcustomitems?view=minecraft-bedrock-stable). The actual wire encoding accepted for an item's icon component remains client-version-sensitive because the protocol schema labels component NBT as unknown.

## Blocks

Axolotl-MP sends custom block palette entries separately from its internal `Block` implementation. The palette describes client-visible properties and components. The server-side block class still owns collision, light, placement, breaking, and world behavior. A resource or behavior pack may supply client rendering and data-driven behavior, but a palette entry alone does not implement server gameplay. Registering a block also registers its placeable item mapping with an independent item type ID and item version `2` (`None`).

Client block physics components also do not configure the server block object. For example, `minecraft:friction` in palette data does not change `Block::getFrictionFactor()`. Plugins must choose compatible client and server values when both are relevant. The client palette's collision and selection boxes similarly do not replace Axolotl-MP's server-side collision and targeting rules.

Block state values need to match between the server serializer and client palette. At the NBT boundary, Axolotl-MP reads boolean states from `ByteTag` values `0` or `1`, integer states from `IntTag`, and string states from `StringTag`. Customies rejects other palette NBT types before registration. Microsoft's [block states and permutations reference](https://learn.microsoft.com/en-us/minecraft/creator/reference/content/blockreference/examples/blockstatesandpermutations?view=minecraft-bedrock-stable) documents boolean, numeric, and string state values and pack permutation behavior. That reference still says custom states require Holiday Creator Features, but Microsoft's [1.19.70 creator update notes](https://learn.microsoft.com/en-us/minecraft/creator/documents/update1.19.70?view=minecraft-bedrock-stable) say block states and permutations left that experimental toggle in 1.19.70. Treat the reference note as stale. Axolotl sends the legacy `data_driven_items` experiment when dynamic custom content is registered. The custom item probe connected with that experiment enabled, but custom block client behavior has not been tested. The documented 65,536 permutation performance warning is a map-wide Add-On warning. It is not Axolotl-MP's per-block runtime state limit.

Axolotl-MP packs a block type ID and state data into its internal runtime state ID using `Block::INTERNAL_STATE_DATA_BITS = 11`. This means a block type can represent at most 2,048 runtime states. The dynamic registry also requires each custom state's metadata to match its zero-based client order and remain below `0x7fff`, which leaves a larger protocol-level range. The 2,048 server representation limit is stricter. Customies now rejects a 2,049th generated state before palette registration or packet serialization.

For multi-state blocks, `clientStateOrder` must list each generated state once in the order used by the Bedrock block definition. The order becomes the metadata mapping. Customies checks state uniqueness, exact serializer/deserializer round trips, agreement between generated state properties and the palette enums, and coverage of every state combination. Keep the identifier and property schema stable after blocks have been saved. Numeric network IDs and metadata are runtime translation details, not durable identifiers.

## Entities

Customies registers an entity identifier with Axolotl-MP's actor identifier registry and the server entity factory. Its entity class must report the same network identifier, and its factory must return the registered class. Save identifiers are persistence names and may include load aliases.

This does not create a client entity definition. Rendering, geometry, animation, spawn-egg behavior, localization, and Add-On behavior still depend on client content definitions. The generated Mojang schema for `AvailableActorIdentifiersPacket` lists actor fields including `id`, `bid`, `rid`, `hasspawnegg`, and `summonable`, but marks the packet's identifier list as unknown NBT. The reviewed Axolotl path appends `id` and `bid`. The Customies integration test confirms that the merged packet contains the custom `id`. A custom entity has not yet been exercised in a real Bedrock client, so the sufficiency of the emitted actor fields and the complete entity lifecycle remain unverified.

## Performance and cache behavior

Axolotl-MP resolves block palettes and actor identifier packets lazily and caches them. Registering additional content invalidates the relevant resolved packet cache. Registration is startup-only, so packet construction does not repeat for every player. Item entries are kept by the type converter and sent in the registry packet on player startup. Customies clones component NBT at registration to keep the packet snapshot independent from caller-owned mutable tags.

Block permutation discovery in Axolotl-MP enumerates valid state combinations from the block's bit encoding. It is bounded by the 11-bit state representation, but still scales with the number of representable states. Customies fails as soon as a 2,049th state is yielded, rather than accepting an unbounded generator. Plugins should use compact state encodings and avoid needless state dimensions.

## Validation performed

The recorded automated checks passed on PHP 8.4.27 and PHP 8.5.13 after the registry changes. They include Composer validation, PHP and Markdown example linting, PHPStan at maximum level, PHPUnit, and the Axolotl-MP integration suite. The integration suite encodes and decodes `ItemRegistryPacket` and verifies that component NBT remains the registration-time snapshot. It also encodes and decodes `CraftingDataPacket` with a custom recipe output, checks startup registry contents, and verifies rejection at the runtime state limit.

A PHAR built with DevTools passed archive inspection and Axolotl-MP's `PharPluginLoader` smoke test. A smoke-test plugin registered `probe:protocol_token` during startup. A Bedrock 1.26.65 client connected to the Axolotl-MP 1.26.60 server, and the item appeared in creative search by identifier. Its icon appeared blank without a resource pack. This confirms startup registry delivery and creative-list visibility for that probe, but does not prove the icon component shape, item use behavior, or pack integration.

No real-client block placement, custom entity rendering, entity spawning, or custom component behavior test has been performed. These capabilities should not be described as client-verified based only on packet encoding or unit tests.

## Cross-repository release constraint

The dynamic registry API used by Customies is present in an Axolotl-MP source revision that was not publicly accessible when reviewed. A clean remote CI checkout and third-party installation cannot reproduce the current integration until Axolotl-MP publishes the compatible revision or another reproducible source reference becomes available. The CI workflow requires an exact public Axolotl-MP revision and does not substitute an incompatible release. The [maintenance review log](maintenance/review-log.md) retains the source SHA and dependency availability details.

These automated checks and client observations are not GitHub Actions results. Hosted CI has not been run for this repository.

## References

- [Mojang Bedrock protocol documentation](https://mojang.github.io/bedrock-protocol-docs/).
- [Mojang protocol changelog](https://mojang.github.io/bedrock-protocol-docs/changelog/).
- [Mojang ItemRegistryPacket](https://mojang.github.io/bedrock-protocol-docs/1.26.60/packets/item-registry-packet/).
- [Mojang AvailableActorIdentifiersPacket](https://mojang.github.io/bedrock-protocol-docs/1.26.60/packets/available-actor-identifiers-packet/).
- [Mojang StartGamePacket](https://mojang.github.io/bedrock-protocol-docs/1.26.60/packets/start-game-packet/).
- [Microsoft item component reference](https://learn.microsoft.com/en-us/minecraft/creator/reference/content/itemreference/examples/itemcomponentlist?view=minecraft-bedrock-stable).
- [Microsoft block states and permutations](https://learn.microsoft.com/en-us/minecraft/creator/reference/content/blockreference/examples/blockstatesandpermutations?view=minecraft-bedrock-stable).
- [Microsoft 1.19.70 creator update notes](https://learn.microsoft.com/en-us/minecraft/creator/documents/update1.19.70?view=minecraft-bedrock-stable).
- [Microsoft custom items guide](https://learn.microsoft.com/en-us/minecraft/creator/documents/addcustomitems?view=minecraft-bedrock-stable).
- [Microsoft custom entity guide](https://learn.microsoft.com/en-us/minecraft/creator/documents/introductiontoaddentity?view=minecraft-bedrock-stable).
- [Bedrock Wiki item components](https://wiki.bedrock.dev/items/item-components).
- [Bedrock Wiki block permutations](https://wiki.bedrock.dev/blocks/block-permutations).
- [Axolotl-PM BedrockProtocol](https://github.com/axolotl-pm/BedrockProtocol).
