<?php

declare(strict_types=1);

namespace App\Payment\Application\Query\Handler;

use App\Payment\Application\Query\GetPaymentReadModelQuery;
use App\Payment\Application\ReadModel\PaymentReadModel;
use App\Payment\Application\ReadModel\PaymentReadModelRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class GetPaymentReadModelQueryHandler
{
    public function __construct(private PaymentReadModelRepositoryInterface $paymentRepository) {
    }

    public function __invoke(GetPaymentReadModelQuery $query): PaymentReadModel
    {
        return $this->paymentRepository->getById($query->getPaymentId());
    }
}
