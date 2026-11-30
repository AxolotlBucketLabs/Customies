# Consumer ecosystem

Use consumer plugins to identify recurring API needs and integration problems. Treat their design choices as evidence, not specifications. The [JSON inventory](consumer-ecosystem.json) records source revisions, licenses, commits, and review history.

## Current migration set

Nine licensed, active or technically useful direct consumers have migration branches and open pull requests. Their CI uses PHP 8.4, official Axolotl-MP `6726c0e7ce7d7162fd19a7a5c18b461690fb56dd`, Customies `24520c59bad23156485c09896224998a41f1fdfe`, and DevTools `4.1.3` at `ced366aefd00f3023100319bb69bc1d650a91ccc`.

| Consumer | Fork and migration PR | Head commit | Hosted checks |
| --- | --- | --- | --- |
| AddFoods | [Fork](https://github.com/NhanAZ-Plugins/AddFoods), [PR #1](https://github.com/NhanAZ-Plugins/AddFoods/pull/1) | `49a87e29` | [Passed](https://github.com/NhanAZ-Plugins/AddFoods/actions/runs/46436201170) |
| CopperVanillaMods | [Fork](https://github.com/NhanAZ-Plugins/CopperVanillaMods), [PR #1](https://github.com/NhanAZ-Plugins/CopperVanillaMods/pull/1) | `28ea0fac` | [Passed](https://github.com/NhanAZ-Plugins/CopperVanillaMods/actions/runs/46436204895) |
| Lifesteal | [Fork](https://github.com/NhanAZ-Plugins/Lifesteal), [PR #1](https://github.com/NhanAZ-Plugins/Lifesteal/pull/1) | `3be618cf` | [Passed](https://github.com/NhanAZ-Plugins/Lifesteal/actions/runs/46437047244) |
| NetherReactor | [Fork](https://github.com/NhanAZ-Plugins/NetherReactor), [PR #1](https://github.com/NhanAZ-Plugins/NetherReactor/pull/1) | `c19d9128` | [Passed](https://github.com/NhanAZ-Plugins/NetherReactor/actions/runs/46436222083) |
| NoBedrockBridging | [Fork](https://github.com/NhanAZ-Plugins/NoBedrockBridging), [PR #1](https://github.com/NhanAZ-Plugins/NoBedrockBridging/pull/1) | `42c798aa` | [Passed](https://github.com/NhanAZ-Plugins/NoBedrockBridging/actions/runs/46436231216) |
| Oceanite | [Fork](https://github.com/NhanAZ-Plugins/Oceanite), [PR #1](https://github.com/NhanAZ-Plugins/Oceanite/pull/1) | `04f89156` | [Passed](https://github.com/NhanAZ-Plugins/Oceanite/actions/runs/46437046842) |
| PrismGhostBlock | [Fork](https://github.com/NhanAZ-Plugins/PrismGhostBlock), [PR #1](https://github.com/NhanAZ-Plugins/PrismGhostBlock/pull/1) | `f237236c` | [Passed](https://github.com/NhanAZ-Plugins/PrismGhostBlock/actions/runs/46436244145) |
| SimplySickles | [Fork](https://github.com/NhanAZ-Plugins/SimplySickles), [PR #1](https://github.com/NhanAZ-Plugins/SimplySickles/pull/1) | `27064097` | [Passed](https://github.com/NhanAZ-Plugins/SimplySickles/actions/runs/46436251045) |
| SpectreZone | [Fork](https://github.com/NhanAZ-Plugins/SpectreZone), [PR #1](https://github.com/NhanAZ-Plugins/SpectreZone/pull/1) | `900dee6c` | [Passed](https://github.com/NhanAZ-Plugins/SpectreZone/actions/runs/46436261442) |

All nine local checks passed on PHP 8.4.27 with PHPStan at maximum level. PHPUnit, resource-pack checks, source-based Customies integration, and DevTools PHAR loading ran where configured. Hosted runs use the same PHP version and pinned public revisions. These checks do not establish retail-client rendering.

The first Lifesteal and Oceanite runs failed because obsolete workflow steps referenced a missing Customies PHAR output. The staging steps were removed because their PHAR tests load the consumer artifact directly. Both reruns pass.

## Dependency boundary

| Dependency | Revision | Use |
| --- | --- | --- |
| Official Axolotl-MP | `6726c0e7ce7d7162fd19a7a5c18b461690fb56dd` | Source integration, PHPStan, PHAR loading, and CI. |
| Customies | `24520c59bad23156485c09896224998a41f1fdfe` | Consumer migration target and CI dependency. The source commit is on the open Customies PR branch. |
| AxolotlBucketLabs/DevTools | `ced366aefd00f3023100319bb69bc1d650a91ccc` | Reproducible plugin PHAR builds. |

Customies must not depend on a personal Axolotl-MP fork or unpublished server API. Its official-server adapters are validated against the pinned source revision. Update downstream pins after the Customies PR is merged.

## Scope and known limits

- `MagicCrates` is archived and declares an optional Customies dependency, but source inspection found no registry calls. It is not a confirmed direct consumer.
- The archived `SpectreZone` remains useful as a historical block and dimension example.
- `AxolotlBucketLabs/NPC` exercises entity synchronization and persistence but does not register custom content.
- `Oceanite` retains an upstream resource pack without a file-level redistribution license. Do not publish that pack until rights are established or the assets are replaced.
- `NetherReactor` retains pack assets without file-level licensing evidence. Do not redistribute that pack until rights are established or those assets are replaced.
- `NoBedrockBridging` bundles the GPL-3.0-only NpcDialogue dependency. Review the combined distribution obligations before publishing a PHAR.
- `SimplySickles` targets an older server API. Its pack attribution is recorded in the JSON inventory.

Earlier PHP 8.5 and Golem results remain in the JSON inventory and review log as historical evidence. They are not current compatibility targets or required checks. BedrockDebugProxy is reserved for specific protocol investigations.

## Maintenance

Before changing a migration status, inspect the remote branch, current pull request, source and asset licenses, workflow checks, and exact dependency pins. Record current results separately from historical evidence. Do not mark a migration complete while its pull request or distribution obligations remain unresolved.
