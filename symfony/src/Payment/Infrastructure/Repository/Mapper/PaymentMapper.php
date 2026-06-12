<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Repository\Mapper;

use App\Payment\Domain\Buyer;
use App\Payment\Domain\Payment;
use App\Payment\Domain\ValueObject\PaymentUrl;
use App\Payment\Domain\ValueObject\Provider;
use App\Payment\Domain\ValueObject\ProviderTransactionId;
use App\Payment\Domain\ValueObject\Status;
use App\Shared\Domain\ValueObject\ConfigSetId;
use App\Shared\Domain\ValueObject\Money;
use App\Shared\Domain\ValueObject\OrderId;
use App\Shared\Domain\ValueObject\PaymentId;
use DateTimeImmutable;

readonly class PaymentMapper
{
    public function toArray(Payment $payment): array
    {
        return [
            'id' => $payment->getId(),
            'order_id' => $payment->getOrderId()->getValue(),
            'grand_total' => $payment->getGrandTotal()->getCents(),
            'provider' => $payment->getProvider()->getValue(),
            'status' => $payment->getStatus()->toString(),
            'created_at' => $payment->getCreatedAt()->format('Y-m-d H:i:s'),
            'redirect_url' => $payment->getRedirectUrl()?->getValue(),
            'provider_transaction_id' => $payment->getProviderTransactionId()?->getValue(),
            'back_url' => $payment->getBackUrl()?->getValue(),
            'config_set_id' => $payment->getConfigSetId()->getValue(),
        ];
    }

    public function toObject(array $data, Buyer $buyer): Payment
    {
        return Payment::load(
            PaymentId::create($data['id']),
            OrderId::create($data['order_id']),
            ConfigSetId::create((int) $data['config_set_id']),
            Status::fromString($data['status']),
            Money::createFromCents((int) $data['grand_total']),
            Provider::create($data['provider']),
            $buyer,
            new DateTimeImmutable($data['created_at']),
            $data['provider_transaction_id'] !== null ? ProviderTransactionId::create($data['provider_transaction_id']) : null,
            $data['redirect_url'] !== null ? PaymentUrl::create($data['redirect_url']) : null,
            $data['back_url'] !== null ? PaymentUrl::create($data['back_url']) : null,
        );
    }
}
