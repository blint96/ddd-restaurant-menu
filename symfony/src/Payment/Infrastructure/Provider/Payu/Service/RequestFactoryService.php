<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu\Service;

use App\Payment\Infrastructure\Provider\Payu\Request\Factory\AuthorizeRequestFactory;
use App\Payment\Infrastructure\Provider\Payu\Request\Factory\CreateOrderRequestFactory;
use App\Payment\Infrastructure\Provider\Payu\Request\Factory\OrderDetailsRequestFactory;

readonly class RequestFactoryService
{
    public function __construct(
        private AuthorizeRequestFactory $authorizeRequestFactory,
        private CreateOrderRequestFactory $createOrderRequestFactory,
        private OrderDetailsRequestFactory $orderDetailsRequestFactory,
    ) {
    }

    public function getAuthorizeRequestFactory(): AuthorizeRequestFactory
    {
        return $this->authorizeRequestFactory;
    }

    public function getCreateOrderRequestFactory(): CreateOrderRequestFactory
    {
        return $this->createOrderRequestFactory;
    }

    public function getOrderDetailsRequestFactory(): OrderDetailsRequestFactory
    {
        return $this->orderDetailsRequestFactory;
    }
}
