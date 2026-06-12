<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\ReadModel\Mapper;

use App\Payment\Application\ReadModel\OrderReadModel;

readonly class OrderReadModelMapper
{
    public function toObject(array $data): OrderReadModel
    {
        return new OrderReadModel(
            $data['id'],
            $data['status'],
            $data['client_token'],
            (int) $data['config_set_id'],
            $data['grand_total'],
        );
    }
}
