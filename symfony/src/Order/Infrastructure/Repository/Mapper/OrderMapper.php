<?php

declare(strict_types=1);

namespace App\Order\Infrastructure\Repository\Mapper;

use App\Order\Domain\Order;
use App\Order\Domain\OrderItemsCollection;
use App\Order\Domain\ValueObject\OrderStatus;
use App\Shared\Domain\ValueObject\ClientToken;
use App\Shared\Domain\ValueObject\ConfigSetId;
use App\Shared\Domain\ValueObject\Money;
use App\Shared\Domain\ValueObject\OrderId;
use App\Shared\Domain\ValueObject\TableId;
use DateTimeImmutable;

readonly class OrderMapper
{
    public function toObject(array $data, OrderItemsCollection $itemsCollection): Order
    {
        return Order::load(
            OrderId::create($data['id']),
            ConfigSetId::create((int) $data['config_set_id']),
            OrderStatus::fromString($data['status']),
            TableId::create($data['table_id']),
            Money::createFromCents((int) $data['grand_total']),
            ClientToken::create($data['client_token']),
            new DateTimeImmutable($data['created_at']),
            $itemsCollection,
        );
    }

    public function toArray(Order $order): array
    {
        return [
            'id' => $order->getId(),
            'table_id' => $order->getTableId()->getValue(),
            'grand_total' => $order->getItems()->getTotalPrice()->getCents(),
            'status' => $order->getStatus()->toString(),
            'created_at' => $order->getCreatedAt()->format('Y-m-d H:i:s'),
            'client_token' => $order->getClientToken()->getValue(),
            'config_set_id' => $order->getConfigSetId()->getValue(),
        ];
    }
}
