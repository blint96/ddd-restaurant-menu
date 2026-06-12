<?php

declare(strict_types=1);

namespace App\Order\Domain\Service\Factory;

use App\Order\Domain\OrderItemsCollection;
use App\Order\Domain\Repository\ProductRepositoryInterface;
use App\Order\Domain\ValueObject\Item;
use App\Order\Domain\ValueObject\Quantity;
use App\Shared\Domain\IdGeneratorInterface;
use App\Shared\Domain\ValueObject\ItemId;
use App\Shared\Domain\ValueObject\ProductId;
use App\Shared\Domain\ValueObject\TableId;

readonly class OrderItemsCollectionFactory
{
    public function __construct(
        private IdGeneratorInterface $idGenerator,
        private ProductRepositoryInterface $productRepository,
    ) {
    }

    public function create(TableId $tableId, array $itemsArray): OrderItemsCollection
    {
        $products = $this->productRepository->getProductsForTableId($tableId);

        $items = array_map(function (array $data) use ($products) {
            $productId = ProductId::create($data['id']);

            return Item::create(
                ItemId::create($this->idGenerator->generate()),
                $productId,
                $products->getByProductId($productId)->getUnitPrice(),
                Quantity::create($data['quantity']),
            );
        }, $itemsArray);

        return OrderItemsCollection::fromArray($items);
    }
}
