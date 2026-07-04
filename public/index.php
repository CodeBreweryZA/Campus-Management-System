<?php
session_start();
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../src/helpers.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Campus Management System</h1>
            <p>Select a module to continue:</p>
        </header>
        <div class="modules">
            <a href="parking.php" class="card">
                <span class="card-icon">&#x1F6CD;</span>
                <h2>Parking Permit Management</h2>
                <p>Issue parking permits to students, staff, and visitors</p>
            </a>
            <a href="library.php" class="card">
                <span class="card-icon">&#x1F4DA;</span>
                <h2>Library Borrowing &amp; Fine Management</h2>
                <p>Manage book borrowing, returns, and late return fines</p>
            </a>
            <a href="performance.php" class="card">
                <span class="card-icon">&#x1F4CA;</span>
                <h2>Student Performance Analytics</h2>
                <p>Calculate student averages, grades, and class statistics</p>
            </a>
        </div>
    </div>
</body>
</html>
