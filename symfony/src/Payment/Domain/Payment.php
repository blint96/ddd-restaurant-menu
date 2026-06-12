<?php

declare(strict_types=1);

namespace App\Payment\Domain;

use App\Payment\Domain\Event\PaymentCompleted;
use App\Payment\Domain\Exception\InvalidPaymentStatusException;
use App\Payment\Domain\Exception\PaymentSpecificationNotSatisfiedException;
use App\Payment\Domain\Provider\ProviderInterface;
use App\Payment\Domain\Specification\PaymentCanBeCreatedSpecification;
use App\Payment\Domain\ValueObject\PaymentUrl;
use App\Payment\Domain\ValueObject\Provider;
use App\Payment\Domain\ValueObject\ProviderTransactionId;
use App\Payment\Domain\ValueObject\Status;
use App\Shared\Domain\AggregateRoot;
use App\Shared\Domain\ValueObject\ConfigSetId;
use App\Shared\Domain\ValueObject\Money;
use App\Shared\Domain\ValueObject\OrderId;
use App\Shared\Domain\ValueObject\PaymentId;
use DateTimeImmutable;

class Payment extends AggregateRoot
{
    protected function __construct(
        readonly PaymentId $paymentId,
        private readonly OrderId $orderId,
        private readonly ConfigSetId $configSetId,
        private readonly Provider $provider,
        private readonly Buyer $buyer,
        private Status $status,
        private Money $grandTotal,
        private readonly DateTimeImmutable $createdAt,
        private ?ProviderTransactionId $providerTransactionId,
        private ?PaymentUrl $redirectUrl,
        private ?PaymentUrl $backUrl,
    ) {
        parent::__construct($paymentId->getValue());
    }

    public static function create(
        PaymentCanBeCreatedSpecification $canBeCreatedSpecification,
        PaymentId $paymentId,
        OrderId $orderId,
        ConfigSetId $configSetId,
        Provider $provider,
        Buyer $buyer,
        Money $grandTotal,
        ?PaymentUrl $backUrl,
    ): self {
        if (!$canBeCreatedSpecification->isSatisfiedBy($orderId)) {
            throw PaymentSpecificationNotSatisfiedException::create(
                $paymentId,
                $orderId,
                $canBeCreatedSpecification,
            );
        }

        return new self(
            $paymentId,
            $orderId,
            $configSetId,
            $provider,
            $buyer,
            Status::new(),
            $grandTotal,
            new DateTimeImmutable(),
            null,
            null,
            $backUrl,
        );
    }

    public static function load(
        PaymentId $paymentId,
        OrderId $orderId,
        ConfigSetId $configSetId,
        Status $status,
        Money $grandTotal,
        Provider $provider,
        Buyer $buyer,
        DateTimeImmutable $createdAt,
        ?ProviderTransactionId $providerTransactionId,
        ?PaymentUrl $redirectUrl,
        ?PaymentUrl $backUrl,
    ): self {
        return new self(
            $paymentId,
            $orderId,
            $configSetId,
            $provider,
            $buyer,
            $status,
            $grandTotal,
            $createdAt,
            $providerTransactionId,
            $redirectUrl,
            $backUrl,
        );
    }

    public function markAsInProgress(): void
    {
        $this->status = Status::inProgress();
    }

    public function markAsPaid(): void
    {
        if ($this->status->isPaid()) {
            throw InvalidPaymentStatusException::createForStatus(
                $this->status,
                $this->paymentId,
            );
        }

        $this->status = Status::paid();
        $this->record(new PaymentCompleted(
            $this->paymentId,
            $this->orderId,
        ));
    }

    public function createRedirectUrl(ProviderInterface $provider): PaymentUrl
    {
        if (!$this->status->isNew()) {
            throw InvalidPaymentStatusException::createForStatus(
                $this->status,
                $this->paymentId,
            );
        }

        $providerSubmitResponse = $provider->submit($this);

        $this->redirectUrl = $providerSubmitResponse->getPaymentRedirectUrl();
        $this->providerTransactionId = $providerSubmitResponse->getProviderTransactionId();

        $this->markAsInProgress();

        // TODO: zareagowac na ten event i zapisać nowy stan
        // TODO: w ten sposób unikniemy podwójnego zapisu
        // $this->record();

        return $this->redirectUrl;
    }

    public function getPaymentId(): PaymentId
    {
        return $this->paymentId;
    }

    public function getProvider(): Provider
    {
        return $this->provider;
    }

    public function getOrderId(): OrderId
    {
        return $this->orderId;
    }

    public function getGrandTotal(): Money
    {
        return $this->grandTotal;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getStatus(): Status
    {
        return $this->status;
    }

    public function getRedirectUrl(): ?PaymentUrl
    {
        return $this->redirectUrl;
    }

    public function getBackUrl(): ?PaymentUrl
    {
        return $this->backUrl;
    }

    public function getProviderTransactionId(): ?ProviderTransactionId
    {
        return $this->providerTransactionId;
    }

    public function getBuyer(): Buyer
    {
        return $this->buyer;
    }

    public function getConfigSetId(): ConfigSetId
    {
        return $this->configSetId;
    }
}
