<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251020081233 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE equipment (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, icon VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE place_equipment (place_id INT NOT NULL, equipment_id INT NOT NULL, INDEX IDX_A7A35CFEDA6A219 (place_id), INDEX IDX_A7A35CFE517FE9FE (equipment_id), PRIMARY KEY(place_id, equipment_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE place_equipment ADD CONSTRAINT FK_A7A35CFEDA6A219 FOREIGN KEY (place_id) REFERENCES place (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE place_equipment ADD CONSTRAINT FK_A7A35CFE517FE9FE FOREIGN KEY (equipment_id) REFERENCES equipment (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE place_equipment DROP FOREIGN KEY FK_A7A35CFEDA6A219');
        $this->addSql('ALTER TABLE place_equipment DROP FOREIGN KEY FK_A7A35CFE517FE9FE');
        $this->addSql('DROP TABLE equipment');
        $this->addSql('DROP TABLE place_equipment');
    }
}
