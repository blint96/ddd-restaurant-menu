<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\ReadModel;

use App\Payment\Application\Exception\PaymentNotFoundException;
use App\Payment\Application\ReadModel\PaymentReadModel;
use App\Payment\Application\ReadModel\PaymentReadModelRepositoryInterface;
use App\Payment\Infrastructure\ReadModel\Mapper\PaymentReadModelMapper;
use App\Shared\Domain\ValueObject\PaymentId;
use Doctrine\DBAL\Connection;

readonly class MysqlPaymentReadModelRepository implements PaymentReadModelRepositoryInterface
{
    private const string PAYMENT_TABLE_NAME = 'payment';

    public function __construct(
        private Connection $dbal,
        private PaymentReadModelMapper $paymentReadModelMapper,
    ) {
    }

    public function getById(PaymentId $paymentId): PaymentReadModel
    {
        $queryBuilder = $this->dbal->createQueryBuilder();
        $queryBuilder
            ->select('p.id, p.status, p.grand_total, p.redirect_url, p.back_url')
            ->from(self::PAYMENT_TABLE_NAME, 'p')
            ->where('p.id = :paymentId')
            ->setParameter('paymentId', $paymentId->getValue());

        $statement = $queryBuilder->executeQuery();

        if (0 === $statement->rowCount()) {
            throw PaymentNotFoundException::forId($paymentId);
        }

        return $this->paymentReadModelMapper->toObject(
            $statement->fetchAssociative(),
        );
    }
}
