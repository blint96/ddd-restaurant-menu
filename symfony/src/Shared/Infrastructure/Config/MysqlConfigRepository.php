<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Config;

use App\Shared\Domain\Config\ConfigDataCollection;
use App\Shared\Domain\Config\ConfigRepositoryInterface;
use App\Shared\Domain\Config\ConfigSet;
use App\Shared\Domain\ValueObject\ConfigSetId;
use App\Shared\Domain\ValueObject\RestaurantId;
use App\Shared\Infrastructure\Config\Mapper\ConfigDataItemMapper;
use App\Shared\Infrastructure\Config\Mapper\ConfigSetMapper;
use Doctrine\DBAL\Connection;

readonly class MysqlConfigRepository implements ConfigRepositoryInterface
{
    private const string CONFIG_SET_TABLE_NAME = 'config_set';
    private const string CONFIG_DATA_TABLE_NAME = 'config_data';

    public function __construct(
        private Connection $dbal,
        private ConfigSetMapper $configSetMapper,
        private ConfigDataItemMapper $configDataItemMapper,
    ) {
    }

    public function resolveCurrentConfigSetId(RestaurantId $restaurantId): ConfigSetId
    {
        $queryBuilder = $this->dbal->createQueryBuilder();

        $queryBuilder
            ->select('cs.id')
            ->from(self::CONFIG_SET_TABLE_NAME, 'cs')
            ->where('cs.restaurant_id = :restaurantId')
            ->orderBy('cs.created_at', 'DESC')
            ->setMaxResults(1)
            ->setParameter('restaurantId', $restaurantId->getValue());

        $statement = $queryBuilder->executeQuery();

        if (0 === $statement->rowCount()) {
            // TODO: custom exception
            throw new \RuntimeException('ConfigSet not found for the given RestaurantId.');
        }

        return ConfigSetId::create((int) $statement->fetchOne());
    }

    public function resolveById(ConfigSetId $configSetId): ConfigSet
    {
        $queryBuilder = $this->dbal->createQueryBuilder();

        $queryBuilder
            ->select('cs.id, cs.created_at')
            ->from(self::CONFIG_SET_TABLE_NAME, 'cs')
            ->where('cs.id = :configSetId')
            ->setParameter('configSetId', $configSetId->getValue());

        $statement = $queryBuilder->executeQuery();

        if (0 === $statement->rowCount()) {
            // TODO: custom exception
            throw new \RuntimeException('ConfigSet not found for the given RestaurantId.');
        }

        $result = $statement->fetchAssociative();

        return $this->configSetMapper->toObject(
            $result,
            $this->getConfigDataCollectionForConfigSet((int) $result['id']),
        );
    }

    private function getConfigDataCollectionForConfigSet(int $configSetId): ConfigDataCollection
    {
        $queryBuilder = $this->dbal->createQueryBuilder();

        $queryBuilder
            ->select('cd.id, cd.path, cd.value')
            ->from(self::CONFIG_DATA_TABLE_NAME, 'cd')
            ->where('cd.config_set_id = :configSetId')
            ->setParameter('configSetId', $configSetId);

        $statement = $queryBuilder->executeQuery();

        $items = array_map(
            fn (array $data) => $this->configDataItemMapper->toObject($data),
            $statement->fetchAllAssociative(),
        );

        return new ConfigDataCollection(...$items);
    }
}
