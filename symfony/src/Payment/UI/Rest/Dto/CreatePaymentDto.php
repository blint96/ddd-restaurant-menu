<?php

declare(strict_types=1);

namespace App\Payment\UI\Rest\Dto;

use App\Order\UI\Rest\Dto\CreateOrderDto\Item;
use App\Payment\UI\Rest\Dto\CreatePaymentDto\Buyer;
use Symfony\Component\Serializer\Attribute\SerializedName;
use Symfony\Component\Validator\Constraints as Assert;

readonly class CreatePaymentDto
{
    public function __construct(
        #[Assert\NotNull]
        #[Assert\Type(Buyer::class)]
        #[Assert\Valid]
        public Buyer $buyer,

        #[SerializedName('back_url')]
        #[Assert\Url(requireTld: false)]
        public ?string $backUrl = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'buyer' => $this->buyer->toArray(),
            'back_url' => $this->backUrl,
        ];
    }

    public function getBackUrl(): ?string
    {
        return $this->backUrl;
    }

    public function getBuyerAsArray(): array
    {
        return $this->buyer->toArray();
    }
}
