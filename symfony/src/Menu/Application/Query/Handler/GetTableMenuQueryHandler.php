<?php

declare(strict_types=1);

namespace App\Menu\Application\Query\Handler;

use App\Menu\Application\Query\GetTableMenuQuery;
use App\Menu\Application\ReadModel\MenuReadModelRepositoryInterface;
use App\Menu\Application\ReadModel\TableReadModelRepositoryInterface;
use App\Shared\Domain\ValueObject\RestaurantId;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class GetTableMenuQueryHandler
{
    public function __construct(
        private readonly TableReadModelRepositoryInterface $tableReadModelRepository,
        private readonly MenuReadModelRepositoryInterface $menuReadModelRepository
    ) {
    }

    public function __invoke(GetTableMenuQuery $query): mixed
    {
        $table = $this->tableReadModelRepository->getTableForId($query->getTableId());

        return $this->menuReadModelRepository->getMenuForRestaurant(
            RestaurantId::create($table->getRestaurantId())
        );
    }
}
