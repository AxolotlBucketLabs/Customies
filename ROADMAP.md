# Customies Roadmap

**Status:** Implementation in progress. Audit findings, implementation phases, and progress are tracked in this single roadmap.

## Implementation progress

- [x] Adopt PHP-FIG PER Coding Style 3.0 and enforce its formatter locally and in CI.
- [x] Add a concise source map in `AGENTS.md` linking the API, capability limits, examples, and test guidance.
- [x] Add a validated runtime block type tag set for Axolotl-MP's `BlockTypeInfo`.
- [x] Add a typed block palette tag list with StartGame packet round-trip coverage.
- [x] Add a captured custom geometry helper that preserves palette materials, with unit and StartGame packet coverage.
- [x] Add custom geometry to block state permutations with NBT field and StartGame packet coverage.
- [x] Add `BlockPalette::customGeometry()` to combine captured custom geometry and named materials without full-cube defaults.
- [x] Add `BlockDefinition::customGeometry()` for stateless custom-model blocks and use it in the Flower and Grass Path examples.
- [x] Add native Flower and Grass Path plugin and resource-pack examples using captured custom geometry and materials. Retail-client rendering remains unverified.
- [x] Add an independent native slab plugin and resource pack example with bottom, top, and double geometry permutations.
- [x] Add an independent native fence plugin and pack example covering all 16 connection geometries. Retail-client rendering remains unverified.
- [x] Add an independent native stair plugin and pack example covering all 40 facing, half, and corner geometries. Retail-client rendering remains unverified.
- [x] Add an independent native door plugin and pack example covering all 32 state permutations with 16 facing, hinge, and open geometries. Retail-client rendering remains unverified.
- [x] Add an independent native wooden trapdoor plugin and pack example covering all 16 facing, half, and open geometries. Retail-client rendering remains unverified.
- [x] Add an independent native ladder plugin and pack example with four facing geometries. Retail-client rendering remains unverified.
- [x] Add an independent native wooden button plugin and pack example with 12 facing and pressed permutations. The example geometry is illustrative because Axolotl-MP's button exposes no collision boxes. Retail-client rendering remains unverified.
- [x] Add an independent native lever plugin and pack example with 16 direction and activation permutations. The example geometry is illustrative because Axolotl-MP exposes no lever collision boxes. Retail-client rendering remains unverified.
- [x] Add an independent native fence gate plugin and pack example with 16 facing, open, and in-wall permutations. Open geometry is illustrative because Axolotl-MP returns no collision boxes while gates are open. Retail-client rendering remains unverified.
- [x] Add an independent native glass pane plugin and pack example with 16 horizontal connection geometries and the captured alpha-test material. Retail-client rendering remains unverified.
- [x] Add an independent native sapling plugin and pack example covering both ready states and a conditional cutout texture. The model is illustrative because native saplings have no collision geometry. Retail-client rendering remains unverified.
- [x] Add an independent native leaves plugin and pack example covering all four persistent and update states with an alpha-tested texture. Native oak drops remain vanilla items. Retail-client rendering remains unverified.
- [x] Add the captured stair support shape with StartGame packet round-trip coverage.
- [x] Add a native shapeless recipe factory with exact Item and Block conversion.
- [x] Add a native furnace recipe factory with server matching and CraftingDataPacket round-trip coverage. Retail-client display remains unverified.
- [x] Add an exact-item potion type recipe factory with server matcher and CraftingDataPacket round-trip coverage. Retail-client behavior remains unverified.
- [x] Add a potion container-change recipe factory with native item IDs, exact ingredients, metadata-preserving matcher coverage, and CraftingDataPacket round-trip tests. Retail-client behavior remains unverified.
- [x] Validate shaped and shapeless recipe lists, block palette state enums and material maps, legacy food use ranges, item integer fields against signed NBT `IntTag` bounds, and digger block identifiers before building recipes or NBT.
- [x] Add a typed block state schema for boolean, integer, and string properties with generated NBT and callbacks plus validated explicit client order.
- [x] Add a native slab definition factory that maps `SlabType` to a validated client string state and caller-supplied order.
- [x] Add a native stair definition factory that maps facing, half, and corner states with a stable 40-state order helper.
- [x] Add a native fence definition factory that maps four horizontal connections to boolean palette states and a stable 16-state order helper.
- [x] Add a native fence gate definition factory that maps facing, open, and in-wall state with a stable 16-state order helper.
- [x] Add a native door definition factory that maps facing, half, hinge, and open state with a stable 32-state order helper.
- [x] Add a reusable horizontal-facing definition factory for Axolotl-MP block classes such as `Ladder`.
- [x] Add a reusable horizontal-connectable definition factory for native `Fence` and `Thin` blocks such as `GlassPane`.
- [x] Add a native trapdoor definition factory that maps facing, half, and open state with a stable 16-state order helper.
- [x] Add a native lantern definition factory that maps the hanging state and verifies byte state metadata.
- [x] Add a native sapling definition factory that maps the ready flag and verifies byte state metadata.
- [x] Add a crop definition factory that supplies Axolotl-MP's maximum age and complete client state order, while requiring the consumer-owned namespaced state property.
- [x] Add a native wall definition factory for post and four captured connection states, with palette order coverage.
- [x] Add a native lever definition factory that maps all captured facing strings and activation state.
- [x] Add `BlockStateSchema::horizontalFacing()` and shared Bedrock cardinal direction conversions for composed state schemas.
- [x] Add an opt-in food component preset derived from Axolotl-MP's `Food` API, with validation and unit coverage.
- [x] Add an opt-in armor component preset derived from Axolotl-MP's `Armor` API, with explicit supported slot mapping and unit coverage.
- [x] Add a reusable durable item preset derived from Axolotl-MP's `Durable` API, with maximum durability and conditional native fire resistance.
- [x] Add a native tool component preset for attack damage, durability, and conditional fire resistance, with unit coverage.
- [x] Add an entity spawn egg item factory around Axolotl-MP's native `SpawnEgg` behavior with location and rotation callback coverage.
- [x] Demonstrate custom entity and spawn egg registration together with a matching resource-pack icon. Retail-client spawn egg use remains unverified.
- [x] Add a validated single-component palette insertion helper for verified caller-owned NBT.
- [x] Add material instance factories for the captured opaque and single-sided alpha-test render methods.
- [x] Verify rejected block default-state registration leaves no runtime, parser, deserializer, or Customies registry entries.
- [x] Cover stable FNV-64 custom palette ordering and contiguous client block ID assignment in the StartGame integration test.
- [x] Build Customies and every cataloged example plugin with pinned DevTools 4.1.3, then load their PHARs through Axolotl-MP's plugin loader.
- [ ] Complete the parity inventory and evidence checks in Phase 0.
- [ ] Implement and verify the item, block, entity, and recipe API work in Phases 1 through 6.
- [ ] Complete the staged refactor, agent usability review, and documentation reduction below.

**Baseline:** Customies commit `676cd81` in the local workspace. Nexly `main` snapshot `17d834d5673843abf0367645c0166aef5184d377`, MymaQc fork commit `83b6981694d51e1426fb1adc8da829df24ec598a`, and Root-Studios fork commit `61a05cbd210156a29363bd915f934bb68b410845`.

## Objective

Make Customies a practical replacement for Nexly's advertised item, block, and recipe workflows, improve its entity API, and make its codebase reliable for coding-agent workflows with human review. Keep Customies on official Axolotl-MP and preserve its current registration lifecycle.

Replacement means capability parity for Nexly's supported item, block, and recipe workflows, plus the requested entity API improvements. This does not mean matching Nexly class names, namespaces, global events, or exact source API. The existing item, block, entity, and recipe registration seams remain canonical. New helpers should produce validated Customies definitions rather than create a second registry or hidden global state.

The content authoring mode remains a typed PHP API. Coding agents working with a human reviewer are the primary developer-experience audience. Typed definitions, factories, clear examples, and verification guidance should let agents produce reviewable code without guessing schemas. Presets and a future wizard that generates PHP can help non-developers. A runtime editor or configuration format would add another authoring model and needs a separate decision before implementation. JSON definitions and attribute discovery are not part of the current authoring path.

## Completion criteria

- A coding agent can find the supported API, the right example, and the correct verification command without guessing or searching maintenance history.
- Every item, block, and recipe workflow advertised in the reviewed Nexly source has a Customies counterpart or a documented technical blocker. Entity API gaps requested for Customies are also classified.
- Common item, block, entity, and recipe definitions do not require consumer-authored NBT compounds, state serialization, or permutation tables where Axolotl-MP provides the required server behavior.
- A beginner can complete common workflows from a short example or preset, while an experienced developer can inspect and override every generated value through the typed API.
- Typed helpers preserve Bedrock NBT tag types and keep a generic extension point for newer or project-specific schemas.
- Public behavior remains covered through a staged refactor, and the selected PHP coding standard is enforced by local and hosted checks.
- Each reusable block type documents its server behavior, client palette requirements, state mapping, and resource-pack requirements.
- Protocol round trips and official Axolotl-MP integration cover registration behavior. Real-client claims about rendering, interaction, or legacy item animation have matching client evidence.
- The capability reference, migration guide, examples, and maintenance record describe the same supported surface.

## Current capability snapshot

| Capability area | Implemented now | Remaining work |
| --- | --- | --- |
| Items | Data-driven and legacy definitions have typed helpers for common captured fields, with raw NBT extension points. | Add helpers only for captured shapes and verified semantics. Keep client effects separate from packet serialization. |
| Blocks | `BlockPalette` has typed helpers for captured components, simple full-cube materials, tags, state schemas, and custom geometry. | Finish archetype examples and client checks. Add typed fields only when their NBT shape is captured. |
| Block tags and traits | `BlockTypeTagSet` models Axolotl-MP runtime tags. `BlockPalette::withBlockTags()` and `BlockTagId` model captured client palette tags. `BlockStateSchema` composes validated typed properties, conversion callbacks, and serialized state. | These tag domains are separate. Customies does not provide reusable server behavior traits for collision, friction, or interactions. A second data-trait layer would duplicate `BlockStateSchema`. Add server traits only for concrete behavior backed by public Axolotl-MP APIs. |
| Stateful blocks | Generic state schemas and factories cover ageable blocks, crops, leaves, saplings, pillars, walls, stairs, slabs, fences, gates, doors, trapdoors, ladders, buttons, levers, lanterns, and hoppers. | Resolve native extension and target palette evidence for cactus, slime, wool, and concrete before adding more examples. Verify client behavior. |
| Creative inventory | `CreativeGroupRegistry` shares item and block groups while Axolotl-MP owns runtime IDs and mappings. | Keep the migration path documented. Do not add a parallel ID or creative registry. |
| Entities | `EntityDefinition`, `EntityRegistry`, and a native spawn egg factory cover supported registration and creation paths. | Generic properties, groups, events, and filters remain blocked by the pinned Axolotl-MP API. |
| Recipes | Shaped and shapeless recipes, ingredient matchers, furnace recipes, and potion recipe factories use native Axolotl-MP paths. | Add other helpers only when server matching and client descriptors are verified. Custom station enforcement remains unsupported. |
| Registration | Consumers register explicit typed definitions through registries. Factories support common setup. | Keep one PHP authoring path. Attribute discovery and runtime editors remain out of scope. |
| Constants and values | Captured item and block IDs, NBT keys, tags, and selected finite values have domain constants or value objects. | Continue evidence-based cleanup without constantizing caller-owned identifiers or unverified values. |
| Compatibility | Protocol and pinned server behavior are documented separately from client claims. | Add pack format and real-client evidence for release-facing workflows. |

## Typed API and string policy

- Use constants for stable, library-owned schema names such as Bedrock component IDs, item property IDs, NBT keys, and Customies packet keys. Keep constants grouped by domain instead of combining unrelated strings into one catalog.
- Use a PHP enum or a small value object for a finite field value only after checking its accepted values against the target protocol, BDS or Gophertunnel capture, and client behavior where relevant. Preserve the exact wire spelling and NBT tag type.
- Keep developer-defined content identifiers, custom tags, texture keys, sound names, query expressions, and unknown extension component names as caller-supplied strings. Validate their syntax without pretending Customies owns their values or that every string is a Bedrock constant.
- Do not reject an extensible value merely because it is absent from a captured vanilla catalog. Apply membership validation only to fields whose accepted set is verified to be finite.
- For example, `"hammer"` is not assumed to be a Bedrock constant. BedrockData's stable 1.26.66.1 custom item records show `none` and `melee_spear` for `enchantable.slot`, but this cross-check does not establish the complete accepted set or the pinned 1.26.60 wire behavior. Keep the slot open, and do not reject or advertise `hammer` until a target-matched BDS or Gophertunnel capture and client observation verify it. A value used as a custom tag or identifier remains caller-defined data.
- Keep a source revision and evidence note for every new constant or finite value. BedrockData snapshots from a different protocol are useful cross-checks, not proof for the pinned target.

Nexly's README self-reports 41 block components and 58 item components. Those counts are inventory hints, not acceptance criteria by themselves. Its source also contains shaped and shapeless recipe helpers. The reviewed README focuses on custom items and blocks and does not advertise custom entity registration. Entity API work is included here because you explicitly requested it. Each public schema must be mapped to current protocol evidence and its effect must be distinguished from server gameplay behavior. The README comparison still labels Customies legacy items as unsupported. That row is outdated for this local baseline, although client behavior remains unverified.

## Fork review

### MymaQc/Nexly

The fork README emphasizes PHP attributes, automatic registration, creative integration, shaped and shapeless recipes, dynamic mappings, typed components, and dual item formats. Several of these summarize Nexly's existing design rather than introduce fork-only capabilities. The fork-specific material that is useful to Customies is its expanded component catalog, structured nested values, shared validation, and follow-up maintenance of recipes and component definitions.

- Add typed nested values and enums for repeated shapes such as ranges, item or block descriptors, collision boxes, and sound names. Validate finite numbers, list element types, identifiers, and cross-field constraints before NBT serialization.
- Retain the shaped helper and evaluate a shapeless factory around Axolotl-MP's native recipe classes. Keep registration in the native `CraftingManager` and validate identifiers instead of maintaining a second recipe system.
- Keep typed PHP definitions and explicit registration as the only authoring path selected for this roadmap. Do not add attribute discovery or Nexly's global event manager. Customies already has a startup registration seam.
- Use a capability compatibility table, but do not copy `BedrockComponentVersions` as a protocol compatibility source. That table maps behavior-pack format versions. Network NBT support and client behavior require their own evidence.

### Root-Studios/Root-Nexly

This fork has no README on its current branch and appears mainly tailored to a particular server use case. Its useful additions for the roadmap are examples of first-class crop tags, connection rules, and interaction component definitions. They belong in the Phase 2 candidate inventory, subject to schema and client verification. The fork does not justify a separate Root-specific feature phase.

### HydroGames-dev/Customies-lotl branches

The public branch heads were enumerated and reviewed individually. `master` is the baseline. The other eight heads are feature work and should be treated as proposals, not released Customies guarantees. The branch notes and code report Axolotl server testing, but no retail Bedrock client was connected, so rendering, animation, and client interaction claims remain unverified.

| Branch snapshot | Verified work | Roadmap decision |
| --- | --- | --- |
| [`master`, `730cc5c`](https://github.com/HydroGames-dev/Customies-lotl/tree/730cc5ceb80d405f3fe5a5afcc96b45a673844b2) | Old Customies baseline. | Reference point only. |
| [`feat/block-traits-presets`, `ace343d`](https://github.com/HydroGames-dev/Customies-lotl/tree/ace343d5a5c98a23d7badf76b5a85da1113d8fd1) | Adds reusable placement, connection, and multi-block traits, block and item presets, permutations, and slab and stair examples. Slabs include placement, merging, obstruction checks, collision, targeting, support-face checks, drops, and serialization. The branch also records fixes for stale states, clone ownership, placement direction, connection lookup, and selection-box floats. | Adapt composable state traits and complete server-side slab behavior in Phases 2 and 4. Recheck each behavior against Axolotl-MP's public block APIs. Do not copy the whole abstraction without mapping it to Customies state and palette models. |
| [`claude/customies-bedrock-updates-38f3t5`, `a61ff6f`](https://github.com/HydroGames-dev/Customies-lotl/tree/a61ff6f9ce0a98a53a969862637fd4fa60ea3ce4) | Adds hashed block network IDs for a newer Axolotl-MP protocol feature, collision handling, async worker and restart regressions, a compatibility doctor, 1.26.70 collision-box and projectile changes, item visual fields, and asset geometry checks. | Phase 0 will verify the pinned palette ID model and collision rollback behavior. Add hashed IDs only if official Axolotl-MP requires them. Defer 1.26.70 schema changes until that stable client is supported. Consider asset checks as release tooling, separate from protocol support. |
| [`feat/ai-made`, `6d5d19a`](https://github.com/HydroGames-dev/Customies-lotl/tree/6d5d19a92d635429774ac1b93c41780d3d7a851) | Primarily docs, examples, diagnostics and developer tooling. Includes item and block PHP generators, JSON-to-PHP conversion, collision and selection previews, a stair workbench, and a migration tool that emits PHP projects. | Consider a later optional generator and migration tool after parity work. Generated output must call the typed Customies PHP API and identify unsupported or unverified source fields. JSON remains generator input, not a runtime authoring mode. |
| [`feat/entity-support`, `e3d3aa2`](https://github.com/HydroGames-dev/Customies-lotl/tree/e3d3aa2b8acfe356c20e636055685993a9e2aa56) | Adds typed entity properties, optional client synchronization, component groups, events, filters, spawn eggs, entity factories and traits, and server implementations for selected behaviors. It explicitly omits AI, navigation, pathfinding, targeting, riding, inventories, breeding, taming, trading, projectiles, `queue_command`, and server Molang. | Expand Phase 3 to inventory these APIs and selectively support properties, persistence, synchronization, spawn eggs, and server behaviors only where official Axolotl-MP has a matching public path. Do not promise behavior-pack AI or unverified client visuals. |
| [`feat/recipes`, `85dc52e`](https://github.com/HydroGames-dev/Customies-lotl/tree/85dc52e6d8527f46a16aadb9ffbd83d485003b58) | Adds shaped and shapeless recipes, furnace and brewing helpers, typed ingredients, legacy `id:data` parsing, custom item tags, partial-load reporting, and a custom crafting-table listener. Includes fixes for NBT-sensitive client matching, wildcard metadata, and invalid item data. | Expand Phase 5 with shapeless recipes, typed ingredients and native furnace or potion helpers where server and client paths agree. Exclude custom station enforcement because the pinned Axolotl-MP API does not expose it. Preserve native matching semantics and test client recipe data separately from server matching. |
| [`feat/multi-version`, `727a36e`](https://github.com/HydroGames-dev/Customies-lotl/tree/727a36ee440ebed89d9d4837a4044bf1dc2cf4fe) | Adds protocol adapters, registry variation and per-client palettes. | Excluded by the agreed scope. |
| [`feat/preview_updates`, `b2b15d9`](https://github.com/HydroGames-dev/Customies-lotl/tree/b2b15d956f4950fe5668f5da1e193fc3d68c36a9) | Adds preview support for versions newer than the pinned stable target. | Defer until Axolotl-MP and Customies adopt a matching stable Bedrock target. |
| [`feat/waterdog-proxy`, `9b715b4`](https://github.com/HydroGames-dev/Customies-lotl/tree/9b715b4b399c381a3222795593c3b3133ad9495d) | Adds Waterdog proxy registry synchronization and network-folder integration. | Excluded by the agreed scope. Reuse no proxy-specific synchronization or reflection workaround. |

Across these branches, retain the diagnostic and validation ideas only where they close a demonstrated Customies gap. Customies already has a startup registration guard and async block-state integration coverage, so the roadmap should extend those checks for uncovered regressions rather than duplicate existing mechanisms.

## Source audit findings

| Source snapshot | Verified work | Customies roadmap decision |
| --- | --- | --- |
| [CustomiesDevs/Customies](https://github.com/CustomiesDevs/Customies/tree/b1aa5e62364262b871976d05d20c99618bd9572a), `b1aa5e6` | The code has item and block component interfaces and traits, per-component classes, constants for finite values such as wearable slots, `CreativeInventoryInfo`, block material and palette helpers, and a `registerItem()` factory accepting a closure, identifier, and creative metadata. `ItemComponentsTrait::initComponent()` infers some client components from PocketMine item classes such as `Food`, `Armor`, `Durable`, `ProjectileItem`, and `Tool`. `BlockComponentsTrait` similarly infers selected component values from block properties. | Keep the small typed component pattern and named value objects. Evaluate explicit item presets for repeated defaults. Any class-derived defaults must be opt-in and documented as client registry data. Do not infer server gameplay or a Bedrock NBT field type from a PHP class or PHP scalar. |
| [CustomiesDevs/Customies PR #167](https://github.com/CustomiesDevs/Customies/pull/167) | The PR is open and has 57 commits. It proposes updated item and block component handling, block states and permutations, an item and block JSON loader, centralized vanilla component names, component retrieval, creative registration cleanup, and stricter field validation. The commits also correct component values and helper enums. | Treat this as an active proposal, not a released capability. Add its validation, named values, and component catalog ideas to the source-backed inventory. Preserve the current typed PHP definitions as canonical. Evaluate a JSON adapter only after the typed API and schemas are stable. |
| [CustomiesDevs/Customies PR #159](https://github.com/CustomiesDevs/Customies/pull/159) | The PR is closed. Its description proposes JSON files under `behavior/items` and `behavior/blocks`, manager classes that load and register them, broad restructuring, and removal of legacy block component code. | Do not count this as a released Nexly-parity capability. JSON can be a later adapter that compiles into the same validated definitions. It must not create a parallel registration lifecycle or make add-on JSON schemas the network NBT authority. |
| [Zeqa-Network/Customies](https://github.com/Zeqa-Network/Customies/commit/5b6d2bb505d0c0b7295b8d1d1eca5fd982995f66) | The fork contains a `SharedRegistry` that reads and writes a JSON file containing custom item IDs, item entries, and block data. Its reviewed head also changes which item tables are built and retained for connected game versions. | The multi-protocol changes and shared registry synchronization are out of scope. Do not add them to the implementation plan. |
| [CarsonLenze/Customies](https://github.com/CarsonLenze/Customies/commit/aca1af156e60ce01ef536160a5ffe4379c488608) | The reviewed change adds support for hashed block state network IDs, passes that mode into async workers, and detects ID collisions while sorting. The fork also has `Model`, `BlockSize`, and small item component helpers. | Add a Phase 0 check for the ID model owned by the pinned Axolotl-MP version. Reuse the invariant and collision regression case only if the official server path needs it. Do not copy its `TypeConverter` replacement or worker wiring without checking the public server API. |
| [axolotl-plugin-orphanage/Customies](https://github.com/axolotl-plugin-orphanage/Customies/commit/828e6a4ed152dfc5698319219cad0abf962cb119) | The 1.26.50 update merges the vanilla static block palette with the custom entries and sorts the combined list. It moves sorting out of the custom factory because palette order now includes vanilla data-driven blocks. | Add a protocol-upgrade regression check for palette completeness, order, and state-ID alignment. Apply only if the pinned official Axolotl-MP packet path exhibits the same condition. |
| [pmCraftiR/Customies-NG](https://github.com/pmCraftiR/Customies-NG/commit/49b06f5350efaed4cb46963307fbe0e9f9453ad2) | The reviewed change makes the same class of palette correction for protocol 1.26.50 and later. It merges `StaticPacketCache` entries with custom entries before sorting. | Use this as corroborating evidence for the palette regression case. Keep protocol thresholds and fallback behavior in the official-server integration boundary, not in component helpers. |
| [Azvyl/Customies-NG](https://github.com/Azvyl/Customies-NG/commit/068d5faa33aaa6deff8f456d72baca1407766aea) | Adds creative group support through a manager shared by item and block registration. | Already covered in this Customies baseline by `CreativeGroupRegistry`, which keys groups by category and exact name, reuses native groups, and checks icon consistency. No new phase is needed for basic custom groups. |
| [ApexMine/Customies-NG](https://github.com/ApexMine/Customies-NG/commit/2611fa378d9ed58dd012adb7b6b84a86a630b497) | Adds per-protocol filtering of item components that the fork reports older clients cannot construct, with a legacy conversion for use duration. The code comments cite reports from live clients for its thresholds. | Do not add to the single supported protocol baseline. Revisit only if Axolotl-MP formally supports those older clients and the thresholds are independently reproduced. |
| [globesg/Customies-NG](https://github.com/globesg/Customies-NG/commit/331a5bba69ca94ee7c604dccf5ec38d5684d4f89) | The reviewed head is an NG-PM compatibility update and changes nullable `Vector3` declarations in `BlockSize`. Its inherited component catalog contains useful constants and value wrappers, but this head adds no distinct component API. | No independent roadmap feature. Keep server-fork compatibility out of Customies unless official Axolotl-MP exposes the same public change. |
| [PIXRA-Network/Customies](https://github.com/PIXRA-Network/Customies/commit/1c5e01fc9608ba4099cbae1d3b836a40767f6307) | Restructures packet-listener dispatch to return early for unrelated packets, caches per-protocol block palettes, precomputes block-name hashes, and avoids empty async block registration. | Keep these as profiling and regression ideas. No benchmark evidence in the reviewed change establishes a needed performance port. Confirm correctness against official Axolotl-MP before changing packet handling. |
| [Azvyl proxy-sync gist](https://gist.github.com/Azvyl/663450e8874e4c0adc8607d9c8a5fe15) | Saves serialized factory and palette internals, then uses reflection to overwrite private fields and remove worker hooks on another server. It also cancels Customies scheduled tasks. | Do not adopt it. Proxy and cross-server registry synchronization are out of scope. |
| [PowerNukkitX `ItemDefinition`](https://github.com/PowerNukkitX/PowerNukkitX/blob/40cc8a53706caba70f1783a3650152677f271abf/src/main/java/org/powernukkitx/item/definition/ItemDefinition.java), [`BlockDefinition`](https://github.com/PowerNukkitX/PowerNukkitX/blob/40cc8a53706caba70f1783a3650152677f271abf/src/main/java/org/powernukkitx/block/definition/BlockDefinition.java), and [existing PNX audit](docs/maintenance/audits/powernukkitx.md) | PNX uses reusable definitions with `toBuilder()` inheritance and typed item and block fields. Its custom definitions connect client-facing data to PNX server behavior, registries, and runtime classes. | Borrow composable defaults and cohesive definitions. Keep Customies definitions focused on packet data, palette data, and public Axolotl-MP integration. PNX-owned physics, inventory behavior, registries, and server internals are not portable Customies helpers. |
| [BedrockData stable 1.26.66.1 item capture](https://github.com/AxolotlBucketLabs/BedrockData/blob/d718f59519ba9fc8e2264f4efebe91c696f52f8d/data/versions/stable/1.26.66.1/customies/items.json) and [block capture](https://github.com/AxolotlBucketLabs/BedrockData/blob/d718f59519ba9fc8e2264f4efebe91c696f52f8d/data/versions/stable/1.26.66.1/customies/blocks.json) | Provides versioned custom item and block registry data that can be compared with raw NBT or packet representations. The existing Customies review log cites this data, while the pinned Axolotl-MP and BedrockProtocol target in the [PowerNukkitX audit](docs/maintenance/audits/powernukkitx.md) is Bedrock 1.26.60. | Use BedrockData as a searchable cross-check and provenance source. The 1.26.66.1 files are not exact-target evidence for a 1.26.60 server. Do not treat schema-oriented docs or one curated export as the only authority for wire types or client behavior. |

## Cross-source conclusions

### What is already implemented

- Customies already has `ItemDefinition::simple()` and `ItemDefinition::legacy()`, typed fluent item helpers, component and property identifiers, and generic component escape hatches.
- Customies already has `BlockDefinition::fullCube()`, typed block palette helpers, generic palette NBT, and explicit state serializer/deserializer callbacks.
- Customies already coordinates creative groups through one registry shared by item and block registration. This is more directly compatible with the current Axolotl-MP object-identity behavior than copying a fork's manager unchanged.
- The current API docs link a BedrockData stable 1.26.66.1 entry, but the pinned server audit records a 1.26.60 target. Keep that entry as a cross-check and record a version-matched source before using it as proof of the target wire schema.
- The API and examples already distinguish legacy payload construction from real client rendering. The remaining gap is coverage and evidence, not the absence of any helper or factory.

### Patterns worth adapting

- Add only missing typed component values. Centralize finite names, enum-like values, and repeated nested shapes. Use explicit Bedrock tag constructors where a field's type is known.
- Add item and block presets only for repeated common patterns. Presets should return the same validated definitions used by low-level APIs and should let callers override defaults.
- The upstream `initComponent()` pattern can inspire opt-in presets that read a few common values from an item's native type. The existing protected helpers for off-hand use, cooldown, and duration also reduce repeated component setup. Keep these conveniences explicit because client registry data does not implement server-side use behavior.
- The upstream generic `NBT::getTagType()` maps PHP booleans to `ByteTag`, integers to `IntTag`, floats to `FloatTag`, and strings to `StringTag`, then guesses list versus compound from PHP array keys. This is convenient for untyped extension data but cannot express every known field type, such as an integer-valued `ShortTag`. Do not use scalar inference for schema-backed helpers.
- Reduce consumer code with focused block state, permutation, and archetype helpers. Keep registration explicit through Customies registries.
- Preserve meaningful values such as `0`, `false`, and empty collections when a field schema permits them. Do not use truthiness to decide whether to serialize a value.
- Treat component identifiers, item property names, NBT field names, enum values, and server gameplay properties as different namespaces. A constant for one must not be reused as evidence for another.

### Evidence and behavior boundaries

Use evidence in this order for protocol-dependent claims:

1. Record the exact Bedrock build, protocol, server revision, data dump revision, and source of each capture.
2. Compare raw BDS or BedrockData registry NBT with the matching BedrockProtocol serializer and independent protocol implementations such as Gophertunnel.
3. Verify exact NBT paths, tag IDs, list element types, and packet placement with Customies round trips and official Axolotl-MP integration.
4. Verify client rendering, tooltip text, interaction, and animation in a real supported client. A packet round trip does not prove these outcomes.

Customies' [existing review log](docs/maintenance/review-log.md) records cross-checks of selected item tag types across BDS exports, Gophertunnel, Cloudburst, and BedrockData. Extend that evidence per field and use a capture matching the pinned client protocol before treating a type as current.

Microsoft Creator documentation and existing project docs are useful candidate inventories, but their add-on JSON shapes are not automatically the same as network registry NBT. A field with the right name and the wrong tag type may be ignored or may make the client reject a registry. Keep source documentation, captured wire shape, server behavior, and observed client effect as separate facts.

The conversation report that blue tool lines such as `Mining`, `Chop`, and `Farming` may be hardcoded is not yet verified. Keep these lines marked unverified until a client experiment isolates the exact custom item fields and compares them with a vanilla item. Do not add a component solely to reproduce a documentation claim or infer that a registry field changes server mining, attack, or enchantment behavior.

## Proposed interface design

- Keep `ItemDefinition`, `BlockDefinition`, and their registries as the small public registration interface.
- Represent verified item and block fields as typed values or focused builders that own NBT construction and validation.
- Keep raw NBT input as an extension point for schemas that Customies does not model yet.
- Share validation for identifiers, finite numeric values, list contents, and NBT representability instead of duplicating checks in every component value.
- Track compatibility by protocol, pack format, server support, and observed client behavior as distinct facts. Never infer network support from a behavior-pack minimum format version.
- Put reusable state conversion and geometry logic in focused archetype modules. An archetype should produce a validated definition and required state callbacks, not mutate a registry globally.
- Reuse official Axolotl-MP block classes and public behavior where they provide the required gameplay. Client components and permutations must not be described as server physics, inventory behavior, growth, or redstone behavior.
- Keep resource-pack models, textures, and behavior-pack logic in consumer-owned packs. Customies can provide independent example packs with attribution.

## Implementation phases

### Phase 0: Freeze the parity inventory

- [x] Inventory the Nexly README features and relevant public source interfaces, including item and block builders, traits, tags, events, creative metadata, and recipes. See the [source audit findings](#source-audit-findings) and [Nexly migration guide](docs/guides/nexly-migration.md).
- [x] Inventory Nexly's shaped and shapeless recipe helpers and Customies' existing `EntityDefinition` and `EntityRegistry`. Record which entity property or behavior gaps are blocked by official Axolotl-MP. See the [migration guide](docs/guides/nexly-migration.md) and [capability reference](docs/reference/capabilities.md).
- [x] Compare the original Nexly implementation with the MymaQc and Root-Studios fork deltas. Record which changes add reusable features and which only adapt the fork for a specific server. See [Fork review](#fork-review).
- [x] Map each README-advertised workflow to Customies status, API, and remaining evidence. See the [Nexly workflow mapping](docs/guides/nexly-migration.md#workflow-mapping). Component-level NBT evidence and client claims remain open where listed below.
- [x] Record the local test baseline: Axolotl-MP `5.51.3` at [commit `6726c0e`](https://github.com/axolotl-pm/PocketMine-MP/tree/6726c0e7ce7d7162fd19a7a5c18b461690fb56dd), Bedrock `1.26.60`, and protocol `2225`. The pinned dependencies are [BedrockProtocol `64.0.0+bedrock-1.26.60`](https://github.com/axolotl-pm/BedrockProtocol/tree/f9d8b40da3940cef8242b0da34ba41fe49ea7364) and [BedrockData `6.10.0+bedrock-1.26.60`](https://github.com/axolotl-pm/BedrockData/tree/aeb5f24894f1873dde6f7b4f39490ad85ce59094).
- [x] Classify BedrockData stable `1.26.66.1` customies captures as a later-version cross-check, not exact-target evidence for the pinned `1.26.60` client.
- Record a matching capture revision and observed client effect for each protocol-dependent feature before claiming client support.
- For every candidate item or block field, record the source revision and capture type, exact NBT path and tag type, protocol serializer result, official server behavior, and client-observed effect as separate evidence.
- Compare matching versioned BedrockData entries with BDS or Gophertunnel captures and the pinned BedrockProtocol implementation. Use Microsoft and project documentation as a candidate list, not as sole proof of network shape.
- [x] Confirmed Axolotl-MP allocates runtime block type IDs sequentially from `FIRST_UNUSED_BLOCK_ID`. This is separate from protocol state dictionary IDs.
- [x] Confirmed Customies assigns protocol state dictionary indices after sorting block names by FNV-64 hash, while client `vanilla_block_data.block_id` values are sequential from the first value after the vanilla maximum. Custom palette entries use the same stable FNV-64 name ordering.
- [x] Confirmed `ContentPacketListener` appends custom entries to the vanilla `StartGame` block palette, and the integration test preserves custom entries through BedrockProtocol encode and decode.
- [x] Verify the collision boundary for the pinned Axolotl-MP implementation. Runtime block type IDs are sequential and network state IDs are assigned by the state dictionary, so Hydro's hashed-ID proposal is not applicable. Integration coverage confirms a duplicate custom palette identifier is rejected before native registration and leaves the existing block intact.
- [x] Compare Hydro's placement direction, state ownership, connection lookup, slab placement, and selection-box work with Customies and pinned Axolotl-MP. No regression fix is missing in Customies-owned code. Server placement and connection updates belong to native Axolotl-MP blocks. The unconfirmed `minecraft:placement_direction` schema remains deferred, while captured palette serialization already has typed tests. The [review log](docs/maintenance/review-log.md#hydro-block-fix-comparison) records the evidence and limits.
- [x] Verify item-tag, wildcard-metadata, and exact-NBT recipe semantics against Axolotl-MP matchers and BedrockProtocol descriptors. Customies covers tags and wildcard metadata with typed helpers, and `RecipeIngredientFactory::exact()` rejects named-tag items because the client descriptor cannot represent the server matcher constraint.
- Track visual client claims such as blue mining or farming tooltip lines separately from item registry schema. Confirm whether the supported client exposes these lines for custom items before adding requirements to a component API.
- [x] Decide which Nexly source-level convenience APIs have a real migration value beyond the README feature set. Keep explicit registry calls and typed PHP definitions. Do not add global event registration or attribute discovery. See the [migration guide](docs/guides/nexly-migration.md).

**Exit:** The matrix in this roadmap is replaced or supplemented with a complete, source-backed parity table. Every protocol-sensitive candidate has an evidence status and source provenance. No component counts or documentation-only claims are treated as proof of compatibility.

### Phase 1: Typed item component coverage

- Map Nexly's item component types to current BedrockData, protocol schemas, and existing Customies item fields.
- Add typed helpers for verified fields that are missing, including item properties and item tags where the wire representation is established.
- [x] Inventory all 122 raw custom item captures. Every observed `minecraft:*` item component has an `ItemComponentId` constant. Nexly also defines uncaptured component IDs including `minecraft:armor`, `minecraft:chargeable`, `minecraft:custom_components`, `minecraft:damage_absorption`, `minecraft:durability_sensor`, `minecraft:entity_placer`, `minecraft:render_offsets`, `minecraft:shooter`, `minecraft:weapon`, and `minecraft:kinetic_weapon_kinetic_effect_conditions`. Its property IDs include uncaptured `hover_text_color`, `interact_button`, `on_use`, `on_use_on`, `rarity`, and `is_hidden_in_commands`. Keep these source-only IDs deferred until target evidence exists. Captures use `hidden_in_commands`, not `is_hidden_in_commands`. See Nexly's [component IDs](https://github.com/Zwuiix-cmd/Nexly/blob/17d834d5673843abf0367645c0166aef5184d377/src/Items/Components/DataDriven/DataDrivenComponentIds.php) and [property IDs](https://github.com/Zwuiix-cmd/Nexly/blob/17d834d5673843abf0367645c0166aef5184d377/src/Items/Components/DataDriven/Property/PropertyComponentIds.php).
- [x] Compare [BedrockData's stable 1.26.66.1 item records](https://github.com/AxolotlBucketLabs/BedrockData/blob/latest-stable/data/versions/stable/1.26.66.1/customies/items.json) with its [raw custom item NBT captures](https://github.com/AxolotlBucketLabs/BedrockData/tree/latest-stable/data/versions/stable/1.26.66.1/registry/Data_Items/custom_items_nbt). The captures confirm `publisher_on_use_on.autoSucceedOnClient` as a byte, `minecraft:block` as a string identifier, camera values as floats, and spear `kinetic_weapon` and `piercing_weapon` values as nested compounds containing floats and shorts. Spear `use_modifiers` also contains `emit_vibrations` as a byte and `start_sound` and `start_using` as strings. Typed helpers now cover these fields and tag widths. Client effects remain unverified.
- [x] Expose BedrockData-captured item tag identifiers as `ItemTagId` constants. Retain `PLANKS` as the tag with verified native matcher coverage. Other constants name registry strings only and do not imply recipe membership.
- [x] Add typed byte-property helpers for captured modern item properties `allow_off_hand`, `liquid_clipped`, `should_despawn`, and `stacked_by_data`. Unit tests cover true and false byte values.
- [x] Convert `useModifiers()` duration from seconds with Axolotl-MP's tick-rate constant and report a field-specific error when the derived item-property value exceeds the signed NBT `IntTag` range.
- [x] Add `ItemComponents::frameCount()` with the captured `IntTag` property type. Unit coverage confirms the tag class and value. Client animation behavior remains unverified.
- [x] Add typed helpers for all eight component IDs found in BedrockData's 91 legacy item records: `block`, `camera`, `foil`, `food`, `max_stack_size`, `seed`, `stacked_by_data`, and `use_duration`. Raw captures established the NBT shapes for the added `blockReference()`, `camera()`, and `seed()` helpers. Both item APIs share validated `SeedComponent` serialization.
- Use nested value objects and enums where they replace repeated unvalidated arrays or string literals.
- Preserve valid `0`, `false`, and empty values. Do not use truthiness or PHP scalar inference to omit fields or decide Bedrock NBT types.
- Keep `ItemComponents::component()` and `itemProperty()` as forward-compatible escape hatches.
- [x] Add an opt-in `Food` preset that derives nutrition, saturation, and hunger requirements from Axolotl-MP's `Food` API.
- [x] Add an opt-in `Armor` preset that derives durability, wearable slot, protection, stack size, and fire resistance from Axolotl-MP's `Armor` API.
- [x] Add a `Durable` preset for maximum durability and native fire resistance, and use it in tool and weapon examples.
- [x] Add a `Tool` preset for native attack damage, durability, and fire resistance, and use it in tool and weapon examples. Digger tags and mining speed remain explicit.
- [x] Evaluate presets for other native item classes individually. Axolotl-MP's `Bow` and `Trident` extend `Tool`, while `FishingRod` extends `Durable`, so the existing presets already cover their native attack or durability values. `ProjectileItem` exposes throw force but not the Bedrock projectile identifier or captured throwable fields, so it does not justify another preset.
- [x] Add examples for a simple item, a tool or weapon, a wearable, food, and a legacy item.

**Exit:** Each mapped field has a tested network tag type and documented source provenance. Client presentation and server gameplay are listed separately, and unverified tooltip behavior is not advertised as supported.

### Phase 2: Typed block data, traits, and state utilities

- Map Nexly and fork block component, trait, and tag structures to current BedrockData and protocol evidence. Include sound, connection rules, interaction conditions, crop tags, geometry, collision, placement, redstone, ticking, and block-entity-related candidates.
- [x] Add a validated server runtime tag list for Axolotl-MP's `BlockTypeInfo`. This does not model BedrockData's separately captured client palette `blockTags` field.
- [x] Add `BlockPalette::withBlockTags()` for the captured client palette string list. Packet serialization is covered. Client effects remain unverified for the pinned server and client.
- [x] Expose the two captured vanilla block palette tags through `BlockTagId`. Custom namespaced tags remain available to callers.
- [x] Add `BlockPalette::supportShape()` for the captured `stair` value. The `fence` value remains unmodeled until a BDS capture confirms it.
- [x] Add `BlockPalette::withComponent()` as a generic, duplicate-safe extension point. It does not claim schema validation.
- [x] Add `BlockPalette::destructibleByMining()` with the captured protocol 2225 `FloatTag` value. Unit and StartGame packet tests cover its NBT type. Client behavior remains unverified.
- [x] Add `BlockPalette::redstoneConductivity()` with captured `ByteTag` fields. Unit and StartGame packet tests cover both boolean values. It does not implement server redstone behavior, and client behavior remains unverified.
- [x] Add `BlockPalette::precipitationInteractions()` with the captured string field and an enum for observed values. Unit and StartGame packet tests cover the string. Client behavior remains unverified.
- [x] Add `BlockPalette::destructionParticles()` with captured `IntTag` and `StringTag` fields. Unit and StartGame packet tests cover their types and values. Client behavior remains unverified.
- [x] Add `BlockPalette::connectionRule()` with a target string and typed direction list based on protocol 2225 captures. Unit and StartGame packet tests cover ordered values. Client behavior remains unverified.
- [x] Name the captured `none` connection target with `BlockConnectionTarget::NONE` while preserving caller-defined target strings.
- [x] Add `BlockPalette::replaceable()` for the empty compound captured in protocol 2225 block definitions. Unit and StartGame packet tests verify its shape. Client behavior remains unverified.
- [x] Add `BlockPalette::selectionBox()` with captured byte and fixed-length float-list fields. Unit and StartGame packet tests verify the NBT types and values without asserting coordinate units or client targeting behavior.
- [x] Add `BlockPalette::collisionBox()` and an immutable bounds value object for the captured enabled flag and box-list shapes. Unit and StartGame packet tests verify empty and populated lists and float field types. Client behavior and coordinate units remain unverified.
- [x] Add typed liquid detection rules with captured byte and string fields. Unit and StartGame packet tests cover the observed rule forms. Multiple-rule client behavior remains unverified.
- [x] Add `BlockPalette::withCustomGeometry()` from the protocol 2225 compound capture. Unit and StartGame packet tests verify its fields and tag types. Client rendering remains unverified.
- [x] Add `BlockPalette::customGeometry()` to compose that geometry with named materials for model palettes, and use it in the FlowerBlock example.
- [x] Add `BlockPermutation::withCustomGeometry()` using the geometry compound observed in captured block permutations. Unit and StartGame packet tests verify component placement, culling, and NBT tag types. Client behavior remains unverified.
- [x] Add `BlockMaterialInstance` and `BlockPalette::withMaterialInstances()` for the captured named materials form. Unit and StartGame packet tests cover the float, byte, and string tag types. `packed_bools` remains opaque, rejects values outside the signed NBT byte range, and has unverified client rendering semantics.
- [x] Add `BlockStateCondition` and `BlockPermutation` for the captured root-level component list and integer or string equality terms. Boolean terms serialize as Molang literals following Microsoft's block state sample. Unit and StartGame packet tests verify condition order, compound placement, and the captured integer transformation field. Client behavior remains unverified.
- [x] Add `BlockPermutation::withMaterialInstances()` using the material schema captured inside the shelf mushroom permutation. Unit and StartGame packet tests verify the mappings and material compounds and their field tag types. Conditional client rendering remains unverified.
- [x] Add `BlockTransformation` and `BlockPermutation::withTransformation()` for the captured mixed-width transformation fields. Unit and StartGame packet tests verify integer rotation, float pivot/scale/translation, and the only observed version flag byte value. Rotation inputs are validated against the signed NBT `IntTag` range. Client behavior remains unverified.
- [x] Audit the 98 entries in the protocol 2225 block definition capture. All 12 observed component schemas and the root `blockTags` list have typed helpers. See the [capture inventory](docs/maintenance/review-log.md#protocol-2225-block-palette-component-inventory).
- [x] Use `BlockStateSchema` for composable typed state properties, validated values, and NBT conversion. Integer states and integer-backed enum values are checked against the signed NBT `IntTag` range. Do not add a parallel data-trait abstraction. Server behavior traits remain separate candidates and require a specific reusable behavior backed by public Axolotl-MP APIs.
- Add focused typed values for common nested fields such as sound types, collision boxes, block descriptors, and placement conditions.
- Recheck palette inclusion, ordering, network ID mode, collision behavior, and async worker initialization against the pinned official server before porting fork fixes.
- Add reusable state and permutation helpers for facing, half, connection, and growth values beyond the captured equality-condition builder.
- [x] Add a shared facing value mapper and `BlockStateSchema::horizontalFacing()` for typed direction callbacks.
- [x] Add `BlockStateSchema::backedEnum()` for int- and string-backed enum properties with NBT type selection and validated state round trips.
- [x] Add `BlockStateSchema::lightable()` to map Axolotl-MP's `Lightable` interface to a boolean client state without repeating access callbacks.
- For slabs and stairs, treat client permutations and server placement as one archetype workflow. Cover merging, obstruction checks, collision, selection, support faces, drops, and persistence where Axolotl-MP provides the needed behavior.
- Preserve `BlockPalette::fromNbt()` for new or custom schemas and preserve explicit serializer/deserializer support.

**Exit:** Unit and packet tests cover schema types, invalid combinations, state ordering, and generated palette structure. Client-dependent traits remain marked unverified until observed in a supported client.

### Phase 3: Entity API coverage

- Review `EntityDefinition` and `EntityRegistry` against the entity registration workflows present in Nexly and the additional entity API goal for Customies.
- Add factories, typed entity definitions, and constants only where they reduce repeated consumer code and Axolotl-MP exposes the required registration or runtime behavior.
- Inventory the branch's typed properties, save behavior, optional client synchronization, groups, events, filters, and spawn eggs. Add only the portions that map to public Axolotl-MP entity and packet APIs. A native spawn egg item factory is implemented. Typed behavior-pack properties, groups, events, and filters remain unsupported by this server API.
- Keep server entity behavior in consumer entity classes unless Axolotl-MP provides a reusable implementation. Keep AI, navigation, pathfinding, server Molang, and other unsupported behavior-pack systems out of scope.
- [x] Add examples for a basic custom entity, a custom creation factory, and the client resource-pack definition needed for visuals.

**Exit:** Entity identifiers and creation factories use the public Customies API. Any unsupported property, AI, persistence, or client visual behavior is documented with its owning layer.

### Phase 4: Reusable block archetypes

Implement archetypes in small groups. Each group must document which parts are client visuals, server state conversion, and server gameplay.

1. **Directional and partial geometry:** `Stair`, `Slab`, `Wall`, `Fence`, `FenceGate`, `Door`, `Trapdoor`, `Ladder`, and `GlassPane`. Slabs and stairs include server placement and state transitions, not just palette permutations.
2. **Simple stateful and utility blocks:** `Lever`, `Button`, `Lantern`, `Furnace`, and `Hopper`. Inventory, ticking, redstone, and block-entity behavior is included only where official Axolotl-MP exposes a supported implementation.
3. **Nature and growth:** `Crops/Ageable`, `NetherWart`, `Wood`, `Leaves`, `Sapling`, `Farmland`, `GrassPath`, `Flower`, `Cactus`, `Slime`, and colored blocks such as wool and concrete.
4. **Simple visual presets:** `Glass` and other block types whose server state does not need a custom interaction model.

**Exit for each group:** An independent example registers each archetype through the public registry, state round trips are covered, its resource pack is packaged, and all client claims have evidence or an explicit limitation.

- `SlabBlockDefinitionFactory` maps native Axolotl-MP `Slab` behavior to typed client state data. The independent [SlabBlock example](examples/plugins/SlabBlock/README.md) covers native placement and merging, all three state values, and matching custom geometry identifiers in a resource pack. Axolotl-MP integration confirms registration and state generation. Retail-client rendering remains unverified.
- `StairBlockDefinitionFactory` maps native Axolotl-MP `Stair` behavior to facing, half, and corner states. The independent [StairBlock example](examples/plugins/StairBlock/README.md) derives all 40 client geometry variants from native collision boxes. Integration confirms state generation and StartGame palette registration. Retail-client rendering remains unverified.
- `FenceBlockDefinitionFactory` maps the native Axolotl-MP `Fence` connections to four boolean client states. The independent [FenceBlock example](examples/plugins/FenceBlock/README.md) covers all 16 client geometry combinations, and integration checks verify native state generation and StartGame palette registration. Retail-client rendering remains unverified.
- `FenceGateBlockDefinitionFactory` maps native Axolotl-MP `FenceGate` facing, open, and in-wall states. The independent [FenceGateBlock example](examples/plugins/FenceGateBlock/README.md) covers all 16 permutations. Open model geometry is illustrative because the native class returns no collision boxes while open. Integration confirms state generation and StartGame palette registration. Retail-client rendering remains unverified.
- `DoorBlockDefinitionFactory` maps the native Axolotl-MP `Door` facing, half, hinge, and open states. The independent [DoorBlock example](examples/plugins/DoorBlock/README.md) covers all 32 state permutations and 16 geometries derived from native collision boxes. Integration confirms state generation and StartGame palette registration. Retail-client rendering remains unverified.
- `HorizontalFacingBlockDefinitionFactory` maps public `HorizontalFacing` block classes such as `Ladder` to one client string property. The independent [LadderBlock example](examples/plugins/LadderBlock/README.md) covers all four directions with native collision geometry. Integration confirms state generation and StartGame palette registration. Retail-client rendering remains unverified.
- `HorizontalConnectableBlockDefinitionFactory` maps `Fence` and `Thin` connection state through Axolotl-MP's public `HorizontalConnectable` interface. The FenceBlock example uses the dedicated fence factory. The independent [GlassPaneBlock example](examples/plugins/GlassPaneBlock/README.md) covers all 16 connections with geometry derived from native collision boxes and an alpha-tested custom material. Real-client rendering remains open.
- `TrapdoorBlockDefinitionFactory` maps native facing, top-half, and open state. The independent [TrapdoorBlock example](examples/plugins/TrapdoorBlock/README.md) covers all 16 native states and matching geometries derived from collision boxes. Integration confirms state generation and StartGame palette registration. Retail-client rendering remains unverified.
- `LeverBlockDefinitionFactory` maps the pinned Axolotl-MP `LeverFacing` enum to its eight captured Bedrock strings and activation byte. The independent [LeverBlock example](examples/plugins/LeverBlock/README.md) covers all 16 direction and activation permutations. Its geometry is illustrative because the native lever exposes no collision boxes. Integration confirms state generation and StartGame palette registration. Retail-client rendering remains unverified.
- `AgeableBlockDefinitionFactory` maps `Ageable` blocks to an integer state with a caller-selected property name and complete client order. `CropBlockDefinitionFactory` removes repeated maximum-age and client-order setup for Axolotl-MP crops while keeping the consumer-owned state identifier explicit. Unit and StartGame palette tests verify the integer tag type and native Wheat maximum. The independent [CropBlock example](examples/plugins/CropBlock/README.md) covers native wheat growth, while the [NetherWartBlock example](examples/plugins/NetherWartBlock/README.md) exercises the generic helper with a second native ageable class. Retail-client growth visuals remain unverified.
- `FlowerBlock` is a stateless native `Flower` registration example. It keeps the public `BlockDefinition` path and composes captured custom geometry and alpha-test material helpers. Native flower support and flammability remain Axolotl-MP behavior. Retail-client rendering remains unverified.
- `LeavesBlockDefinitionFactory` maps native no-decay and check-decay state to persistent and update byte properties. Unit serialization and StartGame palette tests cover all four state combinations. The independent [LeavesBlock example](examples/plugins/LeavesBlock/README.md) registers `LeavesType::OAK` and uses an alpha-tested texture. Native placement marks leaves persistent. If native decay runs, Axolotl-MP's oak drop table returns vanilla saplings, apples, or sticks according to its native chance rules, not custom sapling items. Real-client rendering remains open.
- `SaplingBlockDefinitionFactory` maps native `Sapling::isReady()` to a namespaced boolean property. Unit round trips and StartGame palette tests verify the byte state type. The independent [SaplingBlock example](examples/plugins/SaplingBlock/README.md) uses Axolotl-MP's native readiness, random ticks, fertilizer growth, and oak tree generation, with a conditional ready-stage texture. The model is illustrative because native saplings have no collision geometry. Real-client rendering remains open.
- `WallBlockDefinitionFactory` maps native wall post and connection state with all 162 combinations. Unit tests verify state round trips, and StartGame tests verify one post byte plus four connection string properties. The independent [WallBlock example](examples/plugins/WallBlock/README.md) registers a native wall and maps the 16 none-or-short connection combinations to a resource pack. Its center post geometry is illustrative because the server currently recalculates short connections only. Retail-client rendering remains open.
- Farmland remains a candidate, not a supported factory. The pinned Axolotl-MP class has an internal water-position cache omitted from its vanilla network mapping. Customies currently requires unique serialized states and exact runtime-state restoration, which rejects a direct wetness-only factory. Revisit only with a tested way to preserve or safely canonicalize that cache.
- A custom `Cactus` currently loses its identifier during inherited growth. The pinned Axolotl-MP `Cactus::onRandomTick()` places `VanillaBlocks::CACTUS()` above the growing block. Defer a native cactus example until Axolotl-MP exposes type-preserving growth or Customies has a supported extension point that avoids copying native gameplay code.
- The pinned Axolotl-MP `Slime` class is `final`, so a custom subclass cannot preserve its native bounce and friction behavior. Defer a slime example until the server provides an extension point. Do not duplicate the native implementation in Customies.
- Axolotl-MP `Wool` and `Concrete` carry a `DyeColor` runtime state through `ColoredTrait`. A reusable custom block factory needs a captured target palette property and order before it can map that state. Do not guess a Bedrock color property or enum order.
- `ButtonBlockDefinitionFactory` maps native `Button` facing and pressed state using the pinned Axolotl-MP six-way facing values. Unit round trips and StartGame palette tests verify `IntTag` facing and `ByteTag` pressed values. The independent [ButtonBlock example](examples/plugins/ButtonBlock/README.md) covers all 12 permutations. Its geometry is illustrative because native buttons expose no collision boxes. Retail-client rendering remains unverified.
- `HopperBlockDefinitionFactory` maps native hopper facing and powered state. Unit round trips and StartGame palette tests verify the five legal facing integers and byte power values. The independent [HopperBlock example](examples/plugins/HopperBlock/README.md) binds Axolotl-MP's registered hopper tile and opens its inventory. The pinned server leaves hopper scheduled updates, redstone, sucking, and item transfer unimplemented, so the example provides no automatic transfer. Retail-client rendering remains open.
- `FurnaceBlockDefinitionFactory` maps native furnace facing and lit state to caller-defined palette properties. Unit and StartGame tests verify cardinal direction strings and byte-backed lit values. The independent [FurnaceBlock example](examples/plugins/FurnaceBlock/README.md) binds Axolotl-MP's registered `NormalFurnace` tile through `BlockIdentifier`. Integration verifies the binding and Axolotl-MP reports the tile as registered. This delegates inventory and smelting to native server code. The pack uses a symmetric full-block texture, and retail-client rendering remains open.
- `LanternBlockDefinitionFactory` maps the native hanging state through a namespaced custom property. Unit and StartGame coverage verify the byte state type. The independent [LanternBlock example](examples/plugins/LanternBlock/README.md) covers floor and hanging state registration with a conditional geometry permutation. Axolotl-MP integration confirms both native states and palette registration. Retail-client rendering remains unverified.
- `PillarBlockDefinitionFactory` maps native `PillarRotation` state to a client string axis property. Unit round trips and StartGame packet tests verify the `x`, `y`, and `z` string enum in Bedrock value order. The independent [PillarBlock example](examples/plugins/PillarBlock/README.md) uses a pack with fixed full-cube face textures, not axis-aware visuals. Real-client rendering remains unverified.
- The independent [LightableBlock example](examples/plugins/LightableBlock/README.md) demonstrates native redstone lamp state serialization using a static vanilla texture. It does not demonstrate state-dependent rendering or close the real-client verification requirement.

- The independent [GrassPathBlock example](examples/plugins/GrassPathBlock/README.md) uses Axolotl-MP's native `GrassPath` shape, support rules, dirt drops, and conversion to vanilla dirt. Its custom palette uses top, side, and bottom materials with retail-client rendering still unverified.

### Phase 5: Recipe parity and developer workflow

- [x] Add a shapeless recipe helper that creates native Axolotl-MP recipes, reusing exact Item and Block ingredient conversion with the shaped factory.
- Add further recipe helpers only for matching behavior verified on both the server and client.
- [x] Add exact, item-tag, and metadata-wildcard recipe ingredient builders and verify their Axolotl-MP matchers plus CraftingDataPacket descriptors. Metadata wildcard depends on an upstream internal compatibility class, and retail-client behavior remains unverified. Custom item tag membership is not registered by Customies.
- [x] Add a furnace recipe factory around Axolotl-MP's native manager and packet path. Retail-client display remains unverified.
- [x] Add an exact-item potion type recipe factory for Axolotl-MP's native brewing matcher and packet converter. Retail-client behavior remains unverified.
- [x] Add a potion container-change factory and verify server matching plus packet serialization. Axolotl-MP preserves serialized input metadata and NBT when replacing the item ID, a native behavior that requires compatible input and output types. Retail-client behavior remains unverified. Exclude custom crafting station enforcement unless official Axolotl-MP adds a public station-validation API.
- [x] Add a source-linked Nexly-to-Customies feature mapping with a direct stair registration migration example.
- [x] Add a crop plugin and matching resource pack with native growth, typed age states, and captured conditional material definitions. Retail-client rendering remains unverified.
- [x] Add independent examples for custom items, tools, armor, food, recipes, crop growth, Nether Wart, flowers, native slabs, fences, walls, hoppers, glass panes, fence gates, stairs, doors, trapdoors, ladders, buttons, levers, pillars, lanterns, furnaces, saplings, leaves, and a lightable block. Retail-client rendering remains unverified.
- [x] Compare Nexly's event-based registration and fluent builders with Customies' explicit registry definitions. `ShapedRecipeFactory::fromPattern()` adopts a compact pattern and symbol map while keeping registration explicit through Axolotl-MP's native `CraftingManager`.
- Keep one typed PHP authoring path. Do not add JSON definitions or attribute discovery in this roadmap. Reopen the decision only if real plugin migrations show repeated setup that factories and typed helpers do not address.
- Document which compatibility values refer to Bedrock network protocol, behavior-pack format, official server capability, or tested client behavior.
- Document server behavior that consumers still implement in PHP and client assets they still provide in resource packs.
- After API parity, evaluate optional typed-PHP code generation, migration output, and pack geometry checks as development tools. Generated PHP must use the same typed definitions and validation path as handwritten code.

**Exit:** A developer can port the README examples using only documented Customies APIs, with no undocumented registration order or raw NBT in the common paths.

### Phase 6: Parity review and release readiness

- Publish the completed capability matrix and update the public API reference and examples index.
- Run the required static, unit, protocol, integration, resource-pack, example packaging, and PHAR checks for each completed implementation unit.
- Validate legacy weapon animation and the supported block archetypes in a real Bedrock client before making rendering or interaction claims.
- Record hosted CI separately from local checks. Build and inspect the PHAR with the pinned DevTools workflow.

**Exit:** No README feature is left unclassified. Any feature still blocked by official Axolotl-MP or client behavior has its evidence, owner, and next action recorded. Customies is described as a Nexly replacement only for the features that passed their applicable checks.

## Scope boundaries

- Do not copy Nexly implementation code or promise source-level API compatibility.
- Do not add unsupported server behavior through guessed packet components or private Axolotl-MP APIs.
- Exclude proxy registry synchronization and multi-protocol support from this roadmap.
- Do not generate or install consumer resource packs automatically. Keep pack ownership and asset licensing explicit.
- Do not claim client rendering, legacy animation, block physics, growth, inventories, or redstone behavior from a packet round trip alone.
- Keep changes additive where practical. Any breaking change to the current Customies registration interface requires a separate migration proposal.

## Developer experience, code quality, and refactor plan

### Agent-first developer experience

- Optimize repository navigation and task completion for agents working with a human reviewer. Keep typed PHP as the single source path for generated and handwritten content.
- Make agent context discoverable through one concise source map, API-to-example-to-test links, supported-surface limits, exact commands, and instructions for preserving protocol evidence. `AGENTS.md` now maps item, block, entity, and recipe guides and APIs to examples and focused tests. Fresh-context agent checks remain open.
- Validate the guidance with fresh-context Codex, Claude, ChatGPT, and Antigravity tasks. Each agent should find the correct API, produce a small change, and run only the relevant checks without inventing support.
- Make common human workflows approachable through copy-ready examples and presets. Keep typed definitions and raw NBT available for customization.
- Keep defaults visible and overridable. Errors should name the field, expected shape, and a concrete fix.
- Replace unexplained protocol strings, limits, and conversions with domain constants or verified enums. Keep user-defined identifiers caller-controlled and do not constantize obvious one-off literals.
- Put validation and NBT construction behind small, deep interfaces. Keep Axolotl-MP reflection inside guarded integration adapters.

### Refactor sequence

The project already uses PSR-4 and PHPStan `level: max`. PHP-CS-Fixer enforces PHP-FIG PER Coding Style 3.0 locally and in CI. `tools/lint.php` checks PHP syntax. The `src` tree keeps most public definitions and value types at its root, with `crafting`, `entity`, `integration`, and `registry` subdomains. Review `ItemComponents`, `BlockPalette`, `BlockRegistry`, and `BlockStatePaletteAdapter` for cohesion before splitting them. Do not split modules based on file size alone.

1. **Capture contracts first.** Map public APIs, startup order, packet behavior, errors, tests, and ownership across definitions, registries, NBT, adapters, and workers.
2. **Adopt one standard (complete).** PHP-FIG [PER Coding Style](https://www.php-fig.org/per/coding-style/) is pinned through PHP-CS-Fixer, checked locally and in CI, and applied in separate formatting-only commits. Keep PSR-4.
3. **Refactor by seam.** Review NBT validation, item/block/entity registries, recipes, lifecycle and packet handling, then workers. Change one ownership boundary at a time, consolidate repeated invariants, and preserve public namespaces unless a migration path is approved.
4. **Prove agent usability.** Keep `AGENTS.md` concise, connect API docs to examples and tests, and validate common change tasks with fresh-context agents before adding tool-specific instruction files.
5. **Review human API usability.** Try common workflows as a beginner and an experienced plugin author. Add helpers only when they reduce setup and keep behavior inspectable.
6. **Consider a generated-code wizard.** Evaluate it after the agent path is clear. Generated PHP must use the typed API and report unsupported fields. A runtime no-code editor remains out of scope until separately approved.

**Refactor exit:** Existing public workflows preserve their observed behavior, each moved or consolidated module has tests at its public interface, static analysis and the selected style check pass, and any public API break has an approved migration path.

### Documentation reduction

The 2026-12-04 inventory counts 25 Markdown files under `docs` and 35,402 whitespace-delimited words, including code, tables, and link text. The review log has 5,293 words. The `examples` tree has 106 Markdown files, many needed to run examples or preserve asset attribution. These counts guide review and are not deletion targets.

1. Classify pages by reader, task, freshness, links, duplication, and evidence value. Repository inspection has no usage analytics, so check links and consumers before removing a page.
2. Keep a short getting-started path, one API/capability reference, focused how-to guides, a brief architecture explanation, and concise maintenance guidance. [x] Move the detailed recipe and creative-group guidance to `creative-and-crafting.md`; `best-practices.md` now links to it. [x] Reduce the block guide's repeated palette schema inventory to one overview linked to the API reference and review log. Continue checking other domain guides for repeated material.
3. Condense the review log to current conclusions with links to existing audits and pinned evidence. **In progress:** official-server verification history is grouped by checkpoint, exact consumer migration records live in the machine-readable inventory, and detailed PowerNukkitX findings live in its audit. HydroGames branch SHAs and upstream issue counts link to their canonical roadmap and audit sources. NK Cosmetics findings remain in its audit, while the review log keeps the decision and verification record. Continue reviewing older records and domain guides, preserving unresolved findings and provenance.
4. Keep example run instructions and license notices. Remove repeated prose only when examples remain usable on their own.
5. Update the docs index and links with each small merge or removal. Add Markdown and link checks to the existing lint workflow, and avoid a whole-site rewrite.

**Documentation exit:** A coding agent can find a working example, the matching contract, and the right check for each supported surface. Public claims have one source of truth, retained pages have a clear reader task, and historical evidence remains traceable without obscuring current guidance.

### Standard references

- [PHP-FIG PER Coding Style](https://www.php-fig.org/per/coding-style/) is the selected PHP style standard enforced by the project. It updates the PSR-12 guidance for newer PHP syntax.
- [PHP-FIG PSR-4](https://www.php-fig.org/psr/psr-4/) describes the class-to-file autoload convention already configured in `composer.json`.
- [Diátaxis](https://diataxis.fr/) is a useful content-type model for keeping tutorial, task guidance, explanation, and reference needs distinct. The current docs layout already follows these categories in part.

## Sources

- [Nexly README at reviewed commit](https://github.com/Zwuiix-cmd/Nexly/blob/17d834d5673843abf0367645c0166aef5184d377/README.md).
- [Nexly `BlockBuilder` at reviewed commit](https://github.com/Zwuiix-cmd/Nexly/blob/17d834d5673843abf0367645c0166aef5184d377/src/Blocks/BlockBuilder.php).
- [Nexly `ItemBuilder` at reviewed commit](https://github.com/Zwuiix-cmd/Nexly/blob/17d834d5673843abf0367645c0166aef5184d377/src/Items/ItemBuilder.php).
- [MymaQc Nexly README at reviewed commit](https://github.com/MymaQc/Nexly/blob/83b6981694d51e1426fb1adc8da829df24ec598a/README.md).
- [MymaQc `BlockSoundType`](https://github.com/MymaQc/Nexly/blob/83b6981694d51e1426fb1adc8da829df24ec598a/src/Blocks/Components/Types/BlockSoundType.php).
- [MymaQc behavior-pack component format map](https://github.com/MymaQc/Nexly/blob/83b6981694d51e1426fb1adc8da829df24ec598a/src/Compatibility/BedrockComponentVersions.php).
- [MymaQc shapeless recipe definition](https://github.com/MymaQc/Nexly/blob/83b6981694d51e1426fb1adc8da829df24ec598a/src/Recipes/Types/ShapelessRecipe.php).
- [Root-Nexly crop tag component](https://github.com/Root-Studios/Root-Nexly/blob/61a05cbd210156a29363bd915f934bb68b410845/src/Blocks/Components/CropsComponent.php).
- [Root-Nexly connection rule component](https://github.com/Root-Studios/Root-Nexly/blob/61a05cbd210156a29363bd915f934bb68b410845/src/Blocks/Components/ConnectionRuleComponent.php).
- [Root-Nexly interaction component](https://github.com/Root-Studios/Root-Nexly/blob/61a05cbd210156a29363bd915f934bb68b410845/src/Blocks/Components/OnInteractComponent.php).
- [Root-Nexly reviewed repository snapshot](https://github.com/Root-Studios/Root-Nexly/tree/61a05cbd210156a29363bd915f934bb68b410845).
- [HydroGames-dev/Customies-lotl branch heads](https://github.com/HydroGames-dev/Customies-lotl/branches).
- [HydroGames block traits and presets](https://github.com/HydroGames-dev/Customies-lotl/tree/ace343d5a5c98a23d7badf76b5a85da1113d8fd1).
- [HydroGames Bedrock updates](https://github.com/HydroGames-dev/Customies-lotl/tree/a61ff6f9ce0a98a53a969862637fd4fa60ea3ce4).
- [HydroGames developer tooling](https://github.com/HydroGames-dev/Customies-lotl/tree/6d5d19a92d635429774ac1b93c41780d3d7a851).
- [HydroGames entity support](https://github.com/HydroGames-dev/Customies-lotl/tree/e3d3aa2b8acfe356c20e636055685993a9e2aa56).
- [HydroGames recipes](https://github.com/HydroGames-dev/Customies-lotl/tree/85dc52e6d8527f46a16aadb9ffbd83d485003b58).
- [Axolotl-MP `CraftingManager` at the pinned revision](https://github.com/axolotl-pm/PocketMine-MP/blob/6726c0e7ce7d7162fd19a7a5c18b461690fb56dd/src/crafting/CraftingManager.php).
- [Axolotl-MP `BlockTypeIds` at the pinned revision](https://github.com/axolotl-pm/PocketMine-MP/blob/6726c0e7ce7d7162fd19a7a5c18b461690fb56dd/src/block/BlockTypeIds.php).
- [Axolotl-MP `BlockStateDictionary` at the pinned revision](https://github.com/axolotl-pm/PocketMine-MP/blob/6726c0e7ce7d7162fd19a7a5c18b461690fb56dd/src/network/mcpe/convert/BlockStateDictionary.php).
- [PowerNukkitX custom content audit](docs/maintenance/audits/powernukkitx.md).
- [Customies supported capabilities](docs/reference/capabilities.md).
- [Customies public API reference](docs/reference/api.md).
- [Customies maintenance and verification rules](docs/maintenance/README.md).
