<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\ReadModel\Repository;

use App\Shared\Application\ReadModel\RestaurantReadModel;
use App\Shared\Application\ReadModel\RestaurantReadModelRepositoryInterface;
use App\Shared\Domain\ValueObject\TableId;
use App\Shared\Infrastructure\ReadModel\Repository\Mapper\RestaurantReadModelMapper;
use Doctrine\DBAL\Connection;

readonly class MysqlRestaurantReadModelRepository implements RestaurantReadModelRepositoryInterface
{
    private const string RESTAURANT_TABLE_NAME = 'restaurant';
    private const string TABLE_TABLE_NAME = 'restaurant_table';

    public function __construct(
        private Connection $dbal,
        private RestaurantReadModelMapper $restaurantReadModelMapper,
    ) {
    }

    public function findForTableId(TableId $tableId): RestaurantReadModel
    {
        $queryBuilder = $this->dbal->createQueryBuilder();

        $queryBuilder
            ->select('r.id, r.name')
            ->from(self::RESTAURANT_TABLE_NAME, 'r')
            ->leftJoin('r', self::TABLE_TABLE_NAME, 't', 't.restaurant_id = r.id')
            ->where('t.id = :tableId')
            ->setParameter('tableId', $tableId->getValue());

        $statement = $queryBuilder->executeQuery();

        if (0 === $statement->rowCount()) {
            // TODO: better exception
            throw new \RuntimeException('Restaurant not found for the given TableId.');
        }

        return $this->restaurantReadModelMapper->toObject($statement->fetchAssociative());
    }
}
