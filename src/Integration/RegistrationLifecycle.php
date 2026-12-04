<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Integration;

final class RegistrationLifecycle
{
    private bool $closed = false;
    private bool $dataDrivenContent = false;

    public function assertOpen(): void
    {
        if ($this->closed) {
            throw new \LogicException("Custom content registration is closed because a client initialization packet was sent");
        }
    }

    public function close(): void
    {
        $this->closed = true;
    }

    public function isClosed(): bool
    {
        return $this->closed;
    }

    public function markDataDrivenContent(): void
    {
        $this->assertOpen();
        $this->dataDrivenContent = true;
    }

    public function hasDataDrivenContent(): bool
    {
        return $this->dataDrivenContent;
    }
}
