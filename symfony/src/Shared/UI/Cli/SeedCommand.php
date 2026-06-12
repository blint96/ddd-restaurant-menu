<?php

declare(strict_types=1);

namespace App\Shared\UI\Cli;

use Doctrine\DBAL\Connection;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

#[AsCommand('app:db:seed')]
class SeedCommand extends Command
{
    private const string PROD_ENV = 'prod';

    public function __construct(
        #[Autowire('%kernel.environment%')]
        private string $env,
        private Connection $dbal,
    ) {
        parent::__construct();
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        if (self::PROD_ENV === $this->env) {
            return Command::FAILURE;
        }

        // TODO: add config and config data

        $this->dbal->executeQuery(
<<<MYSQL
INSERT INTO restaurant (id, name) VALUES ('343604952939102208', 'Restauracja testowa');
INSERT INTO restaurant_table (id, restaurant_id, description) VALUES ('343605164013256704', '343604952939102208', 'Testowy stolik');
INSERT INTO menu (id, restaurant_id, name) VALUES ('343605263435038720', '343604952939102208', 'Menu testowe');
INSERT INTO category(id, menu_id, name) VALUES ('343605345693728768', '343605263435038720', 'Śniadania');
INSERT INTO category(id, menu_id, name) VALUES ('343605356196265984', '343605263435038720', 'Napoje');
INSERT INTO product (id, category_id, name, description, price) VALUES ('343605513499443200', '343605345693728768', 'Jajuwa', 'Trzy jajka, boczek, szczypiorek, świeże pieczywo masłowe.', 2137);
INSERT INTO product (id, category_id, name, description, price) VALUES ('343605521502175232', '343605345693728768', 'Tost francuski', 'Chałka, syrop klonowy, owoce sezonowe.', 1200);
INSERT INTO product (id, category_id, name, description, price) VALUES ('343605529102254080', '343605356196265984', 'Woda gazowana', '300 ml wody gazowanej', 350);
MYSQL
        );

        // Insert config set
        $this->dbal->executeQuery(
            <<<MYSQL
INSERT INTO config_set (restaurant_id, created_at) VALUES ('343604952939102208', '2026-01-01 00:00:00');
MYSQL
        );

        $configSetId = $this->dbal->lastInsertId();

        // Insert config data
        $this->dbal->executeQuery(
            "INSERT INTO config_data (config_set_id, `path`, `value`) VALUES
    (?, 'payment/provider/payu/api_url', 'https://secure.snd.payu.com/'),
    (?, 'payment/provider/payu/client_id', '504015'),
    (?, 'payment/provider/payu/client_secret', '8d76eaf1ac57f85482af8b5a4fe83de0'),
    (?, 'payment/provider/payu/second_key', '284e2739b2fdb30a195d8a929172cee0')",
            [$configSetId, $configSetId, $configSetId, $configSetId]
        );

        return Command::SUCCESS;
    }
}
