<?php

declare(strict_types=1);

namespace App\Payment\Application\Command\Handler;

use App\Payment\Application\Command\CreatePaymentCommand;
use App\Payment\Application\Exception\InvalidOrderClientTokenException;
use App\Payment\Application\ReadModel\OrderReadModelRepositoryInterface;
use App\Payment\Domain\Buyer;
use App\Payment\Domain\Payment;
use App\Payment\Domain\PaymentRepositoryInterface;
use App\Payment\Domain\Provider\ProviderFactoryInterface;
use App\Payment\Domain\Specification\PaymentCanBeCreatedSpecification;
use App\Payment\Domain\ValueObject\Email;
use App\Payment\Domain\ValueObject\PaymentUrl;
use App\Payment\Domain\ValueObject\Provider;
use App\Shared\Domain\IdGeneratorInterface;
use App\Shared\Domain\ValueObject\BuyerId;
use App\Shared\Domain\ValueObject\ClientToken;
use App\Shared\Domain\ValueObject\ConfigSetId;
use App\Shared\Domain\ValueObject\Money;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class CreatePaymentCommandHandler
{
    public function __construct(
        private PaymentCanBeCreatedSpecification $paymentCanBeCreatedSpecification,
        private OrderReadModelRepositoryInterface $orderReadModelRepository,
        private PaymentRepositoryInterface $paymentRepository,
        private ProviderFactoryInterface $providerFactory,
        private IdGeneratorInterface $idGenerator,
    ) {
    }

    public function __invoke(CreatePaymentCommand $command): void
    {
        $orderReadModel = $this->orderReadModelRepository->getOrderById($command->getOrderId());
        $orderClientToken = ClientToken::create($orderReadModel->getClientToken());

        if (!$command->getClientToken()->equals($orderClientToken)) {
            throw InvalidOrderClientTokenException::create(
                $command->getOrderId(),
                $command->getClientToken(),
            );
        }

        // TODO: sprawdzenie czy ten order nie ma już opłaconego zamówienia czasem ...

        $payment = Payment::create(
            $this->paymentCanBeCreatedSpecification,
            $command->getPaymentId(),
            $command->getOrderId(),
            ConfigSetId::create($orderReadModel->getConfigSetId()),
            Provider::create($command->getProviderName()),
            Buyer::create(
                BuyerId::create($this->idGenerator->generate()),
                Email::create($command->getBuyer()['email']),
            ),
            Money::createFromCents($orderReadModel->getGrandTotal()),
            $command->getBackUrl() ? PaymentUrl::create($command->getBackUrl()) : null,
        );

        $this->paymentRepository->persist($payment);

        $payment->createRedirectUrl($this->providerFactory->provide($payment->getProvider()->getValue()));

        $this->paymentRepository->persist($payment);
    }
}
