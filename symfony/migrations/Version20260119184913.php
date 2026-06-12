<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260119184913 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add payer schema';
    }

    public function up(Schema $schema): void
    {
        $payer = $schema->createTable('payer');
        $payer->addColumn('id', 'guid');
        $payer->addColumn('payment_id', 'guid');
        $payer->addColumn('email', 'string', ['length' => 255]);
        $payer->setPrimaryKey(['id']);
        $payer->addIndex(['payment_id']);

        $payer->addForeignKeyConstraint(
            'payment',
            ['payment_id'],
            ['id'],
            ['onDelete' => 'CASCADE']
        );
    }

    public function down(Schema $schema): void
    {
        $schema->dropTable('payer');
    }
}
