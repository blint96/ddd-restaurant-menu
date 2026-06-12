<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260106183533 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Basic restaurant and table schema';
    }

    public function up(Schema $schema): void
    {
        $restaurant = $schema->createTable('restaurant');
        $restaurant->addColumn('id', 'guid', ['comment' => '(DC2Type:guid)']);
        $restaurant->addColumn('name', 'string', ['length' => 255]);
        $restaurant->setPrimaryKey(['id']);

        $table = $schema->createTable('restaurant_table');
        $table->addColumn('id', 'guid', ['comment' => '(DC2Type:guid)']);
        $table->addColumn('restaurant_id', 'guid', ['comment' => '(DC2Type:guid)']);
        $table->addColumn('description', 'text', ['notnull' => false]);
        $table->setPrimaryKey(['id']);

        $table->addForeignKeyConstraint(
            'restaurant',
            ['restaurant_id'],
            ['id'],
            ['onDelete' => 'CASCADE']
        );
        $table->addIndex(['restaurant_id']);
    }

    public function down(Schema $schema): void
    {
        $schema->dropTable('restaurant_table');
        $schema->dropTable('restaurant');
    }
}
