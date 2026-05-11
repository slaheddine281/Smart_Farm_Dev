<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260405151358 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE animal_production CHANGE id id INT AUTO_INCREMENT NOT NULL, CHANGE production_type production_type VARCHAR(255) DEFAULT NULL, ADD PRIMARY KEY (id)');
        $this->addSql('ALTER TABLE animals CHANGE id id INT AUTO_INCREMENT NOT NULL, CHANGE type type VARCHAR(255) DEFAULT NULL, CHANGE breed breed VARCHAR(255) DEFAULT NULL, CHANGE health_status health_status VARCHAR(255) DEFAULT NULL, ADD PRIMARY KEY (id)');
        $this->addSql('ALTER TABLE commande_items CHANGE id id INT AUTO_INCREMENT NOT NULL, CHANGE production_type production_type VARCHAR(255) NOT NULL, CHANGE quantite_achat quantite_achat NUMERIC(10, 2) NOT NULL, CHANGE prix_unitaire prix_unitaire NUMERIC(10, 2) NOT NULL, CHANGE sous_total sous_total NUMERIC(10, 2) NOT NULL, ADD PRIMARY KEY (id)');
        $this->addSql('ALTER TABLE commandes CHANGE id id INT AUTO_INCREMENT NOT NULL, CHANGE visiteur_nom visiteur_nom VARCHAR(255) NOT NULL, CHANGE date_commande date_commande DATETIME NOT NULL, CHANGE total_prix total_prix NUMERIC(10, 2) NOT NULL, CHANGE statut statut VARCHAR(255) NOT NULL, CHANGE stripe_id stripe_id VARCHAR(255) DEFAULT NULL, ADD PRIMARY KEY (id)');
        $this->addSql('ALTER TABLE employee_tasks DROP FOREIGN KEY `employee_tasks_ibfk_1`');
        $this->addSql('ALTER TABLE employee_tasks DROP FOREIGN KEY `employee_tasks_ibfk_1`');
        $this->addSql('ALTER TABLE employee_tasks CHANGE employee_id employee_id INT DEFAULT NULL, CHANGE task_description task_description LONGTEXT NOT NULL, CHANGE rating rating INT DEFAULT NULL');
        $this->addSql('ALTER TABLE employee_tasks ADD CONSTRAINT FK_B85568EE8C03F15C FOREIGN KEY (employee_id) REFERENCES employees (id)');
        $this->addSql('DROP INDEX employee_id ON employee_tasks');
        $this->addSql('CREATE INDEX IDX_B85568EE8C03F15C ON employee_tasks (employee_id)');
        $this->addSql('ALTER TABLE employee_tasks ADD CONSTRAINT `employee_tasks_ibfk_1` FOREIGN KEY (employee_id) REFERENCES employees (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE employees CHANGE first_name first_name VARCHAR(255) NOT NULL, CHANGE last_name last_name VARCHAR(255) NOT NULL, CHANGE phone phone VARCHAR(255) DEFAULT NULL, CHANGE position position VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE irrigation_system DROP FOREIGN KEY `fk_user`');
        $this->addSql('ALTER TABLE irrigation_system DROP FOREIGN KEY `fk_user`');
        $this->addSql('ALTER TABLE irrigation_system CHANGE id id INT AUTO_INCREMENT NOT NULL, CHANGE zone_name zone_name VARCHAR(255) NOT NULL, CHANGE water_flow_rate water_flow_rate NUMERIC(10, 2) DEFAULT NULL, CHANGE status status VARCHAR(255) DEFAULT NULL, CHANGE latitude latitude NUMERIC(10, 2) DEFAULT NULL, CHANGE longitude longitude NUMERIC(10, 2) DEFAULT NULL');
        $this->addSql('ALTER TABLE irrigation_system ADD CONSTRAINT FK_47FC8860A76ED395 FOREIGN KEY (user_id) REFERENCES users (id)');
        $this->addSql('DROP INDEX fk_user ON irrigation_system');
        $this->addSql('CREATE INDEX IDX_47FC8860A76ED395 ON irrigation_system (user_id)');
        $this->addSql('ALTER TABLE irrigation_system ADD CONSTRAINT `fk_user` FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE production MODIFY idProduction INT NOT NULL');
        $this->addSql('ALTER TABLE production ADD categorie_production VARCHAR(255) NOT NULL, ADD nom_produit VARCHAR(255) NOT NULL, ADD quantite_produite NUMERIC(10, 2) NOT NULL, ADD unite_production VARCHAR(255) DEFAULT NULL, ADD quantite_vendable NUMERIC(10, 2) NOT NULL, ADD quantite_perdue NUMERIC(10, 2) DEFAULT NULL, ADD taux_perte NUMERIC(10, 2) DEFAULT NULL, ADD cout_production NUMERIC(10, 2) DEFAULT NULL, ADD date_creation DATETIME NOT NULL, DROP categorieProduction, DROP nomProduit, DROP quantiteProduite, DROP uniteProduction, DROP quantiteVendable, DROP quantitePerdue, DROP tauxPerte, DROP coutProduction, DROP dateCreation, CHANGE qualite qualite VARCHAR(255) DEFAULT NULL, CHANGE idProduction id_production INT AUTO_INCREMENT NOT NULL, CHANGE dateProduction date_production DATE NOT NULL, DROP PRIMARY KEY, ADD PRIMARY KEY (id_production)');
        $this->addSql('ALTER TABLE soil_sensor DROP FOREIGN KEY `fk_irrigation`');
        $this->addSql('ALTER TABLE soil_sensor DROP FOREIGN KEY `fk_irrigation`');
        $this->addSql('ALTER TABLE soil_sensor CHANGE id id INT AUTO_INCREMENT NOT NULL, CHANGE location location VARCHAR(255) NOT NULL, CHANGE humidity_level humidity_level NUMERIC(10, 2) DEFAULT NULL, CHANGE temperature temperature NUMERIC(10, 2) DEFAULT NULL, CHANGE irrigation_system_id irrigation_system_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE soil_sensor ADD CONSTRAINT FK_83F677A569C7A223 FOREIGN KEY (irrigation_system_id) REFERENCES irrigation_system (id)');
        $this->addSql('DROP INDEX fk_irrigation ON soil_sensor');
        $this->addSql('CREATE INDEX IDX_83F677A569C7A223 ON soil_sensor (irrigation_system_id)');
        $this->addSql('ALTER TABLE soil_sensor ADD CONSTRAINT `fk_irrigation` FOREIGN KEY (irrigation_system_id) REFERENCES irrigation_system (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE stock_movements DROP FOREIGN KEY `stock_movements_ibfk_1`');
        $this->addSql('ALTER TABLE stock_movements CHANGE movement_type movement_type VARCHAR(255) DEFAULT NULL');
        $this->addSql('DROP INDEX stock_id ON stock_movements');
        $this->addSql('CREATE INDEX IDX_A0BE93C9DCD6110 ON stock_movements (stock_id)');
        $this->addSql('ALTER TABLE stock_movements ADD CONSTRAINT `stock_movements_ibfk_1` FOREIGN KEY (stock_id) REFERENCES stocks (id)');
        $this->addSql('ALTER TABLE stocks CHANGE name name VARCHAR(255) DEFAULT NULL, CHANGE category category VARCHAR(255) DEFAULT NULL, CHANGE unit unit VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE supplier_orders DROP FOREIGN KEY `supplier_orders_ibfk_1`');
        $this->addSql('ALTER TABLE supplier_orders CHANGE product_name product_name VARCHAR(255) DEFAULT NULL');
        $this->addSql('DROP INDEX supplier_id ON supplier_orders');
        $this->addSql('CREATE INDEX IDX_3E4D2F3A2ADD6D8C ON supplier_orders (supplier_id)');
        $this->addSql('ALTER TABLE supplier_orders ADD CONSTRAINT `supplier_orders_ibfk_1` FOREIGN KEY (supplier_id) REFERENCES suppliers (id)');
        $this->addSql('ALTER TABLE suppliers CHANGE name name VARCHAR(255) DEFAULT NULL, CHANGE phone phone VARCHAR(255) DEFAULT NULL, CHANGE email email VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE user_logs DROP FOREIGN KEY `user_logs_ibfk_1`');
        $this->addSql('ALTER TABLE user_logs CHANGE action action VARCHAR(255) DEFAULT NULL');
        $this->addSql('DROP INDEX user_id ON user_logs');
        $this->addSql('CREATE INDEX IDX_8A0E8A95A76ED395 ON user_logs (user_id)');
        $this->addSql('ALTER TABLE user_logs ADD CONSTRAINT `user_logs_ibfk_1` FOREIGN KEY (user_id) REFERENCES users (id)');
        $this->addSql('ALTER TABLE users CHANGE username username VARCHAR(255) DEFAULT NULL, CHANGE email email VARCHAR(255) DEFAULT NULL, CHANGE role role VARCHAR(255) DEFAULT NULL, CHANGE photo_professionelle photo_professionelle VARCHAR(255) DEFAULT NULL, CHANGE verification_code verification_code VARCHAR(255) DEFAULT NULL, CHANGE is_banned is_banned TINYINT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE animals MODIFY id INT NOT NULL');
        $this->addSql('ALTER TABLE animals CHANGE id id INT NOT NULL, CHANGE type type VARCHAR(50) DEFAULT NULL, CHANGE breed breed VARCHAR(50) DEFAULT NULL, CHANGE health_status health_status VARCHAR(50) DEFAULT NULL, DROP PRIMARY KEY');
        $this->addSql('ALTER TABLE animal_production MODIFY id INT NOT NULL');
        $this->addSql('ALTER TABLE animal_production CHANGE id id INT NOT NULL, CHANGE production_type production_type VARCHAR(50) DEFAULT NULL, DROP PRIMARY KEY');
        $this->addSql('ALTER TABLE commandes MODIFY id INT NOT NULL');
        $this->addSql('ALTER TABLE commandes CHANGE id id INT NOT NULL, CHANGE visiteur_nom visiteur_nom VARCHAR(100) DEFAULT \'Visiteur\' NOT NULL, CHANGE date_commande date_commande DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL, CHANGE total_prix total_prix DOUBLE PRECISION DEFAULT \'0\' NOT NULL, CHANGE statut statut VARCHAR(50) DEFAULT \'En attente\' NOT NULL, CHANGE stripe_id stripe_id VARCHAR(200) DEFAULT NULL COMMENT \'ID PaymentIntent Stripe\', DROP PRIMARY KEY');
        $this->addSql('ALTER TABLE commande_items MODIFY id INT NOT NULL');
        $this->addSql('ALTER TABLE commande_items CHANGE id id INT NOT NULL, CHANGE production_type production_type VARCHAR(50) NOT NULL, CHANGE quantite_achat quantite_achat DOUBLE PRECISION NOT NULL, CHANGE prix_unitaire prix_unitaire DOUBLE PRECISION NOT NULL, CHANGE sous_total sous_total DOUBLE PRECISION NOT NULL, DROP PRIMARY KEY');
        $this->addSql('ALTER TABLE employees CHANGE first_name first_name VARCHAR(100) NOT NULL, CHANGE last_name last_name VARCHAR(100) NOT NULL, CHANGE phone phone VARCHAR(20) DEFAULT NULL, CHANGE position position VARCHAR(100) DEFAULT NULL');
        $this->addSql('ALTER TABLE employee_tasks DROP FOREIGN KEY FK_B85568EE8C03F15C');
        $this->addSql('ALTER TABLE employee_tasks DROP FOREIGN KEY FK_B85568EE8C03F15C');
        $this->addSql('ALTER TABLE employee_tasks CHANGE task_description task_description TEXT NOT NULL, CHANGE rating rating INT DEFAULT 0, CHANGE employee_id employee_id INT NOT NULL');
        $this->addSql('ALTER TABLE employee_tasks ADD CONSTRAINT `employee_tasks_ibfk_1` FOREIGN KEY (employee_id) REFERENCES employees (id) ON DELETE CASCADE');
        $this->addSql('DROP INDEX idx_b85568ee8c03f15c ON employee_tasks');
        $this->addSql('CREATE INDEX employee_id ON employee_tasks (employee_id)');
        $this->addSql('ALTER TABLE employee_tasks ADD CONSTRAINT FK_B85568EE8C03F15C FOREIGN KEY (employee_id) REFERENCES employees (id)');
        $this->addSql('ALTER TABLE irrigation_system DROP FOREIGN KEY FK_47FC8860A76ED395');
        $this->addSql('ALTER TABLE irrigation_system DROP FOREIGN KEY FK_47FC8860A76ED395');
        $this->addSql('ALTER TABLE irrigation_system CHANGE id id BIGINT AUTO_INCREMENT NOT NULL, CHANGE zone_name zone_name VARCHAR(100) NOT NULL, CHANGE water_flow_rate water_flow_rate DOUBLE PRECISION DEFAULT NULL, CHANGE status status VARCHAR(20) DEFAULT NULL, CHANGE latitude latitude DOUBLE PRECISION DEFAULT \'36.8065\', CHANGE longitude longitude DOUBLE PRECISION DEFAULT \'10.1815\'');
        $this->addSql('ALTER TABLE irrigation_system ADD CONSTRAINT `fk_user` FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE');
        $this->addSql('DROP INDEX idx_47fc8860a76ed395 ON irrigation_system');
        $this->addSql('CREATE INDEX fk_user ON irrigation_system (user_id)');
        $this->addSql('ALTER TABLE irrigation_system ADD CONSTRAINT FK_47FC8860A76ED395 FOREIGN KEY (user_id) REFERENCES users (id)');
        $this->addSql('ALTER TABLE production MODIFY id_production INT NOT NULL');
        $this->addSql('ALTER TABLE production ADD categorieProduction ENUM(\'Céréales\', \'Légumes\', \'Fruits\', \'Produits_laitiers\', \'Viandes\', \'Œufs\') NOT NULL, ADD nomProduit VARCHAR(100) NOT NULL, ADD quantiteProduite NUMERIC(10, 2) NOT NULL, ADD uniteProduction ENUM(\'kg\', \'L\', \'unités\') DEFAULT \'kg\', ADD quantiteVendable NUMERIC(10, 2) NOT NULL, ADD quantitePerdue NUMERIC(10, 2) DEFAULT \'0.00\', ADD tauxPerte NUMERIC(5, 2) DEFAULT NULL, ADD coutProduction NUMERIC(10, 2) DEFAULT \'0.00\', ADD dateCreation DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL, DROP categorie_production, DROP nom_produit, DROP quantite_produite, DROP unite_production, DROP quantite_vendable, DROP quantite_perdue, DROP taux_perte, DROP cout_production, DROP date_creation, CHANGE qualite qualite ENUM(\'Premium\', \'Standard\', \'Déclassé\') DEFAULT \'Standard\', CHANGE id_production idProduction INT AUTO_INCREMENT NOT NULL, CHANGE date_production dateProduction DATE NOT NULL, DROP PRIMARY KEY, ADD PRIMARY KEY (idProduction)');
        $this->addSql('ALTER TABLE soil_sensor DROP FOREIGN KEY FK_83F677A569C7A223');
        $this->addSql('ALTER TABLE soil_sensor DROP FOREIGN KEY FK_83F677A569C7A223');
        $this->addSql('ALTER TABLE soil_sensor CHANGE id id BIGINT AUTO_INCREMENT NOT NULL, CHANGE location location VARCHAR(100) NOT NULL, CHANGE humidity_level humidity_level DOUBLE PRECISION DEFAULT NULL, CHANGE temperature temperature DOUBLE PRECISION DEFAULT NULL, CHANGE irrigation_system_id irrigation_system_id BIGINT DEFAULT NULL');
        $this->addSql('ALTER TABLE soil_sensor ADD CONSTRAINT `fk_irrigation` FOREIGN KEY (irrigation_system_id) REFERENCES irrigation_system (id) ON DELETE CASCADE');
        $this->addSql('DROP INDEX idx_83f677a569c7a223 ON soil_sensor');
        $this->addSql('CREATE INDEX fk_irrigation ON soil_sensor (irrigation_system_id)');
        $this->addSql('ALTER TABLE soil_sensor ADD CONSTRAINT FK_83F677A569C7A223 FOREIGN KEY (irrigation_system_id) REFERENCES irrigation_system (id)');
        $this->addSql('ALTER TABLE stocks CHANGE name name VARCHAR(100) DEFAULT NULL, CHANGE category category VARCHAR(50) DEFAULT NULL, CHANGE unit unit VARCHAR(20) DEFAULT NULL');
        $this->addSql('ALTER TABLE stock_movements DROP FOREIGN KEY FK_A0BE93C9DCD6110');
        $this->addSql('ALTER TABLE stock_movements CHANGE movement_type movement_type ENUM(\'entrée\', \'sortie\') DEFAULT NULL');
        $this->addSql('DROP INDEX idx_a0be93c9dcd6110 ON stock_movements');
        $this->addSql('CREATE INDEX stock_id ON stock_movements (stock_id)');
        $this->addSql('ALTER TABLE stock_movements ADD CONSTRAINT FK_A0BE93C9DCD6110 FOREIGN KEY (stock_id) REFERENCES stocks (id)');
        $this->addSql('ALTER TABLE suppliers CHANGE name name VARCHAR(100) DEFAULT NULL, CHANGE phone phone VARCHAR(20) DEFAULT NULL, CHANGE email email VARCHAR(100) DEFAULT NULL');
        $this->addSql('ALTER TABLE supplier_orders DROP FOREIGN KEY FK_3E4D2F3A2ADD6D8C');
        $this->addSql('ALTER TABLE supplier_orders CHANGE product_name product_name VARCHAR(100) DEFAULT NULL');
        $this->addSql('DROP INDEX idx_3e4d2f3a2add6d8c ON supplier_orders');
        $this->addSql('CREATE INDEX supplier_id ON supplier_orders (supplier_id)');
        $this->addSql('ALTER TABLE supplier_orders ADD CONSTRAINT FK_3E4D2F3A2ADD6D8C FOREIGN KEY (supplier_id) REFERENCES suppliers (id)');
        $this->addSql('ALTER TABLE users CHANGE is_banned is_banned TINYINT DEFAULT 0 NOT NULL, CHANGE username username VARCHAR(50) DEFAULT NULL, CHANGE email email VARCHAR(100) DEFAULT NULL, CHANGE role role VARCHAR(20) DEFAULT NULL, CHANGE photo_professionelle photo_professionelle VARCHAR(500) DEFAULT NULL, CHANGE verification_code verification_code VARCHAR(10) DEFAULT NULL');
        $this->addSql('ALTER TABLE user_logs DROP FOREIGN KEY FK_8A0E8A95A76ED395');
        $this->addSql('ALTER TABLE user_logs CHANGE action action VARCHAR(100) DEFAULT NULL');
        $this->addSql('DROP INDEX idx_8a0e8a95a76ed395 ON user_logs');
        $this->addSql('CREATE INDEX user_id ON user_logs (user_id)');
        $this->addSql('ALTER TABLE user_logs ADD CONSTRAINT FK_8A0E8A95A76ED395 FOREIGN KEY (user_id) REFERENCES users (id)');
    }
}
