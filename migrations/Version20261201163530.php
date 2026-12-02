<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261201163530 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Añade la ruta de imagen opcional del coche.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE coche ADD imagen VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE coche DROP imagen');
    }
}
