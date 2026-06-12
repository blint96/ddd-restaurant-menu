<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu\Webhook;

use App\Payment\Infrastructure\Provider\Payu\Credentials;
use App\Payment\Infrastructure\Provider\Payu\Exception\InvalidSignatureException;

readonly class SignatureValidator
{
    public function validate(Credentials $credentials, string $receivedSignature, string $payload): void
    {
        $expectedSignature = md5(sprintf(
            '%s%s',
            $payload,
            $credentials->getSecondKey(),
        ));

        if ($expectedSignature !== $receivedSignature) {
            throw InvalidSignatureException::create();
        }
    }
}
