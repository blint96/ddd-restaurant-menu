<?php

declare(strict_types=1);

namespace App\Payment\Application\Command\Handler;

use App\Payment\Application\Command\MarkPaymentAsPaidCommand;
use App\Payment\Domain\PaymentRepositoryInterface;
use App\Shared\Domain\Event\EventBusInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class MarkPaymentAsPaidCommandHandler
{
    public function __construct(
        private PaymentRepositoryInterface $paymentRepository,
        private EventBusInterface $eventBus,
    ) {
    }

    public function __invoke(MarkPaymentAsPaidCommand $command): void
    {
        $payment = $this->paymentRepository->getById($command->getPaymentId());
        $payment->markAsPaid();

        $this->paymentRepository->persist($payment);
        $this->eventBus->publishEvents($payment->pullEvents());
    }
}
