<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Sonyflake;

use Godruoyi\Snowflake\RedisSequenceResolver;
use Godruoyi\Snowflake\SequenceResolver;
use Redis;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class SequenceResolverProvider
{
    private ?Redis $redis = null;

    public function __construct(
        #[Autowire('%env(REDIS_HOST)%')]
        private readonly string $host,
        #[Autowire('%env(REDIS_PORT)%')]
        private readonly string $port,
        #[Autowire('%env(default::REDIS_PASSWORD)%')]
        private readonly ?string $password = null,
    ) {
    }

    public function provide(): SequenceResolver
    {
        if (null === $this->redis || !$this->redis->isConnected()) {
            $this->redis = new Redis();
            $this->redis->connect(
                $this->host,
                (int) $this->port
            );

            if ($this->password) {
                $this->redis->auth($this->password);
            }
        }

        return new RedisSequenceResolver($this->redis);
    }
}
