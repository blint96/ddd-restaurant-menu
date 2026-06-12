<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu\Webhook\Factory;

use App\Payment\Application\Command\IgnoreCommand;
use App\Payment\Application\Command\MarkPaymentAsPaidCommand;
use App\Payment\Domain\Payment;
use App\Shared\Domain\Command\Command;

readonly class WebhookCommandFactory
{
    private const string PAYMENT_STATUS_COMPLETED = 'COMPLETED';

    public function create(Payment $payment, array $body): Command
    {
        if (isset($body['order']) && isset($body['order']['status']) && $body['order']['status'] === self::PAYMENT_STATUS_COMPLETED) {
            return new MarkPaymentAsPaidCommand($payment->getPaymentId());
        }

        return new IgnoreCommand();
    }
}
