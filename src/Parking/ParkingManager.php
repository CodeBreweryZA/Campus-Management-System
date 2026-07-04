<?php
class ParkingManager {
    private array $permits;
    private array $errors = [];
    private ?string $message = null;
    private ?array $summary = null;

    public function __construct(array &$sessionData) {
        if (!isset($sessionData)) {
            $sessionData = [];
        }
        $this->permits = &$sessionData;
    }

    public function getPermits(): array {
        return $this->permits;
    }

    public function getMessage(): ?string {
        return $this->message;
    }

    public function getErrors(): array {
        return $this->errors;
    }

    public function hasErrors(): bool {
        return !empty($this->errors);
    }

    public function getSummary(): ?array {
        return $this->summary;
    }

    public function issuePermits(array $names, array $ages, array $types): void {
        $processedCount = 0;
        $errorMessages = [];

        for ($i = 0; $i < count($names); $i++) {
            $name = trim($names[$i]);
            $age = (int)($ages[$i] ?? 0);
            $type = $types[$i] ?? '';

            if (empty($name) || $age <= 0 || empty($type)) {
                $errorMessages[] = "Row " . ($i + 1) . ": Incomplete information provided.";
                continue;
            }
            if ($age < 18) {
                $errorMessages[] = "Row " . ($i + 1) . " ($name): Applicant must be 18 or older. Current age: $age";
                continue;
            }
            if (count($this->permits) >= MAX_PARKING_CAPACITY) {
                $errorMessages[] = "Maximum parking capacity of " . MAX_PARKING_CAPACITY . " permits reached.";
                break;
            }

            $this->permits[] = [
                'name' => $name,
                'age' => $age,
                'type' => $type,
                'issue_date' => date('Y-m-d')
            ];
            $processedCount++;
        }

        if (!empty($errorMessages)) {
            $this->errors = $errorMessages;
        }
        if ($processedCount > 0) {
            $this->message = "Successfully issued $processedCount new permit(s).";
        }

        $this->calculateSummary();
    }

    private function calculateSummary(): void {
        $this->summary = ['Student' => 0, 'Staff' => 0, 'Visitor' => 0];
        $totalRevenue = 0.0;

        foreach ($this->permits as $permit) {
            $this->summary[$permit['type']]++;
            switch ($permit['type']) {
                case 'Student': $totalRevenue += STUDENT_PRICE; break;
                case 'Staff':   $totalRevenue += STAFF_PRICE;   break;
                case 'Visitor': $totalRevenue += VISITOR_PRICE; break;
            }
        }
        $this->summary['total_revenue'] = $totalRevenue;
    }
}
