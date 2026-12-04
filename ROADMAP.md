# Customies Roadmap

**Status:** Implementation in progress. Audit findings, implementation phases, and progress are tracked in this single roadmap.

## Implementation progress

- [x] Adopt PHP-FIG PER Coding Style 3.0, quality checks, and an agent-facing source map.
- [x] Build typed legacy and data-driven item helpers, common item presets, and captured NBT validation. See Phase 1.
- [x] Build typed block palette helpers, state schemas, and native archetype factories. See Phases 2 and 4.
- [x] Add server-matched recipe factories and the native spawn egg factory. See Phases 3 and 5.
- [x] Add standalone examples for supported item, block, recipe, and entity workflows. The [examples index](examples/README.md) lists them. Client rendering is outside this roadmap's verification scope.
- [x] Cover registration, palette ordering, packet round trips, and runtime interoperability with unit, protocol, and Axolotl-MP integration checks.
- [x] Build Customies and all cataloged example plugins with pinned DevTools 4.1.3, then load their PHARs through Axolotl-MP.
- [x] Complete target-matched captures and protocol evidence for protocol-sensitive claims. The [placement-direction capture](docs/maintenance/review-log.md#placement-direction-network-capture-2026-12-05) closes the final listed target-version gap.
- [x] Complete advertised item, block, and recipe workflows plus the requested entity API improvements within Axolotl-MP's supported surface. Remaining behavior-pack entity features, custom station enforcement, and unconfirmed archetypes are classified with their owning API or evidence gap.
- [ ] Finish the staged refactor, fresh-context agent checks, and documentation reduction.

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
- Protocol round trips and official Axolotl-MP integration cover registration behavior. Client rendering, interaction, and legacy animation are outside this roadmap's verification scope.
- The capability reference, migration guide, examples, and maintenance record describe the same supported surface.

## Current capability snapshot

| Capability area | Implemented now | Remaining work |
| --- | --- | --- |
| Items | Data-driven and legacy definitions have typed helpers for common captured fields, with raw NBT extension points. Enchantable slots use the exact-target BDS value set. | Add helpers only for captured shapes and verified semantics. Keep client effects separate from packet serialization. |
| Blocks | `BlockPalette` has typed helpers for captured components, simple full-cube materials, tags, state schemas, and custom geometry. Examples cover the currently supported archetypes. | Add typed fields only when their NBT shape is captured. Add examples when a new supported workflow needs them. |
| Block tags and traits | `BlockTypeTagSet` models Axolotl-MP runtime tags. `BlockPalette::withBlockTags()` and `BlockTagId` model captured client palette tags. `BlockStateSchema` composes validated typed properties, conversion callbacks, and serialized state. | These tag domains are separate. Customies does not provide reusable server behavior traits for collision, friction, or interactions. A second data-trait layer would duplicate `BlockStateSchema`. Add server traits only for concrete behavior backed by public Axolotl-MP APIs. |
| Stateful blocks | Generic state schemas and factories cover ageable blocks, crops, leaves, saplings, pillars, walls, stairs, slabs, fences, gates, doors, trapdoors, ladders, buttons, levers, lanterns, and hoppers. | Resolve native extension gaps for cactus and slime. Target palette evidence shows wool and concrete are separate stateless identifiers; consider a color-to-identifier helper only if it removes meaningful caller boilerplate. |
| Creative inventory | `CreativeGroupRegistry` shares item and block groups while Axolotl-MP owns runtime IDs and mappings. | Keep the migration path documented. Do not add a parallel ID or creative registry. |
| Entities | `EntityDefinition`, `EntityRegistry`, and a native spawn egg factory cover supported registration and creation paths. | Generic properties, groups, events, and filters remain blocked by the pinned Axolotl-MP API. |
| Recipes | Shaped and shapeless recipes, ingredient matchers, furnace recipes, and potion recipe factories use native Axolotl-MP paths. | Add other helpers only when server matching and packet descriptors are verified. Custom station enforcement remains unsupported. |
| Registration | Consumers register explicit typed definitions through registries. Factories support common setup. | Keep one PHP authoring path. Attribute discovery and runtime editors remain out of scope. |
| Constants and values | Captured item and block IDs, NBT keys, tags, and selected finite values have domain constants or value objects. | Continue evidence-based cleanup without constantizing caller-owned identifiers or unverified values. |
| Compatibility | Protocol and pinned server behavior are documented separately from client claims. | Document pack format for release-facing workflows. Client behavior is outside this roadmap's verification scope. |

## Typed API and string policy

- Use constants for stable, library-owned schema names such as Bedrock component IDs, item property IDs, NBT keys, and Customies packet keys. Keep constants grouped by domain instead of combining unrelated strings into one catalog.
- Use a PHP enum or a small value object for a finite field value only after checking its accepted values against the target protocol, BDS or Gophertunnel capture. Preserve the exact wire spelling and NBT tag type.
- Keep developer-defined content identifiers, custom tags, texture keys, sound names, query expressions, and unknown extension component names as caller-supplied strings. Validate their syntax without pretending Customies owns their values or that every string is a Bedrock constant.
- Do not reject an extensible value merely because it is absent from a captured vanilla catalog. Apply membership validation only to fields whose accepted set is verified to be finite.
- `minecraft:enchantable.slot` is a finite Bedrock schema field. The exact-target BDS 1.26.60 schema supplies the values exposed by `EnchantableSlot`; a direct BDS probe rejects `"hammer"` and omits the component from the registry record. Keep caller-owned identifiers, custom tags, texture keys, and sound names as strings; do not confuse them with Bedrock-owned finite values.
- Keep a source revision and evidence note for every new constant or finite value. BedrockData snapshots from a different protocol are useful cross-checks, not proof for the pinned target.

Nexly's README self-reports 41 block components and 58 item components. Those counts are inventory hints, not acceptance criteria by themselves. Its source also contains shaped and shapeless recipe helpers. The reviewed README focuses on custom items and blocks and does not advertise custom entity registration. Entity API work is included here because you explicitly requested it. Each public schema must be mapped to current protocol evidence and its effect must be distinguished from server gameplay behavior. The README comparison still labels Customies legacy items as unsupported. That row is outdated for this local baseline, although client behavior remains unverified.

## Fork review

### MymaQc/Nexly

The fork README emphasizes PHP attributes, automatic registration, creative integration, shaped and shapeless recipes, dynamic mappings, typed components, and dual item formats. Several of these summarize Nexly's existing design rather than introduce fork-only capabilities. The fork-specific material that is useful to Customies is its expanded component catalog, structured nested values, shared validation, and follow-up maintenance of recipes and component definitions.

- Add typed nested values and enums for repeated shapes such as ranges, item or block descriptors, collision boxes, and sound names. Validate finite numbers, list element types, identifiers, and cross-field constraints before NBT serialization.
- Retain the shaped helper and evaluate a shapeless factory around Axolotl-MP's native recipe classes. Keep registration in the native `CraftingManager` and validate identifiers instead of maintaining a second recipe system.
- Keep typed PHP definitions and explicit registration as the only authoring path selected for this roadmap. Do not add attribute discovery or Nexly's global event manager. Customies already has a startup registration seam.
- Use a capability compatibility table, but do not copy `BedrockComponentVersions` as a protocol compatibility source. That table maps behavior-pack format versions. Network NBT support requires protocol evidence; client-only behavior remains outside verification scope.

### Root-Studios/Root-Nexly

This fork has no README on its current branch and appears mainly tailored to a particular server use case. Its useful additions for the roadmap are examples of first-class crop tags, connection rules, and interaction component definitions. They belong in the Phase 2 candidate inventory, subject to target schema and Axolotl-MP support evidence. The fork does not justify a separate Root-specific feature phase.

### HydroGames-dev/Customies-lotl branches

The public branch heads were enumerated and reviewed individually. `master` is the baseline. The other eight heads are feature work and should be treated as proposals, not released Customies guarantees. The branch notes and code report Axolotl server testing, but no retail Bedrock client was connected, so rendering, animation, and client interaction claims remain unverified.

| Branch snapshot | Verified work | Roadmap decision |
| --- | --- | --- |
| [`master`, `730cc5c`](https://github.com/HydroGames-dev/Customies-lotl/tree/730cc5ceb80d405f3fe5a5afcc96b45a673844b2) | Old Customies baseline. | Reference point only. |
| [`feat/block-traits-presets`, `ace343d`](https://github.com/HydroGames-dev/Customies-lotl/tree/ace343d5a5c98a23d7badf76b5a85da1113d8fd1) | Adds reusable placement, connection, and multi-block traits, block and item presets, permutations, and slab and stair examples. Slabs include placement, merging, obstruction checks, collision, targeting, support-face checks, drops, and serialization. The branch also records fixes for stale states, clone ownership, placement direction, connection lookup, and selection-box floats. | Adapt composable state traits and complete server-side slab behavior in Phases 2 and 4. Recheck each behavior against Axolotl-MP's public block APIs. Do not copy the whole abstraction without mapping it to Customies state and palette models. |
| [`claude/customies-bedrock-updates-38f3t5`, `a61ff6f`](https://github.com/HydroGames-dev/Customies-lotl/tree/a61ff6f9ce0a98a53a969862637fd4fa60ea3ce4) | Adds hashed block network IDs for a newer Axolotl-MP protocol feature, collision handling, async worker and restart regressions, a compatibility doctor, 1.26.70 collision-box and projectile changes, item visual fields, and asset geometry checks. | Phase 0 verifies the pinned palette ID model and collision rollback behavior. Add hashed IDs only if official Axolotl-MP requires them. Defer 1.26.70 schema changes until the target protocol and server support them. Consider asset checks as release tooling, separate from protocol support. |
| [`feat/ai-made`, `6d5d19a`](https://github.com/HydroGames-dev/Customies-lotl/tree/6d5d19a92d635429774ac1b93c41780d3d7a851) | Primarily docs, examples, diagnostics and developer tooling. Includes item and block PHP generators, JSON-to-PHP conversion, collision and selection previews, a stair workbench, and a migration tool that emits PHP projects. | Consider a later optional generator and migration tool after parity work. Generated output must call the typed Customies PHP API and identify unsupported or unverified source fields. JSON remains generator input, not a runtime authoring mode. |
| [`feat/entity-support`, `e3d3aa2`](https://github.com/HydroGames-dev/Customies-lotl/tree/e3d3aa2b8acfe356c20e636055685993a9e2aa56) | Adds typed entity properties, optional client synchronization, component groups, events, filters, spawn eggs, entity factories and traits, and server implementations for selected behaviors. It explicitly omits AI, navigation, pathfinding, targeting, riding, inventories, breeding, taming, trading, projectiles, `queue_command`, and server Molang. | Expand Phase 3 to inventory these APIs and selectively support properties, persistence, synchronization, spawn eggs, and server behaviors only where official Axolotl-MP has a matching public path. Do not promise behavior-pack AI or unverified client visuals. |
| [`feat/recipes`, `85dc52e`](https://github.com/HydroGames-dev/Customies-lotl/tree/85dc52e6d8527f46a16aadb9ffbd83d485003b58) | Adds shaped and shapeless recipes, furnace and brewing helpers, typed ingredients, legacy `id:data` parsing, custom item tags, partial-load reporting, and a custom crafting-table listener. Includes fixes for NBT-sensitive recipe matching, wildcard metadata, and invalid item data. | Expand Phase 5 with shapeless recipes, typed ingredients and native furnace or potion helpers where server matching and packet descriptors agree. Exclude custom station enforcement because the pinned Axolotl-MP API does not expose it. Preserve native matching semantics and inspect recipe packet data separately from server matching. |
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
| [BedrockData stable 1.26.66.1 item capture](https://github.com/AxolotlBucketLabs/BedrockData/blob/d718f59519ba9fc8e2264f4efebe91c696f52f8d/data/versions/stable/1.26.66.1/customies/items.json) and [block capture](https://github.com/AxolotlBucketLabs/BedrockData/blob/d718f59519ba9fc8e2264f4efebe91c696f52f8d/data/versions/stable/1.26.66.1/customies/blocks.json) | Provides versioned custom item and block registry data that can be compared with raw NBT or packet representations. The existing Customies review log cites this data, while the pinned Axolotl-MP and BedrockProtocol target in the [PowerNukkitX audit](docs/maintenance/audits/powernukkitx.md) is Bedrock 1.26.60. | Use BedrockData as a searchable cross-check and provenance source. The 1.26.66.1 files are not exact-target evidence for a 1.26.60 server. Do not treat schema-oriented docs or one curated export as the only authority for wire types or runtime behavior. |

## Cross-source conclusions

### What is already implemented

- Customies already has `ItemDefinition::simple()` and `ItemDefinition::legacy()`, typed fluent item helpers, component and property identifiers, and generic component escape hatches.
- Customies already has `BlockDefinition::fullCube()`, typed block palette helpers, generic palette NBT, and explicit state serializer/deserializer callbacks.
- Customies already coordinates creative groups through one registry shared by item and block registration. This is more directly compatible with the current Axolotl-MP object-identity behavior than copying a fork's manager unchanged.
- The current API docs link a BedrockData stable 1.26.66.1 entry, but the pinned server audit records a 1.26.60 target. Keep that entry as a cross-check and record a version-matched source before using it as proof of the target wire schema.
- The API and examples already distinguish legacy payload construction from client rendering. The remaining gap is protocol coverage and evidence, not the absence of any helper or factory; rendering checks are outside scope.

### Patterns worth adapting

- Add only missing typed component values. Centralize finite names, enum-like values, and repeated nested shapes. Use explicit Bedrock tag constructors where a field's type is known.
- Add item and block presets only for repeated common patterns. Presets should return the same validated definitions used by low-level APIs and should let callers override defaults.
- The upstream `initComponent()` pattern can inspire opt-in presets that read a few common values from an item's native type. The existing protected helpers for off-hand use, cooldown, and duration also reduce repeated component setup. Keep these conveniences explicit because client registry data does not implement server-side use behavior.
- The upstream generic `NBT::getTagType()` maps PHP booleans to `ByteTag`, integers to `IntTag`, floats to `FloatTag`, and strings to `StringTag`, then guesses list versus compound from PHP array keys. This is convenient for untyped extension data but cannot express every known field type, such as an integer-valued `ShortTag`. Do not use scalar inference for schema-backed helpers.
- Reduce consumer code with focused block state, permutation, and archetype helpers. Keep registration explicit through Customies registries.
- Preserve meaningful values such as `0`, `false`, and empty collections when a field schema permits them. Do not use truthiness to decide whether to serialize a value.
- Treat component identifiers, item property names, NBT field names, enum values, and server gameplay properties as different namespaces. A constant for one must not be reused as evidence for another.

### Evidence and behavior boundaries

Use these checks for protocol-dependent claims. Bedrock client execution is not part of this roadmap's verification process:

1. Record the exact Bedrock build, protocol, server revision, data dump revision, and source of each capture.
2. Compare raw BDS or BedrockData registry NBT with the matching BedrockProtocol serializer and independent protocol implementations such as Gophertunnel.
3. Verify exact NBT paths, tag IDs, list element types, and packet placement with Customies round trips and official Axolotl-MP integration.
4. Mark rendering, tooltip text, interaction, and animation as unverified when they cannot be established from source-backed data, protocol evidence, or Axolotl-MP behavior. Do not treat packet round trips as proof of these outcomes.

Customies' [existing review log](docs/maintenance/review-log.md) records cross-checks of selected item tag types across BDS exports, Gophertunnel, Cloudburst, and BedrockData. Extend that evidence per field and use a capture matching the pinned protocol before treating a type as current.

Use [AxolotlBucketLabs/BedrockData](https://github.com/AxolotlBucketLabs/BedrockData) as a public, versioned source and tooling base for registry evidence. When it lacks a required target capture or validation step, search for other public captures and independent implementations, then update BedrockData's tools or build a focused, reproducible collector, parser, or comparison tool as appropriate. Record the source revision, exact game build and protocol, transformations, and limitations. Do not make private one-off archives such as `Code.rar` a required source or project dependency.

Microsoft Creator documentation and existing project docs are useful candidate inventories, but their add-on JSON shapes are not automatically the same as network registry NBT. A field with the right name and the wrong tag type may be ignored or may cause registry incompatibility. Keep source documentation, captured wire shape, server behavior, and client-only outcomes as separate facts.

The conversation report that blue tool lines such as `Mining`, `Chop`, and `Farming` may be hardcoded is not verified. Keep these lines outside the supported API claims and do not plan a Bedrock-client experiment for them. Do not add a component solely to reproduce a documentation claim or infer that a registry field changes server mining, attack, or enchantment behavior.

## Proposed interface design

- Keep `ItemDefinition`, `BlockDefinition`, and their registries as the small public registration interface.
- Represent verified item and block fields as typed values or focused builders that own NBT construction and validation.
- Keep raw NBT input as an extension point for schemas that Customies does not model yet.
- Share validation for identifiers, finite numeric values, list contents, and NBT representability instead of duplicating checks in every component value.
- Track compatibility by protocol, pack format, and server support as distinct facts. Keep client-only behavior explicitly unverified and outside the roadmap's acceptance criteria. Never infer network support from a behavior-pack minimum format version.
- Put reusable state conversion and geometry logic in focused archetype modules. An archetype should produce a validated definition and required state callbacks, not mutate a registry globally.
- Reuse official Axolotl-MP block classes and public behavior where they provide the required gameplay. Client components and permutations must not be described as server physics, inventory behavior, growth, or redstone behavior.
- Keep resource-pack models, textures, and behavior-pack logic in consumer-owned packs. Customies can provide independent example packs with attribution.

## Implementation phases

### Phase 0: Freeze the parity inventory

- [x] Inventory the Nexly README features and relevant public source interfaces, including item and block builders, traits, tags, events, creative metadata, and recipes. See the [source audit findings](#source-audit-findings) and [Nexly migration guide](docs/guides/nexly-migration.md).
- [x] Inventory Nexly's shaped and shapeless recipe helpers and Customies' existing `EntityDefinition` and `EntityRegistry`. Record which entity property or behavior gaps are blocked by official Axolotl-MP. See the [migration guide](docs/guides/nexly-migration.md) and [capability reference](docs/reference/capabilities.md).
- [x] Compare the original Nexly implementation with the MymaQc and Root-Studios fork deltas. Record which changes add reusable features and which only adapt the fork for a specific server. See [Fork review](#fork-review).
- [x] Map each README-advertised workflow to Customies status, API, and remaining evidence. See the [Nexly workflow mapping](docs/guides/nexly-migration.md#workflow-mapping). Component-level NBT evidence remains open where listed below; client-only claims are outside the verification scope.
- [x] Record the local test baseline: Axolotl-MP `5.51.3` at [commit `6726c0e`](https://github.com/axolotl-pm/PocketMine-MP/tree/6726c0e7ce7d7162fd19a7a5c18b461690fb56dd), Bedrock `1.26.60`, and protocol `2225`. The pinned dependencies are [BedrockProtocol `64.0.0+bedrock-1.26.60`](https://github.com/axolotl-pm/BedrockProtocol/tree/f9d8b40da3940cef8242b0da34ba41fe49ea7364) and [BedrockData `6.10.0+bedrock-1.26.60`](https://github.com/axolotl-pm/BedrockData/tree/aeb5f24894f1873dde6f7b4f39490ad85ce59094).
- [x] Classify BedrockData stable `1.26.66.1` customies captures as a later-version cross-check, not exact-target evidence for the pinned `1.26.60` protocol.
- Record a matching capture revision and protocol evidence for each protocol-dependent feature before claiming wire-format support.
- For every candidate item or block field, record the source revision and capture type, exact NBT path and tag type, protocol serializer result, and official server behavior. Keep client-only effects explicitly unverified and outside acceptance criteria.
- Compare matching versioned BedrockData entries with BDS or Gophertunnel captures and the pinned BedrockProtocol implementation. Use Microsoft and project documentation as a candidate list, not as sole proof of network shape.
- [x] Close remaining evidence gaps with public, reproducible sources and tools. Local BedrockData commits `4c05403`, `98b2b9a`, and `6718520` add storage-item and block-placer BDS probes, loss-preserving export and validation, and local authentication support. Authenticated BDS `1.26.60.6` captures verify the non-empty `storage_item.allowed_items` and `block_placer.use_on` descriptor shapes. The target-version `minecraft:placement_direction` probe from local BedrockData commit `1cdf45e` now has a Gophertunnel protocol 2225 capture. The local encrypted login cache worked without device-code sign-in. The [review log](docs/maintenance/review-log.md#placement-direction-network-capture-2026-12-05) records the source metadata, archive checksum, exact non-empty tag types, and the remaining empty-list limitation. Preserve provenance and do not infer client behavior from packet data.
- [x] Confirmed Axolotl-MP allocates runtime block type IDs sequentially from `FIRST_UNUSED_BLOCK_ID`. This is separate from protocol state dictionary IDs.
- [x] Confirmed Customies assigns protocol state dictionary indices after sorting block names by FNV-64 hash, while client `vanilla_block_data.block_id` values are sequential from the first value after the vanilla maximum. Custom palette entries use the same stable FNV-64 name ordering.
- [x] Confirmed `ContentPacketListener` appends custom entries to the vanilla `StartGame` block palette, and the integration test preserves custom entries through BedrockProtocol encode and decode.
- [x] Verify the collision boundary for the pinned Axolotl-MP implementation. Runtime block type IDs are sequential and network state IDs are assigned by the state dictionary, so Hydro's hashed-ID proposal is not applicable. Integration coverage confirms a duplicate custom palette identifier is rejected before native registration and leaves the existing block intact.
- [x] Compare Hydro's placement direction, state ownership, connection lookup, slab placement, and selection-box work with Customies and pinned Axolotl-MP. No regression fix is missing in Customies-owned code. Server placement and connection updates belong to native Axolotl-MP blocks. The target BDS schema and [protocol 2225 capture](docs/maintenance/review-log.md#placement-direction-network-capture-2026-12-05) confirm that `minecraft:placement_direction` appears in network `BlockPalette` traits. The empty `blocks_to_corner_with` list's element type and client behavior remain unverified, so the generic `BlockPalette::fromNbt()` extension remains the supported path. Captured palette serialization already has typed tests.
- [x] Verify item-tag, wildcard-metadata, and exact-NBT recipe semantics against Axolotl-MP matchers and BedrockProtocol descriptors. Customies covers tags and wildcard metadata with typed helpers, and `RecipeIngredientFactory::exact()` rejects named-tag items because the client descriptor cannot represent the server matcher constraint.
- [x] Decide which Nexly source-level convenience APIs have a real migration value beyond the README feature set. Keep explicit registry calls and typed PHP definitions. Do not add global event registration or attribute discovery. See the [migration guide](docs/guides/nexly-migration.md).

**Exit:** The matrix in this roadmap is replaced or supplemented with a complete, source-backed parity table. Every protocol-sensitive candidate has an evidence status and source provenance. No component counts or documentation-only claims are treated as proof of compatibility.

### Phase 1: Typed item component coverage

- [x] Map Nexly's advertised item workflows to Customies APIs and protocol evidence. Add typed helpers only for captured fields and keep raw NBT escape hatches for forward compatibility.
- [x] Inventory all 122 raw custom item captures. Every observed `minecraft:*` component has an `ItemComponentId` constant. Nexly-only component and property IDs stay deferred until target evidence exists. The captures use `hidden_in_commands`, not Nexly's `is_hidden_in_commands`; see the pinned [component IDs](https://github.com/Zwuiix-cmd/Nexly/blob/17d834d5673843abf0367645c0166aef5184d377/src/Items/Components/DataDriven/DataDrivenComponentIds.php) and [property IDs](https://github.com/Zwuiix-cmd/Nexly/blob/17d834d5673843abf0367645c0166aef5184d377/src/Items/Components/DataDriven/Property/PropertyComponentIds.php).
- [x] Cross-check BedrockData stable 1.26.66.1 records against raw NBT captures. Captures establish `publisher_on_use_on.autoSucceedOnClient` as byte, `minecraft:block` as string, camera values as floats, spear reach values as nested float/short compounds, and use-modifier sound fields as strings with `emit_vibrations` as byte. These are later-version cross-checks, not exact 1.26.60 protocol evidence; client effects are outside verification scope.
- [x] Verify nonempty `minecraft:storage_item.allowed_items` descriptor encoding. The exact-target BDS `1.26.60.6` / protocol `2225` capture confirms a `List<Compound>` whose entries contain `name: String`; unit and ItemRegistryPacket round-trip tests cover the captured `minecraft:stone` and `minecraft:iron_ingot` descriptors. See the [capture record](docs/maintenance/review-log.md#storage-item-allowlist-capture).
- [x] Add typed helpers for the eight components found in 91 captured legacy item records: `block`, `camera`, `foil`, `food`, `max_stack_size`, `seed`, `stacked_by_data`, and `use_duration`. Both item APIs share validated seed serialization.
- [x] Convert `useModifiers()` seconds with Axolotl-MP's tick-rate constant and reject derived `IntTag` values outside the signed range.
- [x] Add typed byte properties for `allow_off_hand`, `liquid_clipped`, `should_despawn`, and `stacked_by_data`; add `frameCount()` with the captured `IntTag` type. Unit tests cover their tag widths. Animation behavior remains outside verification scope.
- [x] Enumerate the exact-target `minecraft:enchantable.slot` values as `EnchantableSlot` constants and reject unsupported strings before serialization. The BDS probe rejects `hammer`; the [review log](docs/maintenance/review-log.md#enchantable-slot-validation) records the schema and server response.
- [x] Expose captured `ItemTagId` values. Only `PLANKS` has verified native matcher membership; other constants name strings without claiming recipe membership.
- [x] Add opt-in `Food`, `Armor`, `Durable`, and `Tool` presets derived from native Axolotl-MP classes. `Bow` and `Trident` use `Tool`; `FishingRod` uses `Durable`. Keep digger tags and mining speed explicit. `ProjectileItem` does not expose enough captured data for another preset.
- [x] Preserve valid zero, false, and empty values with explicit NBT constructors and validation. Keep `component()` and `itemProperty()` as forward-compatible escape hatches.
- [x] Add standalone examples for simple, legacy, tool, weapon, wearable, and food items. Client presentation and tooltip behavior remain outside verification scope.

**Exit:** Each mapped field has a tested network tag type and documented source provenance. Server gameplay is documented separately. Client presentation and tooltip behavior remain outside verification scope and are not advertised as supported.

### Phase 2: Typed block data, traits, and state utilities

- [x] Keep Axolotl-MP runtime `BlockTypeInfo` tags separate from the client palette `blockTags` list. `BlockTagId` names captured vanilla values; custom namespaced tags remain caller-defined.
- [x] Add typed `BlockPalette` helpers for all 12 component schemas observed across 98 protocol 2225 block definitions: collision box, connection rule, destructible by mining, destruction particles, geometry, liquid detection, materials, precipitation interactions, redstone conductivity, replaceable, selection box, and support shape. Add a separate helper for root-level `blockTags`. The [API reference](docs/reference/api.md#block-palette) describes each field; the [review log](docs/maintenance/review-log.md#protocol-2225-block-palette-component-inventory) records capture provenance.
- [x] Add typed geometry, material, permutation, condition, and transformation builders. Keep `BlockPalette::fromNbt()` for custom schemas and preserve explicit serializer/deserializer callbacks.
- [x] Add `BlockStateSchema` for boolean, integer, and string properties, backed enums, horizontal facing, and lightable state. Generated values use validated Bedrock NBT types and explicit client ordering. Do not add a parallel trait abstraction.
- [x] Cover palette state values, enum completeness, ordering, serialization, and registration boundaries through unit, StartGame, and Axolotl-MP integration checks. Phase 0 records the native runtime ID, palette ordering, and async worker findings.
- [x] Review repeatable nested workflows against the target capture. Existing typed APIs cover item descriptors, finite enchantable slots, caller-defined sound strings, block geometry, and placement conditions. `BlockPlacerTarget` now builds name-only, typed state, and tag-only `useOn` descriptors while preserving the identifier-string shorthand. Bedrock 1.26.60.6 capture and ItemRegistry packet tests verify the descriptor shapes; query matching and placement behavior remain unverified. See the [block placer capture](docs/maintenance/review-log.md#block-placer-use_on-filter-capture-2026-12-04).
- [x] Capture `minecraft:placement_direction` in the target network block palette. BDS `1.26.60.6` and Gophertunnel `v1.63.0` confirm the `traits` path, byte `enabled_states`, string `name`, and float `y_rotation_offset`. The empty `blocks_to_corner_with` element type and client behavior remain unverified. Defer a typed helper until a non-empty list capture resolves the tag type. See the [placement direction capture](docs/maintenance/review-log.md#placement-direction-network-capture-2026-12-05).
- [x] Review reusable server behavior against Customies' native archetypes and public Axolotl-MP paths. Archetype factories delegate gameplay to native classes; state schemas describe serialization and conversion. No separate behavior trait is justified without a concrete public API gap. Revisit if one appears.
- Keep client effects outside verification scope. Protocol serialization proves field shape only.

**Exit:** Unit and packet tests cover schema types, invalid combinations, state ordering, and generated palette structure. Client-dependent traits remain outside verification scope and are not presented as supported behavior.

### Phase 3: Entity API coverage

- [x] Compare `EntityDefinition` and `EntityRegistry` with Nexly's advertised workflows and the additional entity API goal for Customies. Nexly does not advertise custom entity registration; the extra entity scope is the user's request.
- [x] Inventory entity properties, save behavior, actor identifiers, groups, events, filters, and spawn eggs against pinned Axolotl-MP. Customies supports actor registration, native entity creation and save names, optional behavior identifiers, and a spawn egg factory. Typed behavior-pack properties, groups, events, and filters are not exposed by this server API.
- [x] Add factories and typed definitions only where they reduce repeated consumer code and Axolotl-MP exposes the needed behavior. `EntityDefinition` and `EntitySpawnEggFactory` cover the supported registration and creation paths; see the [entity API reference](docs/reference/api.md#entityregistry) and [entity guide](docs/guides/entities.md).
- Keep server entity behavior in consumer entity classes unless Axolotl-MP provides a reusable implementation. Keep AI, navigation, pathfinding, server Molang, and other unsupported behavior-pack systems out of scope.
- [x] Add examples for a basic custom entity, a custom creation factory, and the client resource-pack definition needed for visuals.

**Exit:** Entity identifiers and creation factories use the public Customies API. Any unsupported property, AI, persistence, or client visual behavior is documented with its owning layer.

### Phase 4: Reusable block archetypes

Implement archetypes in small groups. Each group must document which parts are client visuals, server state conversion, and server gameplay.

1. **Directional and partial geometry:** `Stair`, `Slab`, `Wall`, `Fence`, `FenceGate`, `Door`, `Trapdoor`, `Ladder`, and `GlassPane`. Slabs and stairs include server placement and state transitions, not just palette permutations.
2. **Simple stateful and utility blocks:** `Lever`, `Button`, `Lantern`, `Furnace`, and `Hopper`. Inventory, ticking, redstone, and block-entity behavior is included only where official Axolotl-MP exposes a supported implementation.
3. **Nature and growth:** `Crops/Ageable`, `NetherWart`, `Wood`, `Leaves`, `Sapling`, `Farmland`, `GrassPath`, `Flower`, `Cactus`, `Slime`, and colored blocks such as wool and concrete.
4. **Simple visual presets:** `Glass` and other block types whose server state does not need a custom interaction model.

**Exit for each group:** An independent example registers each supported archetype through the public registry, state round trips are covered, and its resource pack is packaged. Client-only appearance and interaction remain explicitly unverified and are not release acceptance criteria.

- [x] Add native state factories for slabs, stairs, walls, fences and gates, doors, trapdoors, horizontal-facing and connectable blocks, levers, buttons, lanterns, furnaces, hoppers, ageable blocks and crops, leaves, saplings, and pillars. `BlockPalette::fullCube()` and `BlockDefinition::customGeometry()` cover common visual definitions without native state factories.
- [x] Add standalone plugin and resource-pack examples for supported archetypes, including stateless Flower, Grass Path, and Lightable examples. The [examples index](examples/README.md) links the installable pairs and their native behavior limits.
- [x] Cover generated state permutations, explicit Bedrock client ordering, registration, StartGame serialization, and async worker registration through focused tests and Axolotl-MP integration.
- **Geometry limits:** Button and lever models are illustrative because Axolotl-MP exposes no collision boxes for them. Fence-gate open geometry is also illustrative. Individual example READMEs describe these model constraints.
- **Native gameplay limits:** Furnace uses Axolotl-MP's registered tile for inventory and smelting. Hopper exposes an openable inventory, while hopper updates, redstone, sucking, and transfer are unimplemented. Factories serialize state; native classes own placement, growth, drops, and interactions.
- **Deferred:** Farmland has an internal water-position cache that conflicts with Customies' exact runtime-state round trips. Native cactus growth places a vanilla cactus and loses the custom identifier. `Slime` is final. The target palette has 16 separate wool identifiers and 16 separate concrete identifiers, each with an empty state map; it does not define a shared color state ([evidence](docs/maintenance/review-log.md#wool-and-concrete-palette-structure-2026-12-05)). Add a `DyeColor`-to-identifier helper only if examples or consumers show that it materially simplifies authoring. Revisit native gameplay gaps only with a public extension point; do not copy native gameplay or guess client schemas.

### Phase 5: Recipe parity and developer workflow

- [x] Add shaped and shapeless factories with Axolotl-MP-native matching, compact pattern maps, and exact Item or Block ingredient conversion. Register recipes explicitly through the native `CraftingManager`.
- [x] Add exact, item-tag, and metadata-wildcard ingredient factories. Server matcher and `CraftingDataPacket` descriptors are covered. Wildcard metadata uses an Axolotl-MP internal compatibility adapter. Custom item tag membership is not registered by Customies, and recipe inputs cannot express arbitrary custom item NBT constraints.
- [x] Add furnace, exact-item potion type, and potion container-change factories around native matching and packet paths. Container-change recipes preserve serialized input metadata and NBT when replacing compatible item types.
- [x] Map Nexly registration workflows to Customies with a stair migration example. Keep typed PHP definitions as the only authoring path; do not add global event discovery, attribute registration, or a parallel JSON registry.
- [x] Add an installable recipe example. See the [examples index](examples/README.md) for the catalog and each README for server behavior and pack requirements.
- Keep station enforcement out of scope until Axolotl-MP exposes public recipe station validation. Keep server behavior in PHP classes and client geometry in consumer resource packs.
- After parity, evaluate optional typed-PHP generation, migration output, and pack geometry checks. Generated PHP must use the same definitions and validation as handwritten code.
- Document game version, network protocol, behavior-pack format, and Axolotl-MP support as separate compatibility facts. Label client-only display behavior unverified; do not add a Bedrock-client verification step.

**Exit:** A developer can port the advertised recipe workflows using documented Customies APIs. Unsupported station behavior is stated with its owning layer, and client-only recipe display behavior remains outside verification scope.

### Phase 6: Parity review and release readiness

- Publish the completed capability matrix and update the public API reference and examples index.
- Run the required static, unit, protocol, integration, resource-pack, example packaging, and PHAR checks for each completed implementation unit.
- Record hosted CI separately from local checks. Build and inspect the PHAR with the pinned DevTools workflow.

**Exit:** No README feature is left unclassified. Any feature blocked by official Axolotl-MP has its evidence, owner, and next action recorded. Client-only outcomes are labeled unverified and do not block release readiness. Customies is described as a Nexly replacement only for the features that passed their applicable protocol and server checks.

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
- Make agent context discoverable through one concise source map, API-to-example-to-test links, supported-surface limits, exact commands, and instructions for preserving protocol evidence. **Complete:** `AGENTS.md` maps item, block, entity, and recipe guides and APIs to examples and focused tests.
- Validate the guidance with fresh-context Codex, Claude, ChatGPT, and Antigravity tasks. Each agent should find the correct API, make a small focused change, and run only the relevant checks without inventing support. **In progress:** Codex navigation and edit-and-check tasks now cover item, block, entity, and recipe. Claude, Antigravity, and a separate fresh-context ChatGPT validation remain open.
- Make common human workflows approachable through copy-ready examples and presets. Keep typed definitions and raw NBT available for customization.
- Keep defaults visible and overridable. Errors should name the field, expected shape, and a concrete fix.
- Replace unexplained protocol strings, limits, and conversions with domain constants or verified enums. Keep user-defined identifiers caller-controlled and do not constantize obvious one-off literals.
- Put validation and NBT construction behind small, deep interfaces. Keep Axolotl-MP reflection inside guarded integration adapters.

### Refactor sequence

The project already uses PSR-4 and PHPStan `level: max`. PHP-CS-Fixer enforces PHP-FIG PER Coding Style 3.0 locally and in CI. `tools/lint.php` checks PHP syntax. The `src` tree keeps most public definitions and value types at its root, with `crafting`, `entity`, `integration`, and `registry` subdomains. Review `ItemComponents`, `BlockPalette`, `BlockRegistry`, and `ContentRegistry` for cohesion before further splits. Do not split modules based on file size alone.

1. **Capture contracts first.** Map public APIs, startup order, packet behavior, errors, tests, and ownership across definitions, registries, NBT, adapters, and workers.
2. **Adopt one standard (complete).** PHP-FIG [PER Coding Style](https://www.php-fig.org/per/coding-style/) is pinned through PHP-CS-Fixer, checked locally and in CI, and applied in separate formatting-only commits. Keep PSR-4.
3. **Refactor by seam (complete for the current audit).** Block palette validation, canonical block-state identity, block palette/dictionary adapters, block state permutation resolution, shared block factory and worker result validation, entity factory result validation, item serializer/deserializer/parser integration, shared custom item and recipe result validation, NBT signed-short bounds, and block state handler/parser integration have focused owners. `NonEmptyTypedList` shares repeated state-order checks across nine block archetype factories. Factories with completeness and uniqueness checks retain their specialized validation. The 2026-12-05 review found no further split justified by a repeated invariant or smaller interface. The current `composer check` passed PHPStan, 361 tests with 1,251 assertions, protocol round trips, and Axolotl-MP integration. Preserve public namespaces and reopen this step only when a concrete seam warrants more work.
   **Initial seams:** Client palette state-order and property validation lives in an internal validator. Runtime and network registration share one canonical block-state key. `ContentRegistry` separates StartGame palette construction from Axolotl-MP state dictionary mutation.
4. **Prove agent usability.** **In progress:** `AGENTS.md` maps each surface to its contract, example, and tests, and directs agents to task-scoped maintenance evidence. Fresh-context Codex navigation and edit-and-check tasks cover item, block, entity, and recipe. The item task added a typed `EnchantableSlot` example and passed the focused unit test, full core check, example lint, DevTools builds, pack validation, and PHAR loader smoke test. Block, entity, and recipe tasks corrected concrete guide gaps and passed Markdown lint. Claude, Antigravity, and a separate fresh-context ChatGPT validation remain open.
5. **Review human API usability (complete for current workflows).** Fresh-context tasks walked item, block, entity, and recipe registration from guides to examples, API contracts, and focused tests. They identified guidance fixes recorded above. Typed definitions, factories, presets, and escape hatches cover the sampled basic and advanced paths. No additional helper was justified. Revisit this review when consumer evidence shows repeated setup.
6. **Consider a generated-code wizard.** Evaluate it after the agent path is clear. Generated PHP must use the typed API and report unsupported fields. A runtime no-code editor remains out of scope until separately approved.

**Refactor exit:** Existing public workflows preserve their observed behavior, each moved or consolidated module has tests at its public interface, static analysis and the selected style check pass, and any public API break has an approved migration path.

### Documentation reduction

The 2026-12-05 inventory counts 25 Markdown files under `docs` and 32,441 whitespace-delimited words, including code, tables, and link text. The review log has 4,196 words. The block guide fell from 3,447 to 1,404 words after its archetype walkthroughs moved to linked examples. The item guide fell from 1,274 to 1,229 words after removing a repeated gameplay caveat. The `examples` tree has 106 Markdown files, many needed to run examples or preserve asset attribution. These counts guide review and are not deletion targets.

The desk audit classifies 1 tutorial, 12 how-to guides, 9 references, and 2 explanations; `docs/index.md` is the landing page. Item, block, entity, and recipe adoption needs are directly confirmed by the user. No search analytics, support-ticket corpus, or user-test results were provided, so numeric rubric scores and additional page gaps are not inferred. Keep the long API reference and review log for their separate contract and evidence roles; remove duplicated narration when it can be verified safely.

1. Classify pages by reader, task, freshness, links, duplication, and evidence value. The 2026-12-04 tree audit found three maintainer pages missing from `docs/index.md` and two path mismatches; all 24 other pages are now indexed, and the explanation/how-to files now live in their matching directories. No separate documentation generator or navigation config exists. Repository inspection has no usage analytics, so check links and consumers before removing a page.
2. Keep a short getting-started path, one API/capability reference, focused how-to guides, a brief architecture explanation, and concise maintenance guidance. [x] Move the detailed recipe and creative-group guidance to `creative-and-crafting.md`; `best-practices.md` now links to it. [x] Reduce the block guide's repeated palette schema inventory to one overview linked to the API reference and review log. [x] Replace repeated archetype walkthroughs with a linked example index while keeping registration code and pack requirements in each example. [x] Remove the duplicate wall archetype summary while retaining the server limit and example pack scope. [x] Consolidate repeated client-rendering caveats into the block guide's opening scope note while retaining specific pack-geometry and material limits. [x] Move the general item gameplay reminder beside the component overview and remove its repeated closing caveat; keep projectile and stat limits beside their helpers. [x] Remove the remaining repeated block guide client-rendering reminder below the example table. [x] Reduce open-value details in best practices to principles and canonical links. [x] Remove migration-table client caveats already covered by its scope note. [x] Consolidate repeated recipe-client limits under the API factory scope note. [x] Correct the stair and slab migration row to reflect their existing examples.
3. Keep the review log focused on conclusions and links to evidence. **Complete:** official-server checks are grouped by checkpoint. The consumer inventory owns migration and API validation evidence. PowerNukkitX and NK Cosmetics audits hold detailed findings. The review log retains their decisions and verification records. The roadmap branch matrix owns HydroGames branch SHAs, features, and dispositions. The review log keeps separate block and palette evidence. Item-icon history is condensed. [x] Link the consumer ergonomics summary to canonical guides and keep exact validation details in the inventory. [x] Consolidate repeated BlockRegistry client verification caveats under its scope note. The protocol 2225 item capture retains exact field types. [x] Condense armor-stat history to captured fields, server behavior, and lore evidence. [x] Mark stair/slab deferral as a dated checkpoint and shorten legacy-item history to its capture and verification. [x] Condense the pre-publication review to its release precaution and remove the duplicated 404 note. [x] Consolidate repeated BlockPalette client-behavior caveats under one scope note in the API reference. [x] Consolidate repeated block factory pack-geometry caveats under the BlockRegistry section note. [x] Consolidate repeated item component client caveats under the typed-components scope note. [x] Move repeated retail-client recipe verification limits to the recipe guide opening. [x] Link review-log record-format guidance to the maintenance procedure and retain its evidence-specific rules. [x] Condense the NK Cosmetics review summary to its decision and audit link while retaining verification results. [x] Link the current baseline row to detailed validation results instead of repeating metrics. [x] Condense the current baseline verification summary to its checkpoint link. [x] Link protocol baseline summaries to their dated comparison records. The 2026-12-05 review pass consolidated the remaining current caveats and retained distinct evidence, limits, and provenance.
4. Keep example run instructions and license notices. Remove repeated prose only when examples remain usable on their own.
5. Update the docs index and links with each small merge or removal. [x] Link the block guide palette section to the new `BlockPalette` helper reference. Add Markdown and link checks to the existing lint workflow, and avoid a whole-site rewrite.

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
