<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260115160016 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE batch (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, batch_number VARCHAR(255) NOT NULL, quantity INTEGER NOT NULL, expiry_date DATE NOT NULL, manufacture_date DATE DEFAULT NULL, created_at DATETIME NOT NULL, medicine_id INTEGER NOT NULL, CONSTRAINT FK_F80B52D42F7D140A FOREIGN KEY (medicine_id) REFERENCES medicine (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_F80B52D42F7D140A ON batch (medicine_id)');
        $this->addSql('CREATE TABLE medicine (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(255) NOT NULL, description VARCHAR(255) DEFAULT NULL, manufacturer VARCHAR(100) DEFAULT NULL, unit_price NUMERIC(10, 2) DEFAULT NULL, low_stock_threshold INTEGER NOT NULL, created_at DATETIME NOT NULL)');
        $this->addSql('CREATE TABLE stock_movement (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, type VARCHAR(255) NOT NULL, quantity INTEGER NOT NULL, batch_number VARCHAR(255) DEFAULT NULL, notes CLOB DEFAULT NULL, created_at DATETIME NOT NULL, supplier_id INTEGER DEFAULT NULL, medicine_id INTEGER NOT NULL, batch_id INTEGER DEFAULT NULL, CONSTRAINT FK_BB1BC1B52ADD6D8C FOREIGN KEY (supplier_id) REFERENCES supplier (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_BB1BC1B52F7D140A FOREIGN KEY (medicine_id) REFERENCES medicine (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_BB1BC1B5F39EBE7A FOREIGN KEY (batch_id) REFERENCES batch (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_BB1BC1B52ADD6D8C ON stock_movement (supplier_id)');
        $this->addSql('CREATE INDEX IDX_BB1BC1B52F7D140A ON stock_movement (medicine_id)');
        $this->addSql('CREATE INDEX IDX_BB1BC1B5F39EBE7A ON stock_movement (batch_id)');
        $this->addSql('CREATE TABLE supplier (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(255) NOT NULL, contact_person VARCHAR(255) DEFAULT NULL, email VARCHAR(255) DEFAULT NULL, phone VARCHAR(255) DEFAULT NULL, address CLOB DEFAULT NULL, created_at DATETIME NOT NULL)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE batch');
        $this->addSql('DROP TABLE medicine');
        $this->addSql('DROP TABLE stock_movement');
        $this->addSql('DROP TABLE supplier');
    }
}
