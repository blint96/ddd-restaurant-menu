<?php

declare(strict_types=1);

namespace App\Payment\Application\Service;

use App\Payment\Domain\PaymentRepositoryInterface;
use App\Payment\Domain\Provider\ProviderFactoryInterface;
use App\Shared\Domain\Command\Command;
use App\Shared\Domain\ValueObject\PaymentId;

readonly class WebhookHandlerService
{
    public function __construct(
        private PaymentRepositoryInterface $paymentRepository,
        private ProviderFactoryInterface $providerFactory,
    ) {
    }

    public function handle(string $paymentId, array $headers, string $payload): Command
    {
        $payment = $this->paymentRepository->getById(PaymentId::create($paymentId));

        $provider = $this->providerFactory->provide($payment->getProvider()->getValue());

        return $provider->handleWebhook(
            $payment,
            $headers,
            $payload
        );
    }
}
