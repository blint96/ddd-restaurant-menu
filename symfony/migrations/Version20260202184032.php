<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260202184032 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add config schema';
    }

    public function up(Schema $schema): void
    {
        $configSet = $schema->createTable('config_set');
        $configSet->addColumn('id', 'integer', ['autoincrement' => true]);
        // Używamy tego samego typu co w tabeli restaurant
        $configSet->addColumn('restaurant_id', 'guid', ['comment' => '(DC2Type:guid)']);
        $configSet->addColumn('created_at', 'datetime');
        $configSet->setPrimaryKey(['id']);
        $configSet->addIndex(['restaurant_id'], 'IDX_CONFIG_SET_RESTAURANT');

        $configData = $schema->createTable('config_data');
        $configData->addColumn('id', 'integer', ['autoincrement' => true]);
        $configData->addColumn('config_set_id', 'integer');
        $configData->addColumn('path', 'string', ['length' => 255]);
        $configData->addColumn('value', 'string', ['length' => 255]);
        $configData->setPrimaryKey(['id']);
        $configData->addIndex(['config_set_id'], 'IDX_CONFIG_DATA_SET');

        // Klucze obce
        $configSet->addForeignKeyConstraint('restaurant', ['restaurant_id'], ['id']);
        $configData->addForeignKeyConstraint('config_set', ['config_set_id'], ['id'], ['onDelete' => 'CASCADE']);
    }

    public function down(Schema $schema): void
    {
        // Usuwamy najpierw tabelę, która zależy od innych (ma FK do config_set)
        $schema->dropTable('config_data');

        // Następnie usuwamy tabelę, która ma FK do restaurant
        $schema->dropTable('config_set');
    }
}
