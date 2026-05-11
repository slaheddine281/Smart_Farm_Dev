<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260415162024 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE employee_tasks CHANGE rating rating DOUBLE PRECISION DEFAULT NULL');
        $this->addSql('ALTER TABLE irrigation_system DROP FOREIGN KEY `FK_47FC8860A76ED395`');
        $this->addSql('ALTER TABLE irrigation_system ADD CONSTRAINT FK_47FC8860A76ED395 FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user_logs DROP FOREIGN KEY `user_logs_ibfk_1`');
        $this->addSql('ALTER TABLE user_logs ADD CONSTRAINT FK_8A0E8A95A76ED395 FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE employee_tasks CHANGE rating rating INT DEFAULT NULL');
        $this->addSql('ALTER TABLE irrigation_system DROP FOREIGN KEY FK_47FC8860A76ED395');
        $this->addSql('ALTER TABLE irrigation_system ADD CONSTRAINT `FK_47FC8860A76ED395` FOREIGN KEY (user_id) REFERENCES users (id)');
        $this->addSql('ALTER TABLE user_logs DROP FOREIGN KEY FK_8A0E8A95A76ED395');
        $this->addSql('ALTER TABLE user_logs ADD CONSTRAINT `user_logs_ibfk_1` FOREIGN KEY (user_id) REFERENCES users (id)');
    }
}
