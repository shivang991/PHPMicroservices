<?php

declare(strict_types=1);

namespace MyProject\Migrations;

use Doctrine\DBAL\Schema\PrimaryKeyConstraint;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Types\Types;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250803030727 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create the users table';
    }

    public function up(Schema $schema): void
    {
        $table = $schema->createTable('users');

        $table->addColumn("id", Types::INTEGER)->setAutoincrement(true);
        $table->addColumn("name", Types::STRING)->setLength(255);
        $table->addColumn("email", Types::STRING)->setLength(255);
        $table->addColumn("password", Types::STRING)->setLength(255);
        $table->addColumn("created_on", Types::DATETIME_IMMUTABLE)->setDefault("CURRENT_TIMESTAMP");

        $table->addPrimaryKeyConstraint(
            PrimaryKeyConstraint::editor()
                ->setUnquotedColumnNames("id")
                ->create()
        );
    }

    public function down(Schema $schema): void
    {
        $schema->dropTable('users');
    }
}
