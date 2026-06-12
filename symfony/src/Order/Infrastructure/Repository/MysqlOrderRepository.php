<?php

declare(strict_types=1);

namespace App\Order\Infrastructure\Repository;

use App\Order\Domain\Exception\OrderNotFoundException;
use App\Order\Domain\Order;
use App\Order\Domain\OrderItemsCollection;
use App\Order\Domain\Repository\OrderRepositoryInterface;
use App\Order\Infrastructure\Repository\Mapper\ItemMapper;
use App\Order\Infrastructure\Repository\Mapper\OrderMapper;
use App\Shared\Domain\ValueObject\OrderId;
use Doctrine\DBAL\Connection;
use Throwable;

readonly class MysqlOrderRepository implements OrderRepositoryInterface
{
    private const string ORDER_TABLE_NAME = '`order`';
    private const string ORDER_ITEM_TABLE_NAME = 'order_item';

    public function __construct(
        private Connection $dbal,
        private OrderMapper $orderMapper,
        private ItemMapper $itemMapper,
    ) {
    }

    public function getById(OrderId $orderId): Order
    {
        $queryBuilder = $this->dbal->createQueryBuilder();
        $queryBuilder
            ->select('o.*')
            ->from(self::ORDER_TABLE_NAME, 'o')
            ->where('o.id = :orderId')
            ->setParameter('orderId', $orderId->getValue());

        $statement = $queryBuilder->executeQuery();

        if (0 === $statement->rowCount()) {
            throw OrderNotFoundException::create($orderId);
        }

        return $this->orderMapper->toObject(
            $statement->fetchAssociative(),
            $this->getOrderItems($orderId),
        );
    }

    public function persist(Order $order): void
    {
        if ($this->exists($order->getOrderId())) {
            $this->update($order);
        } else {
            $this->insert($order);
        }
    }

    private function update(Order $order): void
    {
        $this->dbal->update(
            self::ORDER_TABLE_NAME,
            $this->orderMapper->toArray($order),
            ['id' => $order->getId()]
        );
    }

    private function insert(Order $order): void
    {
        $this->dbal->beginTransaction();

        try {
            $this->dbal->insert(
                self::ORDER_TABLE_NAME,
                $this->orderMapper->toArray($order),
            );

            foreach ($order->getItems()->toArray() as $item) {
                $this->dbal->insert(
                    self::ORDER_ITEM_TABLE_NAME,
                    $this->itemMapper->toArray(
                        $order->getOrderId(),
                        $item,
                    )
                );
            }

            $this->dbal->commit();
        } catch (Throwable $exception){
            $this->dbal->rollBack();

            throw $exception;
        }
    }

    private function exists(OrderId $orderId): bool
    {
        $queryBuilder = $this->dbal->createQueryBuilder();

        $queryBuilder
            ->select('o.id')
            ->from(self::ORDER_TABLE_NAME, 'o')
            ->where('o.id = :orderId')
            ->setParameter('orderId', $orderId->getValue());

        return 0 !== $queryBuilder->executeQuery()->rowCount();
    }

    private function getOrderItems(OrderId $orderId): OrderItemsCollection
    {
        $queryBuilder = $this->dbal->createQueryBuilder();
        $queryBuilder
            ->select('o.*')
            ->from(self::ORDER_ITEM_TABLE_NAME, 'o')
            ->where('o.order_id = :orderId')
            ->setParameter('orderId', $orderId->getValue());

        $statement = $queryBuilder->executeQuery();

        $items = array_map(
            fn($item) => $this->itemMapper->toObject($item),
            $statement->fetchAllAssociative(),
        );

        return OrderItemsCollection::fromArray($items);
    }
}
