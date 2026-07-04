<?php
session_start();
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/Performance/PerformanceAnalytics.php';

$analytics = new PerformanceAnalytics();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $analytics->processStudents(
        $_POST['student_name'] ?? [],
        $_POST['marks'] ?? []
    );
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Performance Analytics</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="nav-bar">
            <span class="title">Student Performance Analytics</span>
            <a href="index.php" class="btn btn-secondary">&larr; Main Menu</a>
        </div>

        <?php if ($analytics->getMessage()): ?>
            <div class="success"><?php echo $analytics->getMessage(); ?></div>
        <?php endif; ?>

        <?php if ($analytics->hasErrors()): ?>
            <div class="error"><?php echo implode('<br>', $analytics->getErrors()); ?></div>
        <?php endif; ?>

        <div class="section">
            <h3>Enter Student Data</h3>
            <p><strong>Required:</strong> Exactly 4 students with at least 6 marks each (0-100 range).</p>
            <form method="POST" action="">
                <?php for ($s = 1; $s <= 4; $s++): ?>
                <fieldset>
                    <legend>Student <?php echo $s; ?></legend>
                    <div class="form-group">
                        <label for="name_<?php echo $s; ?>">Student Name:</label>
                        <input type="text" name="student_name[]" id="name_<?php echo $s; ?>" class="form-control" required placeholder="Enter full name">
                    </div>
                    <div class="form-group">
                        <label>Marks (minimum 6, range 0-100):</label>
                        <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-top: 6px;">
                            <?php for ($m = 1; $m <= 8; $m++): ?>
                                <input type="text" name="marks[<?php echo $s - 1; ?>][]" size="5" class="form-control" style="width: 80px;" placeholder="M<?php echo $m; ?>" <?php echo $m <= 6 ? 'required' : ''; ?>>
                            <?php endfor; ?>
                        </div>
                        <small style="color: #6c757d; display: block; margin-top: 6px;">First 6 marks required, additional marks optional</small>
                    </div>
                </fieldset>
                <?php endfor; ?>
                <button type="submit" class="btn" style="margin-top: 10px;">Calculate Results</button>
            </form>
        </div>

        <?php $results = $analytics->getResults(); if ($results): ?>
        <h3>Student Results</h3>
        <table>
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Marks</th>
                    <th>Average (%)</th>
                    <th>Final Result</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results['students'] as $student): ?>
                <tr>
                    <td><?php echo htmlspecialchars($student['name']); ?></td>
                    <td><?php echo implode(', ', $student['marks']); ?></td>
                    <td><strong><?php echo number_format($student['average'], 2); ?>%</strong></td>
                    <td class="<?php echo strtolower($student['result']); ?>">
                        <?php echo $student['result']; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if ($results['top_student']): ?>
        <div class="top-student">
            <h3>&#x1F3C6; Top Performing Student</h3>
            <p>
                <strong><?php echo htmlspecialchars($results['top_student']['name']); ?></strong>
                with an average of
                <strong><?php echo number_format($results['top_student']['average'], 2); ?>%</strong>
                (Result: <?php echo $results['top_student']['result']; ?>)
            </p>
        </div>
        <?php endif; ?>

        <div class="stats-box">
            <h3>Class Statistics</h3>
            <table>
                <tr>
                    <th>Metric</th>
                    <th>Value</th>
                </tr>
                <tr>
                    <td>Highest Average</td>
                    <td><strong><?php echo number_format($results['stats']['highest'], 2); ?>%</strong></td>
                </tr>
                <tr>
                    <td>Lowest Average</td>
                    <td><strong><?php echo number_format($results['stats']['lowest'], 2); ?>%</strong></td>
                </tr>
                <tr style="background-color: #d4edda;">
                    <td><strong>Class Average</strong></td>
                    <td><strong><?php echo number_format($results['stats']['class_average'], 2); ?>%</strong></td>
                </tr>
                <tr>
                    <td>Total Students</td>
                    <td><?php echo count($results['students']); ?></td>
                </tr>
            </table>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
