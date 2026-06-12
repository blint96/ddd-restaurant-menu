<?php

declare(strict_types=1);

namespace App\Payment\Infrastructure\Provider\Payu;

use App\Shared\Application\ConfigResolver;
use App\Shared\Domain\ValueObject\ConfigSetId;

readonly class CredentialsLoader
{
    private const string API_URL_PATH = 'payment/provider/payu/api_url';
    private const string CLIENT_ID_PATH = 'payment/provider/payu/client_id';
    private const string CLIENT_SECRET_PATH = 'payment/provider/payu/client_secret';
    private const string SECOND_KEY_PATH = 'payment/provider/payu/second_key';

    public function __construct(private ConfigResolver $configResolver) {
    }

    public function load(ConfigSetId $configSetId): Credentials
    {
        $configSet = $this->configResolver->resolveById($configSetId);

        return new Credentials(
            $configSet->get(self::API_URL_PATH),
            $configSet->get(self::CLIENT_ID_PATH),
            $configSet->get(self::CLIENT_SECRET_PATH),
            $configSet->get(self::SECOND_KEY_PATH),
        );
    }
}
