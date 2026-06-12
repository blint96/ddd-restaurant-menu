<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260106184126 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Basic menus';
    }

    public function up(Schema $schema): void
    {
        // Tabela: menu
        $menu = $schema->createTable('menu');
        $menu->addColumn('id', 'guid');
        $menu->addColumn('restaurant_id', 'guid');
        $menu->addColumn('name', 'string', ['length' => 255]);
        $menu->setPrimaryKey(['id']);
        $menu->addIndex(['restaurant_id']);

        // Tabela: category
        $category = $schema->createTable('category');
        $category->addColumn('id', 'guid');
        $category->addColumn('menu_id', 'guid');
        $category->addColumn('name', 'string', ['length' => 255]);
        $category->setPrimaryKey(['id']);
        $category->addIndex(['menu_id']);

        // Tabela: product
        $product = $schema->createTable('product');
        $product->addColumn('id', 'guid');
        $product->addColumn('category_id', 'guid');
        $product->addColumn('name', 'string', ['length' => 255]);
        $product->addColumn('description', 'text', ['notnull' => false]);
        $product->addColumn('price', 'integer');
        $product->setPrimaryKey(['id']);
        $product->addIndex(['category_id']);

        // Relacje (Klucze obce)
        $menu->addForeignKeyConstraint('restaurant', ['restaurant_id'], ['id']);
        $category->addForeignKeyConstraint('menu', ['menu_id'], ['id']);
        $product->addForeignKeyConstraint('category', ['category_id'], ['id']);
    }

    public function down(Schema $schema): void
    {
        // Metoda dropTable automatycznie usunie powiązane klucze obce w większości silników
        $schema->dropTable('product');
        $schema->dropTable('category');
        $schema->dropTable('menu');
    }
}
