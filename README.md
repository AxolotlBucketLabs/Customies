# Customies

[![CI](https://github.com/AxolotlBucketLabs/Customies/actions/workflows/build.yml/badge.svg)](https://github.com/AxolotlBucketLabs/Customies/actions/workflows/build.yml) [![License](https://img.shields.io/github/license/AxolotlBucketLabs/Customies)](LICENSE) [![Discord](https://img.shields.io/discord/1568295845374206052?label=Discord&logo=discord&logoColor=white&color=5865F2)](https://discord.gg/Pk4FrNvHnM)

Customies registers custom Bedrock items, blocks, and entity identifiers for Axolotl-MP. Axolotl-MP owns runtime IDs and registration lifecycle. Resource packs provide client visuals.

```mermaid
flowchart LR
    Consumer["Consumer plugin"] -->|registers content| Customies["Customies API"]
    Customies -->|public APIs and guarded adapters| Server["Official Axolotl-MP"]
    Server -->|protocol data| Client["Bedrock client"]
    Pack["Matching resource pack"] -->|textures and models| Client
```

## Documentation

- Start with the [quick-start tutorial](docs/tutorials/quick-start.md).
- Browse the [documentation index](docs/index.md) or the [independent examples](examples/README.md).
- Check [supported capabilities](docs/reference/capabilities.md) before relying on a feature.
- Maintainers can start with the [maintenance guide](docs/maintenance/README.md).
- Review the [changelog](CHANGELOG.md) for user-visible changes.

## Requirements

- Official Axolotl-MP stable. CI pins and validates [commit `6726c0e`](https://github.com/axolotl-pm/PocketMine-MP/commit/6726c0e7ce7d7162fd19a7a5c18b461690fb56dd).
- PHP 8.4.
- Customies and consumer plugins loaded during `STARTUP`.

Customies uses public server APIs and guarded adapters for registration structures that have no public API. Use the revision pinned by the [build workflow](.github/workflows/build.yml) until a later official release is validated.

## Install

Download the `Customies-PHP8.4-<commit>` artifact from a successful [build run on `main`](https://github.com/AxolotlBucketLabs/Customies/actions/workflows/build.yml?query=branch%3Amain) while signed in to GitHub. Extract the archive and copy `Customies.phar` into the server's `plugins/` directory.

Install a compatible consumer plugin and its resource pack if it has one. Follow the [quick start](docs/tutorials/quick-start.md) to try the bundled Iron Key example. If the artifact has expired, [build the PHAR locally](docs/guides/examples.md#build-customies).

Customies is licensed under the [MIT License](LICENSE). Example assets have separate license and attribution notices.

## Contributing

See the [testing guide](docs/maintenance/testing.md) for development setup and required checks. Update affected documentation, examples, and asset attribution with changes.
