<?php

declare(strict_types=1);

namespace App\Menu\UI\Rest;

use App\Menu\Application\Query\GetTableMenuQuery;
use App\Shared\Domain\Query\QueryBusInterface;
use App\Shared\Domain\ValueObject\TableId;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;

class CustomerMenuController extends AbstractController
{
    public function __construct(private readonly QueryBusInterface $queryBus) {
    }

    #[Route(
        path: '/menu/{tableId}',
        name: 'api_v1_table_menu_get',
        methods: ['GET']
    )]
    public function getTableMenuAction(string $tableId): Response
    {
        $menu = $this->queryBus->execute(
            new GetTableMenuQuery(TableId::create($tableId))
        );

        return new JsonResponse(
            $menu->toArray(),
            Response::HTTP_OK,
        );
    }
}
