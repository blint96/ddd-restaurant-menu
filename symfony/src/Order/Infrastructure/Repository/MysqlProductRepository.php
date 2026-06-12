<?php

declare(strict_types=1);

namespace App\Order\Infrastructure\Repository;

use App\Order\Domain\ProductCollection;
use App\Order\Domain\Repository\ProductRepositoryInterface;
use App\Order\Infrastructure\Repository\Mapper\ProductMapper;
use App\Shared\Domain\ValueObject\MenuId;
use App\Shared\Domain\ValueObject\TableId;
use Doctrine\DBAL\Connection;

readonly class MysqlProductRepository implements ProductRepositoryInterface
{
    private const string PRODUCT_TABLE_NAME = 'product';
    private const string CATEGORY_TABLE_NAME = 'category';

    public function __construct(
        private Connection $dbal,
        private ProductMapper $productMapper,
    ) {
    }

    public function getProductsForTableId(TableId $tableId): ProductCollection
    {
        $menuId = $this->getFirstMenuIdForTableId($tableId);
        $queryBuilder = $this->dbal->createQueryBuilder();

        $queryBuilder
            ->select('p.id, p.price')
            ->from(self::PRODUCT_TABLE_NAME, 'p')
            ->leftJoin('p', self::CATEGORY_TABLE_NAME, 'c', 'c.id = p.category_id')
            ->where('c.menu_id = :menuId')
            ->setParameter('menuId', $menuId->getValue());

        $statement = $queryBuilder->executeQuery();

        return ProductCollection::fromArray(array_map(
            fn ($item) => $this->productMapper->toObject($item),
            $statement->fetchAllAssociative(),
        ));
    }

    // TODO: for MVP purpose
    private function getFirstMenuIdForTableId(TableId $tableId): MenuId
    {
        $sql = <<<SQL
            SELECT m.id FROM menu m
            LEFT JOIN restaurant r ON r.id = m.restaurant_id
            LEFT JOIN restaurant_table rt ON rt.restaurant_id = r.id
            WHERE rt.id = :tableId
            LIMIT 1
        SQL;

        $result = $this->dbal->fetchOne($sql, ['tableId' => $tableId->getValue()]);

        if (!$result) {
            // TODO: better error
            throw new \RuntimeException('Could not find menu for table ' . $tableId->getValue());
        }

        return MenuId::create((string) $result);
    }
}
