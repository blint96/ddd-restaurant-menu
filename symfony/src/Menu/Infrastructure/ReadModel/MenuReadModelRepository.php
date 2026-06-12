<?php

declare(strict_types=1);

namespace App\Menu\Infrastructure\ReadModel;

use App\Menu\Application\Exception\MenuNotFoundException;
use App\Menu\Application\ReadModel\CategoryReadModel;
use App\Menu\Application\ReadModel\MenuReadModel;
use App\Menu\Application\ReadModel\MenuReadModelRepositoryInterface;
use App\Menu\Application\ReadModel\ProductReadModel;
use App\Menu\Infrastructure\ReadModel\Mapper\CategoryReadModelMapper;
use App\Menu\Infrastructure\ReadModel\Mapper\MenuReadModelMapper;
use App\Menu\Infrastructure\ReadModel\Mapper\ProductReadModelMapper;
use App\Shared\Domain\ValueObject\CategoryId;
use App\Shared\Domain\ValueObject\MenuId;
use App\Shared\Domain\ValueObject\RestaurantId;
use Doctrine\DBAL\Connection;

class MenuReadModelRepository implements MenuReadModelRepositoryInterface
{
    private const string MENU_TABLE_NAME = 'menu';
    private const string CATEGORY_TABLE_NAME = 'category';
    private const string PRODUCT_TABLE_NAME = 'product';

    public function __construct(
        private readonly Connection $dbal,
        private readonly MenuReadModelMapper $menuReadModelMapper,
        private readonly CategoryReadModelMapper $categoryReadModelMapper,
        private readonly ProductReadModelMapper $productReadModelMapper,
    ) {
    }

    // TODO: MVP returns only first menu
    public function getMenuForRestaurant(RestaurantId $restaurantId): MenuReadModel
    {
        $queryBuilder = $this->dbal->createQueryBuilder();
        $queryBuilder
            ->select('m.*')
            ->from(self::MENU_TABLE_NAME, 'm')
            ->where('m.restaurant_id = :restaurantId')
            ->setParameter('restaurantId', $restaurantId->getValue());

        $statement = $queryBuilder->executeQuery();

        if (0 === $statement->rowCount()) {
            throw MenuNotFoundException::forRestaurantId($restaurantId);
        }

        $menuReadModelData = $statement->fetchAssociative();

        return $this->menuReadModelMapper->toObject(
            $menuReadModelData,
            $this->getMenuCategories(MenuId::create($menuReadModelData['id']))
        );
    }

    /** @return CategoryReadModel[] */
    private function getMenuCategories(MenuId $menuId): array
    {
        $queryBuilder = $this->dbal->createQueryBuilder();
        $queryBuilder
            ->select('c.*')
            ->from(self::CATEGORY_TABLE_NAME, 'c')
            ->where('c.menu_id = :menuId')
            ->setParameter('menuId', $menuId->getValue());

        $statement = $queryBuilder->executeQuery();

        return array_map(
            fn (array $category) => $this->categoryReadModelMapper->toObject(
                $category,
                $this->getCategoryProducts(CategoryId::create($category['id'])),
            )->toArray(),
            $statement->fetchAllAssociative(),
        );
    }

    /** @return ProductReadModel[] */
    private function getCategoryProducts(CategoryId $categoryId): array
    {
        $queryBuilder = $this->dbal->createQueryBuilder();
        $queryBuilder
            ->select('p.*')
            ->from(self::PRODUCT_TABLE_NAME, 'p')
            ->where('p.category_id = :categoryId')
            ->setParameter('categoryId', $categoryId->getValue());

        $statement = $queryBuilder->executeQuery();

        return array_map(
            fn (array $product) => $this->productReadModelMapper->toObject($product)->toArray(),
            $statement->fetchAllAssociative(),
        );
    }
}
