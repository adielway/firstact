<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251016142249 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE pizza_order ADD user_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE pizza_order ADD CONSTRAINT FK_3589140A76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE SET NULL');
        $this->addSql('CREATE INDEX IDX_3589140A76ED395 ON pizza_order (user_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE pizza_order DROP FOREIGN KEY FK_3589140A76ED395');
        $this->addSql('DROP INDEX IDX_3589140A76ED395 ON pizza_order');
        $this->addSql('ALTER TABLE pizza_order DROP user_id');
    }
}
