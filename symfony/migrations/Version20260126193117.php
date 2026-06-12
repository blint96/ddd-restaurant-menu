<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260126193117 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add payment provider_transaction_id';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE payment ADD COLUMN provider_transaction_id VARCHAR(255) NULL AFTER order_id');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE payment DROP COLUMN provider_transaction_id');
    }
}
