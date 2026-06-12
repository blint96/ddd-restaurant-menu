<?php

declare(strict_types=1);

namespace App\Order\UI\Rest;

use App\Order\Application\OrderService;
use App\Order\UI\Rest\Dto\CreateOrderDto;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;

readonly class CustomerOrderController
{
    public function __construct(private OrderService $orderService) {
    }

    #[Route(
        path: '/order/{orderId}/{clientToken}',
        name: 'api_v1_order_get',
        methods: ['GET']
    )]
    public function createPaymentAction(string $orderId, string $clientToken): Response {
        return new JsonResponse(
            $this->orderService->getOrderByIdAndClientToken($orderId, $clientToken),
            Response::HTTP_OK
        );
    }

    #[Route(
        path: '/order/{tableId}',
        name: 'api_v1_order_create',
        methods: ['POST']
    )]
    public function createOrderAction(
        string $tableId,
        #[MapRequestPayload] CreateOrderDto $payload,
    ): Response {
        $placedOrderDto = $this->orderService->placeOrder(
            $tableId,
            $payload->getItems(),
        );

        return new JsonResponse([
            'created_id' => $placedOrderDto->getOrderIdAsString(),
            'client_token' => $placedOrderDto->getClientTokenAsString(),
        ], Response::HTTP_CREATED);
    }
}
