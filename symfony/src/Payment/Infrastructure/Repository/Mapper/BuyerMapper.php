<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Repository\Mapper;

use App\Payment\Domain\Buyer;
use App\Payment\Domain\ValueObject\Email;
use App\Shared\Domain\ValueObject\BuyerId;
use App\Shared\Domain\ValueObject\PaymentId;

readonly class BuyerMapper
{
    public function toArray(Buyer $buyer, PaymentId $paymentId): array
    {
        return [
            'id' => $buyer->getBuyerId()->getValue(),
            'email' => $buyer->getEmail()->getValue(),
            'payment_id' => $paymentId->getValue(),
        ];
    }

    public function toObject(array $data): Buyer
    {
        return Buyer::create(
            BuyerId::create($data['id']),
            Email::create($data['email']),
        );
    }
}
