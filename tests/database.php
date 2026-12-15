<?php

declare(strict_types=1);

use App\Kernel;
use Doctrine\DBAL\Exception\DriverException;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Symfony\Component\Dotenv\Dotenv;

require dirname(__DIR__).'/vendor/autoload.php';

(new Dotenv())->bootEnv(dirname(__DIR__).'/.env');
$kernel = new Kernel('test', true);
$kernel->boot();
$db = $kernel->getContainer()->get('doctrine')->getConnection();

$counts = $db->fetchFirstColumn('SELECT COUNT(DISTINCT student_id) FROM test_result GROUP BY test_id');
if ([5, 5, 5, 5, 5] !== array_map('intval', $counts) || 25 !== (int) $db->fetchOne('SELECT COUNT(*) FROM test_result')) {
    throw new RuntimeException('Oczekiwano 5 uczniów na każdy z 5 testów.');
}

$db->beginTransaction();
try {
    $id = $db->fetchOne('SELECT MIN(id) FROM test_result');
    foreach ([0, 100] as $score) {
        $db->update('test_result', ['percentage' => $score], ['id' => $id]);
    }

    foreach ([
        ['UPDATE test_result SET percentage = -1', DriverException::class],
        ['UPDATE test_result SET percentage = 101', DriverException::class],
        ['UPDATE test_result SET student_id = -1 WHERE id = '.$id, ForeignKeyConstraintViolationException::class],
        ['UPDATE test_result SET test_id = -1 WHERE id = '.$id, ForeignKeyConstraintViolationException::class],
        ['INSERT INTO test_result (student_id, test_id, percentage) SELECT student_id, test_id, percentage FROM test_result LIMIT 1', UniqueConstraintViolationException::class],
    ] as [$sql, $exception]) {
        try {
            $db->executeStatement($sql);
            throw new RuntimeException('Brak ograniczenia dla SQL: '.$sql);
        } catch (DriverException $error) {
            if (!$error instanceof $exception) {
                throw $error;
            }
        }
    }
} finally {
    $db->rollBack();
    $kernel->shutdown();
}
