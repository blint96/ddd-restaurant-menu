<?php

declare(strict_types=1);

namespace App\Order\Domain;

use App\Order\Domain\Exception\InvalidOrderStatusException;
use App\Order\Domain\ValueObject\OrderStatus;
use App\Shared\Domain\AggregateRoot;
use App\Shared\Domain\ValueObject\ClientToken;
use App\Shared\Domain\ValueObject\ConfigSetId;
use App\Shared\Domain\ValueObject\Money;
use App\Shared\Domain\ValueObject\OrderId;
use App\Shared\Domain\ValueObject\TableId;
use DateTimeImmutable;

final class Order extends AggregateRoot
{
    protected function __construct(
        readonly OrderId $orderId,
        private readonly ConfigSetId $configSetId,
        private readonly TableId $tableId,
        private readonly Money $grandTotal,
        private OrderStatus $status,
        private readonly ClientToken $clientToken,
        private readonly DateTimeImmutable $createdAt,
        private readonly OrderItemsCollection $items,
    ) {
        parent::__construct($orderId->getValue());
    }

    public static function create(OrderId $orderId, ConfigSetId $configSetId, TableId $tableId, OrderItemsCollection $items, ClientToken $clientToken): self
    {
        return new self(
            $orderId,
            $configSetId,
            $tableId,
            $items->getTotalPrice(),
            OrderStatus::new(),
            $clientToken,
            new DateTimeImmutable(),
            $items,
        );
    }

    public static function load(OrderId $orderId, ConfigSetId $configSetId, OrderStatus $orderStatus, TableId $tableId, Money $grandTotal, ClientToken $clientToken, DateTimeImmutable $createdAt, OrderItemsCollection $items): self
    {
        return new self($orderId, $configSetId, $tableId, $grandTotal, $orderStatus, $clientToken, $createdAt, $items);
    }

    public function markAsPaid(): void
    {
        if (!$this->status->isNew()) {
            throw InvalidOrderStatusException::createForStatus(
                $this->status,
                $this->orderId,
            );
        }

        $this->status = OrderStatus::paid();
    }

    public function getOrderId(): OrderId
    {
        return $this->orderId;
    }

    public function getTableId(): TableId
    {
        return $this->tableId;
    }

    public function getGrandTotal(): Money
    {
        return $this->grandTotal;
    }

    public function getStatus(): OrderStatus
    {
        return $this->status;
    }

    public function getItems(): OrderItemsCollection
    {
        return $this->items;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getClientToken(): ClientToken
    {
        return $this->clientToken;
    }

    public function getConfigSetId(): ConfigSetId
    {
        return $this->configSetId;
    }
}
