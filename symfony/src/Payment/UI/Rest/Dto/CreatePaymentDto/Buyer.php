<?php

declare(strict_types=1);

namespace App\Payment\UI\Rest\Dto\CreatePaymentDto;

use Symfony\Component\Validator\Constraints as Assert;

readonly class Buyer
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Email]
        public string $email,
    ) {
    }

    public function toArray(): array
    {
        return [
            'email' => $this->email,
        ];
    }
}
