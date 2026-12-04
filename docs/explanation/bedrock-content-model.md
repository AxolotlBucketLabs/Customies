# Bedrock custom content: runtime model and protocol boundaries

Customies spans the Bedrock protocol, Axolotl-MP runtime registries, and client resource packs. This guide describes the responsibility of each layer.

## Protocol baseline

The integration target is Minecraft Bedrock `1.26.60`, protocol `2225`. A matching protocol number does not guarantee identical client behavior across game releases. Compare the versioned packet definitions when supporting another release. See the [Mojang protocol changelog](https://mojang.github.io/bedrock-protocol-docs/changelog/) for version details.

The primary wire references are Mojang's versioned [ItemRegistryPacket](https://mojang.github.io/bedrock-protocol-docs/1.26.60/packets/item-registry-packet/), [AvailableActorIdentifiersPacket](https://mojang.github.io/bedrock-protocol-docs/1.26.60/packets/available-actor-identifiers-packet/), and [StartGamePacket](https://mojang.github.io/bedrock-protocol-docs/1.26.60/packets/start-game-packet/) specifications. Some NBT payloads are undocumented. Do not infer their network shape from Add-On JSON.

## Three separate content systems

Custom content crosses three boundaries:

1. **Server runtime.** Axolotl-MP assigns runtime IDs, translates items and block states, saves world data, applies block collision and gameplay logic, and creates entity instances.
2. **Protocol registries.** The server advertises item component data, block palette entries and states, and entity identifiers. These packets let the client associate network IDs with content definitions.
3. **Client packs.** Resource packs provide textures, geometry, materials, animations, render controllers, and localization. Behavior packs define Add-On content and behavior. Customies does not generate either pack.

Microsoft's Add-On documentation describes JSON components and pack assets. The `ItemRegistryPacket` schema describes its component payload as unknown NBT. Add-On JSON is not a network schema and must not be copied directly into packet NBT. The official [item component reference](https://learn.microsoft.com/en-us/minecraft/creator/reference/content/itemreference/examples/itemcomponentlist?view=minecraft-bedrock-stable) also marks internal and deprecated components as unsuitable for custom content.

Axolotl-MP currently advertises resource packs with `hasAddons: false` and `hasScripts: false`. A separately supplied resource pack can provide client assets, but Customies cannot make a behavior pack or script pack participate in the server session through its current API. Microsoft documents that a custom entity's behavior definition and appearance are split between behavior and resource packs in [creating a new entity type](https://learn.microsoft.com/en-us/minecraft/creator/documents/introductiontoaddentity?view=minecraft-bedrock-stable).

## Login and registration lifecycle

Register content during plugin `STARTUP`. Customies closes its local registration window when Axolotl-MP first sends a content initialization packet. Late registration cannot safely change registries that clients have already received.

For the reviewed protocol, Axolotl-MP sends `StartGamePacket`, then immediately sends `ItemRegistryPacket`, followed by actor identifiers and other world data. Mojang documents the item registry packet as immediately following Start Game for primary clients. Resource pack negotiation occurs earlier in login. When custom blocks or component items are registered, Customies adds the `data_driven_items` experiment to both `ResourcePackStackPacket` and `StartGamePacket`.

This sequence shows the resource pack exchange and the custom-content packets. It omits unrelated packets sent during login and pre-spawn.

```mermaid
sequenceDiagram
    participant Client as Bedrock client
    participant Packs as ResourcePacksPacketHandler
    participant PreSpawn as PreSpawnPacketHandler
    participant Customies as Customies registration adapters

    Packs->>Client: ResourcePacksInfoPacket
    Client->>Packs: SEND_PACKS and chunk requests
    Packs-->>Client: Pack metadata and requested chunks
    Client->>Packs: HAVE_ALL_PACKS
    Packs->>Customies: ResourcePackStackPacket event closes registration
    Packs->>Client: ResourcePackStackPacket
    Client->>Packs: COMPLETED
    Packs->>PreSpawn: Advance session after COMPLETED
    PreSpawn->>Customies: StartGamePacket event adds block palette and experiments
    PreSpawn->>Client: StartGamePacket
    PreSpawn->>Client: ItemRegistryPacket
    PreSpawn->>Customies: AvailableActorIdentifiersPacket event adds custom identifiers
    PreSpawn->>Client: AvailableActorIdentifiersPacket
```

The creative inventory is a separate server-to-client content list. Registering an item in `ItemRegistryPacket` does not by itself put it in creative inventory. `CreativeInventoryInfo` controls server creative listing, while item component data and client pack assets control the client's presentation and behavior.

## Items

The protocol's item entry carries a namespaced identifier, a signed 16-bit item ID, a component-based flag, an item version, and component NBT. The documented versions are `0` for legacy, `1` for data-driven, and `2` for none. Customies uses version `1` when a component-data factory is supplied and version `0` otherwise. Axolotl-MP rejects IDs that cannot fit the signed 16-bit packet field and checks for duplicate IDs and identifiers before registering an item.

Customies passes component NBT through to the server's item registry entry. It validates the root
ame`, `id`, and `components` fields, then snapshots the returned NBT so later mutation by a plugin cannot alter the registered packet data. It does not currently provide a typed builder for every client component. The packet schema does not define the component NBT structure, and a generic builder would imply schema guarantees the protocol source does not provide.

Client item components do not update Axolotl-MP's server item rules. `minecraft:max_stack_size` does not change `Item::getMaxStackSize()`, so a custom item that advertises a smaller stack must also override that server method. Likewise, cooldown component data does not enforce a server cooldown. The plugin or item implementation must use Axolotl-MP's cooldown API. `Player::resetItemCooldown()` updates the server timer and sends `PlayerStartItemCooldownPacket` through the network session. This distinction explains the legacy stack-size reports [#53](https://github.com/CustomiesDevs/Customies/issues/53) and [#107](https://github.com/CustomiesDevs/Customies/issues/107), and clarifies the cooldown note in [#97](https://github.com/CustomiesDevs/Customies/issues/97).

Persistent item identity comes from the namespaced identifier, not the allocated numeric ID. Customies uses Axolotl-MP's `SavedItemData` handlers and registers parser, serializer, deserializer, network translator, and optional creative entry together. For extra item state that is not already stored in the item's named NBT or durability, the caller must supply paired serialize and deserialize callbacks. Customies validates the default item's round trip at registration.

An icon key alone is not a texture. The resource pack must define and ship the referenced texture. For current custom item registry entries, put `minecraft:icon` under `components.item_properties`, with `textures.default` set to an item atlas key. Keep gameplay components such as `minecraft:food` directly under `components`. [Geyser's Bedrock item registry encoder](https://github.com/GeyserMC/Geyser/blob/master/core/src/main/java/org/geysermc/geyser/registry/populator/CustomItemRegistryPopulator.java) uses this split. The protocol specification still labels component NBT as unknown, so treat this packet structure as implementation evidence rather than a fully specified wire schema. Microsoft documents the Add-On icon component in the [item icon reference](https://learn.microsoft.com/en-us/minecraft/creator/reference/content/itemreference/examples/itemcomponents/minecraft_icon?view=minecraft-bedrock-stable). That component's `textures.default` value maps to a key in the resource pack's `textures/item_texture.json` file.

## Blocks

Axolotl-MP sends custom block palette entries separately from its internal `Block` implementation. The palette describes client-visible properties and components. The server-side block class still owns collision, light, placement, breaking, and world behavior. A resource or behavior pack may supply client rendering and data-driven behavior, but a palette entry alone does not implement server gameplay. Registering a block also registers its placeable item mapping with an independent item type ID and item version `2` (`None`).

Client block physics components also do not configure the server block object. For example, `minecraft:friction` in palette data does not change `Block::getFrictionFactor()`. Plugins must choose compatible client and server values when both are relevant. The client palette's collision and selection boxes similarly do not replace Axolotl-MP's server-side collision and targeting rules.

Block state values must match between the server serializer and client palette. At the NBT boundary, Axolotl-MP reads boolean states from `ByteTag` values `0` or `1`, integer states from `IntTag`, and string states from `StringTag`. Customies rejects other palette NBT types before registration. Customies enables the `data_driven_items` experiment when a custom block or component item is registered. The server's per-block state limit comes from its 11-bit runtime representation, not the Add-On palette-size guidance.

Axolotl-MP packs a block type ID and state data into its internal runtime state ID using `Block::INTERNAL_STATE_DATA_BITS = 11`. This means a block type can represent at most 2,048 runtime states. The dynamic registry also requires each custom state's metadata to match its zero-based client order and remain below `0x7fff`, which leaves a larger protocol-level range. The 2,048 server representation limit is stricter. Customies now rejects a 2,049th generated state before palette registration or packet serialization.

For multi-state blocks, `clientStateOrder` must list each generated state once in the order used by the Bedrock block definition. The order becomes the metadata mapping. Customies checks state uniqueness, exact serializer/deserializer round trips, agreement between generated state properties and the palette enums, and coverage of every state combination. Keep the identifier and property schema stable after blocks have been saved. Numeric network IDs and metadata are runtime translation details, not durable identifiers.

## Entities

Customies registers an entity identifier with Axolotl-MP's actor identifier registry and the server entity factory. Its entity class must report the same network identifier, and its factory must return the registered class. Save identifiers are persistence names and may include load aliases.

This does not create a client entity definition. A matching client resource pack must define the entity's rendering, geometry, animation, and localization. Spawn eggs and behavior-pack AI also require client or behavior-pack definitions beyond this API. Customies registers server identifiers and factories, not entity properties or client behavior.

## Performance and cache behavior

Axolotl-MP resolves block palettes and actor identifier packets lazily and caches them. Registering additional content invalidates the relevant resolved packet cache. Registration is startup-only, so packet construction does not repeat for every player. Item entries are kept by the type converter and sent in the registry packet on player startup. Customies clones component NBT at registration to keep the packet snapshot independent from caller-owned mutable tags.

Block permutation discovery in Axolotl-MP enumerates valid state combinations from the block's bit encoding. It is bounded by the 11-bit state representation, but still scales with the number of representable states. Customies fails as soon as a 2,049th state is yielded, rather than accepting an unbounded generator. Plugins should use compact state encodings and avoid needless state dimensions.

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
