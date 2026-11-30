# Consumer ecosystem

Use real consumer code to find recurring API needs and integration failures. Consumer plugins are evidence, not specifications. See the [machine-readable inventory](consumer-ecosystem.json) for source revisions, licenses, fork branches, and migration status.

Earlier verification entries include PHP 8.5 and Golem results. Those checks are historical. Current validation targets PHP 8.4 and uses PHPUnit, packet round trips, official Axolotl-MP integration, and DevTools PHAR checks.

## Dependency readiness

| Dependency | Observed state | Impact |
| --- | --- | --- |
| Official Axolotl-MP stable `6726c0e7ce7d7162fd19a7a5c18b461690fb56dd` | Does not expose `DynamicContentRegistry`. Customies uses official public APIs and guarded adapters for item, block, and entity mappings. The integration suite exercises an actual `AsyncPool` worker. | This is the reproducible server source used by the build workflow. Review private mappings before changing the server pin. Retail-client rendering is not established by this test. |
| Historical Axolotl-MP revisions `f57fce93764fc0d22ec255771e9ccc623eb175a6` and `62529b294e5d789db51abdb50e1d93132b0792e5` | Earlier local work depended on a personal fork and an API absent from official stable. | These SHAs are historical evidence only. They are no longer Customies dependencies. |
| AxolotlBucketLabs/Customies | The repository is public. | Use public source pins in consumer build workflows. |
| AxolotlBucketLabs/DevTools `4.1.3` at `ced366aefd00f3023100319bb69bc1d650a91ccc` | Public release and source are available. | Use this pin for reproducible plugin PHAR builds. |

The official source and integration fixtures now allow clean source-based checks. Consumer-specific runtime and client behavior still require their own evidence.

## Forks and use cases

Ten projects with a declared root source license were forked to [NhanAZ-Plugins](https://github.com/NhanAZ-Plugins). Fork creation preserved each source history. Integration changes remain on local `customies-integration` branches and have not been pushed.

| Priority | Project | Custom content use | Current status |
| --- | --- | --- | --- |
| P2 | [Lifesteal](https://github.com/GabBiswajit/Lifesteal) | Heart item, crafting, persistence, and required resource pack. | Locally migrated to the current item registry. PHP 8.4 and 8.5 lint and PHAR checks pass. Axolotl-MP runtime was not tested. |
| P2 | [PrismGhostBlock](https://github.com/pm-pl/PrismGhostBlock) | Custom blocks, block items, collision, and a resource pack. | Locally migrated to `BlockRegistry`. PHP 8.4 and 8.5 tests, integration checks, maximum-level PHPStan, and DevTools PHAR checks pass. Axolotl-MP plugin startup and client rendering are unverified. |
| P2 | [AxolotlBucketLabs/NPC](https://github.com/AxolotlBucketLabs/NPC) | Axolotl-MP actor synchronization and persistence. | Useful for entity boundary comparisons. It does not register content through Customies. |
| P2 | [Oceanite](https://github.com/Azvyl/Oceanite) | Items, tools, armor, recipes, and pack integration. | Migrated locally to `ItemRegistry`. PHP 8.4 and 8.5 integration, PHPStan max, and DevTools PHAR checks pass. The migration is not pushed. Its bundled pack has no verified file-level license, which blocks publication. |
| P3 | [SpectreZone](https://github.com/jasonw4331/SpectreZone) | Items, blocks, and dimension integration. | Upstream is archived. |
| P3 | [NoBedrockBridging](https://github.com/Endermanbugzjfc/NoBedrockBridging) | Custom entity, animations, and pack integration. | Migrated on a local fork branch. PHP 8.4 and 8.5 checks, consumer integration, DevTools builds, and PHAR loading pass. Full plugin startup and client rendering remain unverified. The PHAR includes GPL-3.0-only NpcDialogue. |
| P3 | [CopperVanillaMods](https://github.com/Refaltor77/CopperVanillaMods) | Copper blocks, tools, armor, items, and recipes. | Migrated locally with normalized shaped recipes. Golem and BedrockDebugProxy confirmed server and protocol behavior. Retail-client rendering is unverified. |
| P2 | [NetherReactor](https://github.com/IvanCraft623/NetherReactor) | Block permutations, structure activation, recipes, persistence, and optional entity spawning. | Locally migrated to Customies registries. PHP 8.4 and 8.5 checks, server restart scenario, and resource-pack protocol exchange pass. The migration branch is unpublished, retained pack asset rights are unresolved, and pigman behavior was not tested. |
| P3 | [AddFoods](https://github.com/Refaltor77/AddFoods) | Food items, components, and a resource pack. | Migrated locally to `ItemRegistry`. PHP 8.4 and 8.5 checks, component and persistence integration, DevTools builds, and a Golem server scenario pass. Retail-client rendering and hosted CI remain unverified. |
| P3 | [MagicCrates](https://github.com/Hebbinkpro/MagicCrates) | Optional Customies dependency. | Archived. Source inspection found no Customies registry calls, so it is not a confirmed direct consumer. |
| P3 | [SimplySickles](https://github.com/SourceCode-Nichi/SimplySickles) | Tools, recipes, and a resource pack. | Targets API 4. Its sweep sound files need provenance review. |

P2 means a focused review each quarter or when Customies touches the same capability. P3 sources are historical references and need review only when a concrete change makes them useful. Reevaluate activity and technical value at each maintenance cycle.

## Excluded projects and asset rules

`BDCustomBackPacks` and `IronChests` were not forked because neither declares a source license. The IronChests README also attributes textures and mechanics to a separate Java mod. They may be inspected read-only for a concrete technical question. Do not copy or redistribute their source or assets.

Root code licenses do not automatically cover third-party artwork, sounds, or models. Review file-level provenance before modifying, repackaging, or distributing assets. Keep the source path, revision, license, and required notices with any reused files.

## Migration and verification

Lifesteal replaces reflection into Axolotl-MP's resource-pack manager with the public setter, registers the heart through `Customies::getItems()`, moves registration to `STARTUP`, fixes an invalid Poggit library entry, and uses the DevTools `4.1.3` build workflow. Its local commits are listed in the JSON inventory.

PrismGhostBlock replaces reflection and the legacy item factory with the public block registry and resource-pack APIs. It adds unit tests for session overlay ownership and view-area pruning, plus integration checks for block registration, collision, palettes, packet round trips, and pack loading. PHPStan runs at maximum level. Lifesteal's PHAR and PrismGhostBlock's PHAR were built and inspected on PHP 8.4 and 8.5.

Lifesteal, PrismGhostBlock, Oceanite, NoBedrockBridging, AddFoods, CopperVanillaMods, and NetherReactor have local migration commits. These consumer checks use local Customies and Axolotl-MP source. They do not establish clean public dependency installation or retail-client rendering. Exact commits and results are recorded in the JSON inventory and [review log](review-log.md).

Do not call a project migrated until it uses the current public API, builds with the pinned DevTools release, and passes applicable server integration tests. Mark client visuals separately from server and protocol results. Do not add consumer support claims to public Customies documentation before the relevant behavior is verified.

### CopperVanillaMods

The migration replaces the legacy item factory and registers nine minimal shaped recipes. See the [review record](review-log.md#coppervanillamods-consumer-migration-and-recipe-correction-2026-11-30) for commits, protocol evidence, licensing notes, and dependency blockers.
## Maintenance

For each consumer review, update the JSON record only after checking the source branch, relevant diffs, plugin metadata, Customies call sites, and pack assets. Record exact source commits. Review changed issues and pull requests when a proposed fix or API request affects Customies. Do not move a checkpoint past material that was not read.

Keep locally committed fork changes separate from upstream observations. Preserve upstream history, declared licenses, and third-party notices. Never push integration branches or change remote repositories without authorization.
