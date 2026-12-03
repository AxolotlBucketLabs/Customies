# Maintenance review log

This file records evidence and checkpoints that future maintainers can resume. Entries state what was actually inspected. An observed version, API response, or branch tip is not automatically a reviewed code checkpoint.

Later entries supersede earlier status statements. PHP 8.5 and Golem results are retained as historical evidence only.

## Current baseline

Last updated: 2026-11-30.

| Repository or source | Reviewed checkpoint | Finding or remaining work |
| --- | --- | --- |
| Customies repository | Main source review checkpoint [`46b916aa7637c7b4475c689a3f6e554b8391ab7b`](https://github.com/AxolotlBucketLabs/Customies/commit/46b916aa7637c7b4475c689a3f6e554b8391ab7b), followed by the cleanup record commit [`910e7975b0724c909924e2a7929b4d01bc6df380`](https://github.com/AxolotlBucketLabs/Customies/commit/910e7975b0724c909924e2a7929b4d01bc6df380). | PRs #1 through #4 and Dependabot PRs #1 and #2 are merged. The cleanup commit's main workflow passed in [run 46452624613](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46452624613). The remote branch list contains only `main`. |
| Axolotl-MP | Official `stable` at commit `6726c0e7ce7d7162fd19a7a5c18b461690fb56dd`, verified against the public branch head. | This revision is publicly fetchable and is the CI source pin. It has no unified custom-content registry. Customies uses public APIs, packet send events, and guarded adapters for private mappings. Older personal-fork revisions below are historical evidence only. |
| BedrockProtocol | Axolotl-MP lockfile pin `64.0.0+bedrock-1.26.60` at [commit `f9d8b40da3940cef8242b0da34ba41fe49ea7364`](https://github.com/axolotl-pm/BedrockProtocol/commit/f9d8b40da3940cef8242b0da34ba41fe49ea7364). | This version was identified from Axolotl-MP's lockfile. A standalone source diff was not recorded. Version `64.0.1` was observed with a release note about list-payload packet limits. Pending work: inspect its exact diff and test whether item registry or block palette payloads are affected before considering an update. |
| AxolotlBucketLabs/DevTools | Current build workflow and CLI pin [commit `ced366aefd00f3023100319bb69bc1d650a91ccc`](https://github.com/AxolotlBucketLabs/DevTools/commit/ced366aefd00f3023100319bb69bc1d650a91ccc), tag `v4.1.3`. | The full `v4.1.1` to `v4.1.3` diff was reviewed. It changes reusable workflows, release metadata, documentation, and tests. It does not change the composite action or CLI build code used by Customies. |
| Minecraft Bedrock | Axolotl-MP source and lockfile identify Bedrock `1.26.60`, protocol `2225`. | Mojang's stable protocol documentation showed `1.26.66`, also protocol `2225`, on 2026-11-29. Compare versioned schema and packet changes before claiming compatibility. The prior 1.26.65 client probe verified only connection and creative search visibility for a probe item. |
| Mojang protocol documentation | Versioned 1.26.60 packet docs used in previous analysis. Stable docs release `1.26.66` observed 2026-11-29. | The newer docs need a scoped diff against the packets Customies uses. A matching protocol integer does not prove unchanged client behavior. |
| Microsoft Minecraft Samples | Example asset source commit `5e04b6f719c316b0611f569af0cab7d6e9a2fb26`, recorded in pack attribution. | Existing examples cite their asset inputs and notices. Do not auto-sync. Recheck individual file licenses and source paths for each asset change. |

## Verification record

### Current validation policy

The active target is PHP 8.4. Customies core requires Composer validation, syntax and documentation checks, PHPStan at maximum level, PHPUnit, packet round trips, official Axolotl-MP source integration, and the DevTools PHAR build and load checks. Consumer plugin CI requires PHP 8.4, PHPStan at maximum level, and DevTools PHAR builds. Keep consumer tests optional and limited to nontrivial plugin-owned behavior or demonstrated regressions. Golem and GolemAgent scenarios are retired. Earlier PHP 8.5 and Golem results below are historical evidence, not current requirements. Use BedrockDebugProxy only for a specific protocol defect.

### Convenience builders and legacy item payload (2026-12-03)

BedrockData's stable `1.26.66.1` item capture was used to add a separate `LegacyItemComponents` builder. Its vanilla `minecraft:cooked_cod` record has `componentBased: false`, version `0`, and a root `components` compound containing `minecraft:food`, `minecraft:stacked_by_data`, and `minecraft:use_duration`. The builder covers these common legacy fields and validates explicit stack size against the native item maximum. `ItemVersion`, item and block component identifiers, item property identifiers, and network data keys centralize protocol strings. `ItemDefinition::simple()` and `ItemDefinition::legacy()` provide item shortcuts. `BlockDefinition::fullCube()`, `BlockPalette::fullCubeFaces()`, and `BlockPalette::withStateProperties()` cover standard full cube palettes and generic state value lists. The CustomItems, CustomBlocks, and BlockPermutations examples now use these helpers.

No stair or slab archetype was added because the inspected block data does not prove complete client state permutations. The legacy builder sends protocol data only. It does not establish that a retail Bedrock client displays or renders a custom legacy item.

On PHP 8.4.27, `composer check` passed against the local Axolotl-MP source checkout at `f57fce93764fc0d22ec255771e9ccc623eb175a6`. PHPStan reported zero errors, PHPUnit passed 39 tests and 218 assertions, and packet and source integration checks passed. DevTools `4.1.3` at pinned commit `ced366aefd00f3023100319bb69bc1d650a91ccc` built Customies and all 13 example PHARs. The Customies PHAR passed DevTools inspection with SHA-256 `5aa2620eccb783e1c25a463fe6a0671e678cb199a132b11fcd59cae38e47218f`, and Axolotl-MP's plugin loader loaded Customies and all 13 example PHARs. The resource pack loader verified all 13 example packs, transfer chunks, and hashes.

These are local source, static, packet, PHAR, and resource pack checks. Hosted GitHub Actions and retail Bedrock client behavior were not tested.

### PHP 8.4 workflow simplification (2026-11-30)

`composer run check` passed locally on PHP 8.4.27 against official Axolotl-MP stable `6726c0e7ce7d7162fd19a7a5c18b461690fb56dd`. PHPStan reported zero errors, PHPUnit passed three tests with twelve assertions, protocol round trips passed, and the integration runner exercised registry, persistence, worker, and consumer fixture paths. The integration runner also passed after a `--no-dev` install, matching consumer CI's production dependency mode. The local DevTools CLI is unavailable in this checkout. Hosted Customies runs [46435010797](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46435010797) and [46434999526](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46434999526) passed the PHP 8.4 quality, DevTools PHAR build, and PHAR load job. Retail-client rendering is unverified.

## Official Axolotl-MP compatibility correction (2026-11-30)

The previous design required a native `DynamicContentRegistry` from a local server fork. That requirement was removed. Customies now integrates with unmodified official Axolotl-MP stable at `6726c0e7ce7d7162fd19a7a5c18b461690fb56dd`, the current public `stable` head verified with `git ls-remote`.

The implementation preserves item, block, entity, component, permutation, creative inventory, and example APIs. It uses official public APIs for runtime item and block IDs, item and block serializers, item parsing, creative inventory entries, and `EntityFactory`. Guarded adapters update the official item type dictionary, block item mappings, block state dictionary, and startup actor identifier packet. Outgoing packet interception appends block palettes and enables `data_driven_items`. Custom block serializers, deserializers, and network state mappings are synchronized to real Axolotl-MP async workers before subsequent tasks run.

Verified locally on PHP 8.4.27 with the official Axolotl-MP checkout: PHP syntax checks, PHPStan `level: max` with zero errors, the source integration suite, and a real `AsyncPool` worker registration probe passed. The worker test checks runtime block registration, saved state serialization and deserialization, and Bedrock network state translation. Other mandatory quality checks and hosted CI are pending. No retail Bedrock client rendering test was performed in this change.

### Official-server integration verification follow-up (2026-11-30)

The pinned Axolotl-MP revision still matches the public `stable` branch head. The full `composer run check` passed on PHP 8.4.27 and PHP 8.5.13 with that source checkout. This includes syntax and Markdown checks, example metadata and pack validation, PHPStan `level: max` with zero errors, PHPUnit, packet serialization checks, and the integration runner. The integration runner exercised the official `AsyncPool`, including a block registered after a worker had started and a multistate block with state persistence and network mappings.

DevTools `4.1.3` built the main PHAR and all 13 example plugin PHARs on PHP 8.4.27 and PHP 8.5.13. The main artifact hash matched across versions: `3135152bbc8a04e4e03fe81c7e53ff5e78740322419d007be2be880b5f56a794`. The official `PharPluginLoader` loaded the main plugin and all 13 examples on each version. All 13 resource packs were packaged and loaded through Axolotl-MP's resource-pack path. Protocol round trips covered `ResourcePackStackPacket`, `StartGamePacket` with custom block palette data and experiments, populated `ItemRegistryPacket`, actor identifiers, and a custom crafting result.

These are local source, worker, packet, loader, and packaging results. The full server startup wizard was not completed, no Golem or BedrockDebugProxy session was run, and no retail client session was captured. Hosted GitHub Actions remain pending until the changes are pushed and their run is inspected. Retail-client rendering, interaction, and consumer gameplay are therefore still unverified.

These results come from earlier implementation reviews. They describe the checks and client behavior observed at that time, not a release certification.

| Boundary | Recorded evidence | Scope and remaining limits |
| --- | --- | --- |
| Static and automated integration checks | After the registry changes, checks were recorded as passing on PHP 8.4.27 and PHP 8.5.13. They included Composer validation, PHP and Markdown example linting, PHPStan at maximum level, PHPUnit, and the Axolotl-MP integration suite. | Integration coverage included `ItemRegistryPacket` round trips and component NBT snapshot behavior, `CraftingDataPacket` with a custom recipe output, startup registry contents, and rejection at the 2,048-state limit. These checks do not establish client presentation. |
| PHAR and server loading | A DevTools-built PHAR passed archive inspection and Axolotl-MP's `PharPluginLoader` smoke check. The probe plugin registered `probe:protocol_token` during startup. | This covers archive structure, plugin loading, and registration startup. It does not validate all plugin APIs or client visuals. |
| Bedrock client protocol smoke | A Bedrock 1.26.65 client using protocol 2225 connected to an Axolotl-MP 1.26.60 server. The probe item appeared in creative search by identifier. Its icon was blank without a resource pack. | This observation covers connection, registry delivery, and search visibility for one item. It does not confirm component semantics, item use, or pack integration. |
| Client behavior still unverified | No client result was recorded for custom block placement or rendering, entity spawning or rendering, arbitrary item components, armor rendering, creative group layout or localization, recipe book display, or the example pack visuals. | Keep these behaviors out of support claims until a reproducible supported-client test is recorded. |
| Hosted CI | No hosted GitHub Actions result was recorded for these reviews. | Local checks are not remote workflow results. The native Axolotl-MP dependency is not publicly fetchable at the recorded source revision. |

The last recorded local check before this documentation cleanup was commit `4a6fcc8c76e2212801e76b300d1a9b179fd3ce0b`: `composer check`, example PHAR builds, resource-pack checks, and PHAR validation passed on PHP 8.4.27. The cleanup results below were recorded after rerunning the relevant checks.

### Documentation cleanup

On 2026-11-29, `composer check` passed locally on PHP 8.4.27. It validated Composer metadata, PHP syntax, 61 Markdown files and 2 PHP snippets, 13 plugin entries and 13 resource packs, PHPStan at maximum level, PHPUnit with 3 tests and 12 assertions, and the Axolotl-MP integration suite.

`composer run build:examples` packaged all 13 resource packs. With `AXOLOTL_POCKETMINE_ROOT` set to the Axolotl-MP source checkout, `composer run test:resource-pack` loaded all 13 pack manifests and checked transfer chunks and SHA-256 hashes. `composer run test:phar` loaded and initialized the Customies PHAR through `PharPluginLoader`.

The Markdown check validated local links to repository files. It did not fetch external links. These are local results against Axolotl-MP source commit `f57fce93764fc0d22ec255771e9ccc623eb175a6`. Hosted GitHub Actions and real-client behavior were not part of this documentation cleanup.

### Test suite layout

At the `8b284563d0f15d36158bf6c90bed344edff1955e` baseline, the unit test, Axolotl-MP integration runner, and resource-pack loader check were moved into `tests/unit/`, `tests/integration/`, and `tests/scenarios/resource-packs/`. A dedicated `ItemRegistryPacket` round-trip check was added under `tests/protocol/`. Composer, PHPUnit, PHPStan, and the GitHub Actions workflow now use these locations.

On PHP 8.4.27, `composer validate --strict`, autoload generation, and `composer check` passed. The check included PHP lint, Markdown validation for 63 files and 2 PHP snippets, PHPStan at maximum level, PHPUnit with 3 tests and 12 assertions, the protocol round trip, and Axolotl-MP integration checks. `composer run build:examples`, `composer run test:resource-pack`, and `composer run test:phar` also passed. The resource-pack loader read 13 packs. The PHAR loaded through Axolotl-MP's `PharPluginLoader`. PHP parsed the updated GitHub Actions workflow successfully.

These checks used Axolotl-MP source commit `f57fce93764fc0d22ec255771e9ccc623eb175a6`. PHP 8.5 was not available for this run. Hosted GitHub Actions were not run. No real Bedrock client behavior was tested for this test-layout change.

### Final release readiness review

The local audit reviewed `main` at `912bb3a517bdf5679d0eff1cd54f497c2323aefc` on 2026-11-29. The target GitHub repository returned 404 through Git and the GitHub API. Only the local `main` branch is available, with no publicly accessible default branch or version tags to inspect.

The required Axolotl-MP source commit `f57fce93764fc0d22ec255771e9ccc623eb175a6` is not fetchable from `axolotl-pm/PocketMine-MP`. It is available in a local fork checkout. GitHub code search found no public `DynamicContentRegistry` result. The CI workflow requires a public 40-character `AXOLOTL_PM_ANALYSIS_REF` and fails clearly when none is configured. Do not replace it with an incompatible public server revision.

The 32 reachable Customies commits have 19 unsigned commits and 13 signatures that verify as good with unknown owner trust. No invalid signatures were reported. Every commit records the same author identity and exposes a personal email address. No history rewrite was authorized. The maintainer must decide whether this identity may be published or whether to authorize a history rewrite before publication.

Targeted scans of reachable Git history found no GitHub, AWS, or Slack token patterns, private-key blocks, credential-file paths, or generated artifact paths. Tracked files contain no files larger than 200 KB. `composer audit --locked` reported no advisories. The example packs retain Microsoft sample attribution and MIT license text.

On PHP 8.4.27 and PHP 8.5.13, `composer check` passed with PHPStan at maximum level, PHPUnit with 3 tests and 12 assertions, protocol round trips, and integration checks against the local Axolotl-MP source. Composer validation, PHP and Markdown checks, and example metadata checks passed on both versions. PHP 8.5.13 came from the Axolotl-PM `PHP-Binaries` release [`pm5-php-8.5-latest`](https://github.com/axolotl-pm/PHP-Binaries/releases/tag/pm5-php-8.5-latest). The downloaded Windows asset matched SHA-256 `200cf40016b2ddbf657f1e7a0ac205670471190255bd1af6fd7174c729603cc3`. The workflow YAML parsed with PHP's YAML extension.

Pinned DevTools `4.1.1` at commit `c2eb715205a9dcb485a4ecabd17512f32f24d5d7` built Customies and all 13 example plugin PHARs on PHP 8.4 and 8.5. Axolotl-MP's `PharPluginLoader` loaded the Customies and example PHARs. All 13 resource packs built and loaded through the server pack loader with transfer chunk and SHA-256 checks. These checks do not verify retail-client rendering.

Golem and BedrockDebugProxy were not part of the available headless suite. Golem's documented [simulated player](https://achedon12.github.io/golem/how-it-works) has no network socket and does not verify Bedrock wire traffic. Its [setup instructions](https://achedon12.github.io/golem/getting-started) require WSL on Windows, which was unavailable in this environment. [BedrockDebugProxy](https://github.com/NhanAZ/BedrockDebugProxy) observes a live client-to-server session, so it cannot add headless coverage without a protocol client. The existing packet round trips and server integration checks ran without launching Minecraft or requiring a maintainer to join a server.

Hosted GitHub Actions could not run because the Customies repository was not publicly accessible and the Axolotl-MP revision was not publicly fetchable. No retail Bedrock client was launched during this review. These are publication and verification blockers, not passing remote results.

## CustomiesDevs issue and pull request review

The full issue review is in [upstream-customies.md](audits/upstream-customies.md). The individual review of closed, unmerged pull requests is in [customies-closed-pulls.md](audits/customies-closed-pulls.md).

On 2026-11-29, an authenticated GitHub API listing contained 53 issue records, 16 open and 37 closed, plus 69 pull requests, 5 open, 35 merged, and 29 closed without merging. Issue-index reconciliation found that 86 references had previously been counted as current issue records. Exactly 53 resolve as current issues. The other 33 do not resolve as current issue or pull request records through the API. Their existence or deletion cannot be determined from that observation. They are retained separately as unresolvable historical references with their earlier classifications.

The [metadata snapshot](state/customiesdevs-review-state.json) records each current issue and pull request's state, `updatedAt`, comment counts, submitted review counts, PR head SHA, and commit count. Its final metadata capture was `2026-11-29T09:22:27Z`. The snapshot is for future change detection and is not a review checkpoint. It does not preserve full comment bodies or review text. Reopen any record whose metadata changes and read the changed discussion, commits, diff, and reviews before updating its disposition.

The earlier issue and pull request review recorded the upstream `master` tip as `b1aa5e62364262b871976d05d20c99618bd9572a`. The exact last fully reviewed commit was not recorded. The current snapshot repeats that observed SHA, but `reviewedThroughSha` is intentionally `null`. A future maintainer must inspect commit history and establish a new reviewed cursor rather than treating the observed tip as reviewed.

### Issue audit correction

The current 53 issues are classified in the JSON snapshot. The old audit's historical issue index is being corrected alongside this maintenance system. Ten current reports were classified as already resolved, two as valid improvements implemented, twenty-five as partially applicable, two as not applicable, and fourteen as unverified. These dispositions describe the previous investigation. They must be reopened if issue metadata or technical evidence changes.

### Open investigations

- Review the full `BedrockProtocol` `64.0.1` diff for packet list payload limits. Determine whether Customies registry packet sizes can approach the new limits and add a bounded-payload regression test if the change applies.
- Compare Mojang's Bedrock `1.26.66` protocol docs with the currently integrated `1.26.60` packet path. Same protocol `2225` is not sufficient compatibility evidence.
- Obtain a reproducible real-client test for the example resource packs, item components, custom block placement and visuals, entity rendering, creative presentation, and recipe UI. Existing source and loader checks do not verify these client behaviors.

## Review record format

For each future entry, include the date, source, branch or release channel, exact before and after SHAs or versions, areas inspected, findings with references, disposition, implementation commit, tests and runtime evidence, and the next checkpoint. Keep technical evidence separate from assumptions. For unavailable sources, record the attempted source and leave its checkpoint unchanged.

Use status labels defined in [the maintenance procedure](README.md#tracking-rules). Update the source registry when a project's priority, availability, or technical value changes. Avoid adding empty review records for sources with no meaningful change.

## Consumer ecosystem and Lifesteal pilot

On 2026-11-29, the consumer inventory was established from repository metadata, README files, plugin manifests, Composer manifests, source call sites, resource-pack files, and repository licenses. Exact source branches and starting commits are recorded in [consumer-ecosystem.json](consumer-ecosystem.json). Consumer issue and pull request histories were not audited.

Ten repositories with declared source licenses were forked under [NhanAZ-Plugins](https://github.com/NhanAZ-Plugins). Their local customies-integration branches retain the observed source commits. No source changes were pushed. BDCustomBackPacks and IronChests were not forked because neither declares a license. IronChests also attributes textures and mechanics to another mod. Their source may be read only for concrete technical questions.

The review added GoldRushCore as an unlicensed historical consumer, CustomItemAPI as a GPL-3.0 historical alternative, and retained AxolotlBucketLabs/NPC as a non-Customies actor integration reference. It classified archived, old API, inactive, optional-only, and asset-provenance cases in the JSON inventory. Root source licenses are not assumed to cover every pack asset.

The first migration was made in Lifesteal, upstream GabBiswajit/Lifesteal main at 508744b1e3c3c7f8b2ed710e418ce0f68c750ad6. Local branch customies-integration contains:

| Commit | Change |
| --- | --- |
| 1bd16eab0e6f06612ede81d48e573e87546b9780 | Replaced reflection into Axolotl-MP's resource-pack manager with setResourcePacksRequired(). |
| 1d24e17a2312e12cad93b2a76b04e503f475da34 | Removed an invalid empty library entry from the Poggit manifest. |
| 413d1d7f30ce99e9e64619278a7b9c080173edc2 | Replaced legacy item factory and component-trait usage with the current ItemRegistry API. |
| 4619cd61835b59a1a0cf83171dab1fccbdd5a795 | Replaced the broken Composer workflow with the DevTools v4.1.3 build workflow and updated installation docs. |

PHP 8.4.27 and 8.5.13 syntax checks passed. DevTools v4.1.3 built and inspected the PHAR on both runtimes. Extraction confirmed resources/Lifesteal.mcpack is included. The source's heart texture key was checked against the pack atlas. YAML parsing and DevTools project diagnostics passed. No unit tests or PHPStan configuration were added. Axolotl-MP startup, network behavior, and retail-client rendering were not tested.

Customies' DevTools action and CLI pins were updated from v4.1.1 to v4.1.3 after inspecting the complete release diff. The composite action and CLI builder files have no changes between those tags. Customies' build workflow remains pinned to one full commit SHA for both interfaces.

### PrismGhostBlock migration

The local [PrismGhostBlock fork](https://github.com/NhanAZ-Plugins/PrismGhostBlock) starts from upstream `pm-pl/PrismGhostBlock` main at `3e0e03d476b4596e18e70be880775365901ba500`. Its `customies-integration` branch replaces the legacy factory with `BlockRegistry`, removes reflection-based resource-pack changes, and tracks client overlays per session and chunk with view-area pruning. The plugin remains GPL-3.0. The bundled resource pack was not modified.

The unit test passed on PHP 8.4.27 and 8.5.13. Integration checks against the local Customies and Axolotl-MP source passed on both versions for block registration, server collision boxes, dynamic palette components, runtime IDs, normal and liquid `UpdateBlockPacket` round trips, and pack loading. PHPStan at `level: max` reported zero errors on both versions. DevTools 4.1.3 doctor, build, and inspect passed on both versions. The resulting PHAR hashes match: `096f091870d85b77212e1a2b4517c243ad4873f01168cb2a266959fb3eb66211`.

These checks do not boot the plugin through the server plugin manager or verify rendering in a retail client. The source revision required for integration is not publicly fetchable. No remote CI run exists. The signed local migration commit is `3e9db1c398cb05a20f2c0514e1671c81f122c2ea`.

### Oceanite migration

The local [Oceanite fork](https://github.com/NhanAZ-Plugins/Oceanite) starts from upstream `Azvyl/Oceanite` master at `cea5fcb3ed1197bdd89e5dfd986608e7cdf8aae6`. Its `customies-integration` branch replaces the legacy item factory and component trait with `ItemRegistry`, removes reflection from resource-pack setup, registers recipes during startup, and provides explicit item factories accepted by the DevTools PHAR analyzer. The migration commit is `3aa930d48d0632dc0dad1c69eacdffc9eee26ef4`. `git verify-commit` reports a good signature with unknown owner trust.

On PHP 8.4.27 and 8.5.13, syntax checks passed for 16 PHP files, the Axolotl-MP source integration test passed, and PHPStan at `level: max` reported zero errors. Integration assertions cover ten item registrations, creative entries, component identifiers and textures, digger components and the shovel tag query, item network translation, durability persistence, ten recipes, and resource-pack loading and atlas keys. DevTools 4.1.3 doctor, build, and inspect passed on both PHP versions. The PHARs contain `plugin.yml`, the registered source, and the bundled `.mcpack`. Both have SHA-256 `ebbbccad7b62a0a58a567fb2d40c151e28c385175960c7218cd5ae2ba388b78e`. The workflow YAML parsed on both versions.

The PHP source declares MIT. The unchanged `resources/Oceanite V1.1.mcpack` has SHA-256 `3E719A1BDF4DE51B28E3D29CE768E2DDF26894DAFC9C0C37FABD8775A164F83F`. The original README links to the [MCPEDL Oceanite listing](https://mcpedl.com/oceanite/), which identifies TrueCowboy and a publication date of 2024-04-03. The upstream source tip is dated 2023-06-02. The exact pack files have no documented license or attribution, so their provenance remains unverified. This blocks publication of the migrated branch or a build unless rights are confirmed or the pack is replaced with licensed assets.

The integration runner exercises Axolotl-MP and BedrockProtocol code in-process. It does not start the full server, capture a client session, or verify retail-client rendering. The local commit is not pushed, and hosted CI has not run. The required Customies and Axolotl-MP revisions remain unavailable through clean public checkouts.

This migration cannot be cleanly installed or tested from public sources yet. Axolotl-MP stable 5.51.2 at 208bd1202ccbda139b67b2ca9088d8eb08549b66 lacks DynamicContentRegistry. Required source f57fce93764fc0d22ec255771e9ccc623eb175a6 was not publicly fetchable, and the Customies target repository returned HTTP 404. DevTools v4.1.3 is public at ced366aefd00f3023100319bb69bc1d650a91ccc. No remote GitHub Actions runs exist for these local branches.

Next, assess the remaining licensed consumers for use cases not already covered by Lifesteal, PrismGhostBlock, Oceanite, and NoBedrockBridging. Do not label a consumer compatible until the pinned server and Customies revisions are publicly accessible and server startup and network behavior are verified.

### NoBedrockBridging migration and dialogue-close fix (2026-11-29)

The [NoBedrockBridging fork](https://github.com/NhanAZ-Plugins/NoBedrockBridging) starts from upstream commit `38b60d6007017315f1992dd736955df7be2a0767`. Migration commit: `014f1cb2ae69956780c91624167da6b68fddd0b5`. Dialogue-close fix: `ba4b7c6021ea2130e25349db0770ecfcc21ac3a8`. The Customies fixture commit is `e5ca7c5473849dc13f04eb08211a4e37cdde942f`.

Golem reproduced a stuck movement lock. `NpcRequestPacket::REQUEST_EXECUTE_CLOSING_COMMANDS` did not remove the active dialogue from `NpcDialogueManager`, so the close callback never ran. The plugin now associates each player with the active dialogue actor ID, ignores close requests for other actors, and removes the matching dialogue through the manager. The callback then releases the movement lock. The same headless scenario verifies block-placement cancellation, damage, quit, permission bypass, and flight bypass.

On PHP 8.4.27 and 8.5.13, `composer run check`, DevTools builds, PHAR validation, and server plugin loading passed. The final PHAR SHA-256 is `41551f07798e0f9d90a3a5f3f8a30d838c8ed237f4ae2b2a899541ee818b5f7a`. Both commits pass `git verify-commit`; the local key's owner trust is unknown.

A PHP 8.5.13 BedrockDebugProxy client completed offline login, resource-pack exchange, spawn, 100 input packets, and clean disconnect. Capture verification found 834 events and 369 blobs with no issues. The capture includes the 120,104-byte resource pack and `no_bedrock_bridging:dialogue_entity` in `AvailableActorIdentifiers`. Golem verified server behavior; the client did not verify dialogue interaction or retail rendering.

The PHP 8.5 network run exposed a separate Axolotl-MP deprecation. `openssl_pkey_derive()` deprecated its key-length argument in PHP 8.5. Axolotl-MP commit `62529b294e5d789db51abdb50e1d93132b0792e5` removes the argument and adds a symmetric ECDH regression test. The focused test passed on PHP 8.4.27 and 8.5.13 with three assertions. See the [PHP manual](https://www.php.net/manual/en/function.openssl-pkey-derive.php).

The local fork and required Axolotl-MP revision are unpublished, so clean public installation and hosted CI remain blocked. No retail Minecraft client was used. Do not infer retail rendering from the server and protocol checks.

### AddFoods migration (2026-11-30)

The local [AddFoods fork](https://github.com/NhanAZ-Plugins/AddFoods) starts from upstream `Refaltor77/AddFoods` main at `0473152e34cc7adb78d1177929b02b7c46bc868e`. Commit `d2a866155440793bfa9edd953a4361a3a9e9c6b8` migrates its nine foods to Customies `ItemRegistry`, consolidates repeated item classes, corrects the Bedrock saturation modifier, and registers the bundled pack through Axolotl-MP's public resource-pack manager. The cheese identifier remains `addfoods:chesse` to preserve existing item data. The upstream README mentions recipes, but the source contains no recipe registrations.

Composer validation, PHP lint, PHPStan at `level: max`, five PHPUnit tests, resource-pack checks, and the Customies consumer integration fixture passed on PHP 8.4.27 and 8.5.13. The fixture checks all nine item component NBT entries, nutrition, saturation modifiers, texture keys, and serialization. DevTools 4.1.3 doctor, build, inspection, and PHAR loading checks passed on both runtimes. Both builds have SHA-256 `10ab9db486edd7f544702eafe16a95dd16807a37124dd1ccb3a6745a9a49d4`.

Golem 0.7.0 with GolemAgent 0.2.0 loaded the built PHAR on Axolotl-PM `5.51.3+dev` under PHP 8.5.13. Its headless scenario verified all food registrations, the resource-pack manager entry, and a simulated player holding a custom item. This does not verify retail-client rendering or the eating animation. The commit has a valid OpenPGP signature. Git reports unknown owner trust.

The exact Customies and Axolotl-MP revisions remain unpublished. The workflow requires the `CUSTOMIES_SOURCE_REF` and `AXOLOTL_PM_ANALYSIS_REF` repository variables to point to public compatible commit SHAs. Hosted GitHub Actions has not run. The resource pack is unchanged from upstream and the repository declares GPL-3.0. No separate asset provenance notice was found.

The shared Axolotl-MP source checkout now includes commit `62529b294e5d789db51abdb50e1d93132b0792e5`, whose parent is the previously recorded custom-content API revision `f57fce93764fc0d22ec255771e9ccc623eb175a6`. The updated commit is the revision used by the PHP 8.5 server check. Neither revision is publicly fetchable from a clean checkout.

Next, assess the remaining licensed consumer projects for useful content patterns not covered by Oceanite, Lifesteal, PrismGhostBlock, NoBedrockBridging, and AddFoods. Keep asset provenance checks separate from repository code licenses.

## CopperVanillaMods consumer migration and recipe correction (2026-11-30)

The local [CopperVanillaMods fork](https://github.com/NhanAZ-Plugins/CopperVanillaMods) is based on upstream Refaltor77/CopperVanillaMods main at 0ce8dc903fe475c3c4a8cca2aba50e55b6e1767e. Signed commit cf4805fe430186d21958a244cc9840234871e148 migrates nine copper items, blocks, tools, armor, and pack registration to the current Customies API. Follow-up signed commit 84ae6c9fabfb764c853f3f83300f35b5371eb587 fixes recipe shapes.

The inherited recipes used blank outer rows and columns and duplicated mirrored orientations. Axolotl-MP `ShapedRecipe` documents that recipes must not be padded. Its matcher already checks horizontal mirrors. A new integration assertion reproduced the mismatch for the padded copper helmet pattern. The consumer now registers nine minimal recipes once each. The integration fixture constructs grids and verifies every output through Axolotl-MP `CraftingManager::matchRecipe()`.

Composer checks, syntax validation, PHPStan at `level: max`, PHPUnit (one test and 156 assertions), resource-pack checks, and Customies/Axolotl-MP integration passed on PHP 8.4.27 and PHP 8.5.13. DevTools 4.1.3 doctor, build, and inspect passed on both versions. Both PHARs contain 69 files and match at SHA-256 `273eb46da139260bcd0d1251df8168ea1093feee19d3e26069ad32e5eccb2a25`.

Golem 0.7.0 and GolemAgent 0.2.0 loaded the PHAR on Axolotl-PM `5.51.3+dev` with PHP 8.5.13. The headless scenario verified nine item registrations, nine successful crafting matches, pack registration, durability persistence, and a held custom item.

A PHP 8.5.13 BedrockDebugProxy client completed offline login, resource-pack exchange, spawn, a five-second stability interval, and disconnect. The capture had 762 events and 347 blobs with no write errors, drops, truncations, or decode errors. Raw packet payloads were decoded on PHP 8.4 using Axolotl-MP BedrockProtocol classes. `ItemRegistryPacket` contained nine copper identifiers with runtime IDs 20328 through 20336. `CreativeContentPacket` contained all nine items. `CraftingDataPacket` contained each of the nine normalized recipes. This does not verify retail-client rendering.

The consumer's source and pack are unchanged except for package wiring. The repository declares GPL-3.0. No separate asset-level provenance notice was found. The Customies source commit `b05f2d5393b9865d68f3c2417f706df5883222c7` and Axolotl-MP revision `62529b294e5d789db51abdb50e1d93132b0792e5` were used. Neither is publicly fetchable. Hosted CI did not run, and clean public dependency installation remains blocked.

Disposition: migrated locally. Recipe defect confirmed and fixed in the consumer. No Axolotl-MP code change was warranted because the server matcher already supports mirrored recipes. Next review the remaining licensed consumer sources, starting with NetherReactor, after resolving the zombie-pigman asset provenance question.

## NetherReactor consumer migration (2026-11-30)

The local [NetherReactor fork](https://github.com/NhanAZ-Plugins/NetherReactor) starts from upstream `IvanCraft623/NetherReactor` main at `146d73e3864604cae8717b53ac465d40156538a9`. Signed commit `cbb329c5b55b60e59955d0da0d96be2c8a047f40` fixes reactor progress persistence by writing the value as a short. Migration commit `be72a225895fbef55d3b55ef9a78072e0b65faa9` replaces legacy numeric block registration with Customies `BlockRegistry`, registers the three Bedrock block states and recipe, uses the native entity registry when MobPlugin is available, validates structure data, and removes the unlicensed zombie-pigman texture.

Composer validation, PHP lint, resource-pack validation, PHPStan at `level: max`, five PHPUnit tests, and Customies/Axolotl-MP integration checks passed on PHP 8.4.27 and 8.5.13. DevTools 4.1.3 built the plugin PHAR. Axolotl-MP loaded its entry point, pack resources, and shaded `libCustomPack` virion. The artifact SHA-256 is `8c2ec2fa6447e0ec868328af401322a3374f247077db775c1cc1adfdb2bc8e38`.

Golem 0.7.0 with GolemAgent 0.2.0 verified the three block states, denied and permitted activation, progress save and restore across a server restart, and completion to the used state on Axolotl-PM `5.51.3+dev` under PHP 8.5.13. A BedrockDebugProxy network client completed resource-pack exchange. The capture includes the resource-pack offer, accepted and downloaded responses, the pack stack, and `StartGame.Blocks` entries for `ivancraft623:nether_reactor_core` with `inactive`, `active`, and `used` states. This does not verify retail-client rendering. MobPlugin was absent, so pigman AI and spawning remain untested.

The source declares LGPL-3.0-or-later. The removed pigman texture had no asset-specific redistribution license. Retained block textures, geometry, and localization also lack file-level licensing evidence. The fork has not been pushed. The Customies and Axolotl-MP revisions required by the build are not publicly fetchable, hosted CI has not run, and the resource pack must not be published until asset redistribution rights are confirmed or those assets are replaced with licensed material.

## PowerNukkitX custom content review (2026-11-30)

Reviewed PowerNukkitX `beta` at `40cc8a53706caba70f1783a3650152677f271abf`, its Protocol repository at `fede1da1de6f7efbf49dd46f1bb612714145e0d3`, ExamplePlugin-Maven at `e9020e8e8099d1d098b6da8080e4c49db2dc169d`, and its documentation at `ef4e07bf7662705037588511bab170f0d5987db7`. Compared them with official Axolotl-MP `6726c0e7ce7d7162fd19a7a5c18b461690fb56dd`, its BedrockProtocol dependency `f9d8b40da3940cef8242b0da34ba41fe49ea7364`, and Mojang protocol documentation 2225. Detailed findings and individual dispositions are in the [PowerNukkitX audit](audits/powernukkitx.md).

PNX demonstrates that custom stations and armor trims require server-owned registration, client synchronization, and transaction handling. Official Axolotl-MP currently lacks those extension points. BedrockProtocol packet structures alone do not provide end-to-end support. No server API or partial Customies workaround was added. Custom enchantments and block entities have relevant native Axolotl-MP APIs, so Customies should not duplicate them. Their client behavior remains outside Customies' guarantees.

Added integration assertions for custom item network conversion with stack counts one and two, following PNX issue #2450. This checks Axolotl-MP's type conversion only. It does not verify retail-client inventory behavior. PNX source is LGPL-3.0. No PNX code or asset was reused.

`composer run check` passed on PHP 8.4.27 and 8.5.13 against official Axolotl-MP `6726c0e7ce7d7162fd19a7a5c18b461690fb56dd`. Composer validation, PHP and example lint, Markdown checks, example metadata and pack checks, PHPStan `level: max`, three PHPUnit tests with 12 assertions, BedrockProtocol packet round trips, and Axolotl-MP integration checks passed on both runtimes. DevTools 4.1.3 built the Customies PHAR on both runtimes with matching SHA-256 `3135152bbc8a04e4e03fe81c7e53ff5e78740322419d007be2be880b5f56a794`. The official Axolotl-PM PHAR loader loaded it on both runtimes.

An offline Golem protocol client using BedrockDebugProxy `e699ceb67175fc5b2333cb66609fd1f62a7c06ef` completed login, resource-pack negotiation with zero packs, spawn, a three-second stability interval, and disconnect against official Axolotl-PM `6726c0e7ce7d7162fd19a7a5c18b461690fb56dd`. The server reports Bedrock 26.60. The Golem client used Bedrock 1.26.66 protocol 2225. Customies and the CraftingRecipes PHAR were loaded. The closed capture `0082074c-f7bb-4288-a4ee-54d6180fee18` passed capture integrity with 923 events, 454 blobs, and no write errors, dropped or truncated events, or decode errors. A local build of the capture viewer raised its decoded collection display cap from 512 to 4,096. Raw packet bytes were unchanged. The decoded `ItemRegistry` contained component item `craftingrecipes:custom_rod` with runtime ID `20326`; `CreativeContent` contained it at creative network ID `1722`; and `CraftingData` contained the shaped recipe output with item ID `20326`. A separate GolemAgent server simulation spawned the probe player and retained a custom rod with count one. These checks verify the observed server behavior and protocol contents. No resource pack was offered during this network session, and retail-client rendering remains unverified. No PNX server runtime test was performed.

GitHub Actions run `46376681563` for commit `eab68d2f8929b78401e3a0fbe10c0991d2d9b1c7` passed both the PHP 8.4 and PHP 8.5 quality and PHAR jobs, including maximum-level PHPStan, tests, PHAR loading, example builds, and resource-pack validation.

## Historical: initial consumer validation before migration pushes

This entry records an earlier local stage. Its push, dependency, PHP 8.5, and Golem statements are superseded by the current validation entry below.

The nine license-reviewed consumer forks have open migration pull requests. Their workflows now use official Axolotl-MP stable `6726c0e7ce7d7162fd19a7a5c18b461690fb56dd`, Customies main `2de0ae4f1069a87796451f0d82ad6874e6ce0031`, and DevTools `ced366aefd00f3023100319bb69bc1d650a91ccc`. A root Golem scenario checks that the nine PHARs load together and publish distinct item, block, entity, and resource-pack identifiers.

On PHP 8.4.27, `composer run check` passed for all nine consumer working trees with PHPStan at maximum level. DevTools 4.1.3 built all nine plugin PHARs. The official Axolotl-MP PHAR loader accepted each built artifact and its bundled pack or virion. Customies `composer run check` passed on PHP 8.4.27 with zero PHPStan errors, three PHPUnit tests and twelve assertions, protocol packet round trips, Axolotl-MP integration checks, Markdown checks, and example pack checks. DevTools 4.1.3 built Customies PHAR `3135152bbc8a04e4e03fe81c7e53ff5e78740322419d007be2be880b5f56a794`, and the official loader accepted it.

The initial hosted consumer runs stopped at two infrastructure defects. PHP lint traversed the official server's `.idea` templates, and Golem received a server PHAR path relative to its temporary server directory. These details are retained as history. Golem is no longer part of validation. Retail-client rendering remains unverified.

## PHP 8.4 consumer migration and hosted checks

The nine license-reviewed direct consumers had `customies-integration` branches and migration PRs targeting their default branches. Their local checks used official Axolotl-MP stable `6726c0e7ce7d7162fd19a7a5c18b461690fb56dd`, Customies source revision `24520c59bad23156485c09896224998a41f1fdfe`, and DevTools `ced366aefd00f3023100319bb69bc1d650a91ccc`. Each local quality suite passed on PHP 8.4.27 with PHPStan at `level: max`. The local suites include PHPUnit or the configured test runner, resource-pack validation, and source-based Customies integration. Customies' own local suite passed with zero PHPStan errors, three tests and twelve assertions, protocol round trips, and official Axolotl-MP integration. The Customies source revision is now an ancestor of public `main`. Consumer workflows do not pin that source revision.

Hosted Actions passed for AddFoods [46436201170](https://github.com/NhanAZ-Plugins/AddFoods/actions/runs/46436201170), CopperVanillaMods [46436204895](https://github.com/NhanAZ-Plugins/CopperVanillaMods/actions/runs/46436204895), Lifesteal [46437047244](https://github.com/NhanAZ-Plugins/Lifesteal/actions/runs/46437047244), NetherReactor [46436222083](https://github.com/NhanAZ-Plugins/NetherReactor/actions/runs/46436222083), NoBedrockBridging [46436231216](https://github.com/NhanAZ-Plugins/NoBedrockBridging/actions/runs/46436231216), Oceanite [46437046842](https://github.com/NhanAZ-Plugins/Oceanite/actions/runs/46437046842), PrismGhostBlock [46436244145](https://github.com/NhanAZ-Plugins/PrismGhostBlock/actions/runs/46436244145), SimplySickles [46436251045](https://github.com/NhanAZ-Plugins/SimplySickles/actions/runs/46436251045), and SpectreZone [46436261442](https://github.com/NhanAZ-Plugins/SpectreZone/actions/runs/46436261442). Duplicate PR-triggered runs also passed. SimplySickles' dependency review passed at [46436251050](https://github.com/NhanAZ-Plugins/SimplySickles/actions/runs/46436251050).

The first Lifesteal and Oceanite runs failed because a workflow step referenced the nonexistent `steps.customies.outputs.phar`. Their PHAR tests already validate each consumer's own artifact, so the unused staging steps were removed. Both reruns passed. No test or runtime feature was removed.

The headless Golem requirement and integration were removed from active CI by request. Historical Golem captures and results above remain evidence of prior tests only. BedrockDebugProxy is reserved for a specific protocol defect. These CI results verify quality checks, source integration, PHAR packaging, and server plugin-loader behavior. They do not verify retail-client rendering or a full gameplay session.

## Consumer merges and branch cleanup (2026-11-30)

All nine consumer migration PRs are merged into the default branches listed in [consumer-ecosystem.md](consumer-ecosystem.md). Each post-merge Actions workflow passed on its merge commit. The nine local clones now track their default branches, and their local and remote `customies-integration` branches were removed. The inventory retains the migration branch names, merge commits, and post-merge run links.

Customies PR [#1](https://github.com/AxolotlBucketLabs/Customies/pull/1) merged as [`350ff655`](https://github.com/AxolotlBucketLabs/Customies/commit/350ff655f12e73b972a3914639ddbfc1ac09b35e), and its main workflow passed in [run 46449123747](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46449123747). PR [#2](https://github.com/AxolotlBucketLabs/Customies/pull/2) merged as [`46b916aa`](https://github.com/AxolotlBucketLabs/Customies/commit/46b916aa7637c7b4475c689a3f6e554b8391ab7b), and its main workflow passed in [run 46449409196](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46449409196). These are reviewed Dependabot updates for `actions/upload-artifact` and `actions/cache` respectively.

Customies PR [#3](https://github.com/AxolotlBucketLabs/Customies/pull/3), which records the NK Cosmetics review, merged as [`58678f1`](https://github.com/AxolotlBucketLabs/Customies/commit/58678f1f9632694c9d7d909bb863c6d6bab826fb). PR [#4](https://github.com/AxolotlBucketLabs/Customies/pull/4) contains the PHP 8.4 validation update and merged as [`0599263e`](https://github.com/AxolotlBucketLabs/Customies/commit/0599263e6335ca479825ffd940643a06feb84d94). The respective main workflows passed in [run 46447765669](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46447765669) and [run 46448558601](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46448558601). Organization registry PR [#3](https://github.com/AxolotlBucketLabs/axolotl-bucket-labs/pull/3) merged as [`4603e57`](https://github.com/AxolotlBucketLabs/axolotl-bucket-labs/commit/4603e57234b9e5ed4a893789c843aa04812b0b59), and its main workflow passed in [run 46447625774](https://github.com/AxolotlBucketLabs/axolotl-bucket-labs/actions/runs/46447625774).

GitHub now reports no open pull requests in Customies, the organization registry, or the nine migrated consumer repositories. Customies and the organization registry each have only the `main` remote branch. The consumer migration branches were deleted after merge. Branches retained in the consumer repositories are Lifesteal's `renovate/configure`, NoBedrockBridging's `poggit/master`, and SpectreZone's `API4`, each of which has distinct configuration, history, or compatibility value.

The cleanup record was committed on Customies `main` as [`910e797`](https://github.com/AxolotlBucketLabs/Customies/commit/910e7975b0724c909924e2a7929b4d01bc6df380). Its OpenPGP signature is valid, and GitHub marked it verified. The PHP 8.4 quality and PHAR workflow passed in [run 46452624613](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46452624613).

Deleted Oceanite's `rewrite-poggit` remote branch after confirming that it had no commits absent from `master` and no associated pull request. Deleted the local MagicCrates `customies-integration` branch after confirming it pointed to the same commit as `main`; no remote migration branch existed. Retained Lifesteal's `renovate/configure` branch because it contains an unmerged Renovate configuration, NoBedrockBridging's `poggit/master` branch because it contains unique history, and SpectreZone's `API4` branch as a named older API compatibility target.

The organization-wide NhanAZ-Plugins search also returned open pull requests in repositories outside the selected Customies migration set. Those unrelated maintenance requests were left untouched. The consumer inventory continues to track only selected custom-content sources and their reviewed migrations.

## NK Cosmetics player appearance review (2026-11-30)

Reviewed [NinjaKnights/nk-cosmetics-pmmp](https://github.com/ninjaknights/nk-cosmetics-pmmp) `main` at `69c05d7439ae529381a39c9a96dc6f8c9edca117`. The repository contained 12 commits, no tags or releases, no public issues or pull requests, and no committed test directory. Its Composer metadata declares `GPL-3.0-only`. No code or assets were copied.

Compared against Customies `2de0ae4f1069a87796451f0d82ad6874e6ce0031`, official Axolotl-MP `6726c0e7ce7d7162fd19a7a5c18b461690fb56dd`, Axolotl BedrockProtocol `64.0.0+bedrock-1.26.60` at `f9d8b40da3940cef8242b0da34ba41fe49ea7364`, and Mojang protocol 2225. Axolotl-MP's `LegacySkinAdapter` converts Persona data to a generated classic skin. The public `TypeConverter::setSkinAdapter()` replaces one global adapter. Player-list additions and `PlayerSkinPacket` serialization both use that adapter. Mojang's versioned protocol documentation confirms that the skin packet carries the full skin data and is broadcast by the server. The protocol supports geometry data, but the current server model does not preserve all Persona and skin metadata.

The reference uses a `WeakMap` adapter wrapper to retain protocol data, composes geometry and texture atlases, and rewrites both skin packets for per-viewer visibility. Source review found a cache-key defect: the key omits player-specific metadata that the cached result copies. It also treats transparent texels as available when a geometry UV layout is unsupported. These are findings about the reference implementation, not Customies defects. The detailed evidence and source links are in the [NK Cosmetics audit](audits/nk-cosmetics.md).

Decision: do not add skin or cosmetics runtime APIs to Customies. Lossless skin data and recipient-aware synchronization belong in Axolotl-MP. Geometry composition could be a separate infrastructure library if independent consumers establish demand and real-client tests are available. Entities, particles, UI, rewards, and wardrobes remain consumer plugin concerns. Added NK Cosmetics to the P2 upstream registry and documented the unsupported player-skin boundary in the capability matrix.

Only documentation and maintenance records changed. `composer run lint:markdown` and `composer check` passed on PHP 8.4.27 against the pinned official Axolotl-MP source. The check included strict Composer validation, PHP and example lint, Markdown checks, 13 plugin and pack validations, PHPStan at `level: max`, PHPUnit with 3 tests and 12 assertions, protocol round trips, and Axolotl-MP integration checks. PHP 8.5, DevTools PHAR packaging, and hosted CI were not rerun for this documentation-only change. No server runtime, BedrockDebugProxy, Golem, or retail-client test was run. Persona rendering, skin composition, and JSON UI remain unverified on clients.

## Bedrock custom item icon schema (2026-12-01)

Microsoft's current [`minecraft:icon` reference](https://learn.microsoft.com/en-us/minecraft/creator/reference/content/itemreference/examples/itemcomponents/minecraft_icon?view=minecraft-bedrock-stable) says `texture` is deprecated and no longer used. The active icon schema maps `textures.default` to a key in `textures/item_texture.json`. A user screenshot showed AddFoods item names but blank icons in Bedrock v26.60 on official Axolotl-MP 5.51.2. The resource pack contained the referenced PNGs, so the server item component was using the obsolete field.

Updated AddFoods to send `minecraft:icon.textures.default`, added an integration assertion for every registered food, and changed the Customies protocol fixture, integration fixtures, public example plugins, and item guide to the current schema. Customies now documents the component reference and the remaining uncertainty in the protocol's generic NBT definition.

On PHP 8.4.27, AddFoods `composer run check` passed against the official Axolotl-MP checkout with PHPStan at `level: max`, five PHPUnit tests, resource-pack validation, and the consumer integration fixture. DevTools 4.1.3 built the plugin PHAR (`56b8061120de7031321e19e836070c880d1fb01ed1c5771bf9ae0181dfd0aabb`), and Axolotl-MP's plugin loader accepted it. Customies `composer run check` passed with three PHPUnit tests and twelve assertions, PHPStan at `level: max`, syntax, Markdown, example pack, packet round-trip, and official Axolotl-MP integration checks. On this Windows PHP distribution, CLI OPcache had to be disabled through a temporary local `PHPRC` file because the default CLI configuration crashed PHPUnit with a native access violation. This is a local validation environment issue, not a repository change.

The pushed changes passed hosted CI for AddFoods [`e5519d0`](https://github.com/NhanAZ-Plugins/AddFoods/commit/e5519d0509510635229881b9d1e4f82fc2723061) in [run 46497626355](https://github.com/NhanAZ-Plugins/AddFoods/actions/runs/46497626355) and Customies [`1897c12`](https://github.com/AxolotlBucketLabs/Customies/commit/1897c127df48b8056017237810401aba3c3c8347) in [run 46497693691](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46497693691). Both workflows passed their PHP 8.4, PHPStan, tests, DevTools PHAR, and Axolotl-MP loader checks.

The updated AddFoods PHAR was running on the test profile at `127.0.0.1:19134`. The server log confirmed that Customies and AddFoods enabled on Axolotl-MP 5.51.2. The client still displayed an empty icon slot. This disproved the assumption that changing only the inner icon schema was sufficient.

### Item icon packet nesting follow-up

The first schema correction did not resolve the blank icon. Reinspection of the custom item registry encoder in [Geyser's `CustomItemRegistryPopulator`](https://github.com/GeyserMC/Geyser/blob/master/core/src/main/java/org/geysermc/geyser/registry/populator/CustomItemRegistryPopulator.java) showed that its item registry packet separates item properties from gameplay components: the icon belongs at `components.item_properties.minecraft:icon`, while food and other components remain direct children of `components`. Mojang's packet reference leaves component NBT unspecified, so this is source-level protocol evidence, not an official schema guarantee.

Moved the AddFoods icon to `components.item_properties` and added integration assertions that reject the old direct placement. Updated Customies packet fixtures, examples, and the item guide to use the same structure. The texture atlas maps the referenced identifier to the packaged PNG.

The user rejoined the rebuilt server on official Axolotl-MP 5.51.2 with Minecraft Bedrock v26.60 and confirmed that the `Beef Steak` icon appeared in Creative Inventory. This verifies the reported item on that client and server combination. It does not establish behavior for every component or client version. AddFoods commit [`eaa89f4`](https://github.com/NhanAZ-Plugins/AddFoods/commit/eaa89f47f9a803e8349cf1dc4dd75c4634c83bf6) passed [CI run 46500434056](https://github.com/NhanAZ-Plugins/AddFoods/actions/runs/46500434056). Customies commit [`6748d01`](https://github.com/AxolotlBucketLabs/Customies/commit/6748d01c3566c7618aa405f8c645170707a05670) passed [CI run 46500464956](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46500464956).

## Typed API review (2026-12-01)

Microsoft's [wearable component reference](https://learn.microsoft.com/en-us/minecraft/creator/reference/content/itemreference/examples/itemcomponents/minecraft_wearable?view=minecraft-bedrock-stable) lists a fixed set of supported equipment slots. Customies represents those values with `WearableSlot`. An earlier review kept `use_animation` open because Microsoft documents it as a string. A follow-up checked the [Bedrock Wiki's known client identifiers](https://wiki.bedrock.dev/items/item-components.html#use-animation) and added `ItemUseAnimation` for IDE discovery. The low-level `component()` method remains available for new string values. The Bedrock Wiki reports broken third-person animation behavior for some listed values, so the item guide calls those out. The [use modifiers reference](https://learn.microsoft.com/en-us/minecraft/creator/reference/content/itemreference/examples/itemcomponents/minecraft_use_modifiers?view=minecraft-bedrock-stable) limits `movement_modifier` to 1. Customies validates that upper bound.

AddFoods now models food entries with readonly value objects instead of nested associative arrays. CopperVanillaMods uses a typed recipe-pattern object. SpectreZone stores player return data as a named object. NoBedrockBridging uses `EntityDefinition`'s default factory instead of repeating the entity registration callbacks.

On PHP 8.4.27, the local Customies quality suite passed with PHPStan at maximum level, 11 PHPUnit tests and 39 assertions, packet round trips, official Axolotl-MP integration, DevTools PHAR loading, and all 13 example PHARs and resource packs. All nine maintained direct consumers passed `composer check` against the same Customies source and official Axolotl-MP checkout. The consumer PHARs were built and loaded through Axolotl-MP where applicable.

GitHub Actions passed for Customies and all nine consumer commits. Each consumer workflow now pins the tested Customies commit, `f5be6d464acc2f665f744b11b3f534c162f624ba`.

| Repository | Commit | Hosted workflow |
| --- | --- | --- |
| [Customies](https://github.com/AxolotlBucketLabs/Customies) | [`f5be6d46`](https://github.com/AxolotlBucketLabs/Customies/commit/f5be6d464acc2f665f744b11b3f534c162f624ba) | [Passed](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46579265768) |
| [AddFoods](https://github.com/NhanAZ-Plugins/AddFoods) | [`80a60556`](https://github.com/NhanAZ-Plugins/AddFoods/commit/80a60556f8dd1974992bdfbdf699ea75414de6bb) | [Passed](https://github.com/NhanAZ-Plugins/AddFoods/actions/runs/46579918926) |
| [CopperVanillaMods](https://github.com/NhanAZ-Plugins/CopperVanillaMods) | [`71466bdf`](https://github.com/NhanAZ-Plugins/CopperVanillaMods/commit/71466bdf7c844d58cf389c27b4e3f5c919195bd3) | [Passed](https://github.com/NhanAZ-Plugins/CopperVanillaMods/actions/runs/46579959831) |
| [NetherReactor](https://github.com/NhanAZ-Plugins/NetherReactor) | [`5a281c0e`](https://github.com/NhanAZ-Plugins/NetherReactor/commit/5a281c0e892bfc2ce22c9ddf4984ba0a1a926e29) | [Passed](https://github.com/NhanAZ-Plugins/NetherReactor/actions/runs/46579955168) |
| [Oceanite](https://github.com/NhanAZ-Plugins/Oceanite) | [`a8468ccb`](https://github.com/NhanAZ-Plugins/Oceanite/commit/a8468ccbdd05e77f6bdd40e9c02f56c5a8990142) | [Passed](https://github.com/NhanAZ-Plugins/Oceanite/actions/runs/46579944941) |
| [PrismGhostBlock](https://github.com/NhanAZ-Plugins/PrismGhostBlock) | [`f972089e`](https://github.com/NhanAZ-Plugins/PrismGhostBlock/commit/f972089edb01888c16d26139e3ab3a3cf371349a) | [Passed](https://github.com/NhanAZ-Plugins/PrismGhostBlock/actions/runs/46579929687) |
| [SimplySickles](https://github.com/NhanAZ-Plugins/SimplySickles) | [`0144d47a`](https://github.com/NhanAZ-Plugins/SimplySickles/commit/0144d47aed6466a83205f8571db94fd214504b9b) | [Passed](https://github.com/NhanAZ-Plugins/SimplySickles/actions/runs/46579949268) |
| [SpectreZone](https://github.com/NhanAZ-Plugins/SpectreZone) | [`1e0b9303`](https://github.com/NhanAZ-Plugins/SpectreZone/commit/1e0b93030ee0810e5a995f6a0a042bbb2a69f0c2) | [Passed](https://github.com/NhanAZ-Plugins/SpectreZone/actions/runs/46579934423) |
| [Lifesteal](https://github.com/NhanAZ-Plugins/Lifesteal) | [`07bbe3f9`](https://github.com/NhanAZ-Plugins/Lifesteal/commit/07bbe3f98fe42abf81a3e4f41b5da994009c9ae8) | [Passed](https://github.com/NhanAZ-Plugins/Lifesteal/actions/runs/46579939583) |
| [NoBedrockBridging](https://github.com/NhanAZ-Plugins/NoBedrockBridging) | [`b8254ede`](https://github.com/NhanAZ-Plugins/NoBedrockBridging/commit/b8254ede2bd194856bf8067c33015223a6c4f91f) | [Passed](https://github.com/NhanAZ-Plugins/NoBedrockBridging/actions/runs/46579924052) |

## API ergonomics follow-up (2026-12-01)

Reviewed the nine maintained direct consumers for fixed vanilla item and block lookups, Customies definition defaults, component callbacks, and recipe ingredient selection. Existing uses of `VanillaItems` and `VanillaBlocks` were already appropriate. `StringToItemParser` remains useful for operator-configured identifiers in Lifesteal and NetherReactor. Axolotl-MP's native shaped recipe contract requires character symbols and a symbol-to-ingredient map, so Customies does not wrap or duplicate it.

Two consumer improvements were justified. AddFoods now passes static `ItemComponents` from its readonly food catalog instead of recreating the same data through a callback. CopperVanillaMods now declares recipe symbols and native `VanillaItems` ingredients in `CopperRecipeIngredient`, removing shape-string scans. Their tests cover the food definitions, native item mappings, shape bounds, and symbol-to-ingredient agreement. No public Customies recipe API was added.

Customies now models the absent entity behavior identifier as `null`, narrows `saveNames` to a nonempty list of strings, and converts absence to Bedrock's existing empty `bid` string only when building the packet. Tests cover these defaults and the outgoing packet field. Added [API best practices](../guides/best-practices.md) with focused before-and-after examples.

On PHP 8.4.27, `composer run check` passed for all three repositories. PHPStan reported zero errors. PHPUnit passed with 11 tests and 40 assertions in Customies, 5 tests and 7 assertions in AddFoods, and 2 tests and 192 assertions in CopperVanillaMods. The checks also passed protocol round trips, official Axolotl-MP integration, and pack validation. DevTools 4.1.3 built the AddFoods PHAR (`0d6cefafc60c9952f6f4c1456f20d4e5d94036c51fcfbc8e174afd7c5fbcf4aa`) and CopperVanillaMods PHAR (`7d342878242c324f88cb8162820c3016bc242277a9d4d64f7eabc186021d54c9`). The official Axolotl-MP loader accepted both artifacts. GitHub Actions passed for [Customies commit `0b9edd4`](https://github.com/AxolotlBucketLabs/Customies/commit/0b9edd470d2827e2a09a4f8cc720ff222e49585f) in [run 46587873190](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46587873190), [AddFoods commit `164d128`](https://github.com/NhanAZ-Plugins/AddFoods/commit/164d1282545d9174b10e9906c1bc4e331a0efdaf) in [run 46587909266](https://github.com/NhanAZ-Plugins/AddFoods/actions/runs/46587909266), and [CopperVanillaMods commit `ec4c68e`](https://github.com/NhanAZ-Plugins/CopperVanillaMods/commit/ec4c68ec9da25707334f18c5e97b32b6e6dd9d59) in [run 46587909544](https://github.com/NhanAZ-Plugins/CopperVanillaMods/actions/runs/46587909544). The two consumer workflows pin the previously reviewed Customies revision `f5be6d464acc2f665f744b11b3f534c162f624ba`; their local integration checks used the current Customies checkout.

## Custom item inventory transfer (2026-12-01)

Compared three item registry definitions in one Bedrock v26.60 session on official Axolotl-MP commit `6726c0e7ce7d7162fd19a7a5c18b461690fb56dd`. The previous Customies schema placed an integer `minecraft:max_stack_size` directly under `components` and omitted `item_properties.max_stack_size`. When the client picked it from Creative, it did not send a `PlaceStackRequestAction`. The original Customies property-only shape and the modern shape both caused the client to send a place action. Axolotl-MP accepted those requests and returned successful item stack responses. Direct inventory moves for the original, modern, and vanilla test stacks were also accepted by the server. The discarded cursor-drag packet appeared during successful and failed operations and was not causal.

Geyser's [custom item registry serializer](https://github.com/GeyserMC/Geyser/blob/master/core/src/main/java/org/geysermc/geyser/registry/populator/CustomItemRegistryPopulator.java#L441-L454) emits `item_properties.max_stack_size` as an integer and also emits `minecraft:max_stack_size` as a compound containing a byte value. Its source comment explains that the component prevents wearable items from reverting to a stack size of one, which makes the client refuse to move stacks. Customies now emits both forms, derives the default from the native item's stack limit, supports lower explicit limits, and rejects limits above the native maximum. Raw component input is validated and reconciled with the property instead of being discarded.

The serializer also puts the corresponding network forms for attack damage, Creative destruction, glint, hand equipment, use animation, use duration, and food conversion data in their correct property or component locations. Unit and packet tests cover these structures, native stack-limit handling, raw component consistency, and known animation IDs.

On PHP 8.4.27, `composer check` passed against the official server checkout. PHPStan at `level: max` reported zero errors, PHPUnit passed 34 tests and 188 assertions, protocol packet round trips passed, and Axolotl-MP integration checks passed. DevTools 4.1.3 built Customies.phar with SHA-256 `ab225991e44b8a941e99e0063f095cc10369187095808b4d61c7cab2d70bfb0a`. The PHAR loaded through Axolotl-MP's `PharPluginLoader`. Retail-client confirmation using this corrected PHAR is pending.

## Native item descriptions in protocol 2225 (2026-12-02)

Decoded the BDS `item_components.nbt` exports for 1.26.0.2 and 1.26.50.5, AllayMC BedrockData 1.26.60.6, CloudburstMC/Data commit `0021592`, and Falcon BedrockData `data/2225`. The matching `minecraft:copper_spear` entries agree on the relevant types: `isComponentBased` is a `ByteTag(1)`, the export's own `version` is an `IntTag(1)`, `components.item_properties.damage` is an `IntTag(2)`, and `components.minecraft:damage.value` is a `ShortTag(2)`. This export `version` field is separate from the ItemRegistryPacket header's `ItemVersion` enum.

The export shows the other reviewed fields as follows: durability maximum and damage-chance bounds are integers, `item_properties.mining_speed` is a float, and both `item_tags` and `minecraft:tags.tags` contain string identifiers. Component-based entries store hand equipment in both `item_properties.hand_equipped` as a byte and `minecraft:hand_equipped.value` as a byte. The captured `minecraft:display_name` component stores `value` as a string, including `item.apple.name` for the vanilla apple entry. The captured `minecraft:fuel.duration` field is a float. The captured `minecraft:compostable.composting_chance` field is a byte. BedrockData's captured vanilla records include chances of 30 and 65. Add-On JSON references express this chance as a percentage number, but that numeric form does not establish the network NBT tag type. The captured `minecraft:fire_resistant.value` is a byte. The item property `item_properties.enchantable_value` is an integer. The parallel `minecraft:enchantable` component stores `slot` as a string and `value` as a byte. The captured `minecraft:cooldown` entries store `category` and `type` as strings and `duration` as a float. Observed type values are `attack` and `use`, while category values include `spear` and `wind_charge`. Creative category is an integer, and creative group is a string. Vanilla `minecraft:diamond_hoe` is marked non-component-based in these exports. These shapes establish registry data types. They do not by themselves prove a custom item's tooltip or gameplay behavior. Allay's protocol update guide explains that its version-matched BedrockData files come from Endstone exports, including `item_components.nbt` and creative item data.

The protocol 2225 ItemRegistryPacket schema carries a hashed item name, signed `int16` runtime ID, component-based boolean, `varint32` ItemVersion, and component NBT. Its enum assigns `Legacy=0`, `DataDriven=1`, and `None=2`. Customies' outgoing packet round-trip now asserts a legacy entry as `false/0` and a component entry as `true/1`, and it checks that attack damage survives as a short inside the component NBT. The Customies `attackDamage()` helper now stores `minecraft:damage.value` as `ShortTag` and retains `item_properties.damage` as `IntTag`, accepting 0 through 32767. Microsoft's 1.26.0 item reference documents the full int16 range. The current Geyser serializer still writes a byte for this component, so that implementation is not evidence that a byte remains sufficient. Gophertunnel models the entry flag, version, and generic NBT data but does not impose an inner NBT tag type. CustomiesDevs' older typed-component work likewise does not establish this newer wire type by itself. The BDS exports resolve that type question.

On Minecraft for Windows client build 26.65 using protocol 2225, the Add-On positive control displayed native `+6 Attack Damage` for `damage_only`. Its `full_hoe` item displayed the damage line but no `Farming` or `Mining Efficiency` description. Tags-only and digger/mining fields did not produce those descriptions in the tested Add-On definitions. This result is specific to the Add-On path and the tested client. It does not prove that those fields have no gameplay effect. The user-provided Oceanite armor screenshot shows `+9 Armor`, confirming that a custom wearable protection tooltip already appears in that client session.

Prepared ten isolated Customies registry items under `.scratch/item-tooltip-investigation/client-session-2225/customies-probe` to compare byte versus short damage, maximum short damage, both tag placements, mining speed, digger data, the combined hoe fields, armor, and creative group data in one client session. The current client's multiplayer observation of these Customies packet entries is still pending. No lore or stat text is used as a tooltip substitute. The existing server on port 19132 was not changed. Targeted Customies unit tests passed 19 tests and 84 assertions, the protocol round-trip runner passed, DevTools 4.1.3 built and inspected the Customies and probe PHARs, and Axolotl-MP's `PharPluginLoader` accepted the Customies PHAR.

References: [AllayMC BedrockData 1.26.60.6](https://github.com/AllayMC/BedrockData/tree/main/1.26.60.6), [Cloudburst item component export at `0021592`](https://github.com/CloudburstMC/Data/blob/0021592/item_components.nbt), [Falcon protocol 2225 data](https://github.com/Falcon-MC/BedrockData/tree/main/data/2225), [Allay export procedure](https://docs.allaymc.org/development/update-to-the-next-protocol-version/), [protocol 2225 ItemRegistryPacket](https://mojang.github.io/bedrock-protocol-docs/1.26.60/packets/item-registry-packet/), [Microsoft `minecraft:damage` reference](https://learn.microsoft.com/en-us/minecraft/creator/reference/content/itemreference/examples/itemcomponents/minecraft_damage?view=minecraft-bedrock-stable), [Geyser custom item serializer](https://github.com/GeyserMC/Geyser/blob/master/core/src/main/java/org/geysermc/geyser/registry/populator/CustomItemRegistryPopulator.java), [Gophertunnel `ItemEntry`](https://github.com/Sandertv/gophertunnel/blob/master/minecraft/protocol/item.go), and [CustomiesDevs damage component proposal](https://github.com/CustomiesDevs/Customies/pull/129).

## Custom armor statistics (2026-12-03)

Captured a live Axolotl-PM `5.51.3` session advertising Bedrock `1.26.60` protocol `2225` with BedrockDebugProxy commit `e699ceb67175fc5b2333cb66609fd1f62a7c06ef` and its pinned Gophertunnel `v1.61.0` client. The client completed login, accepted the Oceanite resource pack, spawned, and received `ItemRegistry` and `CreativeContent`. Gophertunnel decoded 2,091 item entries. The four Oceanite armor entries were component-based. Each contained an `item_properties` compound plus `minecraft:can_destroy_in_creative`, `minecraft:durability`, `minecraft:max_stack_size`, and `minecraft:wearable`. The wearable compound contained `protection` and `slot`. No toughness or knockback-resistance fields appeared in these entries. The raw ItemRegistry packet was fully consumed by the decoder. This is evidence about the observed server packet, not proof of client rendering or acceptance of hypothetical fields.

The local Axolotl-PM `5.51.3` source stores toughness in `ArmorTypeInfo`, but `Living::applyDamageModifiers()` calculates armor reduction from defense points without reading toughness. Its `Living::knockBack()` checks the entity-level knockback-resistance attribute and does not aggregate worn armor. This makes server-side consumer behavior the correct place to implement those stats. Dragonfly provides a useful comparison: its armor inventory sums per-item toughness and knockback resistance and applies them to damage and velocity calculations. That implementation is a cross-project reference, not proof of Bedrock client behavior.

The local Bedrock Dedicated Server `1.27.0-beta20` was started and stopped separately. It was not used to validate Customies because that server does not load the PHP plugin or its item registry. No retail client rendered the captured entries, so tooltip and gameplay presentation from Customies component data remain unverified.

A follow-up capture after Oceanite added stat lore decoded all 2,091 ItemRegistry entries and 1,732 CreativeContent stacks across 107 groups with no unread bytes. The ItemRegistry still contained only wearable `protection` and `slot` for the Oceanite armor. Each CreativeContent stack carried `display.Lore` with `§9+5 Toughness` and `§9+2 Knockback Resistance`. This confirms that a consumer can send descriptive stat text through item stack NBT while implementing gameplay server-side. It does not prove how a retail client renders the lore or treat it as a native attribute line. Capture ID: `6acde3b8-d893-4105-87b3-82683732c3bc`.

References: [Gophertunnel `ItemEntry`](https://github.com/Sandertv/gophertunnel/blob/master/minecraft/protocol/item.go), [Dragonfly armor damage calculation](https://github.com/df-mc/dragonfly/blob/master/server/item/inventory/armour.go), [Axolotl-PM `Living`](https://github.com/axolotl-pm/PocketMine-MP/blob/stable/src/entity/Living.php), [Axolotl-PM `ArmorTypeInfo`](https://github.com/axolotl-pm/PocketMine-MP/blob/stable/src/item/ArmorTypeInfo.php), and [BedrockDebugProxy network client](https://github.com/NhanAZ/BedrockDebugProxy/blob/main/docs/golem.md).

## HydroGames Customies-lotl branch audit (2026-12-03)

Enumerated all nine public branch heads and reviewed each head's source and branch notes. `master` is the old baseline. The eight feature branches are proposals, not released guarantees. The audit covers block traits and presets, Bedrock updates, developer tooling, entity support, recipes, multi-version support, preview support, and Waterdog proxy synchronization. Exact branch SHAs, findings, and roadmap dispositions are in the single [Customies roadmap](../../ROADMAP.md#hydrogames-devcustomies-lotl-branches).

The most relevant reusable work is composable block traits and presets, slab placement and merging behavior, entity properties and lifecycle helpers, typed recipe ingredients, recipe metadata edge cases, diagnostics, and pack geometry checks. The recipe branch's custom station listener is not portable because the pinned Axolotl-MP API does not expose station enforcement. Hashed block network IDs are conditional on the pinned server's palette model. Preview-only schema updates are deferred until the supported stable target changes. Proxy synchronization and multi-protocol support are excluded by project scope.

Branch notes report server testing but say no retail Bedrock client was connected. Rendering, animation, and client interaction claims therefore remain unverified. Customies already has a startup registration guard and async block-state integration coverage. Compare the branch's reported regression cases against existing coverage before adding duplicate checks.

Reviewed branch heads:

- `master`: `730cc5ceb80d405f3fe5a5afcc96b45a673844b2`.
- `feat/block-traits-presets`: `ace343d5a5c98a23d7badf76b5a85da1113d8fd1`.
- `claude/customies-bedrock-updates-38f3t5`: `a61ff6f9ce0a98a53a969862637fd4fa60ea3ce4`.
- `feat/ai-made`: `6d5d19a92d635429774ac1b93c41780d3d7a851`.
- `feat/entity-support`: `e3d3aa2b8acfe356c20e636055685993a9e2aa56`.
- `feat/recipes`: `85dc52e6d8527f46a16aadb9ffbd83d485003b58`.
- `feat/multi-version`: `727a36ee440ebed89d9d4837a4044bf1dc2cf4fe`.
- `feat/preview_updates`: `b2b15d956f4950fe5668f5da1e193fc3d68c36a9`.
- `feat/waterdog-proxy`: `9b715b4b399c381a3222795593c3b3133ad9495d`.
