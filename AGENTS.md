# Customies agent instructions

Use the [AxolotlBucketLabs skill](https://github.com/AxolotlBucketLabs/axolotl-bucket-labs/blob/main/SKILL.md) for Axolotl-PM and PocketMine-MP plugin, virion, and PHP library work. Read its [writing style](https://github.com/AxolotlBucketLabs/axolotl-bucket-labs/blob/main/references/writing-style.md) before writing human-facing prose.

Write natural, complete sentences. Do not use em dash or en dash punctuation or semicolons in prose. Avoid unnecessary `Label: content` phrasing. Use Markdown inline code for technical names and paths.

Before maintenance work, read [`docs/maintenance/README.md`](docs/maintenance/README.md), [`docs/maintenance/upstream-sources.md`](docs/maintenance/upstream-sources.md), [`docs/maintenance/review-log.md`](docs/maintenance/review-log.md), and the relevant audit records linked there. Inspect the current Customies source and the exact Axolotl-MP and BedrockProtocol revisions. Do not rely on conversation history or assume an earlier decision is still correct.

Keep server registration and protocol responsibilities in their owning Axolotl-MP and BedrockProtocol layers. Custom content must be registered during `STARTUP` before the server closes registration and loads worlds. Do not add workarounds in Customies for defects owned by those dependencies.

Preserve PHP 8.4 and 8.5 support. Keep PHPStan at `level: max` with zero errors. Do not add baselines or suppressions that hide legitimate defects. Run the relevant tests, Composer checks, DevTools packaging checks, and CI-equivalent checks before committing. Maintain independently usable example plugins and resource packs, accurate docs, Mermaid diagrams where they clarify behavior, and third-party asset attribution.

Keep cross-repository dependency revisions explicit and consistent. Make focused, atomic Conventional Commits after each validated unit, in dependency order. Inspect all changed files in every affected worktree before committing. Preserve other work and existing history. Do not push without explicit authorization.
