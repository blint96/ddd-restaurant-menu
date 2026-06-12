<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\ReadModel;

use App\Payment\Application\Exception\OrderNotFoundException;
use App\Payment\Application\ReadModel\OrderReadModel;
use App\Payment\Application\ReadModel\OrderReadModelRepositoryInterface;
use App\Payment\Infrastructure\ReadModel\Mapper\OrderReadModelMapper;
use App\Shared\Domain\ValueObject\OrderId;
use Doctrine\DBAL\Connection;

readonly class MysqlOrderReadModelRepository implements OrderReadModelRepositoryInterface
{
    private const string ORDER_TABLE_NAME = '`order`';

    public function __construct(
        private Connection $dbal,
        private OrderReadModelMapper $orderReadModelMapper,
    ) {
    }

    public function getOrderById(OrderId $orderId): OrderReadModel
    {
        $queryBuilder = $this->dbal->createQueryBuilder();

        $queryBuilder
            ->select('o.id, o.status, o.grand_total, o.client_token, o.config_set_id')
            ->from(self::ORDER_TABLE_NAME, 'o')
            ->where('o.id = :orderId')
            ->setParameter('orderId', $orderId->getValue());

        $statement = $queryBuilder->executeQuery();

        if (0 === $statement->rowCount()) {
            throw OrderNotFoundException::forId($orderId);
        }

        return $this->orderReadModelMapper->toObject($statement->fetchAssociative());
    }
}
