<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250911062712 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE mindmap_history ADD edges JSONB DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mindmap_history ADD nodes JSONB DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mindmap_history DROP COLUMN data
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE mindmap_history ADD data JSONB DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mindmap_history DROP nodes
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mindmap_history DROP edges
        SQL);
    }
}
