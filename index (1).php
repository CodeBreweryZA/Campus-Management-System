<?php
/**
 * Campus Management System - Main Entry Point
 * This script serves as the main controller for all modules
 * Author: Landiso Phaahla 
 * ITS No: 401803612
 * Date: 19 May 2026
 */

// Include all shared functions (required for session management and utilities)
require_once 'functions.php';

// Initialize all data structures in session (sets up empty arrays if needed)
initDataStructures();

// 
// MAIN PROGRAM LOOP
// 
// Infinite loop that runs until user chooses to exit
while (true) {
    clearScreen();           // Clear screen for fresh display
    displayMainMenu();       // Show the main menu options
    
    $choice = trim(fgets(STDIN));  // Get user input and remove whitespace
    
    // Route user to selected module using switch statement
    switch ($choice) {
        case '1':
            include 'parking.php';      // Load and execute parking module
            break;
        case '2':
            include 'library.php';      // Load and execute library module
            break;
        case '3':
            include 'performance.php';  // Load and execute performance module
            break;
        case '4':
            clearScreen();
            echo "\nThank you for using Campus Management System!\n";
            echo "Goodbye!\n\n";
            exit(0);                    // Terminate the program
        default:
            echo "\nInvalid option. Please choose 1-4.\n";
            pause();                    // Wait for user to read error message
    }
}
?>