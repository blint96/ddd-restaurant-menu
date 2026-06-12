<?php

declare(strict_types=1);

namespace App\Payment\Domain\Provider;

use App\Payment\Domain\Payment;
use App\Payment\Domain\ValueObject\ProviderData;
use App\Payment\Domain\ValueObject\ProviderSubmitResponse;
use App\Shared\Domain\Command\Command;

interface ProviderInterface
{
    public function submit(Payment $payment): ProviderSubmitResponse;

    public function getProviderData(Payment $payment): ProviderData;

    public function handleWebhook(Payment $payment, array $headers, string $content): Command;
}
