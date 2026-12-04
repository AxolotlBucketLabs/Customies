# Customies agent instructions

Use the [AxolotlBucketLabs skill](https://github.com/AxolotlBucketLabs/axolotl-bucket-labs/blob/main/SKILL.md) for Axolotl-PM and PocketMine-MP work. Read its [writing style](https://github.com/AxolotlBucketLabs/axolotl-bucket-labs/blob/main/references/writing-style.md) before editing human-facing text.

## Architecture

- Target unmodified official Axolotl-MP. Prefer public extension points. Use narrow, guarded adapters only where required to preserve supported Customies capabilities.
- Keep packet structures and serialization in BedrockProtocol. Do not require personal forks, local branches, or unpublished server APIs.
- Register custom content during `STARTUP`, before Axolotl-MP sends startup content packets.
- Use the [maintenance procedure](docs/maintenance/README.md) for dependency, Axolotl-MP integration, protocol, example, and build-workflow changes. Read only the matching source-registry entries and review-log sections. For routine API changes, start from the affected contract, example, and focused tests.

## Source map

- Public APIs are grouped by domain under `src/Block/`, `src/Item/`, `src/Entity/`, `src/Crafting/`, and `src/Registry/`. `src/Customies.php` is the plugin entry point and `src/Identifier.php` is the shared identifier value object.
- Axolotl-MP lifecycle hooks and guarded compatibility adapters live in `src/Integration/`. Implementation details live in `src/Internal/`.
- Read [`docs/reference/api.md`](docs/reference/api.md) for API contracts and [`docs/reference/capabilities.md`](docs/reference/capabilities.md) for supported behavior and limits.
- Follow a workflow from its guide to a working example and focused tests:

  | Surface | Guide and API | Example | Focused tests |
  | --- | --- | --- | --- |
  | Items | [`items.md`](docs/guides/items.md), [`typed item API`](docs/reference/api.md#typed-item-components) | [`CustomItems`](examples/plugins/CustomItems/README.md), [`CustomComponents`](examples/plugins/CustomComponents/README.md), [`LegacyItem`](examples/plugins/LegacyItem/README.md) | `tests/unit/Item/` |
  | Blocks | [`blocks.md`](docs/guides/blocks.md), `BlockPalette`, `BlockStateSchema` | [`BlockPermutations`](examples/plugins/BlockPermutations/README.md), [`PillarBlock`](examples/plugins/PillarBlock/README.md) | `tests/unit/Block/` |
  | Entities | [`entities.md`](docs/guides/entities.md), `EntityDefinition`, `EntityRegistry` | [`CustomEntities`](examples/plugins/CustomEntities/README.md) | `tests/unit/Entity/`, `tests/integration/run.php` |
  | Recipes | [`creative-and-crafting.md`](docs/guides/creative-and-crafting.md), `src/Crafting/` | [`CraftingRecipes`](examples/plugins/CraftingRecipes/README.md) | `tests/unit/Crafting/`, `tests/protocol/run.php` |

- Browse [`examples/README.md`](examples/README.md) for the full plugin and pack catalog.
- Use [`docs/maintenance/testing.md`](docs/maintenance/testing.md) to choose the test boundary and exact command. Do not infer client behavior from packet or server tests.

## Quality and workflow

- Target PHP 8.4. Keep PHPStan at `level: max` with zero errors. Do not add baselines or suppressions for legitimate defects.
- Keep meaningful PHPUnit unit and regression tests for Customies-owned behavior. Do not duplicate Customies API checks or static content declarations in consumer test suites. Use protocol round trips and source-based Axolotl-MP integration tests for core changes. Use BedrockDebugProxy only to investigate a specific protocol defect.
- Build and inspect PHARs with the pinned AxolotlBucketLabs/DevTools workflow. Keep development tools out of production dependencies.
- Validate the affected boundary before committing. Record static, unit, protocol, server runtime, PHAR, client, and hosted CI evidence separately. Do not claim remote CI passed without checking the run.
- Make focused Conventional Commits after each validated unit. Preserve unrelated work and existing history. Push only when authorized.

## Documentation and examples

- Keep public docs concise and focused on usage, API contracts, requirements, and real limitations. Put verification history and unverified behavior in maintenance records.
- Keep plugins and resource packs independently usable. Use public APIs and preserve asset licenses and attribution.
- Use GitHub-compatible Mermaid where a diagram improves understanding.
- Update examples, docs, tests, and maintenance records with affected API or behavior changes.
