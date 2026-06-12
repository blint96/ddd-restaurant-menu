<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu\Service;

use App\Payment\Domain\ValueObject\Status;

readonly class StatusMapper
{
    private const string PENDING = 'PENDING';
    private const string WAITING_FOR_CONFIRMATION = 'WAITING_FOR_CONFIRMATION';
    private const string COMPLETED = 'COMPLETED';
    private const string CANCELED = 'CANCELED';

    public function create(string $payuStatus): Status
    {
        return match($payuStatus) {
            self::CANCELED => Status::canceled(),
            self::COMPLETED => Status::paid(),
            self::WAITING_FOR_CONFIRMATION, self::PENDING => Status::inProgress(),
            default => Status::new(),
        };
    }
}
