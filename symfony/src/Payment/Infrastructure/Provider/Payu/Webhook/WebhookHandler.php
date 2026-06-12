<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu\Webhook;

use App\Payment\Application\Command\IgnoreCommand;
use App\Payment\Domain\Payment;
use App\Payment\Infrastructure\Provider\Payu\CredentialsLoader;
use App\Payment\Infrastructure\Provider\Payu\Exception\MissingSignatureException;
use App\Payment\Infrastructure\Provider\Payu\Webhook\Factory\WebhookCommandFactory;
use App\Shared\Domain\Command\Command;

readonly class WebhookHandler
{
    private const string SIGNATURE_HEADER_KEY = 'x-openpayu-signature';

    public function __construct(
        private SignatureValidator $signatureValidator,
        private CredentialsLoader $credentialsLoader,
        private WebhookCommandFactory $webhookCommandFactory,
    ) {
    }

    public function handle(Payment $payment, array $headers, string $content): Command
    {
        $credentials = $this->credentialsLoader->load($payment->getConfigSetId());

        $this->signatureValidator->validate(
            $credentials,
            $this->extractSignatureFromHeaders($headers),
            $content,
        );

        /** @var array $body */
        $body = json_decode($content, true);

        return $this->webhookCommandFactory->create(
            $payment,
            $body,
        );
    }

    private function extractSignatureFromHeaders(array $headers): string
    {
        if (isset($headers[self::SIGNATURE_HEADER_KEY]) && is_array($headers[self::SIGNATURE_HEADER_KEY]) && count($headers[self::SIGNATURE_HEADER_KEY]) > 0) {
            $output = [];
            parse_str(str_replace(';', '&', $headers[self::SIGNATURE_HEADER_KEY][0]), $output);

            if (!isset($output['signature'])) {
                throw MissingSignatureException::create();
            }

            return $output['signature'];
        }

        throw MissingSignatureException::create();
    }
}
