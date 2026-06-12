<?php

declare(strict_types=1);

namespace App\Order\Application\ReadModel;

use App\Shared\Domain\ValueObject\OrderId;

interface OrderReadModelRepositoryInterface
{
    public function getById(OrderId $orderId): OrderReadModel;
}
