# Consumer ecosystem

Use consumer plugins to identify recurring API needs and integration problems. Treat their design choices as evidence, not specifications. The [JSON inventory](consumer-ecosystem.json) records source revisions, licenses, commits, and review history.

## Merged migrations

The nine licensed, eligible direct consumers have merged migration PRs. Their migration branches were removed after merge. Their local checkouts are synchronized with their default branches.

| Consumer | PR | Default branch | Merge commit | Post-merge workflow |
| --- | --- | --- | --- | --- |
| AddFoods | [#1 merged](https://github.com/NhanAZ-Plugins/AddFoods/pull/1) | `main` | [`4c9731ff`](https://github.com/NhanAZ-Plugins/AddFoods/commit/4c9731ff629659312af50cb3fbb3a6fdd1b89de2) | [Passed](https://github.com/NhanAZ-Plugins/AddFoods/actions/runs/46441463761) |
| CopperVanillaMods | [#1 merged](https://github.com/NhanAZ-Plugins/CopperVanillaMods/pull/1) | `main` | [`229094ae`](https://github.com/NhanAZ-Plugins/CopperVanillaMods/commit/229094ae8fa489c8f1ab184834ef64548ca1eaa0) | [Passed](https://github.com/NhanAZ-Plugins/CopperVanillaMods/actions/runs/46441479450) |
| Lifesteal | [#1 merged](https://github.com/NhanAZ-Plugins/Lifesteal/pull/1) | `main` | [`d1a35ee3`](https://github.com/NhanAZ-Plugins/Lifesteal/commit/d1a35ee3acf17852e4a73a88508412295b65bb59) | [Passed](https://github.com/NhanAZ-Plugins/Lifesteal/actions/runs/46441498652) |
| NetherReactor | [#1 merged](https://github.com/NhanAZ-Plugins/NetherReactor/pull/1) | `main` | [`fa4e732a`](https://github.com/NhanAZ-Plugins/NetherReactor/commit/fa4e732abfa91f49221d0302c1b5b4690cc35143) | [Passed](https://github.com/NhanAZ-Plugins/NetherReactor/actions/runs/46441516503) |
| NoBedrockBridging | [#1 merged](https://github.com/NhanAZ-Plugins/NoBedrockBridging/pull/1) | `master` | [`9b1be80d`](https://github.com/NhanAZ-Plugins/NoBedrockBridging/commit/9b1be80d8587a55fe7eb096d359eb42ed3ac9238) | [Passed](https://github.com/NhanAZ-Plugins/NoBedrockBridging/actions/runs/46441538264) |
| Oceanite | [#1 merged](https://github.com/NhanAZ-Plugins/Oceanite/pull/1) | `master` | [`f1d54fbf`](https://github.com/NhanAZ-Plugins/Oceanite/commit/f1d54fbf8be13aaf185c2ea8bfc9d5e4b1438259) | [Passed](https://github.com/NhanAZ-Plugins/Oceanite/actions/runs/46441553989) |
| PrismGhostBlock | [#1 merged](https://github.com/NhanAZ-Plugins/PrismGhostBlock/pull/1) | `main` | [`e08900ad`](https://github.com/NhanAZ-Plugins/PrismGhostBlock/commit/e08900ad6321f525011ea44c65f5dbde15a19913) | [Passed](https://github.com/NhanAZ-Plugins/PrismGhostBlock/actions/runs/46441569816) |
| SimplySickles | [#1 merged](https://github.com/NhanAZ-Plugins/SimplySickles/pull/1) | `stable` | [`23670116`](https://github.com/NhanAZ-Plugins/SimplySickles/commit/23670116e6d0cb3ca9040f3541b912a5bd09d806) | [Passed](https://github.com/NhanAZ-Plugins/SimplySickles/actions/runs/46441585683) |
| SpectreZone | [#1 merged](https://github.com/NhanAZ-Plugins/SpectreZone/pull/1) | `API5` | [`8d2f9089`](https://github.com/NhanAZ-Plugins/SpectreZone/commit/8d2f90899b2c5ac62dba68f13cb43c1a5cf051fe) | [Passed](https://github.com/NhanAZ-Plugins/SpectreZone/actions/runs/46441605568) |

Local consumer checks passed on PHP 8.4.27 with PHPStan at `level: max`. Hosted workflows passed on the post-merge default-branch commits shown above.

## Dependency pins

| Dependency | Tested revision | Use |
| --- | --- | --- |
| Official Axolotl-MP | `6726c0e7ce7d7162fd19a7a5c18b461690fb56dd` | Source integration, PHPStan, PHAR loading, and CI. |
| Customies | `f5be6d464acc2f665f744b11b3f534c162f624ba` | Typed API revision used by consumer workflows and integration checks. |
| AxolotlBucketLabs/DevTools | `ced366aefd00f3023100319bb69bc1d650a91ccc` | Reproducible plugin PHAR builds. |

The pinned Customies revision is available from public `main`. Its API workflow passed in [run 46579265768](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46579265768).

## Typed API adoption validation

This later checkpoint tested the typed API across Customies and all nine maintained direct consumers. Local PHP 8.4.27 checks passed with PHPStan at `level: max`. Hosted workflows passed for these commits.

| Repository | Tested commit | Hosted workflow |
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

## Migration findings

These migrations exposed concrete API and integration details. They do not establish retail-client rendering.

| Consumer | Finding |
| --- | --- |
| PrismGhostBlock | Exercised custom server collision alongside block palette data. |
| Oceanite | Exercised typed digger data and shovel tag queries. |
| NoBedrockBridging | Registered a custom entity. An offline capture lists `no_bedrock_bridging:dialogue_entity` in `AvailableActorIdentifiers`, which confirms serialization only. Dialogue handling and an Axolotl-MP PHP 8.5 deprecation were fixed in the consumer and server. |
| AddFoods | Moved food items to `ItemRegistry` and corrected a Bedrock saturation modifier. Although its README advertises recipes, the reviewed source registered none. Rendering and eating animation remain unverified. |
| CopperVanillaMods | Used padded recipe patterns and duplicate mirrored orientations. Axolotl-MP already matches horizontal mirrors, and an integration fixture verifies recipe normalization without a server matcher change. |
| NetherReactor | Uses `BlockRegistry` for three persisted states. Its migration fixed a consumer-owned progress value that required short serialization. Captured `StartGame` data confirms server registration, not retail-client rendering. |

## Merged project changes

| Change | Merge commit | Main workflow |
| --- | --- | --- |
| [Customies PR #1](https://github.com/AxolotlBucketLabs/Customies/pull/1), pin `actions/upload-artifact` v7.0.2 | [`350ff655`](https://github.com/AxolotlBucketLabs/Customies/commit/350ff655f12e73b972a3914639ddbfc1ac09b35e) | [Passed](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46449123747) |
| [Customies PR #2](https://github.com/AxolotlBucketLabs/Customies/pull/2), pin `actions/cache` v6.1.0 | [`46b916aa`](https://github.com/AxolotlBucketLabs/Customies/commit/46b916aa7637c7b4475c689a3f6e554b8391ab7b) | [Passed](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46449409196) |
| [Customies PR #3](https://github.com/AxolotlBucketLabs/Customies/pull/3), NK Cosmetics review | [`58678f1f`](https://github.com/AxolotlBucketLabs/Customies/commit/58678f1f9632694c9d7d909bb863c6d6bab826fb) | [Passed](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46447765669) |
| [Customies PR #4](https://github.com/AxolotlBucketLabs/Customies/pull/4), PHP 8.4-only validation | [`0599263e`](https://github.com/AxolotlBucketLabs/Customies/commit/0599263e6335ca479825ffd940643a06feb84d94) | [Passed](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46448558601) |
| [AxolotlBucketLabs project registry PR #3](https://github.com/AxolotlBucketLabs/axolotl-bucket-labs/pull/3), Customies project metadata | [`4603e572`](https://github.com/AxolotlBucketLabs/axolotl-bucket-labs/commit/4603e57234b9e5ed4a893789c843aa04812b0b59) | [Passed](https://github.com/AxolotlBucketLabs/axolotl-bucket-labs/actions/runs/46447625774) |

Both Customies Dependabot updates were reviewed and merged. The `upload-artifact` PR branch checks passed in [runs 46448935509](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46448935509) and [46448954006](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46448954006). The `cache` PR branch checks passed in [runs 46449191112](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46449191112) and [46449202274](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46449202274). The PHP 8.4 PR checks passed in [runs 46448355826](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46448355826) and [46448366350](https://github.com/AxolotlBucketLabs/Customies/actions/runs/46448366350).

No open pull requests remain in Customies, the organization registry repository, or the nine migrated consumer repositories. Customies and the organization registry have only their `main` remote branch. The nine migration branches were deleted after merge.

## Scope and licensing notes

- FARMING is active but bundles Customies 1.5 under `context/Customies-1.5` and uses the original `customiesdevs` namespace. It does not consume the AxolotlBucketLabs registry API. Keep it outside current API migrations until a separate migration can preserve its crop and permutation behavior.
- `MagicCrates` is archived and declares Customies as an optional dependency. Source inspection found no registry calls, so it is not a confirmed direct consumer. Its redundant local branch was removed because it pointed to the same commit as `main`.
- The `Oceanite` and `NetherReactor` resource packs now use Microsoft Minecraft Samples assets under MIT. Each pack includes the license text, and each repository records attribution and adaptations.
- `NoBedrockBridging` bundles GPL-3.0-only NpcDialogue. Its PHAR includes the dependency license and third-party notice. Redistribution of that PHAR must follow the dependency license.
- `BDCustomBackPacks` and `IronChests` remain unforked because their source repositories declare no license.
- `SimplySickles` targets an older server API. Its asset attribution is recorded in the JSON inventory.

The consumer workflows verify PHP analysis, tests, packaging, and source integration. They do not establish retail-client rendering.

## Maintenance

Before changing a migration status, inspect the remote branch, current pull request, source and asset licenses, workflow checks, and exact dependency pins. Record current results separately from historical evidence. Do not mark a migration complete while its pull request or distribution obligations remain unresolved.
