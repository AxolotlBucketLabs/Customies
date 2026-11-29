# Upstream source registry

This registry selects sources by their ability to reveal changes that can affect Customies. Priorities and repository activity below were checked on 2026-11-29. Recheck before using them because branches, releases, and availability can change.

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
| P0 | [Axolotl-MP](https://github.com/axolotl-pm/PocketMine-MP), supported release channel and exact integration revision. | Customies directly depends on the native dynamic content registry, startup lifecycle, runtime ID allocation, item and block persistence, creative grouping, and plugin and pack loaders. Review source changes before released dependency updates. | The tested source baseline is commit `f57fce93764fc0d22ec255771e9ccc623eb175a6`. It was not publicly accessible when reviewed and is retained as research provenance, not as a fetchable CI pin. The availability blocker and source comparison are recorded in the [review log](review-log.md). |
| P0 | [Axolotl BedrockProtocol](https://github.com/axolotl-pm/BedrockProtocol), revision resolved by Axolotl-MP. | Packet structures, NBT serialization, protocol versions, packet limits, and encoding or decoding behavior. Review this layer before adding Customies packet workarounds. | Axolotl-MP's lockfile pins `64.0.0+bedrock-1.26.60` at [commit `f9d8b40da3940cef8242b0da34ba41fe49ea7364`](https://github.com/axolotl-pm/BedrockProtocol/commit/f9d8b40da3940cef8242b0da34ba41fe49ea7364). Release `64.0.1` was observed on 2026-11-14 with list-payload packet limits. Its effect on registry packets is pending investigation. |
| P0 | [AxolotlBucketLabs DevTools](https://github.com/AxolotlBucketLabs/DevTools), pinned release or commit. | PHAR reproducibility, supported configuration, build action, CLI behavior, and artifact validation. Keep the workflow action and CLI aligned. | Workflow pin is `c2eb715205a9dcb485a4ecabd17512f32f24d5d7` (`v4.1.1`). Releases `v4.1.2` and `v4.1.3` were observed by 2026-11-29. Their noted fixes target reusable workflows not used by the current plugin build path. Review before changing the pin. |

## Authoritative Bedrock and language references

| Priority | Source | Relevance and review focus | Limits |
| --- | --- | --- | --- |
| P1 | [Mojang Bedrock Protocol Docs](https://github.com/Mojang/bedrock-protocol-docs), versioned releases and stable branch. | Primary public source for packet schemas, fields, protocol changelogs, and version comparisons. Review each supported Bedrock release and every packet area touched. | A schema documents wire structure, not all client interpretation or rendering. Protocol numbers alone do not establish compatibility. |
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
| P3 | [axolotl-plugin-orphanage/Customies](https://github.com/axolotl-plugin-orphanage/Customies), `master`. | Axolotl ecosystem history may contain changes not present in the main upstream. | Event-triggered until a technical delta is established. Repository metadata observed activity but did not establish its relationship or maintenance intent. |
| P3 | [HisteriaMC/CustomiesV2](https://github.com/HisteriaMC/CustomiesV2), branch `v1.5`. | Downstream V2 changes may contain ideas absent upstream. | Event-triggered, compare meaningful commits only. Do not assume compatibility or adoption. |
| P3 | [Azvyl/Customies-NG](https://github.com/Azvyl/Customies-NG), branch `pm5`. | Historical NG fork with useful examples of extension and reflection tradeoffs. | Historical or issue-triggered. Its recorded activity was older than active alternatives. |
| P3 | [pixelforge-studios-PMMP/CustomiesV1](https://github.com/pixelforge-studios-PMMP/CustomiesV1) and [RedTv-Developpement/Customies](https://github.com/RedTv-Developpement/Customies). | Historical PMMP forks preserve migration and packaging approaches. | No routine polling. Inspect only when a historical behavior or migration question arises. |
| P3 | [alvin0319/CustomItemLoader](https://github.com/alvin0319/CustomItemLoader). | Historical alternative item loader for comparison. | No routine polling. LGPL-3.0 applies to its source and must be respected if code is ever reused. |

The original [Customies wiki](https://github.com/CustomiesDevs/Customies/wiki) is a historical API and pack reference. It is not the documentation for this implementation. Old traits, serializers, and PocketMine-specific behavior must not be imported without fresh evidence.

## Consumer projects

| Priority | Source | Technical value | Monitoring approach and limits |
| --- | --- | --- | --- |
| P2 | [BDCustomBackPacks](https://github.com/bobyD3V/BDCustomBackPacks). | Public source covers wearable and placeable content, item/entity handoff, persistence, and pack integration. It is a useful stress case for serialization and consumer APIs. | Review quarterly or when persistence, armor, entities, or packs change. No repository license was declared when checked. Source may be studied as evidence, but do not copy or redistribute its code. |
| P2 | [AxolotlBucketLabs/NPC](https://github.com/AxolotlBucketLabs/NPC). | Active Axolotl consumer-adjacent project for actor identifiers, entity synchronization, and persistence. | Event-triggered on entity or actor protocol work. It implements direct actor packet paths and is not a Customies consumer or a specification. |
| P3 | [Mrchlldev/MCrates](https://github.com/Mrchlldev/MCrates). | Historical crate and custom item use case. | Historical only. Its Poggit listing is old and says custom item support tentatively, so Customies integration is unconfirmed. GPL-3.0-or-later applies to its code. |

Consumer projects are evidence of real use cases, not specifications. Look for recurring needs, reflection, direct packet manipulation, copied boilerplate, persistence failures, and pack installation friction. Generalize repeated requirements only when they fit Customies' scope.

## Historical, unavailable, and excluded candidates

| Source | Decision |
| --- | --- |
| [pmmp/PocketMine-MP](https://github.com/pmmp/PocketMine-MP) | Archived baseline. Consult only when tracing inherited APIs or Axolotl-MP synchronization. The active integration target is Axolotl-MP. |
| [ApexMine/Lazuli](https://github.com/ApexMine/Lazuli) | Repository was unavailable at the last check. Do not monitor unless its public source becomes accessible and demonstrates relevant technical value. |
| [Custom Armors listing](https://pocketmine-plugin.com/b/custom-armors) and [Payhip listing](https://payhip.com/b/AeEkK) | Commercial or paywalled. Excluded from routine monitoring. Do not buy or bypass access controls. |
| [Poggit MCrates listing](https://poggit.pmmp.io/p/MCrates/1.0.1) | Listing metadata only. Resolve to the public repository above before source review. |

Reevaluate priorities at least annually and whenever a source becomes archived, inaccessible, inactive, or technically redundant. Add a source only when its expected technical value exceeds its review cost. Record the reason for each priority change in the review log.
