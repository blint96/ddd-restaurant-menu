<?php

declare(strict_types=1);

namespace App\Order\Application\Command\Handler;

use App\Order\Application\Command\PlaceOrderCommand;
use App\Order\Domain\Order;
use App\Order\Domain\Repository\OrderRepositoryInterface;
use App\Order\Domain\Service\Factory\OrderItemsCollectionFactory;
use App\Shared\Application\ConfigResolver;
use App\Shared\Application\ReadModel\RestaurantReadModelRepositoryInterface;
use App\Shared\Domain\Config\ConfigSet;
use App\Shared\Domain\ValueObject\ConfigSetId;
use App\Shared\Domain\ValueObject\TableId;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class PlaceOrderCommandHandler
{
    public function __construct(
        private OrderItemsCollectionFactory $orderItemsCollectionFactory,
        private OrderRepositoryInterface $orderRepository,
        private RestaurantReadModelRepositoryInterface $restaurantReadModelRepository,
        private ConfigResolver $configResolver,
    ) {
    }

    public function __invoke(PlaceOrderCommand $command): void
    {
        // todo: moze sprawdzenie czy juz czasem nie istnieje?

        $order = Order::create(
            $command->getOrderId(),
            $this->resolveConfigSetId($command->getTableId()),
            $command->getTableId(),
            $this->orderItemsCollectionFactory->create(
                $command->getTableId(),
                $command->getItems(),
            ),
            $command->getClientToken(),
        );

        // todo: pull events ?

        $this->orderRepository->persist($order);
    }

    private function resolveConfigSetId(TableId $tableId): ConfigSetId
    {
        $restaurantReadModel = $this->restaurantReadModelRepository->findForTableId($tableId);

        return $this->configResolver->resolveCurrentConfigSetId($restaurantReadModel->getId());
    }
}
