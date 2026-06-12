<?php

declare(strict_types=1);

namespace App\Shared\Domain\ValueObject;

use Webmozart\Assert\Assert;

final class Product
{
    private string $name;
    private Money $price;

    private function __construct(string $name, Money $price)
    {
        Assert::notWhitespaceOnly($name, 'Product name cannot contain whitespaces only.');
        Assert::notEmpty($name, 'Product name cannot be empty.');

        $this->name = $name;
        $this->price = $price;
    }

    public static function create(string $name, Money $price): self
    {
        return new self($name, $price);
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): Money
    {
        return $this->price;
    }
}
