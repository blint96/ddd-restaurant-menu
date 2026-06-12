<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260129194918 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add payment back_url column';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE payment ADD COLUMN back_url VARCHAR(255) NULL AFTER redirect_url');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE payment DROP COLUMN back_url');
    }
}
