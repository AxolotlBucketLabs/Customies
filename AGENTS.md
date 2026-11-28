# Axolotl-PM agent guidance

Use the [AxolotlBucketLabs skill](https://github.com/AxolotlBucketLabs/axolotl-bucket-labs/blob/main/SKILL.md) for Axolotl-PM and PocketMine-MP plugin, virion, and PHP library work. Read its [writing style](https://github.com/AxolotlBucketLabs/axolotl-bucket-labs/blob/main/references/writing-style.md) before writing human-facing prose.

Write natural, complete sentences. Do not use em dash or en dash punctuation or semicolons in prose. Avoid unnecessary `Label: content` phrasing. Use Markdown inline code for technical names and paths.

Keep changes focused. Verify server APIs from the checked-out Axolotl-PM source. Custom content must be registered during `STARTUP` before the server closes registration and loads worlds.

Inspect all changed files in affected worktrees before committing. Validate each coherent unit and commit it with a focused Conventional Commit message. Do not push without explicit authorization.
