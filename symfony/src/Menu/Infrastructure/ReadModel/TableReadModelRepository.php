<?php

declare(strict_types=1);

namespace App\Menu\Infrastructure\ReadModel;

use App\Menu\Application\Exception\TableNotFoundException;
use App\Menu\Application\ReadModel\TableReadModel;
use App\Menu\Application\ReadModel\TableReadModelRepositoryInterface;
use App\Menu\Infrastructure\ReadModel\Mapper\TableReadModelMapper;
use App\Shared\Domain\ValueObject\TableId;
use Doctrine\DBAL\Connection;

class TableReadModelRepository implements TableReadModelRepositoryInterface
{
    private const string RESTAURANT_TABLE_TABLE_NAME = 'restaurant_table';

    public function __construct(
        private readonly Connection $dbal,
        private readonly TableReadModelMapper $tableReadModelMapper,
    ) {
    }

    public function getTableForId(TableId $tableId): TableReadModel
    {
        $queryBuilder = $this->dbal->createQueryBuilder();
        $queryBuilder
            ->select('t.*')
            ->from(self::RESTAURANT_TABLE_TABLE_NAME, 't')
            ->where('t.id = :tableId')
            ->setParameter('tableId', $tableId->getValue());

        $statement = $queryBuilder->executeQuery();

        if (0 === $statement->rowCount()) {
            throw TableNotFoundException::forId($tableId);
        }

        return $this->tableReadModelMapper->toObject($statement->fetchAssociative());
    }
}
