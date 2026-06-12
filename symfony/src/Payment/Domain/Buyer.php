<?php

declare(strict_types=1);

namespace App\Payment\Domain;

use App\Payment\Domain\ValueObject\Email;
use App\Shared\Domain\ValueObject\BuyerId;

readonly class Buyer
{
    private function __construct(
        private BuyerId $buyerId,
        private Email $email
    ) {
    }

    public static function create(BuyerId $buyerId, Email $email): self
    {
        return new self($buyerId, $email);
    }

    public function getEmail(): Email
    {
        return $this->email;
    }

    public function getBuyerId(): BuyerId
    {
        return $this->buyerId;
    }
}
