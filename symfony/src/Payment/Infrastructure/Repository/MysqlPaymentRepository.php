<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Repository;

use App\Payment\Domain\Buyer;
use App\Payment\Domain\Exception\BuyerNotFoundException;
use App\Payment\Domain\Exception\PaymentNotFoundException;
use App\Payment\Domain\Payment;
use App\Payment\Domain\PaymentRepositoryInterface;
use App\Payment\Infrastructure\Repository\Mapper\BuyerMapper;
use App\Payment\Infrastructure\Repository\Mapper\PaymentMapper;
use App\Shared\Domain\ValueObject\PaymentId;
use Doctrine\DBAL\Connection;
use Throwable;

readonly class MysqlPaymentRepository implements PaymentRepositoryInterface
{
    private const string PAYMENT_TABLE_NAME = 'payment';
    private const string PAYER_TABLE_NAME = 'payer';

    public function __construct(
        private Connection $dbal,
        private PaymentMapper $paymentMapper,
        private BuyerMapper $buyerMapper,
    ) {
    }

    public function getById(PaymentId $paymentId): Payment
    {
        $queryBuilder = $this->dbal->createQueryBuilder();
        $queryBuilder
            ->select('p.*')
            ->from(self::PAYMENT_TABLE_NAME, 'p')
            ->where('p.id = :paymentId')
            ->setParameter('paymentId', $paymentId->getValue());

        $statement = $queryBuilder->executeQuery();

        if (0 === $statement->rowCount()) {
            throw PaymentNotFoundException::create($paymentId);
        }

        return $this->paymentMapper->toObject(
            $statement->fetchAssociative(),
            $this->getBuyerForPayment($paymentId),
        );
    }

    public function persist(Payment $payment): void
    {
        if ($this->exists($payment->getPaymentId())) {
            $this->update($payment);
        } else {
            $this->insert($payment);
        }
    }

    private function exists(PaymentId $paymentId): bool
    {
        $queryBuilder = $this->dbal->createQueryBuilder();

        $queryBuilder
            ->select('o.id')
            ->from(self::PAYMENT_TABLE_NAME, 'o')
            ->where('o.id = :paymentId')
            ->setParameter('paymentId', $paymentId->getValue());

        return 0 !== $queryBuilder->executeQuery()->rowCount();
    }

    private function insert(Payment $payment): void
    {
        $this->dbal->beginTransaction();

        try {
            $this->dbal->insert(
                self::PAYMENT_TABLE_NAME,
                $this->paymentMapper->toArray($payment),
            );

            $this->dbal->insert(
                self::PAYER_TABLE_NAME,
                $this->buyerMapper->toArray($payment->getBuyer(), $payment->getPaymentId()),
            );

            $this->dbal->commit();
        } catch (Throwable $exception) {
            $this->dbal->rollBack();

            throw $exception;
        }
    }

    private function update(Payment $payment): void
    {
        $this->dbal->beginTransaction();

        try {
            $this->dbal->update(
                self::PAYMENT_TABLE_NAME,
                $this->paymentMapper->toArray($payment),
                ['id' => $payment->getId()]
            );

            $this->dbal->update(
                self::PAYER_TABLE_NAME,
                $this->buyerMapper->toArray(
                    $payment->getBuyer(),
                    $payment->getPaymentId(),
                ),
                ['id' => $payment->getBuyer()->getBuyerId()->getValue()]
            );

            $this->dbal->commit();
        } catch (Throwable $exception) {
            $this->dbal->rollBack();

            throw $exception;
        }
    }

    private function getBuyerForPayment(PaymentId $paymentId): Buyer
    {
        $queryBuilder = $this->dbal->createQueryBuilder();
        $queryBuilder
            ->select('p.*')
            ->from(self::PAYER_TABLE_NAME, 'p')
            ->where('p.payment_id = :paymentId')
            ->setParameter('paymentId', $paymentId->getValue());

        $statement = $queryBuilder->executeQuery();

        if (0 === $statement->rowCount()) {
            throw BuyerNotFoundException::create($paymentId);
        }

        return $this->buyerMapper->toObject($statement->fetchAssociative());
    }
}
