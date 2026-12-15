<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261215193735 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Uczniowie, kategorie przedmiotowe, testy i wyniki';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE category (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(255) NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_64C19C15E237E06 ON category (name)');
        $this->addSql('CREATE TABLE diagnostic_test (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, test_date DATE NOT NULL, category_id INTEGER NOT NULL, CONSTRAINT FK_A2F9DA2312469DE2 FOREIGN KEY (category_id) REFERENCES category (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_A2F9DA2312469DE2AFE71DB5 ON diagnostic_test (category_id, test_date)');
        $this->addSql('CREATE INDEX IDX_A2F9DA2312469DE2 ON diagnostic_test (category_id)');
        $this->addSql('CREATE TABLE student (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, first_name VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, password_hash VARCHAR(255) NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_B723AF33E7927C74 ON student (email)');
        $this->addSql('CREATE TABLE test_result (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, percentage DOUBLE PRECISION NOT NULL CHECK (percentage BETWEEN 0 AND 100), description CLOB DEFAULT NULL, student_id INTEGER NOT NULL, test_id INTEGER NOT NULL, CONSTRAINT FK_84B3C63DCB944F1A FOREIGN KEY (student_id) REFERENCES student (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_84B3C63D1E5D0459 FOREIGN KEY (test_id) REFERENCES diagnostic_test (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_84B3C63DCB944F1A1E5D0459 ON test_result (student_id, test_id)');
        $this->addSql('CREATE INDEX IDX_84B3C63DCB944F1A ON test_result (student_id)');
        $this->addSql('CREATE INDEX IDX_84B3C63D1E5D0459 ON test_result (test_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE test_result');
        $this->addSql('DROP TABLE diagnostic_test');
        $this->addSql('DROP TABLE student');
        $this->addSql('DROP TABLE category');
    }
}
