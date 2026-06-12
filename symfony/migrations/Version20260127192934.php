<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260127192934 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add order client token';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE `order` ADD COLUMN client_token VARCHAR(24) NULL AFTER status');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE `order` DROP COLUMN client_token');
    }
}
