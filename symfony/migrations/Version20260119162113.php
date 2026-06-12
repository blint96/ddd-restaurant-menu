<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260119162113 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add payment schema';
    }

    public function up(Schema $schema): void
    {
        $payment = $schema->createTable('payment');
        $payment->addColumn('id', 'guid');
        $payment->addColumn('order_id', 'guid');
        $payment->addColumn('grand_total', 'integer');
        $payment->addColumn('provider', 'string', ['length' => 50]);
        $payment->addColumn('status', 'string', ['length' => 50]);
        $payment->addColumn('redirect_url', 'string', ['length' => 512, 'notnull' => false]);
        $payment->addColumn('created_at', 'datetime_immutable', ['default' => 'CURRENT_TIMESTAMP']);
        $payment->setPrimaryKey(['id']);
        $payment->addIndex(['order_id']);

        $payment->addForeignKeyConstraint(
            'order',
            ['order_id'],
            ['id'],
            ['onDelete' => 'CASCADE']
        );
    }

    public function down(Schema $schema): void
    {
        $schema->dropTable('payment');
    }
}
