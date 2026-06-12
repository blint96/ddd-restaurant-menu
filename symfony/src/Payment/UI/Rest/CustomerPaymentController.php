<?php

declare(strict_types=1);

namespace App\Payment\UI\Rest;

use App\Payment\Application\Command\CreatePaymentCommand;
use App\Payment\Application\Command\SyncPaymentStatusWithProviderCommand;
use App\Payment\Application\Query\GetPaymentReadModelQuery;
use App\Payment\Application\Query\GetPaymentRedirectUrlQuery;
use App\Payment\Application\ReadModel\PaymentReadModel;
use App\Payment\Application\Service\WebhookHandlerService;
use App\Payment\Domain\ValueObject\PaymentUrl;
use App\Payment\UI\Rest\Dto\CreatePaymentDto;
use App\Shared\Domain\Command\CommandBusInterface;
use App\Shared\Domain\IdGeneratorInterface;
use App\Shared\Domain\Query\QueryBusInterface;
use App\Shared\Domain\ValueObject\ClientToken;
use App\Shared\Domain\ValueObject\OrderId;
use App\Shared\Domain\ValueObject\PaymentId;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Messenger\Exception\HandlerFailedException;
use Symfony\Component\Routing\Attribute\Route;

readonly class CustomerPaymentController
{
    public function __construct(
        private CommandBusInterface $commandBus,
        private QueryBusInterface $queryBus,
        private IdGeneratorInterface $idGenerator,
        private LoggerInterface $logger,
        private WebhookHandlerService $webhookHandlerService,
    ) {
    }

    #[Route(
        path: '/payment/{paymentId}/webhook',
        name: 'api_v1_payment_webhook',
        methods: ['POST', 'GET']
    )]
    public function notifyPaymentAction(string $paymentId, Request $request): Response
    {
        $command = $this->webhookHandlerService->handle(
            $paymentId,
            $request->headers->all(),
            $request->getContent(),
        );

        $this->commandBus->dispatch($command);

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }

    #[Route(
        path: '/payment/{orderId}/{clientToken}',
        name: 'api_v1_payment_create',
        methods: ['POST']
    )]
    public function createPaymentAction(
        string $orderId,
        string $clientToken,
        #[MapRequestPayload] CreatePaymentDto $payload,
    ): Response {
        $newPaymentId = PaymentId::create($this->idGenerator->generate());

        $this->commandBus->dispatch(
            new CreatePaymentCommand(
                $newPaymentId,
                OrderId::create($orderId),
                ClientToken::create($clientToken),
                'payu',
                $payload->getBuyerAsArray(),
                $payload->getBackUrl(),
            )
        );

        /** @var PaymentUrl $redirectUrl */
        $redirectUrl = $this->queryBus->execute(new GetPaymentRedirectUrlQuery($newPaymentId));

        return new JsonResponse([
            'redirect_url' => $redirectUrl->getValue(),
        ], Response::HTTP_CREATED);
    }

    #[Route(
        path: '/payment/{paymentId}/callback',
        name: 'api_v1_payment_callback',
        methods: ['POST', 'GET']
    )]
    public function callbackPaymentAction(string $paymentId): Response
    {
        $paymentId = PaymentId::create($paymentId);

        /** @var PaymentReadModel $paymentReadModel */
        $paymentReadModel = $this->queryBus->execute(new GetPaymentReadModelQuery($paymentId));

        try {
            $this->commandBus->execute(new SyncPaymentStatusWithProviderCommand($paymentId));

            if ($paymentReadModel->getStatus()->isCanceled()) {
                // todo: error page
            }
        } catch (HandlerFailedException $exception) {
            $this->logger->info(sprintf(
                'Syncing payment with provider status error: %s',
                $exception->getMessage(),
            ));
        }

        return new RedirectResponse(
            $paymentReadModel->getPaymentBackUrl()->getValue()
        );
    }
}
