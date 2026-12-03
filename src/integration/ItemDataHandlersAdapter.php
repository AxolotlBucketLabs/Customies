<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\integration;

final class ItemDataHandlersAdapter
{
    public function assertItemSerializerAvailable(object $serializer, int $typeId, string $identifier): void
    {
        $serializers = AxolotlInternalProperties::readArray($serializer, "itemSerializers");
        if (isset($serializers[$typeId])) {
            throw new \InvalidArgumentException("An item serializer is already registered for type ID $typeId");
        }
    }
}
