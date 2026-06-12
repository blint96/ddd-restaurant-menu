<?php

declare(strict_types=1);

namespace App\Payment\Application\Command;

use App\Shared\Domain\Command\Command;
use App\Shared\Domain\ValueObject\ClientToken;
use App\Shared\Domain\ValueObject\OrderId;
use App\Shared\Domain\ValueObject\PaymentId;

readonly class CreatePaymentCommand extends Command
{
    public function __construct(
        private PaymentId $paymentId,
        private OrderId $orderId,
        private ClientToken $clientToken,
        private string $providerName,
        private array $buyer,
        private ?string $backUrl,
    ) {
    }

    public function getPaymentId(): PaymentId
    {
        return $this->paymentId;
    }

    public function getOrderId() : OrderId
    {
        return $this->orderId;
    }

    public function getClientToken() : ClientToken
    {
        return $this->clientToken;
    }

    public function getProviderName(): string
    {
        return $this->providerName;
    }

    public function getBuyer(): array
    {
        return $this->buyer;
    }

    public function getBackUrl(): ?string
    {
        return $this->backUrl;
    }
}
