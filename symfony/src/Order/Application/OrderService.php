<?php

declare(strict_types=1);

namespace App\Order\Application;

use App\Order\Application\Command\PlaceOrderCommand;
use App\Order\Application\Dto\PlacedOrderDto;
use App\Order\Application\Exception\InvalidOrderClientTokenException;
use App\Order\Application\ReadModel\OrderReadModelRepositoryInterface;
use App\Order\Domain\Service\ClientTokenGeneratorInterface;
use App\Shared\Domain\Command\CommandBusInterface;
use App\Shared\Domain\IdGeneratorInterface;
use App\Shared\Domain\ValueObject\ClientToken;
use App\Shared\Domain\ValueObject\OrderId;
use App\Shared\Domain\ValueObject\TableId;

readonly class OrderService
{
    public function __construct(
        private IdGeneratorInterface $idGenerator,
        private CommandBusInterface $commandBus,
        private ClientTokenGeneratorInterface $clientTokenGenerator,
        private OrderReadModelRepositoryInterface $orderReadModelRepository,
    ) {
    }

    public function getOrderByIdAndClientToken(string $orderId, string $clientToken): array
    {
        $orderReadModel = $this->orderReadModelRepository->getById(OrderId::create($orderId));

        if ($orderReadModel->getClientToken() !== $clientToken) {
            throw InvalidOrderClientTokenException::create(
                OrderId::create($orderId),
                ClientToken::create($clientToken),
            );
        }

        return $orderReadModel->toArray();
    }

    public function placeOrder(string $tableId, array $items): PlacedOrderDto
    {
        $command = new PlaceOrderCommand(
            OrderId::create($this->idGenerator->generate()),
            TableId::create($tableId),
            $this->clientTokenGenerator->generate(),
            $items,
        );

        $this->commandBus->dispatch($command);

        return new PlacedOrderDto(
            $command->getOrderId(),
            $command->getClientToken(),
        );
    }
}
