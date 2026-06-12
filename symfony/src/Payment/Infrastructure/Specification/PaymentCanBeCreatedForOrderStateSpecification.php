<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Specification;

use App\Payment\Application\ReadModel\OrderReadModelRepositoryInterface;
use App\Payment\Domain\Specification\PaymentCanBeCreatedSpecification;
use App\Shared\Domain\ValueObject\OrderId;

readonly class PaymentCanBeCreatedForOrderStateSpecification implements PaymentCanBeCreatedSpecification
{
    private const string ORDER_STATUS_NEW = 'NEW';

    public function __construct(private OrderReadModelRepositoryInterface $orderReadModelRepository) {
    }

    public function isSatisfiedBy(OrderId $orderId): bool
    {
        $order = $this->orderReadModelRepository->getOrderById($orderId);

        return self::ORDER_STATUS_NEW === $order->getStatus();
    }
}
