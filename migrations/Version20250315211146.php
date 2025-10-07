<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250315211146 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE activite (id INT AUTO_INCREMENT NOT NULL, utilisateur_id INT NOT NULL, etat_id INT DEFAULT NULL, tache VARCHAR(150) DEFAULT NULL, commentaire LONGTEXT DEFAULT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', update_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_B8755515FB88E14F (utilisateur_id), INDEX IDX_B8755515D5E86FF (etat_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE checking (id INT AUTO_INCREMENT NOT NULL, utilisateur_id INT NOT NULL, heure_travail INT DEFAULT NULL, heure_arrivee DATETIME NOT NULL, heure_fin DATETIME DEFAULT NULL, INDEX IDX_863DDBB8FB88E14F (utilisateur_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE demande_absence (id INT AUTO_INCREMENT NOT NULL, utilisateur_id INT NOT NULL, type_id INT NOT NULL, date_debut DATE NOT NULL, date_fin DATE NOT NULL, commentaire LONGTEXT NOT NULL, reponse LONGTEXT DEFAULT NULL, INDEX IDX_46AD5B66FB88E14F (utilisateur_id), INDEX IDX_46AD5B66C54C8C93 (type_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE etat_activite (id INT AUTO_INCREMENT NOT NULL, libelle VARCHAR(20) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE prestation (id INT AUTO_INCREMENT NOT NULL, livraison_id INT NOT NULL, type_id INT NOT NULL, nom_client VARCHAR(50) NOT NULL, prenom_client VARCHAR(50) NOT NULL, email_client VARCHAR(100) DEFAULT NULL, telephone_client INT NOT NULL, date_prestation DATE NOT NULL, description LONGTEXT NOT NULL, cout_prestation INT NOT NULL, INDEX IDX_51C88FAD8E54FB25 (livraison_id), INDEX IDX_51C88FADC54C8C93 (type_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE statut_livraison (id INT AUTO_INCREMENT NOT NULL, libelle VARCHAR(50) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE type_absence (id INT AUTO_INCREMENT NOT NULL, libelle VARCHAR(50) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE type_prestation (id INT AUTO_INCREMENT NOT NULL, libelle VARCHAR(50) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE utilisateur (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL COMMENT \'(DC2Type:json)\', password VARCHAR(255) NOT NULL, nom VARCHAR(50) NOT NULL, prenom VARCHAR(50) NOT NULL, telephone INT DEFAULT NULL, poste VARCHAR(100) DEFAULT NULL, UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE activite ADD CONSTRAINT FK_B8755515FB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE activite ADD CONSTRAINT FK_B8755515D5E86FF FOREIGN KEY (etat_id) REFERENCES etat_activite (id)');
        $this->addSql('ALTER TABLE checking ADD CONSTRAINT FK_863DDBB8FB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE demande_absence ADD CONSTRAINT FK_46AD5B66FB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE demande_absence ADD CONSTRAINT FK_46AD5B66C54C8C93 FOREIGN KEY (type_id) REFERENCES type_absence (id)');
        $this->addSql('ALTER TABLE prestation ADD CONSTRAINT FK_51C88FAD8E54FB25 FOREIGN KEY (livraison_id) REFERENCES statut_livraison (id)');
        $this->addSql('ALTER TABLE prestation ADD CONSTRAINT FK_51C88FADC54C8C93 FOREIGN KEY (type_id) REFERENCES type_prestation (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE activite DROP FOREIGN KEY FK_B8755515FB88E14F');
        $this->addSql('ALTER TABLE activite DROP FOREIGN KEY FK_B8755515D5E86FF');
        $this->addSql('ALTER TABLE checking DROP FOREIGN KEY FK_863DDBB8FB88E14F');
        $this->addSql('ALTER TABLE demande_absence DROP FOREIGN KEY FK_46AD5B66FB88E14F');
        $this->addSql('ALTER TABLE demande_absence DROP FOREIGN KEY FK_46AD5B66C54C8C93');
        $this->addSql('ALTER TABLE prestation DROP FOREIGN KEY FK_51C88FAD8E54FB25');
        $this->addSql('ALTER TABLE prestation DROP FOREIGN KEY FK_51C88FADC54C8C93');
        $this->addSql('DROP TABLE activite');
        $this->addSql('DROP TABLE checking');
        $this->addSql('DROP TABLE demande_absence');
        $this->addSql('DROP TABLE etat_activite');
        $this->addSql('DROP TABLE prestation');
        $this->addSql('DROP TABLE statut_livraison');
        $this->addSql('DROP TABLE type_absence');
        $this->addSql('DROP TABLE type_prestation');
        $this->addSql('DROP TABLE utilisateur');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
