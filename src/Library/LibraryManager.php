<?php
class LibraryManager {
    private array $users;
    private array $errors = [];
    private ?string $message = null;

    public function __construct(array &$sessionData) {
        if (!isset($sessionData['users'])) {
            $sessionData['users'] = [];
        }
        $this->users = &$sessionData['users'];
    }

    public function getUsers(): array {
        return $this->users;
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

    public function addUser(string $name): bool {
        $name = trim($name);
        if (empty($name)) {
            $this->errors[] = "User name cannot be empty.";
            return false;
        }
        if ($this->findUserIndex($name) !== -1) {
            $this->errors[] = "User '$name' already exists.";
            return false;
        }
        $this->users[] = [
            'name' => $name,
            'fines' => 0.0,
            'books' => []
        ];
        $this->message = "User '$name' successfully added.";
        return true;
    }

    public function borrowBook(string $userName, string $bookTitle, string $category, string $dueDate): bool {
        $userIndex = $this->findUserIndex($userName);
        if ($userIndex === -1) {
            $this->errors[] = "User '$userName' not found.";
            return false;
        }
        if (empty($bookTitle) || empty($category) || empty($dueDate)) {
            $this->errors[] = "All book details are required.";
            return false;
        }
        if (!in_array($category, ['Textbook', 'Journal', 'Reference'])) {
            $this->errors[] = "Invalid book category.";
            return false;
        }
        if ($this->users[$userIndex]['fines'] > MAX_OUTSTANDING_FINE) {
            $this->errors[] = "Cannot borrow: Outstanding fines of " .
                formatCurrency($this->users[$userIndex]['fines']) .
                " exceed the maximum allowed (" . formatCurrency(MAX_OUTSTANDING_FINE) . ").";
            return false;
        }
        $this->users[$userIndex]['books'][] = [
            'title' => $bookTitle,
            'category' => $category,
            'due_date' => $dueDate,
            'borrow_date' => date('Y-m-d')
        ];
        $this->message = "Book '$bookTitle' borrowed by '$userName'. Due date: $dueDate.";
        return true;
    }

    public function returnBook(string $userName, string $bookTitle, string $returnDate): bool {
        $userIndex = $this->findUserIndex($userName);
        if ($userIndex === -1) {
            $this->errors[] = "User '$userName' not found.";
            return false;
        }
        if (empty($bookTitle) || empty($returnDate)) {
            $this->errors[] = "Book title and return date are required.";
            return false;
        }
        foreach ($this->users[$userIndex]['books'] as $key => $book) {
            if (strcasecmp($book['title'], $bookTitle) == 0) {
                $dueTimestamp = strtotime($book['due_date']);
                $returnTimestamp = strtotime($returnDate);
                $daysLate = max(0, ceil(($returnTimestamp - $dueTimestamp) / 86400));

                $dailyRate = 0;
                switch ($book['category']) {
                    case 'Textbook': $dailyRate = TEXTBOOK_RATE; break;
                    case 'Journal':  $dailyRate = JOURNAL_RATE;  break;
                    case 'Reference':$dailyRate = REFERENCE_RATE;break;
                }

                $fine = $this->calculateFine($daysLate, $dailyRate);
                $this->users[$userIndex]['fines'] += $fine;
                array_splice($this->users[$userIndex]['books'], $key, 1);

                $msg = "Book '$bookTitle' returned successfully.";
                if ($fine > 0) {
                    $msg .= " Late return fine: " . formatCurrency($fine) . " ($daysLate days overdue).";
                } else {
                    $msg .= " Returned on time - no fine.";
                }
                $this->message = $msg;
                return true;
            }
        }
        $this->errors[] = "Book '$bookTitle' not found in '$userName' borrowed books.";
        return false;
    }

    private function findUserIndex(string $name): int {
        foreach ($this->users as $index => $user) {
            if ($user['name'] === $name) {
                return $index;
            }
        }
        return -1;
    }

    private function calculateFine(int $daysLate, float $dailyRate): float {
        if ($daysLate <= 0) return 0.0;
        return $daysLate * $dailyRate;
    }
}
