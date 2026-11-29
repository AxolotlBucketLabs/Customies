# Custom item geometry

Registers `customgeometry:model_wrench` and maps it to a client attachable with 3D geometry.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesCustomGeometry.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/CustomGeometry_RP/README.md), then restart the server.

## Verify

Find Model Wrench in Equipment creative inventory. The pack defines a held model. Its rendering is not verified in game.

## API

The example separates the server item ID from client attachable, geometry, and texture definitions. See the [resource-pack guide](../../../docs/guides/resource-packs.md).
