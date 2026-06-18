<?php
/**
 * Shared functions for Campus Management System
 */

// Color constants for console output
define('COLOR_GREEN', "\033[32m");
define('COLOR_RED', "\033[31m");
define('COLOR_YELLOW', "\033[33m");
define('COLOR_BLUE', "\033[34m");
define('COLOR_CYAN', "\033[36m");
define('COLOR_RESET', "\033[0m");

function printHeader($title) {
    echo "\n" . COLOR_CYAN . str_repeat("=", 60) . COLOR_RESET . "\n";
    echo COLOR_YELLOW . "  " . $title . COLOR_RESET . "\n";
    echo COLOR_CYAN . str_repeat("=", 60) . COLOR_RESET . "\n";
}

function printSuccess($message) {
    echo COLOR_GREEN . "✓ " . $message . COLOR_RESET . "\n";
}

function printError($message) {
    echo COLOR_RED . "✗ " . $message . COLOR_RESET . "\n";
}

function printInfo($message) {
    echo COLOR_BLUE . "ℹ " . $message . COLOR_RESET . "\n";
}

function waitForEnter() {
    echo "\n" . COLOR_YELLOW . "Press Enter to continue..." . COLOR_RESET;
    trim(fgets(STDIN));
}

function validateAge($age) {
    return is_numeric($age) && $age >= 18;
}

function validatePositiveNumber($number) {
    return is_numeric($number) && $number > 0;
}
?>