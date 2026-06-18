<?php
/**
 * Library Borrowing & Fine Management Module
 * Requirements: Multiple users, book categories, fine calculation, borrowing restrictions, nested arrays
 */

require_once 'functions.php';

// Book category rates (per day)
define('BOOK_RATES', [
    'Textbook' => 5,
    'Journal' => 3,
    'Reference' => 10
]);

define('FINE_THRESHOLD', 200);
define('MAX_BORROW_DAYS', 14);

// Global arrays to store data
$users = [];
$books = [];
$fines = [];

function initializeLibraryData() {
    global $users, $books, $fines;
    
    // Sample users
    $users = [
        'U001' => ['name' => 'John Doe', 'email' => 'john@example.com', 'active' => true],
        'U002' => ['name' => 'Jane Smith', 'email' => 'jane@example.com', 'active' => true],
        'U003' => ['name' => 'Bob Johnson', 'email' => 'bob@example.com', 'active' => true]
    ];
    
    // Sample books with nested arrays
    $books = [
        'B001' => ['title' => 'PHP Programming', 'category' => 'Textbook', 'available' => true, 'borrowed_by' => null],
        'B002' => ['title' => 'Data Structures', 'category' => 'Textbook', 'available' => true, 'borrowed_by' => null],
        'B003' => ['title' => 'IEEE Journal', 'category' => 'Journal', 'available' => true, 'borrowed_by' => null],
        'B004' => ['title' => 'ACM Computing', 'category' => 'Journal', 'available' => true, 'borrowed_by' => null],
        'B005' => ['title' => 'Encyclopedia', 'category' => 'Reference', 'available' => true, 'borrowed_by' => null],
        'B006' => ['title' => 'Dictionary', 'category' => 'Reference', 'available' => true, 'borrowed_by' => null]
    ];
    
    // Initialize fines array (associative with nested structure)
    $fines = [];
    foreach ($users as $userId => $user) {
        $fines[$userId] = ['amount' => 0, 'history' => []];
    }
}

function calculateFine($borrowDate, $returnDate, $category) {
    $borrow = new DateTime($borrowDate);
    $return = new DateTime($returnDate);
    $interval = $borrow->diff($return);
    $daysBorrowed = $interval->days;
    
    $lateDays = max(0, $daysBorrowed - MAX_BORROW_DAYS);
    $rate = BOOK_RATES[$category];
    
    return $lateDays * $rate;
}

function borrowBook($userId, $bookId, $borrowDate) {
    global $users, $books, $fines;
    
    // Check if user exists
    if (!isset($users[$userId])) {
        printError("User not found!");
        return false;
    }
    
    // Check if user has outstanding fines above threshold
    if ($fines[$userId]['amount'] > FINE_THRESHOLD) {
        printError("User has outstanding fines of R{$fines[$userId]['amount']}. Cannot borrow new books.");
        printInfo("Maximum fine threshold: R" . FINE_THRESHOLD);
        return false;
    }
    
    // Check if book exists and is available
    if (!isset($books[$bookId])) {
        printError("Book not found!");
        return false;
    }
    
    if (!$books[$bookId]['available']) {
        printError("Book '{$books[$bookId]['title']}' is currently borrowed.");
        return false;
    }
    
    // Process borrowing
    $books[$bookId]['available'] = false;
    $books[$bookId]['borrowed_by'] = $userId;
    $books[$bookId]['borrow_date'] = $borrowDate;
    $books[$bookId]['expected_return'] = date('Y-m-d', strtotime($borrowDate . ' + ' . MAX_BORROW_DAYS . ' days'));
    
    printSuccess("Book '{$books[$bookId]['title']}' borrowed by {$users[$userId]['name']}");
    printInfo("Expected return date: {$books[$bookId]['expected_return']}");
    return true;
}

function returnBook($userId, $bookId, $returnDate) {
    global $books, $fines;
    
    // Check if book exists and is borrowed by this user
    if (!isset($books[$bookId])) {
        printError("Book not found!");
        return false;
    }
    
    if ($books[$bookId]['available']) {
        printError("Book '{$books[$bookId]['title']}' is not currently borrowed.");
        return false;
    }
    
    if ($books[$bookId]['borrowed_by'] != $userId) {
        printError("This book was not borrowed by this user.");
        return false;
    }
    
    // Calculate fine
    $borrowDate = $books[$bookId]['borrow_date'];
    $category = $books[$bookId]['category'];
    $fineAmount = calculateFine($borrowDate, $returnDate, $category);
    
    // Update fine if applicable
    if ($fineAmount > 0) {
        $fines[$userId]['amount'] += $fineAmount;
        $fines[$userId]['history'][] = [
            'book' => $books[$bookId]['title'],
            'fine' => $fineAmount,
            'date' => $returnDate
        ];
        printError("Late return! Fine amount: R$fineAmount");
        printInfo("Total outstanding fines: R{$fines[$userId]['amount']}");
    } else {
        printSuccess("Book returned on time. No fine incurred.");
    }
    
    // Update book status
    $books[$bookId]['available'] = true;
    $books[$bookId]['borrowed_by'] = null;
    $books[$bookId]['borrow_date'] = null;
    
    return true;
}

function printUserSummary($userId) {
    global $users, $fines, $books;
    
    if (!isset($users[$userId])) {
        printError("User not found!");
        return;
    }
    
    printHeader("LIBRARY USER SUMMARY: {$users[$userId]['name']}");
    
    echo "\nUser ID: $userId\n";
    echo "Email: {$users[$userId]['email']}\n";
    echo "Outstanding Fines: R" . number_format($fines[$userId]['amount'], 2) . "\n";
    
    // Find currently borrowed books
    $borrowedBooks = [];
    foreach ($books as $bookId => $book) {
        if (!$book['available'] && $book['borrowed_by'] == $userId) {
            $borrowedBooks[] = $book;
        }
    }
    
    echo "\nCurrently Borrowed Books (" . count($borrowedBooks) . "):\n";
    if (count($borrowedBooks) > 0) {
        foreach ($borrowedBooks as $book) {
            echo "  - {$book['title']} ({$book['category']})\n";
            echo "    Expected return: {$book['expected_return']}\n";
        }
    } else {
        echo "  No books currently borrowed.\n";
    }
    
    // Fine history
    if (count($fines[$userId]['history']) > 0) {
        echo "\nFine History:\n";
        foreach ($fines[$userId]['history'] as $fine) {
            echo "  - {$fine['book']}: R" . number_format($fine['fine'], 2) . " ({$fine['date']})\n";
        }
    }
}

function processLibraryModule() {
    global $users, $books, $fines;
    initializeLibraryData();
    
    while (true) {
        printHeader("LIBRARY MANAGEMENT SYSTEM");
        echo "\n1. Borrow Book\n";
        echo "2. Return Book\n";
        echo "3. View User Summary\n";
        echo "4. View All Books\n";
        echo "5. View All Users\n";
        echo "6. Exit Library Module\n";
        echo "\nSelect option: ";
        
        $choice = trim(fgets(STDIN));
        
        switch($choice) {
            case '1':
                echo "\nEnter User ID (U001/U002/U003): ";
                $userId = strtoupper(trim(fgets(STDIN)));
                echo "Enter Book ID (B001-B006): ";
                $bookId = strtoupper(trim(fgets(STDIN)));
                echo "Enter borrow date (YYYY-MM-DD): ";
                $borrowDate = trim(fgets(STDIN));
                borrowBook($userId, $bookId, $borrowDate);
                break;
                
            case '2':
                echo "\nEnter User ID: ";
                $userId = strtoupper(trim(fgets(STDIN)));
                echo "Enter Book ID: ";
                $bookId = strtoupper(trim(fgets(STDIN)));
                echo "Enter return date (YYYY-MM-DD): ";
                $returnDate = trim(fgets(STDIN));
                returnBook($userId, $bookId, $returnDate);
                break;
                
            case '3':
                echo "\nEnter User ID: ";
                $userId = strtoupper(trim(fgets(STDIN)));
                printUserSummary($userId);
                break;
                
            case '4':
                printHeader("ALL BOOKS");
                foreach ($books as $bookId => $book) {
                    $status = $book['available'] ? COLOR_GREEN . "Available" . COLOR_RESET : COLOR_RED . "Borrowed" . COLOR_RESET;
                    echo sprintf("%s: %-25s [%s] - %s\n", 
                                $bookId, $book['title'], $book['category'], $status);
                }
                break;
                
            case '5':
                printHeader("ALL USERS");
                foreach ($users as $userId => $user) {
                    echo "$userId: {$user['name']} - Fines: R" . number_format($fines[$userId]['amount'], 2) . "\n";
                }
                break;
                
            case '6':
                printInfo("Exiting Library Module...");
                return;
                
            default:
                printError("Invalid option!");
        }
        
        waitForEnter();
    }
}

if (basename($_SERVER['PHP_SELF']) == 'library.php') {
    processLibraryModule();
}
?>