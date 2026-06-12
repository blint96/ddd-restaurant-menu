<?php

declare(strict_types=1);

namespace App\Payment\Application\Command\Handler;

use App\Payment\Application\Command\SyncPaymentStatusWithProviderCommand;
use App\Payment\Domain\PaymentRepositoryInterface;
use App\Payment\Domain\Provider\ProviderFactoryInterface;
use App\Shared\Domain\Event\EventBusInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class SyncPaymentStatusWithProviderCommandHandler
{
    public function __construct(
        private PaymentRepositoryInterface $paymentRepository,
        private ProviderFactoryInterface $providerFactory,
        private EventBusInterface $eventBus,
    ) {
    }

    public function __invoke(SyncPaymentStatusWithProviderCommand $command): void
    {
        $payment = $this->paymentRepository->getById($command->getPaymentId());

        $provider = $this->providerFactory->provide($payment->getProvider()->getValue());
        $providerData = $provider->getProviderData($payment);

        if ($providerData->getStatus()->isPaid()) {
            $payment->markAsPaid();
        }

        $this->paymentRepository->persist($payment);
        $this->eventBus->publishEvents($payment->pullEvents());
    }
}
