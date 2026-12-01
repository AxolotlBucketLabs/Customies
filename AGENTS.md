# Customies agent instructions

Use the [AxolotlBucketLabs skill](https://github.com/AxolotlBucketLabs/axolotl-bucket-labs/blob/main/SKILL.md) for Axolotl-PM and PocketMine-MP work. Read its [writing style](https://github.com/AxolotlBucketLabs/axolotl-bucket-labs/blob/main/references/writing-style.md) before editing human-facing text.

## Architecture

- Target unmodified official Axolotl-MP. Prefer public extension points. Use narrow, guarded adapters only where required to preserve supported Customies capabilities.
- Keep packet structures and serialization in BedrockProtocol. Do not require personal forks, local branches, or unpublished server APIs.
- Register custom content during `STARTUP`, before Axolotl-MP sends startup content packets.
- Read [`docs/maintenance/README.md`](docs/maintenance/README.md), [`upstream-sources.md`](docs/maintenance/upstream-sources.md), [`review-log.md`](docs/maintenance/review-log.md), and relevant audit records before maintenance work.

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
