<?php
declare(strict_types=1);

// Emmanuel Yeboah Agyei, 22487735, Question 1

class StudentRecord
{
    private string $name = '';
    private array $scores = [];

    public function __construct(public readonly string $studentId)
    {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException('Student ID must contain exactly 8 digits.');
        }
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)
            || $score < 0 || $score > 100
            || array_key_exists($courseCode, $this->scores)) {
            return false;
        }
        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->scores === []) {
            return 0.0;
        }
        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!array_key_exists($courseCode, $this->scores)) {
            return 'N/A';
        }
        $score = $this->scores[$courseCode];
        return match (true) {
            $score >= 80 && $score <= 100 => 'A',
            $score >= 75 && $score < 80 => 'B+',
            $score >= 70 && $score < 75 => 'B',
            $score >= 65 && $score < 70 => 'C+',
            $score >= 60 && $score < 65 => 'C',
            $score >= 55 && $score < 60 => 'D+',
            $score >= 50 && $score < 55 => 'D',
            $score >= 45 && $score < 50 => 'E',
            default => 'F',
        };
    }
}

$record = new StudentRecord('22487735');
$record->setName('Ama Mensah');

echo "Student: {$record->getName()} ({$record->studentId})\n";
echo 'DCIT 201 added: ' . ($record->addScore('DCIT 201', 82.0) ? 'yes' : 'no') . "\n";
echo 'DCIT 202 added: ' . ($record->addScore('DCIT 202', 74.0) ? 'yes' : 'no') . "\n";
echo 'Score above 100 rejected: ' . ($record->addScore('DCIT 203', 101.0) ? 'no' : 'yes') . "\n";
echo 'Duplicate course rejected: ' . ($record->addScore('DCIT 201', 90.0) ? 'no' : 'yes') . "\n";
echo 'Bad course format rejected: ' . ($record->addScore('dcit 204', 88.0) ? 'no' : 'yes') . "\n";
echo 'Average: ' . number_format($record->getAverage(), 2) . "\n";
echo 'DCIT 201 grade: ' . $record->getGrade('DCIT 201') . "\n";
echo 'DCIT 202 grade: ' . $record->getGrade('DCIT 202') . "\n";

try {
    $record->setName('   ');
} catch (InvalidArgumentException $exception) {
    echo 'Empty name rejected: ' . $exception->getMessage() . "\n";
}

try {
    echo $record->scores;
} catch (Error $exception) {
    echo 'Private scores access rejected: ' . $exception->getMessage() . "\n";
}

try {
    $record->studentId = '87654321';
} catch (Error $exception) {
    echo 'Readonly studentId change rejected: ' . $exception->getMessage() . "\n";
}
