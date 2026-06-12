<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Query;

use App\Shared\Domain\Query\Query;
use App\Shared\Domain\Query\QueryBusInterface;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;

class MessengerQueryBus implements QueryBusInterface
{
    use HandleTrait;

    private MessageBusInterface $messageBus; // for HandleTrait purposes

    public function __construct(
        #[Target('query.bus')]
        private readonly MessageBusInterface $queryBus
    ) {
        $this->messageBus = $queryBus;
    }

    public function execute(Query $query): mixed
    {
        return $this->handle($query);
    }
}
