<?php

declare(strict_types=1);

namespace App\Order\Domain\Repository;

use App\Order\Domain\Order;
use App\Shared\Domain\ValueObject\OrderId;

interface OrderRepositoryInterface
{
    public function persist(Order $order): void;

    public function getById(OrderId $orderId): Order;
}
