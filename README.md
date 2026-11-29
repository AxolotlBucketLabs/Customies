# Customies

Customies registers custom Bedrock blocks, items, and entity identifiers for Axolotl-MP. It uses the server's dynamic content registry so runtime IDs, serializers, palettes, and actor identifiers follow the native lifecycle.

## Start here

- Read the [documentation index](docs/index.md).
- Maintainers should start with the [maintenance guide](docs/maintenance/README.md) and its [upstream source registry](docs/maintenance/upstream-sources.md).
- Follow the [quick-start tutorial](docs/tutorials/quick-start.md).
- Browse the [independent examples](examples/README.md).
- Review [capability status](docs/reference/capabilities.md) before depending on a feature.

Customies exposes a plugin API and does not generate client resource packs for consumers. Custom content that needs client visuals requires matching client resources.

```mermaid
flowchart LR
    Consumer["Consumer plugin"] -->|registers content| Customies["Customies API"]
    Customies -->|uses native APIs| Server["Axolotl-MP"]
    Server -->|protocol data| Client["Bedrock client"]
    Pack["Matching resource pack"] -->|textures and models| Client
```

The [architecture guide](docs/explanation/architecture.md) explains the server and client boundaries in more detail.

## Requirements

- Axolotl-MP with the native dynamic content registry API.
- PHP 8.4 or PHP 8.5.
- Customies and its consumers must load during `STARTUP`.

The required native API is not part of a public Axolotl-MP release. Local development and CI need a compatible Axolotl-MP revision containing it.

## Install

Install the Customies plugin folder or PHAR in `plugins/`. Add `Customies` to each consumer's `depend` list and load it during `STARTUP`.

## Local checks

```powershell
$env:AXOLOTL_POCKETMINE_ROOT = "C:/path/to/Axolotl-MP"
composer install
composer check
composer run build:examples
composer run test:resource-pack
```

Local checks do not verify real-client visuals or hosted GitHub Actions results.

Customies is licensed under MIT. Example pack assets have separate included license and attribution notices.
