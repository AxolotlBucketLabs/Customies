# Custom blocks and permutations

`BlockRegistry::register()` connects a server block class to Axolotl-MP's runtime state registry, block item mapping, saved-state handlers, item parser, block palette, and block translator. The Bedrock palette data and server `Block` implementation serve different responsibilities and must describe compatible states.

Customies clones the factory result before using it as the internal prototype. If a custom block stores mutable object properties, implement `__clone()` so cloned parser items and registry lookups do not share those values.

## State model

Implement `generateStatePermutations()` so every valid server state is generated from the initial block. Your `serializeState` callback must return unique `BlockStateData` for each permutation. `deserializeState` must reconstruct the state using the assigned block type ID. The initial block factory must return one of the generated states.

The palette `properties` list must declare exactly the same properties and values as the generated server states. Each Cartesian combination must exist once. When there is more than one state, pass `clientStateOrder` with every serialized state in the desired client metadata order. Customies validates uniqueness and order before it modifies the native registries.

This block state order is protocol metadata, not a guarantee that client resource pack permutations can alter materials. The current Showcase exposes a server Boolean and palette enum but uses a static material mapping. It is not a state-dependent rendering example.

Palette state values must match Bedrock's typed state model. Use `ByteTag(0)` or `ByteTag(1)` for booleans, `IntTag` for integers, and `StringTag` for strings. Other numeric NBT tags and boolean byte values outside `0` and `1` are rejected during registration. Axolotl-MP's `BlockStateReader` uses these same types when consumers deserialize states.

## Client palette components

Pass a `CompoundTag` with a `components` compound for the block palette entry. This NBT is sent in Axolotl-MP's block palette data. It is not an Add-On block JSON object. Only use network fields confirmed by the server's packet and client behavior. Keep server collision, hardness, friction, and interaction behavior aligned with what the client is told where both affect a feature.

The [Showcase block](../../examples/plugins/Showcase/README.md) includes a full cube geometry name and texture alias. No block placement, breaking, collision, or visual behavior for this example has been validated with a real Bedrock client. Confirm on the exact client version before relying on it in a release.

## Persistence and lifecycle

Axolotl-MP's global block state serializer stores the custom identifier and state properties. Customies checks your callback round trips while registering the block. Test actual world save and restart in the server runtime when shipping a custom state. Register every permutation before worlds load and never change the state order after worlds have been saved.
