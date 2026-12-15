<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\UniqueConstraint(fields: ['student', 'test'])]
class TestResult
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    public function __construct(
        #[ORM\ManyToOne]
        #[ORM\JoinColumn(nullable: false)]
        private Student $student,
        #[ORM\ManyToOne]
        #[ORM\JoinColumn(nullable: false)]
        private DiagnosticTest $test,
        #[ORM\Column]
        private float $percentage,
        #[ORM\Column(type: 'text', nullable: true)]
        private ?string $description = null,
    ) {
        if (!is_finite($percentage) || $percentage < 0 || $percentage > 100) {
            throw new \InvalidArgumentException('Wynik musi mieścić się w zakresie 0–100%.');
        }
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStudent(): Student
    {
        return $this->student;
    }

    public function getTest(): DiagnosticTest
    {
        return $this->test;
    }

    public function getPercentage(): float
    {
        return $this->percentage;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }
}
