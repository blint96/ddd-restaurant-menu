<?php

declare(strict_types=1);

namespace App\Payment\Domain\ValueObject;

readonly class ProviderData
{
    private function __construct(private Status $status) {
    }

    public static function create(Status $status): self
    {
        return new self($status);
    }

    public function getStatus(): Status
    {
        return $this->status;
    }
}
