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

## Requirements

- Axolotl-MP with the native dynamic content registry API.
- PHP 8.4 or PHP 8.5.
- Customies and consumer plugins loaded during `STARTUP`.

The native API is not in a public Axolotl-MP release. Local development requires a compatible source checkout. Hosted CI requires an accessible public commit with the API.

## Install

Install Customies as a plugin or PHAR. Add `Customies` to each consumer's `depend` list and register content during `STARTUP`.

## Local checks

Set `AXOLOTL_POCKETMINE_ROOT` to the compatible Axolotl-MP checkout, then run:

```powershell
composer install
composer check
composer run build:examples
composer run test:resource-pack
```

These checks do not verify client rendering or hosted GitHub Actions results. Customies is licensed under MIT. Example assets have separate license and attribution notices.
