<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261218142121 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Alignement sur le modèle P7 : etiquette, creneau, contrat, actif, dates du projet';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE creneau (id INT AUTO_INCREMENT NOT NULL, employe_id INT NOT NULL, tache_id INT NOT NULL, debut DATETIME NOT NULL, fin DATETIME NOT NULL, INDEX IDX_F9668B5F1B65292 (employe_id), INDEX IDX_F9668B5FD2235D39 (tache_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE etiquette (id INT AUTO_INCREMENT NOT NULL, projet_id INT NOT NULL, nom VARCHAR(50) NOT NULL, INDEX IDX_1E0E195AC18272 (projet_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE tache_etiquette (tache_id INT NOT NULL, etiquette_id INT NOT NULL, INDEX IDX_46DD945AD2235D39 (tache_id), INDEX IDX_46DD945A7BD2EA57 (etiquette_id), PRIMARY KEY(tache_id, etiquette_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE creneau ADD CONSTRAINT FK_F9668B5F1B65292 FOREIGN KEY (employe_id) REFERENCES employe (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE creneau ADD CONSTRAINT FK_F9668B5FD2235D39 FOREIGN KEY (tache_id) REFERENCES tache (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE etiquette ADD CONSTRAINT FK_1E0E195AC18272 FOREIGN KEY (projet_id) REFERENCES projet (id)');
        $this->addSql('ALTER TABLE tache_etiquette ADD CONSTRAINT FK_46DD945AD2235D39 FOREIGN KEY (tache_id) REFERENCES tache (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE tache_etiquette ADD CONSTRAINT FK_46DD945A7BD2EA57 FOREIGN KEY (etiquette_id) REFERENCES etiquette (id) ON DELETE CASCADE');
        // Renommage de statut en contrat : on garde les données (CHANGE au lieu de ADD + DROP)
        $this->addSql('ALTER TABLE employe CHANGE statut contrat VARCHAR(50) NOT NULL, ADD actif TINYINT(1) DEFAULT 1 NOT NULL');
        // date_debut obligatoire : on l'ajoute vide, on la remplit, puis on la rend NOT NULL
        $this->addSql('ALTER TABLE projet ADD date_debut DATE DEFAULT NULL, ADD deadline DATE DEFAULT NULL');
        $this->addSql('UPDATE projet SET date_debut = CURDATE()');
        $this->addSql('ALTER TABLE projet MODIFY date_debut DATE NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE creneau DROP FOREIGN KEY FK_F9668B5F1B65292');
        $this->addSql('ALTER TABLE creneau DROP FOREIGN KEY FK_F9668B5FD2235D39');
        $this->addSql('ALTER TABLE etiquette DROP FOREIGN KEY FK_1E0E195AC18272');
        $this->addSql('ALTER TABLE tache_etiquette DROP FOREIGN KEY FK_46DD945AD2235D39');
        $this->addSql('ALTER TABLE tache_etiquette DROP FOREIGN KEY FK_46DD945A7BD2EA57');
        $this->addSql('DROP TABLE creneau');
        $this->addSql('DROP TABLE etiquette');
        $this->addSql('DROP TABLE tache_etiquette');
        $this->addSql('ALTER TABLE employe CHANGE contrat statut VARCHAR(255) NOT NULL, DROP actif');      
        $this->addSql('ALTER TABLE projet DROP date_debut, DROP deadline');    
    }
}
