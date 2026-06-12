<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260115211958 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add order schema';
    }

    public function up(Schema $schema): void
    {
        // Tabela: orders
        $order = $schema->createTable('order');
        $order->addColumn('id', 'guid');
        $order->addColumn('table_id', 'guid');
        $order->addColumn('grand_total', 'integer');
        $order->addColumn('status', 'string', ['length' => 50, 'default' => 'new']);
        $order->addColumn('created_at', 'datetime_immutable', ['default' => 'CURRENT_TIMESTAMP']);
        $order->setPrimaryKey(['id']);
        $order->addIndex(['table_id']);

        // Tabela: order_item
        $orderItem = $schema->createTable('order_item');
        $orderItem->addColumn('id', 'guid');
        $orderItem->addColumn('order_id', 'guid');

        // KLUCZOWA ZMIANA: dodajemy 'notnull' => false
        $orderItem->addColumn('product_id', 'guid', ['notnull' => false]);

        $orderItem->addColumn('quantity', 'integer', ['unsigned' => true]);
        $orderItem->addColumn('unit_price', 'integer');
        $orderItem->setPrimaryKey(['id']);
        $orderItem->addIndex(['order_id']);
        $orderItem->addIndex(['product_id']);

        // Relacje
        $order->addForeignKeyConstraint(
            'restaurant_table',
            ['table_id'],
            ['id'],
            ['onDelete' => 'CASCADE']
        );

        $orderItem->addForeignKeyConstraint(
            'order',
            ['order_id'],
            ['id'],
            ['onDelete' => 'CASCADE']
        );

        // Teraz SET NULL zadziała poprawnie
        $orderItem->addForeignKeyConstraint(
            'product',
            ['product_id'],
            ['id'],
            ['onDelete' => 'SET NULL']
        );
    }

    public function down(Schema $schema): void
    {
        $schema->dropTable('order_item');
        $schema->dropTable('order');
    }
}
