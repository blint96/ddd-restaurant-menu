<?php

declare(strict_types=1);

namespace App\Payment\Application\Query\Handler;

use App\Payment\Application\Query\GetPaymentRedirectUrlQuery;
use App\Payment\Application\ReadModel\PaymentReadModelRepositoryInterface;
use App\Payment\Domain\ValueObject\PaymentUrl;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class GetPaymentRedirectUrlQueryHandler
{
    public function __construct(private PaymentReadModelRepositoryInterface $paymentRepository) {
    }

    public function __invoke(GetPaymentRedirectUrlQuery $query): PaymentUrl
    {
        $payment = $this->paymentRepository->getById($query->getPaymentId());

        return $payment->getPaymentRedirectUrl();
    }
}
