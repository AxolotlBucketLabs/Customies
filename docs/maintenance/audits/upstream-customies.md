# Upstream Customies issue and pull request audit

> Historical architecture note: this audit records conclusions made against an earlier implementation that required a native `DynamicContentRegistry`. That implementation was replaced with official Axolotl-MP integration at `6726c0e7ce7d7162fd19a7a5c18b461690fb56dd`. Current compatibility evidence and adapter details are in the [maintenance review log](../review-log.md).

This record captures a review of the public [CustomiesDevs/Customies issues](https://github.com/CustomiesDevs/Customies/issues) and [pull requests](https://github.com/CustomiesDevs/Customies/pulls) as they appeared on 2026-11-29. It treats upstream reports and patches as evidence to check against the current Customies implementation, Axolotl-MP source, and Bedrock references.

## Scope and method

The source repository listed 53 issue records, including 16 open and 37 closed issues, and 69 pull requests, including 5 open, 35 merged, and 29 closed without merging. The earlier issue index contained 86 numbers. Thirty-three did not resolve as current issues or pull requests through the GitHub API. That result does not establish whether they existed or were deleted. The review covered issue descriptions and comments. Pull request review covered descriptions, commits, diffs, discussions, submitted reviews, and inline comments. Pull request pseudo-issues were not counted as issues. See the [maintenance review log](../review-log.md) and [change-detection snapshot](../state/customiesdevs-review-state.json) for counts and checkpoint limits.

The Axolotl-MP source comparison used commit `f57fce93764fc0d22ec255771e9ccc623eb175a6` in the [public source repository](https://github.com/axolotl-pm/PocketMine-MP). This commit was not publicly fetchable when reviewed, so the SHA records the source baseline and does not identify an installable dependency. Its protocol constants report Minecraft 1.26.60 and protocol 2225. Source and integration checks are evidence of server behavior. A custom item probe was also observed from a Bedrock 1.26.65 client using protocol 2225, but that probe did not validate custom component behavior, block placement, or entity rendering. No upstream implementation was copied.

The distinction between Add-On schemas and network payloads is important throughout this audit. Mojang's [1.26.60 ItemRegistryPacket](https://mojang.github.io/bedrock-protocol-docs/1.26.60/packets/item-registry-packet/) describes item component NBT without a detailed component schema. Microsoft's current [collision box reference](https://learn.microsoft.com/en-us/minecraft/creator/reference/content/blockreference/examples/blockcomponents/minecraftblock_collision_box?view=minecraft-bedrock-stable) and Mojang's [block component JSON schema](https://github.com/Mojang/bedrock-schemas/blob/main/schemas/bp/blocks/block_components.schema.json) describe behavior pack JSON. Those sources do not establish that the same JSON shape can be copied into a network block palette NBT payload.

## Findings that changed or confirmed the implementation

| Upstream record | Classification | Finding and decision |
| --- | --- | --- |
| [Issue #165](https://github.com/CustomiesDevs/Customies/issues/165) | Already resolved | Upstream's reported early return could skip block palette registration when creative metadata was absent. The current `BlockRegistry` registers the runtime block, serializers, item mapping, and palette independently of the optional creative entry. The integration test registers `consumer_a:storage_block` with no `CreativeInventoryInfo` and verifies that its state round-trips and that its palette entry is present after registration closes. No extra code change was needed. |
| [Issues #96](https://github.com/CustomiesDevs/Customies/issues/96) and [#141](https://github.com/CustomiesDevs/Customies/issues/141) | Already resolved | The reports describe duplicate block type IDs. The current API obtains a fresh ID from Axolotl-MP and validates the factory result and runtime state registration. A consumer that returns a block with a reused or incorrect ID is rejected. The old asynchronous registration path is absent. |
| [Issue #113](https://github.com/CustomiesDevs/Customies/issues/113), historical issue #50 (not currently resolvable), and [PR #51](https://github.com/CustomiesDevs/Customies/pull/51) | Already resolved | These records concern worker initialization and an on-disk numeric ID cache. Customies now evaluates registration factories synchronously during startup and has no custom numeric ID cache. Axolotl-MP's reviewed `World::saveChunks()` calls the provider inline, and the block state serializer runs during that synchronous save path. The old thread-safety failure condition is not present in this path. |
| Historical issue #30 (not currently resolvable), [PR #34](https://github.com/CustomiesDevs/Customies/pull/34), and [PR #44](https://github.com/CustomiesDevs/Customies/pull/44) | Already resolved | Persisting plugin-order-dependent numeric IDs creates a fragile disk cache. The current implementation persists namespaced identifiers and state properties through Axolotl-MP's native handlers. Each consumer shares one Customies registry, and registration is complete before world loading. Numeric network IDs remain runtime-only. The multi-consumer integration suite covers lookup, serialization, and item translation. |
| Historical issue #54 (not currently resolvable) | Already resolved | The current entity API has an explicit `behaviorIdentifier`, which Axolotl-MP emits as the actor identifier's `bid`. This matches the requested integration point. The actual client behavior of custom entities remains unverified. |
| [Issues #90](https://github.com/CustomiesDevs/Customies/issues/90) and [#83](https://github.com/CustomiesDevs/Customies/issues/83) | Already resolved | Custom item serializers and deserializers are registered together. Block state registration checks exact deserialize and serialize round trips and rejects unread properties. These checks address the failure classes shown in the reports. |
| Issue #107 (the legacy issue index also listed unavailable issue #53) | Valid improvement implemented | `minecraft:max_stack_size` is client component data. Axolotl-MP enforces inventory limits through the server item's `getMaxStackSize()` method. The README and protocol model now state that consumers must keep both definitions aligned. |
| [Issue #97](https://github.com/CustomiesDevs/Customies/issues/97) | Valid improvement implemented | A cooldown component alone does not start a server timer. In this Axolotl-MP revision, `Player::resetItemCooldown()` updates the server timer and calls `NetworkSession::onItemCooldownChanged()`, which sends `PlayerStartItemCooldownPacket`. The README and protocol model now point consumers to the server API instead of implying that component registration starts a cooldown. |
| [Issues #152](https://github.com/CustomiesDevs/Customies/issues/152) and [#168](https://github.com/CustomiesDevs/Customies/issues/168) | Unverified due to insufficient evidence | The threads do not establish a repeatable protocol or pack defect. They contain conflicting texture-key advice and no stable minimal reproduction for the 1.26.31 disappearance report. A Bedrock client probe showed that an icon can be blank without a resource pack, but did not verify the icon NBT encoding. The current docs continue to require a matching resource pack and do not claim icon compatibility is client-verified. |
| Historical issue #39 (not currently resolvable) | Not applicable | The discussion attributes the world corruption to registering unsupported vanilla blocks through the custom-block path. Customies registers new namespaced identifiers and server-allocated IDs. It does not support replacing vanilla blocks. |
| [Issues #100](https://github.com/CustomiesDevs/Customies/issues/100), [#153](https://github.com/CustomiesDevs/Customies/issues/153), and [#86](https://github.com/CustomiesDevs/Customies/issues/86) | Partially applicable | These reports describe break timing or placement responsiveness that can arise from interaction between client components and server-authoritative block behavior. The reports do not isolate the source in the supported Axolotl-MP revision. Customies does not own the block break or placement simulator, and a palette entry cannot change that server logic. No speculative timing workaround was added. |
| [Issue #93](https://github.com/CustomiesDevs/Customies/issues/93) and [PRs #11](https://github.com/CustomiesDevs/Customies/pull/11), [#94](https://github.com/CustomiesDevs/Customies/pull/94), and [#101](https://github.com/CustomiesDevs/Customies/pull/101) | Partially applicable | These historical changes concern friction values exposed to the client. The server block's `getFrictionFactor()` is a separate input. The README now tells consumers to align client palette data with server block behavior. Customies does not synthesize client values from server classes or add a version-sensitive friction wrapper. |
| [Issue #128](https://github.com/CustomiesDevs/Customies/issues/128), [PR #133](https://github.com/CustomiesDevs/Customies/pull/133), and related component PRs | Partially applicable | Digger and enchantment components describe client behavior and metadata. They do not add server-side mining or enchantment handling. The generic NBT callback already allows consumers to pass version-specific components. A framework-level component class would imply stronger schema and runtime guarantees than the packet sources establish. |
| [Issue #126](https://github.com/CustomiesDevs/Customies/issues/126), [issue #111](https://github.com/CustomiesDevs/Customies/issues/111), [PR #52](https://github.com/CustomiesDevs/Customies/pull/52), and [PR #81](https://github.com/CustomiesDevs/Customies/pull/81) | Partially applicable | The old rotation trait is not part of the new Customies API. The current API requires a caller-supplied ordered list of client block states and validates it against server permutations. It does not choose or validate a particular client transformation component, so the exact rotation data remains a consumer responsibility. |
| [Issue #144](https://github.com/CustomiesDevs/Customies/issues/144) and [PR #116](https://github.com/CustomiesDevs/Customies/pull/116) | Partially applicable | Render offsets and attachable behavior are resource-pack concerns. The broad statement that all render offset behavior is gone is not supported by the linked pack documentation. Customies does not expose or generate those assets. |
| [Issue #104](https://github.com/CustomiesDevs/Customies/issues/104) | Not applicable | This is a report about an old Bedrock wearable slot encoding. The current API passes caller-provided component NBT and does not provide the affected legacy wearable constants. It cannot establish a defect in the protocol 2225 registration path. |
| [Issue #70](https://github.com/CustomiesDevs/Customies/issues/70) and [PR #120](https://github.com/CustomiesDevs/Customies/pull/120) | Partially applicable | Entity textures and Human-specific construction depend on client assets and historical server entity APIs. The current registry validates the registered entity class and behavior identifier. Client entity rendering remains unverified and outside the roadmap's validation scope. No legacy Human factory workaround was imported. |
| [PR #164](https://github.com/CustomiesDevs/Customies/pull/164) | Partially applicable, patch rejected | Collision boxes are a useful client capability. The PR patch uses scalar fields such as `minX` and caps every maximum at 16. Current Microsoft Add-On documentation instead shows `min` and `max` coordinate arrays, and Mojang's behavior pack schema allows up to 16 boxes with a maximum Y of 24. Those references describe pack JSON rather than the raw network NBT used by `BlockPaletteEntry`, so they do not prove the packet shape. The patch is also inconsistent with the current documented bounds. No typed collision-box serializer was added because packet shape lacks target-matched evidence; client behavior is outside scope. |
| [PR #167](https://github.com/CustomiesDevs/Customies/pull/167) | Unverified due to insufficient evidence | The open V1.5 proposal is a large, incomplete change set with 57 commits and 121 changed files. The author described it as unfinished. Its wrappers and lifecycle changes lack evidence from a clean Axolotl-MP build. Client-facing claims remain outside the roadmap's validation scope. It was not copied. |
| [PR #157](https://github.com/CustomiesDevs/Customies/pull/157) | Rejected with technical justification | Silently lowercasing identifiers can merge distinct caller inputs and conceal a resource pack mismatch. The current `Identifier::assertValid()` rejects non-canonical identifiers and reports the input error at registration. |
| [PRs #147](https://github.com/CustomiesDevs/Customies/pull/147) and [#135](https://github.com/CustomiesDevs/Customies/pull/135) | Partially applicable | The proposals add many typed component wrappers. Their review threads identify schema assumptions, incorrect defaults, omitted use cases, and formatting and type problems. The current raw NBT boundary lets consumers express current Bedrock payloads without freezing a stale component catalog into the server API. No source changes were justified. |
| [PR #151](https://github.com/CustomiesDevs/Customies/pull/151) and [PR #13](https://github.com/CustomiesDevs/Customies/pull/13) | Already resolved | The useful boundary is to keep server creative listing separate from client item components. Current registration makes `CreativeInventoryInfo` optional and only adds an entry when supplied. Missing creative metadata does not skip protocol or persistence registration. |

## Complete issue disposition index

Each of the 53 current issue numbers is assigned once below. The focused findings above explain the decisions with direct architectural or protocol impact. The remaining current reports either describe an obsolete PocketMine or Bedrock version, client pack behavior outside this plugin, incomplete reproduction details, or code paths absent from the current Axolotl-MP integration.

### Already resolved

Issues #165, #141, #96, #90, #83, #84, #113, #91, #132, and #111. The current registration lifecycle, optional creative entry, stable identifier persistence, exact state validation, safe lookup, removal of the legacy rotation helper pattern, and current project documentation address these reports or the relevant underlying concern.

### Valid improvement implemented

Issues #107 and #97. The README and Bedrock content model now explain the server and client responsibilities for stack size and cooldown behavior.

### Partially applicable

Issues #168, #153, #152, #144, #128, #126, #108, #104, #100, #86, #105, #93, #87, #115, #102, #149, #130, #70, #62, #106, #103, #68, #114, #134, and #162. These concern client pack assets, client rendering, old component APIs, server gameplay behavior, or client and server physics alignment. The current API exposes the required client payload but does not claim that payload implements server gameplay. The available reports do not justify a general-purpose workaround.

### Not applicable

Issues #119 and #78. These were assessed as outside the current Axolotl-MP custom content boundary or tied to obsolete server and protocol paths.

### Unverified due to insufficient evidence

Issues #163, #156, #139, #137, #136, #127, #123, #121, #112, #89, #77, #74, #67, and #92. These reports do not provide a reproducible case or enough information to distinguish Customies from the caller's item, resource pack, server version, or other plugins. No fix is claimed.

### Historical issue references unavailable in the current listing

The following 33 numbers were in the previous audit index, but the API snapshot did not resolve them as current issues or pull requests. The classifications below preserve the former index only. Do not treat these numbers as verified upstream issue records or infer why they are absent.

| Previous classification | Unresolvable references |
| --- | --- |
| Previously listed as already resolved | #12, #14, #30, #50, #54, #56. |
| Previously listed as valid improvement implemented | #53. |
| Previously listed as partially applicable | #8, #15, #17, #19, #33, #45, #55. |
| Previously listed as not applicable | #1, #2, #5, #6, #24, #25, #28, #31, #36, #38, #39, #40, #61. |
| Previously listed as unverified | #20, #21, #26, #35, #58, #59. |

## Complete pull request disposition index

The first audit covered all 69 pull requests. The [closed pull request review](customies-closed-pulls.md) records the 29 closed, unmerged proposals individually and replaces their aggregate classifications below. The lists below retain the dispositions of merged and open pull requests. No upstream patch was merged or cherry-picked.

### Already resolved or represented by the current design

Pull requests #151, #52, #37, #46, #13, #98, #99, #94, #101, #95, #75, and #11. Their useful ideas are reflected in separate creative registration, explicit block-state order, synchronous factory registration, generic NBT payloads, explicit creative insertion, and caller-owned block client data. Their historical code was not copied.

### Partially applicable

Pull requests #164, #147, #135, #142, #125, and #60. These propose useful client component capabilities or conveniences. The current extension API can pass appropriate component NBT without claiming that those values implement server gameplay. The collision-box proposal is specifically held back because the pack JSON schema does not prove the network NBT shape.

### Rejected with technical justification

Pull request #157. Identifier normalization would hide invalid or conflicting names. The current API rejects invalid identifiers instead of changing them silently. The wrapper-heavy approaches in #147 and #135 were also not adopted because review discussion exposed schema and default-value risks. The proposed collision-box patch in #164 was not adopted pending a verified wire representation.

### Unverified due to insufficient evidence

Pull requests #167, #155, and #154. The V1.5 proposal is unfinished and lacks supported-runtime evidence. The unbreakable, glint, and record changes concern client component behavior that has not been tested against the current protocol 2225 client path. Raw component data remains available to consumers who validate their own pack and client combination.

### Not applicable to the current implementation

Pull requests #145, #138, #88, #81, #76, #71, #66, #65, #51, #47, #44, #34, #32, #22, #18, #16, #10, and #4. These are merged historical migrations, branch merges, or component and metadata changes that do not require another change in the current design.

## Validation and remaining limits

The original integration coverage verifies cross-consumer registration, identifier-based item persistence, block state round trips, missing creative metadata, item and block packet mappings, entity identifiers, and block state order. The follow-up closed pull request review adds the creative group regression test and registry fix described in its dedicated record. PHP, Composer, static analysis, unit, and integration check results for that implementation are recorded with its implementation commit.

The PHAR built with DevTools 4.1.1 at [commit `c2eb715205a9dcb485a4ecabd17512f32f24d5d7`](https://github.com/AxolotlBucketLabs/DevTools/commit/c2eb715205a9dcb485a4ecabd17512f32f24d5d7) passed archive inspection and Axolotl-MP's `PharPluginLoader` smoke test. This is local verification. Hosted GitHub Actions was not run for this review.

Source and protocol analysis establish the server behavior described here. Real-client verification remains incomplete for item component schemas, icon rendering with a supplied resource pack, custom block physics and placement, custom entity spawn and render behavior, and the collision box packet shape. These are not claimed as supported based solely on upstream Add-On examples or packet encoding.

No upstream source code was copied. The existing Customies repository remains licensed under MIT. The Axolotl-MP source baseline above includes a dynamic content API that was not publicly accessible when reviewed. Until Axolotl-MP publishes a compatible revision, this API remains a clean-install and hosted CI blocker.

## References

- [CustomiesDevs/Customies issues](https://github.com/CustomiesDevs/Customies/issues).
- [CustomiesDevs/Customies pull requests](https://github.com/CustomiesDevs/Customies/pulls).
- [Mojang ItemRegistryPacket for protocol 2225](https://mojang.github.io/bedrock-protocol-docs/1.26.60/packets/item-registry-packet/).
- [Microsoft collision box component reference](https://learn.microsoft.com/en-us/minecraft/creator/reference/content/blockreference/examples/blockcomponents/minecraftblock_collision_box?view=minecraft-bedrock-stable).
- [Mojang behavior pack block component schema](https://github.com/Mojang/bedrock-schemas/blob/main/schemas/bp/blocks/block_components.schema.json).
