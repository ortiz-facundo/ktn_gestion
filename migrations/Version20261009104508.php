<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Production module schema: events (+ flyer assets) and the artist,
 * venue, staff and supplier directories. `production_event` avoids the
 * EVENT keyword. Deleting an event cascades to its asset rows.
 */
final class Version20261009104508 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create Production module tables (events, event assets, artists, venues, staff, suppliers)';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE artist (id INT AUTO_INCREMENT NOT NULL, aka VARCHAR(80) NOT NULL, real_name VARCHAR(120) DEFAULT NULL, instagram VARCHAR(60) DEFAULT NULL, country VARCHAR(2) DEFAULT NULL, email VARCHAR(180) DEFAULT NULL, phone VARCHAR(30) DEFAULT NULL, notes LONGTEXT DEFAULT NULL, logo_filename VARCHAR(255) DEFAULT NULL, logo_updated_at DATETIME DEFAULT NULL, UNIQUE INDEX UNIQ_1599687AE89BA7 (aka), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE production_event (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(120) NOT NULL, slug VARCHAR(160) NOT NULL, concept LONGTEXT DEFAULT NULL, starts_at DATETIME NOT NULL, ends_at DATETIME NOT NULL, capacity INT DEFAULT NULL, state VARCHAR(32) DEFAULT \'EVENT_STATE_DRAFT\' NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, UNIQUE INDEX UNIQ_21AFCE91989D9B62 (slug), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE production_event_asset (id INT AUTO_INCREMENT NOT NULL, kind VARCHAR(40) NOT NULL, format VARCHAR(40) NOT NULL, filename VARCHAR(255) DEFAULT NULL, size INT DEFAULT NULL, mime_type VARCHAR(100) DEFAULT NULL, updated_at DATETIME NOT NULL, event_id INT NOT NULL, INDEX IDX_240F001871F7E88B (event_id), UNIQUE INDEX uniq_event_asset_slot (event_id, kind, format), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE staff_member (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(120) NOT NULL, role VARCHAR(32) DEFAULT \'STAFF_ROLE_OTHER\' NOT NULL, bilingual TINYINT DEFAULT 0 NOT NULL, phone VARCHAR(30) DEFAULT NULL, email VARCHAR(180) DEFAULT NULL, notes LONGTEXT DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE supplier (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(120) NOT NULL, category VARCHAR(40) DEFAULT \'SUPPLIER_CATEGORY_OTHER\' NOT NULL, contact_name VARCHAR(120) DEFAULT NULL, phone VARCHAR(30) DEFAULT NULL, email VARCHAR(180) DEFAULT NULL, notes LONGTEXT DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE venue (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(120) NOT NULL, address VARCHAR(255) DEFAULT NULL, public_area VARCHAR(120) DEFAULT NULL, capacity INT DEFAULT NULL, contact_name VARCHAR(120) DEFAULT NULL, phone VARCHAR(30) DEFAULT NULL, email VARCHAR(180) DEFAULT NULL, notes LONGTEXT DEFAULT NULL, UNIQUE INDEX UNIQ_91911B0D5E237E06 (name), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE production_event_asset ADD CONSTRAINT FK_240F001871F7E88B FOREIGN KEY (event_id) REFERENCES production_event (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE production_event_asset DROP FOREIGN KEY FK_240F001871F7E88B');
        $this->addSql('DROP TABLE artist');
        $this->addSql('DROP TABLE production_event');
        $this->addSql('DROP TABLE production_event_asset');
        $this->addSql('DROP TABLE staff_member');
        $this->addSql('DROP TABLE supplier');
        $this->addSql('DROP TABLE venue');
    }
}
