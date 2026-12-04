# Upstream source registry

This registry selects sources by their ability to reveal changes that can affect Customies. Priorities and repository activity were checked on 2026-11-30. Recheck before using them because branches, releases, and availability can change.

## Priority guide

| Priority | Review cadence | Use |
| --- | --- | --- |
| P0 | On each relevant release or change, with a monthly checkpoint while active work depends on it. | Direct runtime, protocol, or build dependency. |
| P1 | On each supported Bedrock release and when a feature touches the source. | Authoritative protocol or client content reference. |
| P2 | Quarterly, or when Customies work touches the same feature. | Active alternative implementation or consumer with high technical value. |
| P3 | Event-triggered or historical review only. | Background, stale, inaccessible, or low-yield evidence. |

## Core dependencies

| Priority | Source and branch | Relevance and review focus | Checkpoint and limitations |
| --- | --- | --- | --- |
| P0 | [Axolotl-MP](https://github.com/axolotl-pm/PocketMine-MP), `stable`. | Customies depends on official runtime IDs, item and block persistence, creative grouping, plugin and pack loading, async chunk workers, and packet send events. Review relevant changes before updating the supported revision. | The current build pin is `6726c0e7ce7d7162fd19a7a5c18b461690fb56dd`. Customies uses guarded adapters for private mappings not exposed by this revision. Previous personal-fork revisions remain historical provenance only. |
| P0 | [Axolotl BedrockProtocol](https://github.com/axolotl-pm/BedrockProtocol), revision resolved by Axolotl-MP. | Packet structures, NBT serialization, protocol versions, packet limits, and encoding or decoding behavior. Review this layer before adding Customies packet workarounds. | Axolotl-MP pins `64.0.0+bedrock-1.26.60` at [commit `f9d8b40da3940cef8242b0da34ba41fe49ea7364`](https://github.com/axolotl-pm/BedrockProtocol/commit/f9d8b40da3940cef8242b0da34ba41fe49ea7364). The diff to [`64.0.1` commit `cfbe298338c41fe3b15a46b41be1e2a62aebf825`](https://github.com/axolotl-pm/BedrockProtocol/commit/cfbe298338c41fe3b15a46b41be1e2a62aebf825) adds read-side packet-list caps and does not change item-registry or block-palette packets; see the [review log](review-log.md#bedrockprotocol-packet-list-limits-2026-12-04). No dependency update was tested. |
| P0 | [AxolotlBucketLabs DevTools](https://github.com/AxolotlBucketLabs/DevTools), pinned release or commit. | PHAR reproducibility, supported configuration, build action, CLI behavior, and artifact validation. Keep the workflow action and CLI aligned. | Current workflow and CLI pin is `ced366aefd00f3023100319bb69bc1d650a91ccc` (`v4.1.3`). The diff from `v4.1.1` was reviewed. It changes reusable workflows, metadata, and tests but not the composite action or CLI builder used by this workflow. |

## Authoritative Bedrock and language references

| Priority | Source | Relevance and review focus | Limits |
| --- | --- | --- | --- |
| P1 | [Mojang Bedrock Protocol Docs](https://github.com/Mojang/bedrock-protocol-docs), versioned releases and stable branch. | Primary public source for packet schemas, fields, protocol changelogs, and version comparisons. Review each supported Bedrock release and every packet area touched. | Stable `v1.26.60` and `v1.26.66` metadata contain identical 1,014-file schemas; see the [comparison](review-log.md#mojang-stable-protocol-comparison-2026-12-04). The generated `1.26.60` packet page displays `1.26.60-beta.0`, so prefer the release metadata archive for that comparison. A schema documents wire structure, not all client interpretation or rendering; protocol numbers alone do not establish compatibility. |
| P1 | [Mojang Bedrock Schemas](https://github.com/Mojang/bedrock-schemas), current branch. | Official Add-On JSON schemas for behavior and resource packs. Check definitions when examples or client assets change. | Add-On JSON does not establish an equivalent network NBT contract or server gameplay behavior. |
| P1 | [Microsoft Learn Creator documentation](https://learn.microsoft.com/minecraft/creator/), stable and versioned creator references. | Official resource pack, geometry, component, item, block, and entity authoring guidance. Use for client pack validation and version migration. | Describes creator content systems. Third-party servers may not reproduce behavior-pack execution. |
| P1 | [Microsoft Minecraft Samples](https://github.com/microsoft/minecraft-samples), `main`. | Official sample pack definitions and the source of assets used by current examples. Review only when an example needs a change, then pin the source commit and preserve asset notices. | Current example assets cite commit `5e04b6f719c316b0611f569af0cab7d6e9a2fb26`. Do not auto-sync or copy behavior packs wholesale. Check the asset record and license per file. |
| P1 | PHP [8.4](https://www.php.net/releases/8.4/en.php) and [8.5](https://www.php.net/releases/8.5/en.php) release and migration documentation. | Language changes, deprecations, and supported runtime behavior. Run mandatory checks on both versions. | Composer constraints and static analysis are not substitutes for execution on both runtimes. |
| P1 | [Composer documentation](https://getcomposer.org/doc/), [PHPStan documentation](https://phpstan.org/user-guide/getting-started), and [PHPUnit documentation](https://docs.phpunit.de/). | Dependency resolution, platform requirements, strict analysis, and test runner updates. Review when lockfiles or quality workflows change. | Keep tool versions compatible with both supported PHP versions and the pinned server revision. |

## Protocol and pack references with secondary authority

| Priority | Source | Use | Limits |
| --- | --- | --- | --- |
| P2 | [Bedrock Wiki](https://wiki.bedrock.dev/). | Community research for pack formats, components, geometry, and observed client behavior. Cross-check useful claims against Mojang, Microsoft, source, and testing. | Community-maintained and can lag or infer undocumented behavior. |
| P3 | [bedrock.dev](https://bedrock.dev/). | Historical and community documentation when an older format or behavior is relevant. | It states that it is not affiliated with Mojang or Microsoft. Do not treat it as a protocol authority. |
| P3 | [bedrock-zenith/protocol-docs](https://github.com/bedrock-zenith/protocol-docs). | Optional cross-check when primary packet documentation is incomplete. | Unofficial and derived from server binaries. Verify provenance and every consequential claim against BedrockProtocol or another primary source. No routine polling. |

## Customies and alternative implementations

| Priority | Source | Why retain it | Monitoring approach and limits |
| --- | --- | --- | --- |
| P2 | [CustomiesDevs/Customies source](https://github.com/CustomiesDevs/Customies), `master`, plus [issues](https://github.com/CustomiesDevs/Customies/issues) and [pull requests](https://github.com/CustomiesDevs/Customies/pulls). | Historical defects, protocol workarounds, consumer problems, and proposed APIs are useful evidence. | Quarterly and feature-triggered review. Existing dispositions are in the [issue audit](audits/upstream-customies.md) and [closed pull request review](audits/customies-closed-pulls.md). The observed upstream tip is not a reviewed commit cursor. |
| P2 | [altayofficial/Customies](https://github.com/altayofficial/Customies), `master`. | Active Altay-oriented implementation can reveal alternate lifecycle and content use cases. | Quarterly or when Axolotl-MP changes diverge. It targets a different server and is not an API specification. |
| P2 | [ApexMine/Customies-NG](https://github.com/ApexMine/Customies-NG), `pm5`. | Recent maintained fork for compatibility and feature comparison. | Quarterly or for relevant changes. Server-specific assumptions must be checked against Axolotl-MP. |
| P2 | [Zwuiix-cmd/Nexly](https://github.com/Zwuiix-cmd/Nexly), `main`. | Active alternative item and block API that can expose different consumer ergonomics. | Quarterly. Treat its feature and compatibility claims as proposals until verified against source and protocol. |
| P2 | [HydroGames-dev/Customies-lotl](https://github.com/HydroGames-dev/Customies-lotl), reviewed `master` and eight feature branches. | Axolotl-oriented experiments in block traits and presets, entity support, recipes, diagnostics, compatibility checks, and developer tooling. | Feature-triggered review. The full branch-head audit and exact reviewed SHAs are recorded in the single [Customies roadmap](../../ROADMAP.md). Branch notes report server testing without retail client validation, so client claims need independent evidence. |
| P3 | [axolotl-plugin-orphanage/Customies](https://github.com/axolotl-plugin-orphanage/Customies), `master`. | Axolotl ecosystem history may contain changes not present in the main upstream. | Event-triggered until a technical delta is established. Repository metadata observed activity but did not establish its relationship or maintenance intent. |
| P3 | [HisteriaMC/CustomiesV2](https://github.com/HisteriaMC/CustomiesV2), branch `v1.5`. | Downstream V2 changes may contain ideas absent upstream. | Event-triggered, compare meaningful commits only. Do not assume compatibility or adoption. |
| P3 | [Azvyl/Customies-NG](https://github.com/Azvyl/Customies-NG), branch `pm5`. | Historical NG fork with useful examples of extension and reflection tradeoffs. | Historical or issue-triggered. Its recorded activity was older than active alternatives. |
| P3 | [pixelforge-studios-PMMP/CustomiesV1](https://github.com/pixelforge-studios-PMMP/CustomiesV1) and [RedTv-Developpement/Customies](https://github.com/RedTv-Developpement/Customies). | Historical PMMP forks preserve migration and packaging approaches. | No routine polling. Inspect only when a historical behavior or migration question arises. |
| P3 | [alvin0319/CustomItemLoader](https://github.com/alvin0319/CustomItemLoader). | Historical alternative item loader for comparison. | No routine polling. LGPL-3.0 applies to its source and must be respected if code is ever reused. |
| P3 | [Refaltor77/CustomItemAPI](https://github.com/Refaltor77/CustomItemAPI), main. | Historical alternative item API with overlapping registration mechanisms. | No routine polling. GPL-3.0 applies. Its last observed source activity was in 2023. |
| P2 | [PowerNukkitX](https://github.com/PowerNukkitX/PowerNukkitX), `beta`. | Active alternative server with custom item, block, entity, block-entity, enchantment, recipe, station, and trim systems. Its code, issues, and review history can expose edge cases and API patterns absent from PocketMine-based projects. | Review quarterly and when Customies touches the same capability. Read the [PNX audit](audits/powernukkitx.md) first. PNX is an independent Java server. Its APIs and behavior are evidence, not specifications for Axolotl-MP. The source is LGPL-3.0. Do not port source code into this MIT project without a separate licensing review. |

The original [Customies wiki](https://github.com/CustomiesDevs/Customies/wiki) is a historical API and pack reference. It is not the documentation for this implementation. Old traits, serializers, and PocketMine-specific behavior must not be imported without fresh evidence.

PowerNukkitX subprojects are tracked separately because their update cadence and technical role differ from the server source:

| Source | Priority and review cadence | Areas of interest | Last reviewed |
| --- | --- | --- | --- |
| [PowerNukkitX Protocol](https://github.com/PowerNukkitX/Protocol) | P2, with the server review. | Packet models and serialization for content registration, crafting, entity properties, and trims. Compare wire semantics with Mojang documentation and Axolotl's BedrockProtocol. | `fede1da1de6f7efbf49dd46f1bb612714145e0d3`, 2026-11-30. |
| [PowerNukkitX ExamplePlugin-Maven](https://github.com/PowerNukkitX/ExamplePlugin-Maven) | P3, feature-triggered. | Plugin registration timing and consumer patterns. Treat bundled examples as usage evidence, not proof of client behavior. | `e9020e8e8099d1d098b6da8080e4c49db2dc169d`, 2026-11-30. |
| [PowerNukkitX docs](https://github.com/PowerNukkitX/docs) and [custom content guides](https://powernukkitx.org/docs/development/customs) | P2, quarterly and feature-triggered. | Public API intent, lifecycle guidance, and supported feature claims. Cross-check guides against source because the trim guide's lifecycle example conflicts with the overview. | `ef4e07bf7662705037588511bab170f0d5987db7`, 2026-11-30. |

The review of these sources, relevant issues, and pull requests is recorded in the [PowerNukkitX audit](audits/powernukkitx.md).

## Consumer projects

The [consumer ecosystem inventory](consumer-ecosystem.md) is the canonical record of selected projects, fork status, source revisions, licenses, and migration evidence.

| Priority | Source | Technical value | Monitoring approach and limits |
| --- | --- | --- | --- |
| P2 | [GabBiswajit/Lifesteal](https://github.com/GabBiswajit/Lifesteal), [Axolotl fork](https://github.com/NhanAZ-Plugins/Lifesteal). | Active custom heart item, crafting, persistence, and resource-pack use case. | Review quarterly and when item registration, persistence, recipes, or pack transfer change. The migration is merged and its hosted quality and build workflow passes. |
| P2 | [AxolotlBucketLabs/NPC](https://github.com/AxolotlBucketLabs/NPC). | Axolotl consumer-adjacent project for actor identifiers, entity synchronization, and persistence. | Event-triggered on entity or actor protocol work. It uses direct actor packet paths and is not a Customies consumer or a specification. |
| P2 | [NinjaKnights/nk-cosmetics-pmmp](https://github.com/ninjaknights/nk-cosmetics-pmmp), `main`. | Adjacent consumer implementation for Persona skin preservation, player geometry composition, per-viewer skin updates, pack versioning, entities, particles, and JSON UI. It does not consume Customies. | Review quarterly or when player skin, entity, packet, or pack APIs change. The reviewed `main` commit is `69c05d7439ae529381a39c9a96dc6f8c9edca117`. The project declares `GPL-3.0-only`. Read the [audit](audits/nk-cosmetics.md) before considering related APIs. No source code or assets were reused. |
| P2 | [pm-pl/PrismGhostBlock](https://github.com/pm-pl/PrismGhostBlock), [Axolotl fork](https://github.com/NhanAZ-Plugins/PrismGhostBlock). | Custom blocks, block items, collision, and pack integration. | Review quarterly and when block state, placement, collision, or pack behavior changes. The merged migration uses `BlockRegistry`; hosted quality and build checks pass, while retail-client rendering remains unverified. |
| P3 | [Azvyl/Oceanite](https://github.com/Azvyl/Oceanite), [Axolotl fork](https://github.com/NhanAZ-Plugins/Oceanite). | Broad item, tool, armor, recipe, and pack use case. | Historical and feature-triggered only. The fork replaced the old pack with attributed Microsoft sample assets under MIT. |
| P3 | [jasonw4331/SpectreZone](https://github.com/jasonw4331/SpectreZone), [Axolotl fork](https://github.com/NhanAZ-Plugins/SpectreZone). | Items, blocks, and dimension integration. | Archived. Review only when the relevant API is changing. |
| P3 | [Endermanbugzjfc/NoBedrockBridging](https://github.com/Endermanbugzjfc/NoBedrockBridging), [Axolotl fork](https://github.com/NhanAZ-Plugins/NoBedrockBridging). | Custom entities, animations, and pack integration. | Historical reference. Review during entity or pack changes. |
| P3 | [Refaltor77/CopperVanillaMods](https://github.com/Refaltor77/CopperVanillaMods), [Axolotl fork](https://github.com/NhanAZ-Plugins/CopperVanillaMods). | Copper blocks, tools, armor, items, and recipes. | Historical reference. Review only when the same surfaces change. |
| P3 | [IvanCraft623/NetherReactor](https://github.com/IvanCraft623/NetherReactor), [Axolotl fork](https://github.com/NhanAZ-Plugins/NetherReactor). | Custom block, entity, and pack use case. | Historical reference. The fork replaced pack art with attributed Microsoft sample assets under MIT. |
| P3 | [Refaltor77/AddFoods](https://github.com/Refaltor77/AddFoods), [Axolotl fork](https://github.com/NhanAZ-Plugins/AddFoods). | Multiple custom foods, components, and pack definitions. | Historical reference. Review during food component or creative inventory changes. |
| P3 | [SourceCode-Nichi/SimplySickles](https://github.com/SourceCode-Nichi/SimplySickles), [Axolotl fork](https://github.com/NhanAZ-Plugins/SimplySickles). | Custom tools, recipes, and pack assets. | API 4 project with unresolved asset provenance. Review only if tool behavior becomes relevant. |
| P3 | [Hebbinkpro/MagicCrates](https://github.com/Hebbinkpro/MagicCrates), [Axolotl fork](https://github.com/NhanAZ-Plugins/MagicCrates). | Optional dependency and arbitrary-item interoperability. | Archived. Source inspection found no Customies registration calls, so do not count it as a direct consumer. |
| P3 | [Refaltor77/GoldRushCore](https://github.com/Refaltor77/GoldRushCore). | Large direct consumer with items, blocks, entities, and recipes. | Read-only historical reference. No source license was declared and activity is old. Do not copy or redistribute. |
| P3 | [Mrchlldev/MCrates](https://github.com/Mrchlldev/MCrates). | Historical crate and custom item use case. | Historical only. The Poggit listing mentions custom items tentatively, so direct Customies use is unconfirmed. GPL-3.0-or-later applies to its code. |

The two unlicensed sources BDCustomBackPacks and IronChests are not forked. They remain read-only references for specific technical questions only. See the inventory for the reason each project is retained or excluded. Do not copy or redistribute unlicensed source or assets.

Consumer projects are evidence of real use cases, not specifications. Look for recurring needs, reflection, direct packet manipulation, copied boilerplate, persistence failures, and pack installation friction. Generalize repeated requirements only when they fit Customies' scope.

## Historical, unavailable, and excluded candidates

| Source | Decision |
| --- | --- |
| [pmmp/PocketMine-MP](https://github.com/pmmp/PocketMine-MP) | Archived baseline. Consult only when tracing inherited APIs or Axolotl-MP synchronization. The active integration target is Axolotl-MP. |
| [ApexMine/Lazuli](https://github.com/ApexMine/Lazuli) | Repository was unavailable at the last check. Do not monitor unless its public source becomes accessible and demonstrates relevant technical value. |
| [bobyD3V/BDCustomBackPacks](https://github.com/bobyD3V/BDCustomBackPacks) | No source license was declared. Read-only review only. Do not fork, copy, or redistribute source or assets. |
| [HimmelKreis4865/IronChests](https://github.com/HimmelKreis4865/IronChests) | No source license was declared, and its README attributes textures and mechanics to another mod. Read-only review only. Do not fork, copy, or redistribute source or assets. |
| [Custom Armors listing](https://pocketmine-plugin.com/b/custom-armors) and [Payhip listing](https://payhip.com/b/AeEkK) | Commercial or paywalled. Excluded from routine monitoring. Do not buy or bypass access controls. |
| [Poggit MCrates listing](https://poggit.pmmp.io/p/MCrates/1.0.1) | Listing metadata only. Resolve to the public repository above before source review. |

Reevaluate priorities at least annually and whenever a source becomes archived, inaccessible, inactive, or technically redundant. Add a source only when its expected technical value exceeds its review cost. Record the reason for each priority change in the review log.
