# Customies

Customies registers custom Bedrock items, blocks, and entity identifiers for Axolotl-MP. Axolotl-MP owns runtime IDs and registration lifecycle. Resource packs provide client visuals.

```mermaid
flowchart LR
    Consumer["Consumer plugin"] -->|registers content| Customies["Customies API"]
    Customies -->|native APIs| Server["Axolotl-MP"]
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

- Axolotl-MP with the native dynamic content registry API.
- PHP 8.4 or PHP 8.5.
- Customies and consumer plugins loaded during `STARTUP`.

The required API is not included in a public Axolotl-MP release. Use a compatible source checkout.

## Install

Install Customies as a plugin or PHAR. Add `Customies` to each consumer's `depend` list and register content during `STARTUP`.

Customies is licensed under the [MIT License](LICENSE). Example assets have separate license and attribution notices.

## Contributing

See the [testing guide](docs/maintenance/testing.md) for development setup and required checks. Update affected documentation, examples, and asset attribution with changes.
