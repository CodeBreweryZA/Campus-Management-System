<?php
class PerformanceAnalytics {
    private array $errors = [];
    private ?string $message = null;
    private ?array $results = null;

    public function getMessage(): ?string {
        return $this->message;
    }

    public function getErrors(): array {
        return $this->errors;
    }

    public function hasErrors(): bool {
        return !empty($this->errors);
    }

    public function getResults(): ?array {
        return $this->results;
    }

    public function processStudents(array $studentNames, array $studentMarks): void {
        $this->errors = [];
        $this->message = null;
        $this->results = null;

        $processedStudents = [];
        $errorMessages = [];

        if (count($studentNames) < 4) {
            $this->errors[] = "Please provide at least 4 students.";
            return;
        }

        for ($i = 0; $i < count($studentNames); $i++) {
            $name = trim($studentNames[$i]);
            $marks = $studentMarks[$i] ?? [];

            if (empty($name)) {
                $errorMessages[] = "Student " . ($i + 1) . ": Name cannot be empty.";
                continue;
            }
            if (count($marks) < 6) {
                $errorMessages[] = "$name: Must have at least 6 marks. Only " . count($marks) . " provided.";
                continue;
            }

            $validMarks = [];
            $hasInvalidMark = false;

            foreach ($marks as $index => $mark) {
                $mark = trim($mark);
                if (!is_numeric($mark)) {
                    $errorMessages[] = "$name: Mark " . ($index + 1) . " ('$mark') is not a valid number.";
                    $hasInvalidMark = true;
                    break;
                }
                $markValue = (float)$mark;
                if ($markValue < 0 || $markValue > 100) {
                    $errorMessages[] = "$name: Mark " . ($index + 1) . " ($markValue) is out of range (0-100).";
                    $hasInvalidMark = true;
                    break;
                }
                $validMarks[] = $markValue;
            }

            if ($hasInvalidMark) continue;

            $average = $this->calculateAverage($validMarks);
            $result = $this->assignResult($average);

            $processedStudents[] = [
                'name' => $name,
                'marks' => $validMarks,
                'average' => $average,
                'result' => $result
            ];
        }

        if (count($processedStudents) < 4) {
            $this->errors[] = "Only " . count($processedStudents) . " valid student(s) processed. Need at least 4. " .
                implode(' ', $errorMessages);
            return;
        }

        $classStats = $this->getClassStats($processedStudents);
        $topStudent = $this->findTopStudent($processedStudents);

        $this->results = [
            'students' => $processedStudents,
            'stats' => $classStats,
            'top_student' => $topStudent
        ];

        $this->message = "Successfully processed " . count($processedStudents) . " students.";
    }

    private function calculateAverage(array $marks): float {
        if (count($marks) === 0) return 0.0;
        return array_sum($marks) / count($marks);
    }

    private function assignResult(float $average): string {
        if ($average >= 75) return "Distinction";
        if ($average >= 50) return "Pass";
        return "Fail";
    }

    private function findTopStudent(array $students): ?array {
        $topStudent = null;
        $highestAverage = -1;
        foreach ($students as $student) {
            if ($student['average'] > $highestAverage) {
                $highestAverage = $student['average'];
                $topStudent = $student;
            }
        }
        return $topStudent;
    }

    private function getClassStats(array $students): array {
        $averages = [];
        foreach ($students as $student) {
            $averages[] = $student['average'];
        }
        if (empty($averages)) {
            return ['highest' => 0, 'lowest' => 0, 'class_average' => 0];
        }
        return [
            'highest' => max($averages),
            'lowest' => min($averages),
            'class_average' => array_sum($averages) / count($averages)
        ];
    }
}
