# Maintenance review log

This file records evidence and checkpoints that future maintainers can resume. Entries state what was actually inspected. An observed version, API response, or branch tip is not automatically a reviewed code checkpoint.

Later entries supersede earlier status statements. PHP 8.5 and Golem results are retained as historical evidence only.

## Current baseline

Last updated: 2026-12-05.

| Repository or source | Reviewed checkpoint | Finding or remaining work |
| --- | --- | --- |
| Customies local `main` | Code through `351fd28` passed `composer run check` on PHP 8.4.27: PHPStan reported zero errors, PHPUnit passed 361 tests/1,251 assertions, and protocol and Axolotl-MP integration checks passed. See the [typed state-list refactor checkpoint](#typed-block-state-list-validation-2026-12-05) for PHAR and resource-pack evidence. | These checks are local against Axolotl-MP commit `6726c0e7ce7d7162fd19a7a5c18b461690fb56dd`. Hosted CI and retail-client behavior were not tested. |
| Axolotl-MP test checkout | Official source commit `6726c0e7ce7d7162fd19a7a5c18b461690fb56dd`, used for local integration and PHPStan. | This is the tested source pin. The table does not claim it is the latest remote `stable` head. |
| BedrockProtocol | Axolotl-MP lockfile pin `64.0.0+bedrock-1.26.60` at [commit `f9d8b40da3940cef8242b0da34ba41fe49ea7364`](https://github.com/axolotl-pm/BedrockProtocol/commit/f9d8b40da3940cef8242b0da34ba41fe49ea7364). | The exact diff to `64.0.1+bedrock-1.26.60` was reviewed. It adds read-side limits to variable-length packet lists but does not change `ItemRegistryPacket` or `StartGamePacket`; see the [diff review](#bedrockprotocol-packet-list-limits-2026-12-04). The pinned dependency remains unchanged and was not retested at `64.0.1`. |
| AxolotlBucketLabs/DevTools | Current build workflow and CLI pin [commit `ced366aefd00f3023100319bb69bc1d650a91ccc`](https://github.com/AxolotlBucketLabs/DevTools/commit/ced366aefd00f3023100319bb69bc1d650a91ccc), tag `v4.1.3`. | The full `v4.1.1` to `v4.1.3` diff was reviewed. It changes reusable workflows, release metadata, documentation, and tests. It does not change the composite action or CLI build code used by Customies. |
| Minecraft Bedrock | Axolotl-MP source and lockfile identify Bedrock `1.26.60`, protocol `2225`. Official BDS `1.26.60.6` capture with Gophertunnel `v1.63.0` advertised that exact protocol. | This verifies the captured server registry and schema only; client presentation and gameplay effects are outside scope. |
| Mojang protocol documentation | Stable metadata tags `v1.26.60` (`0879ab5c4c70be1bd520e32a8c49ea4a155616d6`) and `v1.26.66` (`d011926b11583430de5d5c49f9c4e53eb7d1fe58`) each contain 1,014 JSON files with identical contents. Both releases use protocol `2225`; the official changelog reports no intervening stable packet changes. | This is a packet-schema cross-check only. Exact component NBT shapes still require captured data; a matching protocol does not prove unchanged client behavior. The generated `1.26.60` packet page displays `1.26.60-beta.0`; the release metadata assets were compared directly. |
| Microsoft Minecraft Samples | Example asset source commit `5e04b6f719c316b0611f569af0cab7d6e9a2fb26`, recorded in pack attribution. | Existing examples cite their asset inputs and notices. Do not auto-sync. Recheck individual file licenses and source paths for each asset change. |

## Verification record

### Current validation policy

See [Testing Customies](testing.md) for current commands and evidence limits. The dated entries below record historical results, not current requirements.

### Typed block state list validation (2026-12-05)

`NonEmptyTypedList` now shares nonempty-list and exact value-type checks across nine block archetype factories. Factories with required counts, complete state combinations, or uniqueness checks keep those specialized rules locally. At Customies commit `351fd28`, `composer run check` passed on PHP 8.4.27 against Axolotl-MP `6726c0e7ce7d7162fd19a7a5c18b461690fb56dd`: PHPStan had zero errors, PHPUnit passed 361 tests and 1,251 assertions, and protocol and integration checks passed. DevTools `4.1.3` built `Customies.phar` with SHA-256 `5197317fef5ca56d3c13b0d48ab404f1c287e8662b0ab5478536561d13cfafc3`; the Axolotl-MP loader accepted Customies and 36 example PHARs. Separately, the resource-pack loader verified 34 packs, transfer chunks, and hashes. These are local checks; hosted CI and client behavior remain unverified.

### Typed block-placer filters (2026-12-04)

After adding `ItemComponents::blockPlacer(useOn: [...])`, `composer run check` passed on PHP 8.4.27 against pinned Axolotl-MP source `6726c0e7ce7d7162fd19a7a5c18b461690fb56dd`: PHPStan reported zero errors, PHPUnit passed 354 tests and 1,224 assertions, and protocol plus Axolotl-MP integration checks passed. `composer run test:phar` also passed with `AXOLOTL_POCKETMINE_ROOT` set to that source checkout; `PharPluginLoader` loaded and initialized Customies. The documentation lint covered 134 Markdown files and 58 PHP snippets. These are local checks; hosted CI and retail-client behavior were not tested.

### BedrockProtocol packet-list limits (2026-12-04)

The diff from Axolotl-MP's pinned BedrockProtocol commit `f9d8b40da3940cef8242b0da34ba41fe49ea7364` to [`64.0.1+bedrock-1.26.60` commit `cfbe298338c41fe3b15a46b41be1e2a62aebf825`](https://github.com/axolotl-pm/BedrockProtocol/commit/cfbe298338c41fe3b15a46b41be1e2a62aebf825) adds maximum counts to 45 decoded packet lists. The diff does not modify `ItemRegistryPacket`, `StartGamePacket`, or their registry and block-palette serialization paths. The shapeless recipe decoder caps inputs at 128, while Customies' factory already rejects more than nine. `CommonTypes::writeList()` remains unchanged and has no corresponding new outbound cap. No Customies registry bound or payload workaround is indicated. This is a source diff review; Customies remains pinned to `64.0.0` and has not been tested against `64.0.1`.

### Mojang stable protocol comparison (2026-12-04)

The official [`v1.26.60` metadata archive](https://github.com/Mojang/bedrock-protocol-docs/releases/download/v1.26.60/metadata.zip) (SHA-256 `a030a45d825b9ec8ea6bb744283648d5db1c0111592a8fd5eb0096ff05a0464b`) and [`v1.26.66` metadata archive](https://github.com/Mojang/bedrock-protocol-docs/releases/download/v1.26.66/metadata.zip) (SHA-256 `039b33d9b5d4610517a054637be35d17edc13c3071eb4ddc8412925b81830c8d`) each contain 1,014 JSON files. SHA-256 comparison of every extracted file found identical contents across both releases, including ItemRegistry, StartGame block properties, and CraftingData schemas. The official [stable changelog](https://mojang.github.io/bedrock-protocol-docs/changelog/) also reports protocol `2225` and no packet changes in `1.26.61`, `.62`, `.65`, and `.66`. The generated [1.26.60 packet pages](https://mojang.github.io/bedrock-protocol-docs/1.26.60/packets/item-registry-packet/) display `1.26.60-beta.0`; this comparison uses the release-tagged metadata archives directly. These schemas establish packet structure only, not inner custom-component NBT values, server gameplay, or client behavior.

### Convenience builders and legacy item payload (2026-12-03)

BedrockData's stable `1.26.66.1` capture shows `minecraft:cooked_cod` as a legacy item (`componentBased: false`, version `0`) with root `components` fields `minecraft:food`, `minecraft:stacked_by_data`, and `minecraft:use_duration`. This informed `LegacyItemComponents`; the [API reference](../reference/api.md) and [item guide](../guides/items.md) describe its current helpers. The same work added domain constants and common item and block shortcuts.

At this 2026-12-03 checkpoint, stair and slab factories remained deferred because the inspected data did not establish their client state permutations. Customies later added typed factories for Axolotl-MP's native stair and slab classes. See the [block API reference](../reference/api.md#blockregistry). Legacy payload support serializes protocol data only and does not establish client display or animation.

Local checks on PHP 8.4.27 against Axolotl-MP `f57fce93764fc0d22ec255771e9ccc623eb175a6` passed PHPStan, 39 tests with 218 assertions, packet and integration checks, and DevTools `4.1.3` packaging and loading of Customies plus 13 example PHARs. The resource-pack loader verified all 13 example packs. Hosted CI and retail-client behavior were not tested.

### PHP 8.4 workflow simplification (2026-11-30)

`composer run check` passed locally on PHP 8.4.27 against official Axolotl-MP stable `6726c0e7ce7d7162fd19a7a5c18b461690fb56dd`. PHPStan reported zero errors, PHPUnit passed three tests with twelve assertions, protocol round trips passed, and the integration runner exercised registry, persistence, worker, and consumer fixture paths. The integration runner also passed after a `--no-dev` install, matching consumer CI's production dependency mode. The local DevTools CLI is unavailable in this checkout. Hosted Customies runs [46435010797](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46435010797) and [46434999526](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46434999526) passed the PHP 8.4 quality, DevTools PHAR build, and PHAR load job. Retail-client rendering is unverified.

## Official Axolotl-MP integration history

Customies no longer depends on the local server fork's `DynamicContentRegistry`. The current integration was tested against official Axolotl-MP commit `6726c0e7ce7d7162fd19a7a5c18b461690fb56dd`. Runtime IDs, serializers, item parsing, creative content, and `EntityFactory` use public APIs. Guarded adapters handle the server's private item dictionary, block mappings, block-state dictionary, and startup actor identifiers. The packet listener adds the custom block palette and enables data-driven items. Block serializers and network state mappings are synchronized to Axolotl-MP async workers before later tasks use them.

### Verification checkpoints

| Checkpoint | Recorded evidence | Limits |
| --- | --- | --- |
| Official-server migration, 2026-11-30 | PHP 8.4 syntax checks, PHPStan at maximum level, source integration, and an `AsyncPool` probe passed against `6726c0e7`. The probe checked worker registration, saved block states, and Bedrock state translation. | The full check was pending at this checkpoint. Client rendering was not tested. |
| Full follow-up, 2026-11-30 | `composer run check` passed on PHP 8.4.27 and 8.5.13 against the same server source. Integration covered item-registry NBT, a custom crafting result, startup registries, and rejection beyond 2,048 block states. DevTools built the main PHAR and 13 example PHARs, all loaded by `PharPluginLoader`; 13 resource packs loaded. Packet round trips covered resource-pack stack, `StartGame`, item registry, actor identifiers, and crafting. Main PHAR SHA-256: `3135152bbc8a04e4e03fe81c7e53ff5e78740322419d007be2be880b5f56a794`. | These were local checks. No full startup wizard, hosted workflow, or retail-client rendering was recorded. |
| Earlier fork-based checks, 2026-11-29 | Checks against local Axolotl-MP commit `f57fce93764fc0d22ec255771e9ccc623eb175a6` covered Composer, PHP, Markdown, PHPStan, PHPUnit, protocol, integration, PHAR loading, and 13 resource packs. | This server dependency is historical and superseded by the official source checkpoint above. Do not treat those results as current compatibility evidence. |
| Bedrock connection probe, 2026-11-29 | Bedrock 1.26.65 using protocol 2225 connected to Axolotl-MP 1.26.60. One probe item appeared in creative search by identifier. | Its icon was blank without a pack. This did not verify component semantics, item use, or block and entity visuals. |

### Earlier publication review

The 2026-11-29 pre-publication review at local commit `912bb3a517bdf5679d0eff1cd54f497c2323aefc` predates public access to Customies and Axolotl-MP. It found no invalid signatures, credential patterns, tracked files over 200 KB, or Composer advisories, but signature owner trust and author identity were unresolved. No history rewrite was performed. Recheck history, identity, and advisories before release or rewrite.

## CustomiesDevs issue and pull request review

The [full issue review](audits/upstream-customies.md) contains issue findings, the complete disposition index, and the counts from the 2026-11-29 GitHub API snapshot. The [closed pull request review](audits/customies-closed-pulls.md) records each unmerged proposal.

The [metadata snapshot](state/customiesdevs-review-state.json) records each current issue and pull request's state, `updatedAt`, comment counts, submitted review counts, PR head SHA, and commit count. Its final metadata capture was `2026-11-29T09:22:27Z`. The snapshot is for future change detection and is not a review checkpoint. It does not preserve full comment bodies or review text. Reopen any record whose metadata changes and read the changed discussion, commits, diff, and reviews before updating its disposition.

The earlier issue and pull request review recorded the upstream `master` tip as `b1aa5e62364262b871976d05d20c99618bd9572a`. The exact last fully reviewed commit was not recorded. The current snapshot repeats that observed SHA, but `reviewedThroughSha` is intentionally `null`. A future maintainer must inspect commit history and establish a new reviewed cursor rather than treating the observed tip as reviewed.

## Review record format

For each future entry, include the date, source, branch or release channel, exact before and after SHAs or versions, areas inspected, findings with references, disposition, implementation commit, tests and runtime evidence, and the next checkpoint. Keep technical evidence separate from assumptions. For unavailable sources, record the attempted source and leave its checkpoint unchanged.

Use status labels defined in [the maintenance procedure](README.md#tracking-rules). Update the source registry when a project's priority, availability, or technical value changes. Avoid adding empty review records for sources with no meaningful change.

## Consumer migration evidence

The [consumer inventory](consumer-ecosystem.md#migration-findings) and its [machine-readable records](consumer-ecosystem.json) own migration status, API use, source revisions, licenses, workflow results, and consumer-specific limitations. Consumer issue histories were not audited. Pack licensing remains separate from the plugin's root license.

## PowerNukkitX custom content review (2026-11-30)

The [PowerNukkitX audit](audits/powernukkitx.md) holds the reviewed revisions, API ownership, issue and pull request findings, packet captures, and licensing. Its station and armor-trim implementations show that those workflows require server-owned metadata and transaction support absent from the pinned Axolotl-MP API. Treat PNX as comparative evidence, not a protocol specification, and do not reproduce its registry internals.

## NK Cosmetics player appearance review (2026-11-30)

Reviewed [NinjaKnights/nk-cosmetics-pmmp](https://github.com/ninjaknights/nk-cosmetics-pmmp) at commit [`69c05d7`](https://github.com/ninjaknights/nk-cosmetics-pmmp/commit/69c05d7439ae529381a39c9a96dc6f8c9edca117). Its metadata declares `GPL-3.0-only`. The [NK Cosmetics audit](audits/nk-cosmetics.md) records the source scope, protocol comparison, implementation findings, and ownership decisions. No source code or assets were copied.

Do not add skin or cosmetics runtime APIs to Customies. Lossless skin data and recipient-aware synchronization belong in Axolotl-MP. Consider geometry composition as a separate library only if independent consumers establish demand and a reusable asset contract. Client presentation remains outside the roadmap's validation scope. Entities, particles, UI, rewards, and wardrobes remain consumer concerns. NK Cosmetics was added to the P2 upstream registry, and the capability matrix records the unsupported player-skin boundary.

Only documentation and maintenance records changed. `composer run lint:markdown` and `composer check` passed on PHP 8.4.27 against the pinned official Axolotl-MP source. The check included strict Composer validation, PHP and example lint, Markdown checks, 13 plugin and pack validations, PHPStan at `level: max`, PHPUnit with 3 tests and 12 assertions, protocol round trips, and Axolotl-MP integration checks. PHP 8.5, DevTools PHAR packaging, and hosted CI were not rerun for this documentation-only change. No server runtime, BedrockDebugProxy, Golem, or retail-client test was run. Persona rendering, skin composition, and JSON UI remain unverified on clients.

## Bedrock custom item icon schema (2026-12-01)

Microsoft's [`minecraft:icon` reference](https://learn.microsoft.com/en-us/minecraft/creator/reference/content/itemreference/examples/itemcomponents/minecraft_icon?view=minecraft-bedrock-stable) documents `textures.default`, but using that inner shape alone left AddFoods icons blank on Bedrock v26.60 with Axolotl-MP 5.51.2. Geyser's [`CustomItemRegistryPopulator`](https://github.com/GeyserMC/Geyser/blob/master/core/src/main/java/org/geysermc/geyser/registry/populator/CustomItemRegistryPopulator.java) showed the icon belongs under `components.item_properties.minecraft:icon`, while food remains a direct child of `components`. After moving the icon, the user confirmed `Beef Steak` appeared in Creative Inventory on that client and server combination.

Customies fixtures, integration checks, examples, and the item guide cover the corrected nesting. AddFoods commit [`eaa89f4`](https://github.com/NhanAZ-Plugins/AddFoods/commit/eaa89f47f9a803e8349cf1dc4dd75c4634c83bf6) and Customies commit [`6748d01`](https://github.com/AxolotlBucketLabs/Customies/commit/6748d01c3566c7618aa405f8c645170707a05670) passed their [hosted workflows](https://github.com/NhanAZ-Plugins/AddFoods/actions/runs/46500434056) and [Customies workflow](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46500464956). The Mojang packet reference does not specify inner component NBT, and this client result does not establish behavior for other components or versions.

## Typed API and consumer ergonomics review (2026-12-01)

The review of nine maintained consumers found no need to wrap Axolotl-MP's `VanillaItems`, `VanillaBlocks`, `StringToItemParser`, or shaped-recipe symbol maps. Useful consumer patterns include readonly food entries, static `ItemComponents`, native recipe ingredients, named return-data objects, and `EntityDefinition`'s default factory. Customies keeps an absent behavior identifier as `null`, requires `saveNames` to be a nonempty list of unique valid names, and converts absence to Bedrock's empty `bid` at serialization. The [API best-practices guide](../guides/best-practices.md) documents these patterns.

`WearableSlot` and `ItemUseAnimation` name known values while `component()` remains the extension point for new schemas. The [item guide](../guides/items.md) notes that some third-person animations are unverified. `movement_modifier` retains its documented maximum.

Local PHP 8.4.27 checks passed for Customies and the reviewed consumers. See the [consumer validation inventory](consumer-ecosystem.md#typed-api-adoption-validation) for exact commands, hosted runs, and PHAR evidence.

## Custom item inventory transfer (2026-12-01)

Compared three item registry definitions in one Bedrock v26.60 session on official Axolotl-MP commit `6726c0e7ce7d7162fd19a7a5c18b461690fb56dd`. The previous Customies schema placed an integer `minecraft:max_stack_size` directly under `components` and omitted `item_properties.max_stack_size`. When the client picked it from Creative, it did not send a `PlaceStackRequestAction`. The original Customies property-only shape and the modern shape both caused the client to send a place action. Axolotl-MP accepted those requests and returned successful item stack responses. Direct inventory moves for the original, modern, and vanilla test stacks were also accepted by the server. The discarded cursor-drag packet appeared during successful and failed operations and was not causal.

Geyser's [custom item registry serializer](https://github.com/GeyserMC/Geyser/blob/master/core/src/main/java/org/geysermc/geyser/registry/populator/CustomItemRegistryPopulator.java#L441-L454) emits `item_properties.max_stack_size` as an integer and also emits `minecraft:max_stack_size` as a compound containing a byte value. Its source comment explains that the component prevents wearable items from reverting to a stack size of one, which makes the client refuse to move stacks. Customies now emits both forms, derives the default from the native item's stack limit, supports lower explicit limits, and rejects limits above the native maximum. Raw component input is validated and reconciled with the property instead of being discarded.

The serializer also puts the corresponding network forms for attack damage, Creative destruction, glint, hand equipment, use animation, use duration, and food conversion data in their correct property or component locations. Unit and packet tests cover these structures, native stack-limit handling, raw component consistency, and known animation IDs.

On PHP 8.4.27, `composer check` passed against the official server checkout. PHPStan at `level: max` reported zero errors, PHPUnit passed 34 tests and 188 assertions, protocol packet round trips passed, and Axolotl-MP integration checks passed. DevTools 4.1.3 built Customies.phar with SHA-256 `ab225991e44b8a941e99e0063f095cc10369187095808b4d61c7cab2d70bfb0a`. The PHAR loaded through Axolotl-MP's `PharPluginLoader`. Retail-client confirmation using this corrected PHAR is pending.

## Native item descriptions in protocol 2225 (2026-12-02)

Decoded BDS `item_components.nbt` exports for 1.26.0.2 and 1.26.50.5, AllayMC BedrockData 1.26.60.6, CloudburstMC/Data commit `0021592`, and Falcon BedrockData `data/2225`. These captures establish registry payloads, not server gameplay or client presentation.

| Field | Captured wire form | Decision |
| --- | --- | --- |
| Registry identity and damage | `isComponentBased` is `ByteTag(1)`; export `version` is `IntTag(1)`, separate from packet `ItemVersion`. For `minecraft:copper_spear`, `item_properties.damage` is `IntTag(2)` while `minecraft:damage.value` is `ShortTag(2)`. | `attackDamage()` writes a short and accepts 0–32767; keep packet metadata, export version, and item-property damage distinct. |
| Common item properties | Durability maximum and damage-chance bounds are integers; mining speed and fuel duration are floats. `item_tags` and `minecraft:tags.tags` are string lists. Both hand-equipped fields are bytes. Display-name `value` is a string, e.g. `item.apple.name`. Fire resistance is a byte; `enchantable_value` is an integer, while `minecraft:enchantable.slot` is a string and `.value` a byte. | Preserve the captured type of each field instead of inferring types from its name or another representation. |
| Dye and compost | `minecraft:dyeable.default_color` for `minecraft:wolf_armor` is exactly `[255, 255, 255]` as three RGB integers. `minecraft:compostable.composting_chance` is a byte; captured vanilla values include 30 and 65. | Microsoft's Add-On hex string and numeric percentage do not establish the network NBT layout or type. |
| Projectile and spear | Projectile minimum critical power is a float and projectile entity is a string: arrow `1.0`/`minecraft:arrow<>`, wind charge `0.0`/`minecraft:wind_charge_projectile<>`, snowball `-1.0`/`minecraft:snowball<>`. Spear swing duration is a float; hit/miss sounds are strings. | Keep the captured `<>` suffix. Registry fields alone do not implement custom attack behavior. |
| Bundle | `num_viewable_slots` is `IntTag(12)`, `max_weight_limit` is `IntTag(64)`, and `weight_in_storage_item` is `IntTag(4)`. Black bundle `storage` is `ByteTag(1)`, `allowed_items` is an empty `TAG_End` list, banned items are name compounds, and `max_slots` is `IntTag(64)`. A separate exact-target probe confirms the non-empty allowlist descriptor shape below. | Axolotl-MP does not implement bundle storage behavior. |
| Repair | Copper spear `repair_items` is a compound list with nested item-name strings and `repair_amount` Molang strings: `context.other->query.remaining_durability` and `query.max_durability * 0.25`. | Registry shape does not add server-side custom repair behavior. |
| Seeds and block placer | Seeds use string `crop_result`, string-list `plant_at`, byte `plant_at_any_solid_surface`, and string `plant_at_face`; carrot is `minecraft:carrots`/`minecraft:farmland`/false/up, while glow berries use true/down. Block placer uses byte `alignedPlacement`, string `block`, byte `canUseBlockAsIcon` and `replaceBlockItem`; its empty vanilla `use_on` is `TAG_End`, while the separate exact-target probe below confirms non-empty descriptors. Red shrub and shelf mushroom set `replaceBlockItem` to 1 with matching item/block identifiers. | These fields do not implement custom planting. The probe confirms registry serialization only, not placement behavior. |
| Record and creative data | `minecraft:record.comparator_signal` is an integer, `.duration` a float, and `.sound_event` a string; captures include comparator values 14 and 15. `minecraft:cooldown.category` and `.type` are strings and `.duration` a float. Creative category is an integer and group a string. Vanilla diamond hoe is non-component-based. | Microsoft lists Add-On record maximum 13, but captures show 14/15. Axolotl-MP's `RecordType` is closed and jukebox encoding uses built-in sounds; registry data does not add custom playback. |

## Storage item allowlist capture (2026-12-04)

BedrockData's storage-item probe was captured from official BDS `1.26.60.6` (build `52886189`, SHA-1 `1f711a75d6098782f76b35a7e2c5f1be6f9066e8`) using Gophertunnel `v1.63.0`. The advertised client protocol was `2225`, matching the Customies target. The collector and probe are recorded in local BedrockData commits `98b2b9a` and `4c05403`; the [official version metadata](https://raw.githubusercontent.com/Bedrock-OSS/BDS-Versions/main/windows/1.26.60.6.json) identifies the BDS build and checksum.

The probe supplied `minecraft:stone` and `minecraft:iron_ingot` as allowed items and `minecraft:bedrock` as a banned item. The captured `minecraft:storage_item.allowed_items` is `List<Compound>`; each entry has `name: TAG_String`. `banned_items` uses the same descriptor shape. This confirms registry serialization only, not storage gameplay or client behavior. The generated SNBT record preserves the observed NBT widths, and Customies unit plus protocol round-trip tests assert the non-empty allowlist form.

## Block placer use_on filter capture (2026-12-04)

The BedrockData probe supplied `minecraft:iron_block`, a descriptor whose content input used `minecraft:stone` plus `stone_type: "granite"`, and a tag-only descriptor using `q.any_tag('stone')`. Official BDS `1.26.60.6` (build `52886189`, SHA-1 `1f711a75d6098782f76b35a7e2c5f1be6f9066e8`) accepted the pack; Gophertunnel `v1.63.0` captured protocol `2225`. BDS normalized the state-filter entry to `name: "minecraft:granite"`, `stone_type: Int(0)`, empty tags. It serialized the tag-only entry with empty name and states and the expression in `tags: String`. Separate probes confirmed BDS rejects combining a tag expression with a block name or state map. The project schema accepts boolean, integer, or string state inputs; only the integer-normalized state and tag-only shapes were captured from BDS. Customies' `BlockPlacerTarget` maps these scalar types to Byte, Int, and String NBT, supports backed enums, and keeps the existing identifier-string shorthand. Unit and protocol round-trip tests verify encoding. These captures do not prove query matching, client placement, or server item-use behavior.

## Placement direction network capture (2026-12-05)

The [`placement-direction` probe](https://github.com/AxolotlBucketLabs/BedrockData/commit/1cdf45e) registered `bedrockdata:placement_direction_probe` with the target BDS. The [BDS `1.26.60.6` metadata](https://github.com/Bedrock-OSS/BDS-Versions/blob/41512d4dd85848ccc1661436a414f90f617bb630/windows/1.26.60.6.json) identifies build `52886189`, the official download URL, and SHA-1 `1f711a75d6098782f76b35a7e2c5f1be6f9066e8`. That checksum matches the collected archive. Gophertunnel `v1.63.0` reported Bedrock `1.26.60`, protocol `2225`, and 99 custom block entries. Its [`BlockEntry`](https://github.com/Sandertv/gophertunnel/blob/v1.63.0/minecraft/protocol/block.go) decodes custom block properties from the `StartGame` palette.

For `bedrockdata:placement_direction_probe`, the captured `BlockPalette` property path and tag types are:

| NBT path | Type | Captured value |
| --- | --- | --- |
| `traits` | `List<Compound>` | One trait entry |
| `traits[0].name` | `String` | `minecraft:placement_direction` |
| `traits[0].enabled_states` | `Compound` | Four byte flags |
| `traits[0].enabled_states.cardinal_direction` | `Byte` | `1` |
| `traits[0].enabled_states.corner_and_cardinal_direction` | `Byte` | `0` |
| `traits[0].enabled_states.facing_direction` | `Byte` | `0` |
| `traits[0].enabled_states.sixteen_way_rotation` | `Byte` | `0` |
| `traits[0].y_rotation_offset` | `Float` | `0.0` |
| `traits[0].blocks_to_corner_with` | Empty list | Element tag type was not available in Gophertunnel's decoded value |

This confirms that the target server places placement-direction data in the network block palette. The empty list prevents confirming its element tag type, and the capture does not establish placement or corner-connection behavior on a client. Keep `BlockPalette::fromNbt()` as the extension path until a non-empty list capture supports a typed helper.

## Wool and concrete palette structure (2026-12-05)

The server checkout pins [`axolotl-pm/bedrock-data` `6.10.0+bedrock-1.26.60`](https://github.com/axolotl-pm/BedrockData/commit/aeb5f24894f1873dde6f7b4f39490ad85ce59094). Its `protocol_info.json` identifies Bedrock `1.26.60.6` and protocol `2225`. The [BedrockData README](https://github.com/axolotl-pm/BedrockData/blob/aeb5f24894f1873dde6f7b4f39490ad85ce59094/README.md) attributes `canonical_block_states.nbt` to `pmmp/bds-mod-mapping` and defines each list position as a network state ID. The file SHA-256 is `88b8c903ac75d46247bed5ff785c0c050068d28440190f7412d697b045d2d51f`.

Parsing the unchanged NBT with Axolotl-MP's `BlockStateDictionary::loadPaletteFromString()` found all 16 standard color-specific wool identifiers and all 16 concrete identifiers. Every entry has an empty state map. This evidence supports separate color-specific block identifiers; it does not support a shared `color` block-state property or a color permutation order. This is packaged palette data derived from BDS mod mapping, not a live BDS content-validation or gameplay capture. It establishes identifiers and serialized state maps only, not client rendering or gameplay.

## Enchantable slot validation (2026-12-04)

The BDS `1.26.60.6` generated schema `docs/json_schemas/server/item/1.20.50/minecraft_enchantable.json` lists the finite `slot` pattern for Minecraft `1.26.60`. An isolated item probe using `minecraft:enchantable: {"slot":"hammer","value":1}` produced a BDS content validation error against that pattern. The item remained in ItemRegistry without `minecraft:enchantable`, and `item_properties.enchantable_slot` fell back to `"none"`. Customies now exposes the schema values through `EnchantableSlot` and rejects unsupported slots before emitting the component. This verifies server schema handling only; it does not claim client behavior.

The protocol 2225 `ItemRegistryPacket` carries a hashed name, signed `int16` runtime ID, component-based flag, `varint32` `ItemVersion`, and component NBT. The enum is `Legacy=0`, `DataDriven=1`, `None=2`. Customies round-trip assertions cover legacy `false/0`, component `true/1`, and spear damage as a short. Geyser's current byte serializer does not override the BDS capture. Generic JSON exports alone do not establish inner tag types; use raw captures or type-preserving SNBT for field-width evidence.

References: [AllayMC BedrockData 1.26.60.6](https://github.com/AllayMC/BedrockData/tree/main/1.26.60.6), [Cloudburst item component export](https://github.com/CloudburstMC/Data/blob/0021592/item_components.nbt), [Falcon protocol 2225 data](https://github.com/Falcon-MC/BedrockData/tree/main/data/2225), [Allay export procedure](https://docs.allaymc.org/development/update-to-the-next-protocol-version/), [protocol 2225 ItemRegistryPacket](https://mojang.github.io/bedrock-protocol-docs/1.26.60/packets/item-registry-packet/), Microsoft [damage](https://learn.microsoft.com/en-us/minecraft/creator/reference/content/itemreference/examples/itemcomponents/minecraft_damage?view=minecraft-bedrock-stable), [dyeable](https://learn.microsoft.com/en-us/minecraft/creator/reference/content/itemreference/examples/itemcomponents/minecraft_dyeable?view=minecraft-bedrock-stable), [record](https://learn.microsoft.com/en-us/minecraft/creator/reference/content/itemreference/examples/itemcomponents/minecraft_record?view=minecraft-bedrock-stable), and [block placer](https://learn.microsoft.com/en-us/minecraft/creator/reference/content/itemreference/examples/itemcomponents/minecraft_block_placer?view=minecraft-bedrock-stable) Add-On references, [Geyser serializer](https://github.com/GeyserMC/Geyser/blob/master/core/src/main/java/org/geysermc/geyser/registry/populator/CustomItemRegistryPopulator.java), [Gophertunnel `ItemEntry`](https://github.com/Sandertv/gophertunnel/blob/master/minecraft/protocol/item.go), and [CustomiesDevs damage proposal](https://github.com/CustomiesDevs/Customies/pull/129).

## Custom armor statistics (2026-12-03)

Gophertunnel `v1.61.0` decoded a live Axolotl-PM `5.51.3` session advertising Bedrock `1.26.60`, protocol `2225` (BedrockDebugProxy commit `e699ceb67175fc5b2333cb66609fd1f62a7c06ef`). It fully decoded 2,091 `ItemRegistry` entries. The four Oceanite armor entries contained `item_properties`, `minecraft:can_destroy_in_creative`, `minecraft:durability`, `minecraft:max_stack_size`, and `minecraft:wearable` with `protection` and `slot`. No toughness or knockback-resistance fields appeared. This describes the captured packet, not client acceptance.

Axolotl-PM `5.51.3` stores armor toughness but does not use it for damage reduction or aggregate worn armor into knockback resistance. Customies leaves those gameplay stats to consumers. See the [capability reference](../reference/capabilities.md) and [item guide](../guides/items.md) for this limit.

A follow-up capture decoded 2,091 `ItemRegistry` entries and 1,732 `CreativeContent` stacks across 107 groups with no unread packet bytes. The registry fields were unchanged. Creative stacks carried `display.Lore` strings `§9+5 Toughness` and `§9+2 Knockback Resistance`. The capture ID is `6acde3b8-d893-4105-87b3-82683732c3bc`. This confirms consumer-written lore data only, not native tooltip rendering.

References: [Gophertunnel `ItemEntry`](https://github.com/Sandertv/gophertunnel/blob/master/minecraft/protocol/item.go), [Axolotl-PM `Living`](https://github.com/axolotl-pm/PocketMine-MP/blob/stable/src/entity/Living.php), [Axolotl-PM `ArmorTypeInfo`](https://github.com/axolotl-pm/PocketMine-MP/blob/stable/src/item/ArmorTypeInfo.php), and [BedrockDebugProxy network client](https://github.com/NhanAZ/BedrockDebugProxy/blob/main/docs/golem.md).

## HydroGames Customies-lotl branch audit (2026-12-03)

The audit reviewed all nine public branch heads. The single [Customies roadmap](../../ROADMAP.md#hydrogames-devcustomies-lotl-branches) is canonical for branch SHAs, feature findings, and dispositions. Branch notes report server testing but no retail-client connection; client rendering, animation, and interaction remain unverified. The subentries below retain target and protocol evidence that is not part of the branch inventory.

### Hydro block fix comparison

- [Placement direction](https://github.com/HydroGames-dev/Customies-lotl/blob/ace343d5a5c98a23d7badf76b5a85da1113d8fd1/src/block/traits/PlacementDirectionTrait.php) derives states from player yaw and pitch and updates stair corners from nearby blocks. The BDS `1.26.60.6` generated schema (`server/block/1.26.20/Traits.json`, `Placement Direction.json`) from the [official build metadata](https://github.com/Bedrock-OSS/BDS-Versions/blob/41512d4dd85848ccc1661436a414f90f617bb630/windows/1.26.60.6.json) confirms `minecraft:placement_direction` as behavior-pack authoring data: `enabled_states` is a non-empty array of four enum values (`minecraft:cardinal_direction`, `minecraft:corner_and_cardinal_direction`, `minecraft:facing_direction`, `minecraft:sixteen_way_rotation`); `y_rotation_offset` is an optional float from 0 to 360 in 90-degree steps; and `blocks_to_corner_with` is an array of block descriptors. The 2026-12-03 audit left its network mapping open. A protocol 2225 capture from 2026-12-05 now confirms a `BlockPalette` `traits` entry; see [the capture record](#placement-direction-network-capture-2026-12-05). It records byte flags in `enabled_states` and a float `y_rotation_offset`, but `blocks_to_corner_with` was empty. Its list element tag type and client behavior remain unverified, so the typed helper stays deferred.
- [TraitBlock](https://github.com/HydroGames-dev/Customies-lotl/blob/ace343d5a5c98a23d7badf76b5a85da1113d8fd1/src/block/TraitBlock.php) deep-clones mutable trait state to prevent block clones sharing values. `BlockStateSchema` stores converters and a block factory, not mutable per-block state, and deserialization creates a new native block. No equivalent state ownership fix is needed in Customies.
- [ConnectionTrait](https://github.com/HydroGames-dev/Customies-lotl/blob/ace343d5a5c98a23d7badf76b5a85da1113d8fd1/src/block/traits/ConnectionTrait.php) recalculates cardinal connections from transaction neighbor lookups. Customies maps Axolotl-MP's public connection state and leaves recalculation to the native block. The pinned [Axolotl-MP Wall](https://github.com/axolotl-pm/PocketMine-MP/blob/6726c0e7ce7d7162fd19a7a5c18b461690fb56dd/src/block/Wall.php) currently recalculates short connections only. Wall gameplay changes belong upstream.
- [SlabPlacement](https://github.com/HydroGames-dev/Customies-lotl/blob/ace343d5a5c98a23d7badf76b5a85da1113d8fd1/src/block/SlabPlacement.php) implements merging and placement rules. The pinned Axolotl-MP `Slab` already owns merge checks, placement, collision, support, and drops. `SlabBlockDefinitionFactory` only maps that native state to client data, so copying the parallel server implementation would duplicate behavior.
- [SelectionBoxComponent](https://github.com/HydroGames-dev/Customies-lotl/blob/ace343d5a5c98a23d7badf76b5a85da1113d8fd1/src/block/component/SelectionBoxComponent.php) writes float coordinates. Customies `BlockPalette::selectionBox()` writes explicit `FloatTag` values, covered by unit and StartGame packet tests. Coordinate units and retail-client selection behavior remain unverified.

### Protocol 2225 block palette component inventory

Parsing [Falcon-MC BedrockData's protocol 2225 block definitions](https://github.com/Falcon-MC/BedrockData/blob/e3b35bcf5853a1f6def4d4f2aa661e20c8af1849/data/2225/block_definitions.nbt) found 98 entries and 12 observed component identifiers: collision box, connection rule, destructible by mining, destruction particles, geometry, liquid detection, material instances, precipitation interactions, redstone conductivity, replaceable, selection box, and support. Every observed shape maps to a typed `BlockPalette` method. The root `blockTags` list also has a typed helper. This inventory is limited to the captured registry and does not establish client behavior or unobserved schemas.

The [stable 1.26.66.1 shelf mushroom capture](https://github.com/AxolotlBucketLabs/BedrockData/blob/latest-stable/data/versions/stable/1.26.66.1/registry/Data_Blocks/custom_blocks_nbt/shelf_mushroom.nbt) separately contains `minecraft:transformation`, now written by `BlockTransformation`. This later Bedrock build shares protocol 2225 with the pinned 1.26.60 server, so it is cross-check evidence rather than proof of the pinned build's client behavior.
