<?php

declare(strict_types=1);

namespace App\Order\Infrastructure\Repository\Mapper;

use App\Order\Domain\ValueObject\Item;
use App\Order\Domain\ValueObject\Quantity;
use App\Shared\Domain\ValueObject\ItemId;
use App\Shared\Domain\ValueObject\Money;
use App\Shared\Domain\ValueObject\OrderId;
use App\Shared\Domain\ValueObject\ProductId;

readonly class ItemMapper
{
    public function toObject(array $data): Item
    {
        return Item::create(
            ItemId::create($data['id']),
            ProductId::create($data['product_id']),
            Money::createFromCents((int) $data['unit_price']),
            Quantity::create((int) $data['quantity']),
        );
    }

    public function toArray(OrderId $orderId, Item $item): array
    {
        return [
            'id' => $item->getItemId()->getValue(),
            'order_id' => $orderId->getValue(),
            'product_id' => $item->getProductId()->getValue(),
            'quantity' => $item->getQuantity()->getValue(),
            'unit_price' => $item->getUnitPrice()->getCents(),
        ];
    }
}
