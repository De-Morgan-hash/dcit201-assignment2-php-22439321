<?php 

// NAME: NAADAAR SAMUEL MAAMENIENO
// ID: 22439321
// QUESTION 1

declare(strict_types = 1);

class StudentRecord {

    private array $scores = [];

    public function __construct(public readonly string $studentId, private string $name) {
        if (strlen($studentId) !== 8 || !ctype_digit($studentId))
            throw new InvalidArgumentException(("Invalid student ID"));

        $this->setName($name);
    }

    public function setName(string $name): void {
        $trimmed = trim($name);
        if ($trimmed === '') 
            throw new InvalidArgumentException("Name cannot be empty");

        $this->name = $trimmed;
    }

    public function getName(): string {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool {
        $code = trim($courseCode);
        $pattern = '/^[A-Z]{4} [0-9]{3}$/';

        if (!(preg_match($pattern, $code) === 1)) 
            return false;

        if ($score < 0 || $score > 100)
            return false;

        if (array_key_exists($courseCode, $this->scores))
            return false;

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float {
        if (!isset($this->scores[$courseCode]))
            return null;

        return $this->scores[$courseCode];
    }

    public function getCourseCount(): int {
        return count($this->scores);
    }

    public function getAverage(): float {
        $count = count($this->scores);

        if ($count === 0) {
            return 0.0;
        }

        $total = array_sum($this->scores);
        return round($total / $count, 2);
    }

    public function getGRade(string $courseCode): string {
        if (!isset($this->scores[$courseCode])) {
            return "N/A";
        }

        $score = $this->scores[$courseCode];

        return match (true) {
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B', 
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default      => 'F',
        };
    }

}

?>
