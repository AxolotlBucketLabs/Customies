# Customies agent instructions

Use the [AxolotlBucketLabs skill](https://github.com/AxolotlBucketLabs/axolotl-bucket-labs/blob/main/SKILL.md) for Axolotl-PM and PocketMine-MP plugin, virion, and PHP library work. Read its [writing style](https://github.com/AxolotlBucketLabs/axolotl-bucket-labs/blob/main/references/writing-style.md) before writing human-facing prose.

Write natural, complete sentences. Do not use em dash or en dash punctuation or semicolons in prose. Avoid unnecessary `Label: content` phrasing. Use Markdown inline code for technical names and paths.

Keep documentation concise and task-focused. Give each sentence one main idea. Put essential steps first, link to deeper detail, and keep each fact in one canonical location. Separate tutorials, how-to guides, explanations, references, and maintenance records. Keep examples correct, runnable, minimal, and clear about prerequisites and expected results. Update the changelog for user-visible changes.

Keep public docs focused on usage, API contracts, requirements, and consumer-facing limitations. Do not narrate development checks or repeat test-status caveats. Record verification results, unverified behavior, and testing limits in `docs/maintenance/review-log.md`. Keep warnings only when they change consumer setup or use.

Before maintenance work, read [`docs/maintenance/README.md`](docs/maintenance/README.md), [`docs/maintenance/upstream-sources.md`](docs/maintenance/upstream-sources.md), [`docs/maintenance/review-log.md`](docs/maintenance/review-log.md), and the relevant audit records linked there. Inspect the current Customies source and the exact Axolotl-MP and BedrockProtocol revisions. Treat repository records as provenance, then verify prior conclusions against current source.

Target unmodified official Axolotl-MP. Use its public extension points first. When a required registration API is private or absent, use a narrowly scoped adapter that checks the expected official server internals and fails clearly when they drift. Do not require a personal server fork or remove Customies capabilities to avoid integration work. Keep wire packet structures and serialization in BedrockProtocol. Register content during `STARTUP` and finish before startup content packets are sent.

Target PHP 8.4. Keep PHPStan at `level: max` with zero errors. Do not add baselines or suppressions for legitimate defects. Use PHPUnit and source-based integration tests. Do not add Golem or GolemAgent infrastructure. Reserve BedrockDebugProxy for specific protocol defects. Run relevant tests, Composer checks, DevTools packaging checks, and CI-equivalent checks before committing. Keep examples independently usable. Use Mermaid when it clarifies behavior and preserve third-party asset attribution.

Place PHPUnit unit tests in `tests/unit/`, Axolotl-MP integration tests in `tests/integration/`, packet round trips in `tests/protocol/`, and focused feature scenarios in `tests/scenarios/`. Follow [`docs/maintenance/testing.md`](docs/maintenance/testing.md) for suite boundaries and local commands. Keep public docs focused on usage and API contracts. Record verification details in the maintenance review log.

Keep cross-repository dependency revisions explicit and consistent. Review maintenance records before upstream work. Make focused Conventional Commits after validating each unit, in dependency order. Inspect changed files across affected repositories. Preserve other work and history. Do not push without authorization.
