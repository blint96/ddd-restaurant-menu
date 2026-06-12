<?php

declare(strict_types=1);

namespace App\Order\Infrastructure\ReadModel\Repository\Mapper;

use App\Order\Application\ReadModel\OrderReadModel;

readonly class OrderReadModelMapper
{
    public function toObject(array $data): OrderReadModel
    {
        return new OrderReadModel(
            $data['id'],
            $data['status'],
            $data['client_token'],
            $data['grand_total'],
            $data['number_of_payments'],
            [],
        );
    }
}
