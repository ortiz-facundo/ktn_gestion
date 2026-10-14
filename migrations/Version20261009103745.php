<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use App\Security\Permission;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Seeds the Production module permissions. `up()` re-runs the whole
 * catalog (idempotent via INSERT IGNORE); `down()` removes only the rows
 * this migration introduced, by literal name, so a rollback never depends
 * on the constants still existing in App\Security\Permission.
 */
final class Version20261009103745 extends AbstractMigration
{
    private const array PRODUCTION_PERMISSIONS = [
        'PERMISSION_MANAGE_EVENTS',
        'PERMISSION_MANAGE_ARTISTS',
        'PERMISSION_MANAGE_VENUES',
        'PERMISSION_MANAGE_STAFF_MEMBERS',
        'PERMISSION_MANAGE_SUPPLIERS',
    ];

    public function getDescription(): string
    {
        return 'Seed Production module permissions';
    }

    public function up(Schema $schema): void
    {
        foreach (Permission::all() as $name) {
            $this->addSql('INSERT IGNORE INTO permission (name) VALUES (:name)', ['name' => $name]);
        }
    }

    public function down(Schema $schema): void
    {
        foreach (self::PRODUCTION_PERMISSIONS as $name) {
            $this->addSql(
                'DELETE FROM role_permission WHERE permission_id IN (SELECT id FROM permission WHERE name = :name)',
                ['name' => $name]
            );
            $this->addSql('DELETE FROM permission WHERE name = :name', ['name' => $name]);
        }
    }
}
