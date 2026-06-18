<?php
/**
 * Campus Management System - Main Menu
 * Integrated system for Parking, Library, and Performance modules
 */

require_once 'functions.php';
require_once 'parking.php';
require_once 'library.php';
require_once 'performance.php';

function displayMainMenu() {
    printHeader("🏫 CAMPUS MANAGEMENT SYSTEM");
    echo "\n" . COLOR_CYAN . "INTEGRATED MODULES:" . COLOR_RESET . "\n";
    echo str_repeat("-", 40) . "\n";
    echo "1. 🚗 Parking Permit Management\n";
    echo "2. 📚 Library Borrowing & Fine Management\n";
    echo "3. 📊 Student Performance Analytics\n";
    echo "4. 🚪 Exit System\n";
    echo str_repeat("-", 40) . "\n";
}

function main() {
    // Display welcome banner
    echo "\n" . COLOR_YELLOW . "
    ╔══════════════════════════════════════════════════════════╗
    ║     WELCOME TO CAMPUS MANAGEMENT SYSTEM v1.0            ║
    ║     Private Higher Education Institution                ║
    ╚══════════════════════════════════════════════════════════╝
    " . COLOR_RESET . "\n";
    
    while (true) {
        displayMainMenu();
        echo "Enter your choice (1-4): ";
        $choice = trim(fgets(STDIN));
        
        switch($choice) {
            case '1':
                processParkingPermits();
                break;
                
            case '2':
                processLibraryModule();
                break;
                
            case '3':
                processPerformanceModule();
                break;
                
            case '4':
                printHeader("THANK YOU FOR USING CMS");
                printSuccess("System exited successfully!");
                echo "\n";
                exit(0);
                
            default:
                printError("Invalid choice! Please enter 1, 2, 3, or 4.");
                waitForEnter();
        }
    }
}

// Run the main application
main();
?>