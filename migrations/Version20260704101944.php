<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260704101944 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE matchs ADD tournoi_id INT NOT NULL, ADD equipe1_id INT NOT NULL, ADD equipe2_id INT NOT NULL');
        $this->addSql('ALTER TABLE matchs ADD CONSTRAINT FK_6B1E6041F607770A FOREIGN KEY (tournoi_id) REFERENCES tournoi (id)');
        $this->addSql('ALTER TABLE matchs ADD CONSTRAINT FK_6B1E60414265900C FOREIGN KEY (equipe1_id) REFERENCES equipe (id)');
        $this->addSql('ALTER TABLE matchs ADD CONSTRAINT FK_6B1E604150D03FE2 FOREIGN KEY (equipe2_id) REFERENCES equipe (id)');
        $this->addSql('CREATE INDEX IDX_6B1E6041F607770A ON matchs (tournoi_id)');
        $this->addSql('CREATE INDEX IDX_6B1E60414265900C ON matchs (equipe1_id)');
        $this->addSql('CREATE INDEX IDX_6B1E604150D03FE2 ON matchs (equipe2_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE matchs DROP FOREIGN KEY FK_6B1E6041F607770A');
        $this->addSql('ALTER TABLE matchs DROP FOREIGN KEY FK_6B1E60414265900C');
        $this->addSql('ALTER TABLE matchs DROP FOREIGN KEY FK_6B1E604150D03FE2');
        $this->addSql('DROP INDEX IDX_6B1E6041F607770A ON matchs');
        $this->addSql('DROP INDEX IDX_6B1E60414265900C ON matchs');
        $this->addSql('DROP INDEX IDX_6B1E604150D03FE2 ON matchs');
        $this->addSql('ALTER TABLE matchs DROP tournoi_id, DROP equipe1_id, DROP equipe2_id');
    }
}
