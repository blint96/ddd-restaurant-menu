<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu;

use App\Payment\Domain\Payment;
use App\Payment\Domain\Provider\ProviderInterface;
use App\Payment\Domain\ValueObject\PaymentUrl;
use App\Payment\Domain\ValueObject\ProviderData;
use App\Payment\Domain\ValueObject\ProviderSubmitResponse;
use App\Payment\Domain\ValueObject\ProviderTransactionId;
use App\Payment\Infrastructure\Provider\Payu\Authorize\AuthorizeTokenService;
use App\Payment\Infrastructure\Provider\Payu\Client\Factory\ClientFactory;
use App\Payment\Infrastructure\Provider\Payu\Service\RequestFactoryService;
use App\Payment\Infrastructure\Provider\Payu\Service\StatusMapper;
use App\Payment\Infrastructure\Provider\Payu\Webhook\WebhookHandler;
use App\Shared\Domain\Command\Command;

readonly class PayuProvider implements ProviderInterface
{
    public function __construct(
        private CredentialsLoader $credentialsLoader,
        private ClientFactory $clientFactory,
        private RequestFactoryService $requestFactoryService,
        private AuthorizeTokenService $authorizeTokenService,
        private StatusMapper $statusMapper,
        private WebhookHandler $webhookHandler,
    ) {
    }

    public function submit(Payment $payment): ProviderSubmitResponse
    {
        $credentials = $this->credentialsLoader->load($payment->getConfigSetId());

        $createOrderResponse = $this->clientFactory->createCreateClient()->create(
            $this->authorizeTokenService->getToken($credentials),
            $this->requestFactoryService->getCreateOrderRequestFactory()->create(
                $credentials,
                $payment,
            ),
        );

        return ProviderSubmitResponse::create(
            ProviderTransactionId::create($createOrderResponse->getOrderId()),
            PaymentUrl::create($createOrderResponse->getRedirectUrl()),
        );
    }

    public function handleWebhook(Payment $payment, array $headers, string $content): Command
    {
        return $this->webhookHandler->handle($payment, $headers, $content);
    }

    public function getProviderData(Payment $payment): ProviderData
    {
        $credentials = $this->credentialsLoader->load();

        $orderResponse = $this->clientFactory->createOrderClient()->getOrderDetails(
            $this->authorizeTokenService->getToken($credentials),
            $this->requestFactoryService->getOrderDetailsRequestFactory()->create(
                $credentials,
                $payment->getProviderTransactionId()->getValue(),
            )
        );

        return ProviderData::create(
            $this->statusMapper->create($orderResponse->getStatus()),
        );
    }
}
