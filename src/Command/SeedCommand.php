<?php

declare(strict_types=1);

namespace App\Command;

use App\Entity\Category;
use App\Entity\DiagnosticTest;
use App\Entity\Student;
use App\Entity\TestResult;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:seed', description: 'Dodaje 25 przykładowych wyników do pustej bazy.')]
final class SeedCommand
{
    public function __construct(private readonly EntityManagerInterface $em)
    {
    }

    public function __invoke(OutputInterface $output): int
    {
        $em = $this->em;
        foreach ([Student::class, Category::class, DiagnosticTest::class] as $entity) {
            if ($em->getRepository($entity)->count([]) > 0) {
                $output->writeln('Baza zawiera już dane. Pominięto import.');

                return Command::SUCCESS;
            }
        }

        $students = [];
        foreach (['Anna', 'Piotr', 'Maria', 'Jan', 'Ewa'] as $name) {
            $student = new Student($name, strtolower($name).'@example.test', password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT));
            $em->persist($student);
            $students[] = $student;
        }

        $categories = [];
        foreach ([
            ['Matematyka', '2026-09-10', [62, 78, 91, 48, 73]],
            ['Język polski', '2026-09-16', [85, 66, 70, 82, 94]],
            ['Język angielski', '2026-10-05', [74, 88, 69, 92, 81]],
            ['Matematyka', '2026-11-12', [75, 72, 96, 61, 80]],
            ['Język polski', '2026-12-03', [90, 71, 68, 87, 94]],
        ] as [$subject, $date, $scores]) {
            $category = $categories[$subject] ??= new Category($subject);
            $em->persist($category);
            $test = new DiagnosticTest($category, new \DateTimeImmutable($date));
            $em->persist($test);

            foreach ($scores as $index => $score) {
                $em->persist(new TestResult($students[$index], $test, $score));
            }
        }

        $em->flush();
        $output->writeln('Dodano 25 wyników dla 5 uczniów i 5 testów.');

        return Command::SUCCESS;
    }
}
