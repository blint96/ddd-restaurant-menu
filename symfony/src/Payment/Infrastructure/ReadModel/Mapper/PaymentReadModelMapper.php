<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\ReadModel\Mapper;

use App\Payment\Application\ReadModel\PaymentReadModel;
use App\Payment\Domain\ValueObject\PaymentUrl;
use App\Payment\Domain\ValueObject\Status;
use App\Shared\Domain\ValueObject\Money;
use App\Shared\Domain\ValueObject\PaymentId;

readonly class PaymentReadModelMapper
{
    public function toObject(array $data): PaymentReadModel
    {
        return new PaymentReadModel(
            PaymentId::create($data['id']),
            Status::fromString($data['status']),
            Money::createFromCents($data['grand_total']),
            $data['redirect_url'] !== null ? PaymentUrl::create($data['redirect_url']) : null,
            $data['back_url'] !== null ? PaymentUrl::create($data['back_url']) : null,
        );
    }
}
