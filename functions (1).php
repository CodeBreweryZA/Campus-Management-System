<?php
/**
 * Shared functions for Campus Management System
 * This file contains common functions used across all modules
 * Author: Landiso Phaahla
 * ITS No: 401803612
 * Date: 19 May 2026
 */

// ============================================
// SESSION MANAGEMENT
// ============================================

// Start session for data persistence across script requests
// session_status() checks if session is already started to avoid errors
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Initialize all data structures in session
 * This function ensures all required session variables exist
 * Called once at the beginning of the program
 */
function initDataStructures() {
    // ===== PARKING MODULE DATA =====
    // Array to store all parking permit transactions
    if (!isset($_SESSION['parking_permits'])) {
        $_SESSION['parking_permits'] = [];
    }
    // Track revenue per permit category (Student, Staff, Visitor)
    if (!isset($_SESSION['parking_revenue'])) {
        $_SESSION['parking_revenue'] = ['Student' => 0, 'Staff' => 0, 'Visitor' => 0];
    }
    // Track total revenue from all permits combined
    if (!isset($_SESSION['parking_total_revenue'])) {
        $_SESSION['parking_total_revenue'] = 0;
    }
    
    // ===== LIBRARY MODULE DATA =====
    // Associative array storing user information (key = user_id)
    if (!isset($_SESSION['library_users'])) {
        $_SESSION['library_users'] = [];
    }
    // Nested array storing all borrowing transactions
    if (!isset($_SESSION['library_borrowings'])) {
        $_SESSION['library_borrowings'] = [];
    }
    // Auto-increment counter for unique transaction IDs
    if (!isset($_SESSION['library_transaction_counter'])) {
        $_SESSION['library_transaction_counter'] = 0;
    }
    
    // ===== PERFORMANCE MODULE DATA =====
    // Array storing student records with their marks and results
    if (!isset($_SESSION['performance_students'])) {
        $_SESSION['performance_students'] = [];
    }
}

/**
 * Display the main menu with all available options
 * Creates a visual border using box-drawing characters
 */
function displayMainMenu() {
    echo "\n";
    echo "╔══════════════════════════════════════════════════════════╗\n";
    echo "║       CAMPUS MANAGEMENT SYSTEM - MAIN MENU              ║\n";
    echo "╠══════════════════════════════════════════════════════════╣\n";
    echo "║  1) Parking Permit Module                                ║\n";
    echo "║  2) Library Borrowing & Fine Module                      ║\n";
    echo "║  3) Student Performance Module                           ║\n";
    echo "║  4) Exit                                                 ║\n";
    echo "╚══════════════════════════════════════════════════════════╝\n";
    echo "Choose option: ";
}

/**
 * Clear the terminal screen by printing multiple newlines
 * Creates a clean interface between menu transitions
 */
function clearScreen() {
    echo str_repeat("\n", 50);
}

/**
 * Pause execution and wait for user input
 * @param string $message - Optional custom message to display
 */
function pause($message = "Press Enter to continue...") {
    echo "\n$message";
    trim(fgets(STDIN));  // fgets reads user input, trim removes newline
}

/**
 * Validate age input for parking permits
 * @param mixed $age - The age value to validate
 * @return bool - True if valid (0-120), false otherwise
 */
function validateAge($age) {
    return is_numeric($age) && $age >= 0 && $age <= 120;
}

/**
 * Validate mark input for student performance
 * @param mixed $mark - The mark value to validate
 * @return bool - True if valid (0-100), false otherwise
 */
function validateMark($mark) {
    return is_numeric($mark) && $mark >= 0 && $mark <= 100;
}
?>