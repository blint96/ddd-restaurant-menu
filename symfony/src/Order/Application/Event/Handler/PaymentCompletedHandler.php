<?php

declare(strict_types=1);

namespace App\Order\Application\Event\Handler;

use App\Order\Domain\Repository\OrderRepositoryInterface;
use App\Payment\Domain\Event\PaymentCompleted;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class PaymentCompletedHandler
{
    public function __construct(private OrderRepositoryInterface $orderRepository) {
    }

    public function __invoke(PaymentCompleted $paymentCompleted): void
    {
        $order = $this->orderRepository->getById($paymentCompleted->getOrderId());
        $order->markAsPaid();

        $this->orderRepository->persist($order);
    }
}
