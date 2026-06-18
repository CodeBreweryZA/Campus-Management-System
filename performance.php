<?php
/**
 * Student Performance Analytics Module
 * Requirements: 4+ students, 6+ marks each, averages, results, top student, class statistics
 */

require_once 'functions.php';

// Student data with nested arrays
$students = [
    'S001' => [
        'name' => 'Alice Wonderland',
        'marks' => [85, 92, 78, 88, 91, 87],
        'subjects' => ['Math', 'Science', 'English', 'History', 'Art', 'Computing']
    ],
    'S002' => [
        'name' => 'Bob Builder',
        'marks' => [65, 70, 62, 68, 72, 66],
        'subjects' => ['Math', 'Science', 'English', 'History', 'Art', 'Computing']
    ],
    'S003' => [
        'name' => 'Charlie Brown',
        'marks' => [45, 50, 48, 52, 44, 47],
        'subjects' => ['Math', 'Science', 'English', 'History', 'Art', 'Computing']
    ],
    'S004' => [
        'name' => 'Diana Prince',
        'marks' => [95, 98, 94, 96, 97, 95],
        'subjects' => ['Math', 'Science', 'English', 'History', 'Art', 'Computing']
    ],
    'S005' => [
        'name' => 'Edward Elric',
        'marks' => [75, 72, 78, 74, 76, 73],
        'subjects' => ['Math', 'Science', 'English', 'History', 'Art', 'Computing']
    ]
];

function calculateAverage($marks) {
    if (empty($marks)) return 0;
    return array_sum($marks) / count($marks);
}

function determineResult($average) {
    if ($average >= 75) {
        return ['status' => 'Distinction', 'color' => COLOR_GREEN];
    } elseif ($average >= 50) {
        return ['status' => 'Pass', 'color' => COLOR_BLUE];
    } else {
        return ['status' => 'Fail', 'color' => COLOR_RED];
    }
}

function validateMark($mark) {
    return is_numeric($mark) && $mark >= 0 && $mark <= 100;
}

function addNewStudent(&$students) {
    echo "\nEnter student name: ";
    $name = trim(fgets(STDIN));
    
    if (empty($name)) {
        printError("Name cannot be empty!");
        return;
    }
    
    $marks = [];
    $subjects = ['Math', 'Science', 'English', 'History', 'Art', 'Computing'];
    
    echo "Enter 6 marks (0-100):\n";
    for ($i = 0; $i < 6; $i++) {
        while (true) {
            echo "  {$subjects[$i]}: ";
            $mark = trim(fgets(STDIN));
            if (validateMark($mark)) {
                $marks[] = floatval($mark);
                break;
            } else {
                printError("Invalid mark! Please enter a number between 0 and 100.");
            }
        }
    }
    
    $newId = 'S' . str_pad(count($students) + 1, 3, '0', STR_PAD_LEFT);
    $students[$newId] = [
        'name' => $name,
        'marks' => $marks,
        'subjects' => $subjects
    ];
    
    printSuccess("Student added successfully! ID: $newId");
}

function generatePerformanceReport($students) {
    printHeader("STUDENT PERFORMANCE ANALYTICS REPORT");
    
    $studentResults = [];
    $classAverages = [];
    $topStudent = null;
    $topAverage = 0;
    $lowestAverage = 100;
    $classTotal = 0;
    
    echo "\n" . COLOR_CYAN . str_repeat("=", 70) . COLOR_RESET . "\n";
    echo sprintf("%-15s %-20s %-12s %-15s\n", "Student ID", "Name", "Average", "Result");
    echo COLOR_CYAN . str_repeat("-", 70) . COLOR_RESET . "\n";
    
    foreach ($students as $id => $student) {
        $average = calculateAverage($student['marks']);
        $result = determineResult($average);
        $classAverages[] = $average;
        $classTotal += $average;
        
        // Track top and lowest performing students
        if ($average > $topAverage) {
            $topAverage = $average;
            $topStudent = ['id' => $id, 'name' => $student['name'], 'average' => $average];
        }
        
        if ($average < $lowestAverage) {
            $lowestAverage = $average;
        }
        
        $studentResults[$id] = [
            'name' => $student['name'],
            'average' => $average,
            'result' => $result['status'],
            'marks' => $student['marks']
        ];
        
        echo sprintf("%-15s %-20s %-8.2f    %s%s%s\n", 
                    $id, 
                    substr($student['name'], 0, 20), 
                    $average,
                    $result['color'],
                    $result['status'],
                    COLOR_RESET);
    }
    
    echo COLOR_CYAN . str_repeat("=", 70) . COLOR_RESET . "\n";
    
    // Class Statistics
    $classAverage = $classTotal / count($students);
    
    echo "\n" . COLOR_YELLOW . "CLASS STATISTICS:" . COLOR_RESET . "\n";
    echo str_repeat("-", 40) . "\n";
    echo sprintf("Highest Class Average: %.2f (%s)\n", $topAverage, $topStudent['name']);
    echo sprintf("Lowest Class Average: %.2f\n", $lowestAverage);
    echo sprintf("Overall Class Average: %.2f\n", $classAverage);
    
    // Count results distribution
    $distinctions = 0;
    $passes = 0;
    $fails = 0;
    
    foreach ($studentResults as $result) {
        switch($result['result']) {
            case 'Distinction': $distinctions++; break;
            case 'Pass': $passes++; break;
            case 'Fail': $fails++; break;
        }
    }
    
    echo "\n" . COLOR_YELLOW . "RESULT DISTRIBUTION:" . COLOR_RESET . "\n";
    echo str_repeat("-", 40) . "\n";
    echo "Distinctions: $distinctions\n";
    echo "Passes: $passes\n";
    echo "Fails: $fails\n";
    
    // Detailed marks for each student
    echo "\n" . COLOR_YELLOW . "DETAILED MARKS BREAKDOWN:" . COLOR_RESET . "\n";
    echo str_repeat("=", 80) . "\n";
    
    foreach ($students as $id => $student) {
        echo "\n" . COLOR_CYAN . $student['name'] . " ($id)" . COLOR_RESET . "\n";
        echo str_repeat("-", 50) . "\n";
        
        for ($i = 0; $i < count($student['subjects']); $i++) {
            $mark = $student['marks'][$i];
            $color = $mark >= 50 ? COLOR_GREEN : COLOR_RED;
            echo sprintf("  %-12s: %s%3d%s\n", 
                        $student['subjects'][$i], 
                        $color, 
                        $mark, 
                        COLOR_RESET);
        }
        echo sprintf("  %-12s: %.2f\n", "AVERAGE", calculateAverage($student['marks']));
    }
    
    return $studentResults;
}

function processPerformanceModule() {
    global $students;
    
    while (true) {
        printHeader("STUDENT PERFORMANCE ANALYTICS SYSTEM");
        echo "\n1. View Performance Report\n";
        echo "2. Add New Student\n";
        echo "3. View Top Student\n";
        echo "4. Exit Performance Module\n";
        echo "\nSelect option: ";
        
        $choice = trim(fgets(STDIN));
        
        switch($choice) {
            case '1':
                generatePerformanceReport($students);
                break;
                
            case '2':
                addNewStudent($students);
                break;
                
            case '3':
                printHeader("TOP PERFORMING STUDENT");
                $results = generatePerformanceReport($students);
                // Find top student from report
                $topAverage = 0;
                $topStudent = null;
                foreach ($students as $id => $student) {
                    $avg = calculateAverage($student['marks']);
                    if ($avg > $topAverage) {
                        $topAverage = $avg;
                        $topStudent = ['id' => $id, 'name' => $student['name'], 'average' => $avg];
                    }
                }
                if ($topStudent) {
                    echo "\n" . COLOR_GREEN . "🏆 TOP STUDENT: {$topStudent['name']} (ID: {$topStudent['id']})" . COLOR_RESET . "\n";
                    echo "Average Score: " . number_format($topStudent['average'], 2) . "%\n";
                }
                break;
                
            case '4':
                printInfo("Exiting Performance Module...");
                return;
                
            default:
                printError("Invalid option!");
        }
        
        waitForEnter();
    }
}

if (basename($_SERVER['PHP_SELF']) == 'performance.php') {
    processPerformanceModule();
}
?>