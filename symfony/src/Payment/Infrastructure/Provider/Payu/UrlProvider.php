<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu;

use App\Shared\Domain\ValueObject\PaymentId;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

readonly class UrlProvider
{
    public function __construct(
        private UrlGeneratorInterface $router,
        #[Autowire('%env(PUBLIC_URI)%')]
        private string $publicUri,
    ) {
    }

    public function getNotifyUrl(PaymentId $paymentId): string
    {
        // return 'https://webhook.site/e2c5f680-c675-42cb-b350-de4c0f30bfac?' . $paymentId->getValue();
        // todo: override for local by parameter or something

        return sprintf(
            '%s/api/v1/payment/%s/webhook',
            $this->publicUri,
            $paymentId->getValue(),
        );
    }

    public function getCallbackUrl(PaymentId $paymentId): string
    {
        return $this->router->generate(
            'api_v1_payment_callback',
            [
                'paymentId' => $paymentId->getValue()
            ],
            UrlGeneratorInterface::ABSOLUTE_URL,
        );
    }
}
