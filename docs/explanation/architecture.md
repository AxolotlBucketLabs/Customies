# Architecture and lifecycle

Customies is a single Axolotl-MP `STARTUP` plugin. Consumer plugins depend on that instance and register their identifiers into shared item, block, and entity registries. The registries delegate protocol state to Axolotl-MP's native item, block, creative inventory, and entity APIs.

```mermaid
flowchart TB
    subgraph Server["Axolotl-MP server"]
        Consumer["Consumer plugins"] -->|register during STARTUP| Customies["Customies shared API"]
        Customies --> Items["ItemRegistry"]
        Customies --> Blocks["BlockRegistry"]
        Customies --> Entities["EntityRegistry"]
        Items --> Native["Axolotl-MP native registries and factories"]
        Blocks --> Native
        Entities --> Native
        PackManager["Resource pack manager"] --> Pack["Configured resource packs"]
    end

    subgraph Client["Bedrock client"]
        Registries["Runtime item IDs, block palette, actor identifiers"]
        Assets["Textures, geometry, localization, and rendering"]
    end

    Native -->|startup protocol data| Registries
    Pack -->|resource pack transfer| Assets
    Registries -.->|matching identifiers| Assets
```

Customies does not keep a second protocol palette, patch server internals with reflection, or inject a virion copy into each consumer. That keeps all consumers on the same registration lifecycle and avoids duplicate registries.

The protocol and resource pack paths are separate. A resource pack supplies client presentation. It does not register server behavior, runtime IDs, block states, or entity factories.

## Registration window

Axolotl-MP keeps dynamic content registration open until the first pre-spawn handshake. Consumer plugins must finish registration during `STARTUP`, before that transition.

```mermaid
stateDiagram-v2
    [*] --> Open
    Open --> Open: Consumer registers during STARTUP
    Open --> Closed: First pre-spawn setup
    Closed --> Closed: Late registration throws LogicException
```

## Startup order

Customies and its consumers use `load: STARTUP`. A consumer declares `depend: [Customies]`, retrieves the plugin from the manager in `onEnable()`, and completes registration before Axolotl-MP closes dynamic content registration. The server then finalizes block states and creates packet data from the completed registries. A late registration throws instead of silently changing only some clients' view of the world.

Changing registered identifiers or state order requires a server restart. Keep identifier strings stable after they appear in saved player or world data.

## Responsibility boundaries

| Layer | Responsibility |
| --- | --- |
| Consumer plugin | Server item and block behavior, entity behavior, registration, recipes, and plugin-specific persistence. |
| Customies | Validate identifiers and factories, connect server serializers and parsers, add creative entries, and call native registration APIs. |
| Axolotl-MP | Allocate runtime IDs, translate network and saved data, build startup packets, and enforce the registration window. |
| Resource pack | Client textures, names, geometry, materials, render controllers, and other visual assets. |
| Bedrock client | Decide how supported packet fields and installed resource assets are displayed and used. |

Behavior pack JSON documentation is not a network API contract. A component documented for Add-Ons is not automatically accepted in Customies palette NBT. Use only the payload fields required by the current packet path and test client behavior before claiming support.

## Failure model

Registrations validate their identifiers, generated state mappings, serializers, deserializers, item data, and collisions before making changes to native registries. A failed factory or validation must not leave a partially registered identifier. Runtime IDs may be allocated before later validation fails, so rejected registration can consume an unused numeric ID for that server process. The identifier itself remains unregistered.

Native APIs are not transactional across every possible runtime failure. Treat an unexpected exception during the commit phase as a startup failure and restart after correcting the consumer. Do not catch it and continue loading a partially configured server.

## Concurrency and lifecycle

Registration is a main-thread startup operation. Do not call these APIs from asynchronous tasks. Workers must not retain mutable `Item` or `Block` instances as shared state. Register immutable type definitions first, then create independent item instances through `ItemRegistry::get()`.

See the [public API reference](../reference/api.md) for exact contracts and [capabilities](../reference/capabilities.md) for what has and has not been verified with a client.
