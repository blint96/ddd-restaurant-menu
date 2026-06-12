<?php

declare(strict_types=1);

namespace App\Order\Infrastructure\ReadModel\Repository;

use App\Order\Application\Exception\OrderNotFoundException;
use App\Order\Application\ReadModel\OrderReadModel;
use App\Order\Application\ReadModel\OrderReadModelRepositoryInterface;
use App\Order\Infrastructure\ReadModel\Repository\Mapper\OrderReadModelMapper;
use App\Shared\Domain\ValueObject\OrderId;
use Doctrine\DBAL\Connection;

readonly class MysqlOrderReadModelRepository implements OrderReadModelRepositoryInterface
{
    private const string ORDER_TABLE_NAME = '`order`';
    private const string ORDER_ITEM_TABLE_NAME = 'order_item';
    private const string PAYMENT_TABLE_NAME = 'payment';

    public function __construct(
        private Connection $dbal,
        private OrderReadModelMapper $orderReadModelMapper,
    ) {
    }

    public function getById(OrderId $orderId): OrderReadModel
    {
        $queryBuilder = $this->dbal->createQueryBuilder();

        $queryBuilder
            ->select('o.id, o.status, o.grand_total, o.client_token, COUNT(p.id) AS number_of_payments')
            ->from(self::ORDER_TABLE_NAME, 'o')
            ->leftJoin('o', self::PAYMENT_TABLE_NAME, 'p', 'o.id = p.order_id')
            ->where('o.id = :orderId')
            ->setParameter('orderId', $orderId->getValue());

        // todo: fetch items

        $statement = $queryBuilder->executeQuery();

        if (0 === $statement->rowCount()) {
            throw OrderNotFoundException::forId($orderId);
        }

        return $this->orderReadModelMapper->toObject($statement->fetchAssociative());
    }
}
