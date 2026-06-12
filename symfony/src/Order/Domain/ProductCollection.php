<?php

declare(strict_types=1);

namespace App\Order\Domain;

use App\Order\Domain\ValueObject\Product;
use App\Shared\Domain\ValueObject\ProductId;
use Webmozart\Assert\Assert;

readonly class ProductCollection
{
    /** @var Product[] */
    private array $products;

    private function __construct(array $products)
    {
        Assert::allIsInstanceOf($products, Product::class);

        $this->products = $products;
    }

    public static function fromArray(array $products): self
    {
        return new self($products);
    }

    public function getByProductId(ProductId $productId): Product
    {
        foreach ($this->products as $product) {
            if ($product->getProductId()->equals($productId)) {
                return $product;
            }
        }

        // TODO: better exception
        throw new \DomainException("Product with id {$productId->getValue()} not found");
    }
}
