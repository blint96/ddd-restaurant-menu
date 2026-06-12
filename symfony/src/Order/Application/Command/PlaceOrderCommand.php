<?php

declare(strict_types=1);

namespace App\Order\Application\Command;

use App\Shared\Domain\ValueObject\ClientToken;
use App\Shared\Domain\ValueObject\OrderId;
use App\Shared\Domain\ValueObject\TableId;
use App\Shared\Domain\Command\Command;

readonly class PlaceOrderCommand extends Command
{
    public function __construct(
        private OrderId $orderId,
        private TableId $tableId,
        private ClientToken $clientToken,
        private array $items,
    ) {
    }

    public function getOrderId(): OrderId
    {
        return $this->orderId;
    }

    public function getTableId(): TableId
    {
        return $this->tableId;
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function getClientToken(): ClientToken
    {
        return $this->clientToken;
    }
}
