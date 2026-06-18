<?php
/**
 * Parking Permit Management Module
 * Requirements: Permit types, age restriction (18+), constants, arrays, loops, summary
 */

require_once 'functions.php';

// Constants for permit prices and capacity
define('PERMIT_PRICES', [
    'Student' => 450,
    'Staff' => 750,
    'Visitor' => 100
]);

define('MAX_PARKING_CAPACITY', 100);
define('MAX_PERMITS_PER_SESSION', 20);

function processParkingPermits() {
    printHeader("PARKING PERMIT MANAGEMENT SYSTEM");
    
    $permitsSold = [
        'Student' => 0,
        'Staff' => 0,
        'Visitor' => 0
    ];
    
    $totalRevenue = 0;
    $applications = [];
    
    echo "\nMaximum parking capacity: " . MAX_PARKING_CAPACITY . " permits\n";
    echo "Permit prices:\n";
    echo "  - Student: R" . PERMIT_PRICES['Student'] . "\n";
    echo "  - Staff: R" . PERMIT_PRICES['Staff'] . "\n";
    echo "  - Visitor: R" . PERMIT_PRICES['Visitor'] . "\n";
    echo "  - Minimum age: 18 years\n";
    
    $continueProcessing = true;
    
    while ($continueProcessing) {
        $totalSold = array_sum($permitsSold);
        
        if ($totalSold >= MAX_PARKING_CAPACITY) {
            printError("Parking capacity reached! No more permits can be issued.");
            break;
        }
        
        echo "\n" . str_repeat("-", 40) . "\n";
        echo "Permits issued so far: $totalSold / " . MAX_PARKING_CAPACITY . "\n";
        
        // Get applicant name
        echo "Enter applicant name (or 'quit' to finish): ";
        $name = trim(fgets(STDIN));
        
        if (strtolower($name) == 'quit') {
            $continueProcessing = false;
            break;
        }
        
        // Get age with validation
        echo "Enter applicant age: ";
        $age = trim(fgets(STDIN));
        
        if (!validateAge($age)) {
            printError("Invalid age. Applicants must be 18 years or older.");
            continue;
        }
        
        // Get permit type
        echo "Select permit type (1-Student, 2-Staff, 3-Visitor): ";
        $choice = trim(fgets(STDIN));
        
        $permitType = '';
        switch($choice) {
            case '1':
                $permitType = 'Student';
                break;
            case '2':
                $permitType = 'Staff';
                break;
            case '3':
                $permitType = 'Visitor';
                break;
            default:
                printError("Invalid permit type selected.");
                continue;
        }
        
        // Process permit sale
        $price = PERMIT_PRICES[$permitType];
        $permitsSold[$permitType]++;
        $totalRevenue += $price;
        
        $applications[] = [
            'name' => $name,
            'age' => $age,
            'permit_type' => $permitType,
            'price' => $price
        ];
        
        printSuccess("Permit issued to $name ($permitType) - Amount: R$price");
    }
    
    // Display summary
    displayParkingSummary($permitsSold, $totalRevenue, $applications);
    
    waitForEnter();
    return $permitsSold;
}

function displayParkingSummary($permitsSold, $totalRevenue, $applications) {
    printHeader("PARKING PERMIT SUMMARY REPORT");
    
    echo "\n" . COLOR_CYAN . "PERMITS SOLD BY CATEGORY:" . COLOR_RESET . "\n";
    echo str_repeat("-", 40) . "\n";
    
    foreach ($permitsSold as $type => $count) {
        $price = PERMIT_PRICES[$type];
        $revenue = $count * $price;
        echo sprintf("%-10s: %3d permits | Revenue: R%8.2f\n", 
                    $type, $count, $revenue);
    }
    
    echo str_repeat("-", 40) . "\n";
    echo sprintf("TOTAL PERMITS : %d / %d\n", array_sum($permitsSold), MAX_PARKING_CAPACITY);
    echo sprintf("TOTAL REVENUE  : R%.2f\n", $totalRevenue);
    
    // Display individual applications if there are any
    if (count($applications) > 0) {
        echo "\n" . COLOR_CYAN . "DETAILED APPLICATIONS:" . COLOR_RESET . "\n";
        echo str_repeat("-", 50) . "\n";
        foreach ($applications as $app) {
            echo sprintf("  %-15s | Age: %2d | %-8s | R%5.2f\n", 
                        $app['name'], $app['age'], $app['permit_type'], $app['price']);
        }
    }
}

// Run module if called directly
if (basename($_SERVER['PHP_SELF']) == 'parking.php') {
    processParkingPermits();
}
?>