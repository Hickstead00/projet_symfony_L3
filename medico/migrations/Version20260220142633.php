<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260220142633 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE item_marche_noir (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, prix DOUBLE PRECISION NOT NULL, description CLOB NOT NULL, image_name VARCHAR(255) DEFAULT NULL, image_blob BLOB DEFAULT NULL, image_mime_type VARCHAR(100) DEFAULT NULL, vendeur_id INTEGER DEFAULT NULL, CONSTRAINT FK_66DE1902858C065E FOREIGN KEY (vendeur_id) REFERENCES user (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_66DE1902858C065E ON item_marche_noir (vendeur_id)');
        $this->addSql('CREATE TABLE stock_medecin (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, quantite INTEGER NOT NULL, medecin_id INTEGER NOT NULL, item_id INTEGER NOT NULL, CONSTRAINT FK_27C43654F31A84 FOREIGN KEY (medecin_id) REFERENCES user (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_27C4365126F525E FOREIGN KEY (item_id) REFERENCES item_marche_noir (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_27C43654F31A84 ON stock_medecin (medecin_id)');
        $this->addSql('CREATE INDEX IDX_27C4365126F525E ON stock_medecin (item_id)');
        $this->addSql('CREATE UNIQUE INDEX unique_medecin_item ON stock_medecin (medecin_id, item_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__traitement AS SELECT id, medicament, quantite, contenant, duree, dosage, instructions_posologie, consultation_id FROM traitement');
        $this->addSql('DROP TABLE traitement');
        $this->addSql('CREATE TABLE traitement (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, medicament VARCHAR(255) NOT NULL, quantite INTEGER NOT NULL, contenant VARCHAR(255) NOT NULL, duree INTEGER NOT NULL, dosage INTEGER NOT NULL, instructions_posologie CLOB NOT NULL, consultation_id INTEGER NOT NULL, medoc_dispo_id INTEGER DEFAULT NULL, CONSTRAINT FK_2A356D2762FF6CDF FOREIGN KEY (consultation_id) REFERENCES consultation (id) ON UPDATE NO ACTION ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_2A356D2742AD2805 FOREIGN KEY (medoc_dispo_id) REFERENCES stock_medecin (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO traitement (id, medicament, quantite, contenant, duree, dosage, instructions_posologie, consultation_id) SELECT id, medicament, quantite, contenant, duree, dosage, instructions_posologie, consultation_id FROM __temp__traitement');
        $this->addSql('DROP TABLE __temp__traitement');
        $this->addSql('CREATE INDEX IDX_2A356D2762FF6CDF ON traitement (consultation_id)');
        $this->addSql('CREATE INDEX IDX_2A356D2742AD2805 ON traitement (medoc_dispo_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE item_marche_noir');
        $this->addSql('DROP TABLE stock_medecin');
        $this->addSql('CREATE TEMPORARY TABLE __temp__traitement AS SELECT id, medicament, quantite, contenant, duree, dosage, instructions_posologie, consultation_id FROM traitement');
        $this->addSql('DROP TABLE traitement');
        $this->addSql('CREATE TABLE traitement (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, medicament VARCHAR(255) NOT NULL, quantite INTEGER NOT NULL, contenant VARCHAR(255) NOT NULL, duree INTEGER NOT NULL, dosage INTEGER NOT NULL, instructions_posologie CLOB NOT NULL, consultation_id INTEGER NOT NULL, CONSTRAINT FK_2A356D2762FF6CDF FOREIGN KEY (consultation_id) REFERENCES consultation (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO traitement (id, medicament, quantite, contenant, duree, dosage, instructions_posologie, consultation_id) SELECT id, medicament, quantite, contenant, duree, dosage, instructions_posologie, consultation_id FROM __temp__traitement');
        $this->addSql('DROP TABLE __temp__traitement');
        $this->addSql('CREATE INDEX IDX_2A356D2762FF6CDF ON traitement (consultation_id)');
    }
}
