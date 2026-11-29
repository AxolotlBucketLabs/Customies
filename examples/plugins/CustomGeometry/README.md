# Custom geometry example

This plugin registers `customgeometry:model_wrench`. Maps an item to Microsoft's wrench attachable, 3D geometry, and model texture.

## Install

1. Build Customies and this plugin from the repository root. See the [example build guide](../../../docs/guides/examples.md).
2. Install the Customies PHAR and the `CustomiesCustomGeometry.phar` output in the server `plugins/` directory.
3. Install the matching [CustomGeometry_RP resource pack](../../packs/CustomGeometry_RP/README.md) on the server and client.
4. Restart the server so registration runs during STARTUP.

## Expected behavior

Find Model Wrench in Equipment creative inventory. The resource definition describes its held geometry.

## What this demonstrates

Data-driven item icon, Bedrock attachable, and geometry definitions.

## Limits

Held model rendering has not been checked with a real client.

See the [custom geometry guide](../../../docs/guides/resource-packs.md).
