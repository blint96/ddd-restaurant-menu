<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu\Exception;

use RuntimeException;

class InvalidSignatureException extends RuntimeException
{
    public static function create(): self
    {
        return new self('Invalid signature');
    }
}
