<?php

declare(strict_types=1);

namespace App\Payment\Application\ReadModel;

use App\Shared\Domain\ValueObject\OrderId;

interface OrderReadModelRepositoryInterface
{
    public function getOrderById(OrderId $orderId): OrderReadModel;
}
