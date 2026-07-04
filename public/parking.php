<?php
session_start();
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/Parking/ParkingManager.php';

$manager = new ParkingManager($_SESSION['parking_permits']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $manager->issuePermits(
        $_POST['applicant_name'] ?? [],
        $_POST['applicant_age'] ?? [],
        $_POST['permit_type'] ?? []
    );
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parking Permit Management</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="nav-bar">
            <span class="title">Parking Permit Management</span>
            <a href="index.php" class="btn btn-secondary">&larr; Main Menu</a>
        </div>

        <?php if ($manager->getMessage()): ?>
            <div class="success"><?php echo $manager->getMessage(); ?></div>
        <?php endif; ?>

        <?php if ($manager->hasErrors()): ?>
            <div class="error"><?php echo implode('<br>', $manager->getErrors()); ?></div>
        <?php endif; ?>

        <div class="section">
            <h3>Apply for Parking Permits</h3>
            <p>Enter up to 5 applications at once (all fields required):</p>
            <form method="POST" action="">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                <fieldset>
                    <legend>Application <?php echo $i; ?></legend>
                    <div class="form-group">
                        <label for="name_<?php echo $i; ?>">Full Name:</label>
                        <input type="text" name="applicant_name[]" id="name_<?php echo $i; ?>" class="form-control" placeholder="Enter full name">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="age_<?php echo $i; ?>">Age:</label>
                            <input type="number" name="applicant_age[]" id="age_<?php echo $i; ?>" class="form-control" min="0" max="120" placeholder="Age">
                        </div>
                        <div class="form-group">
                            <label for="type_<?php echo $i; ?>">Permit Type:</label>
                            <select name="permit_type[]" id="type_<?php echo $i; ?>" class="form-control">
                                <option value="">-- Select --</option>
                                <option value="Student">Student - <?php echo formatCurrency(STUDENT_PRICE); ?></option>
                                <option value="Staff">Staff - <?php echo formatCurrency(STAFF_PRICE); ?></option>
                                <option value="Visitor">Visitor - <?php echo formatCurrency(VISITOR_PRICE); ?></option>
                            </select>
                        </div>
                    </div>
                </fieldset>
                <?php endfor; ?>
                <button type="submit" class="btn" style="margin-top: 10px;">Submit Applications</button>
            </form>
        </div>

        <?php $summary = $manager->getSummary(); if ($summary): ?>
        <div class="summary-box">
            <h3>Permit Sales Summary</h3>
            <p><strong>Total Permits Issued:</strong> <?php echo count($manager->getPermits()); ?></p>
            <table>
                <thead>
                    <tr>
                        <th>Permit Type</th>
                        <th>Quantity Sold</th>
                        <th>Price per Unit</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Student</td>
                        <td><?php echo $summary['Student']; ?></td>
                        <td><?php echo formatCurrency(STUDENT_PRICE); ?></td>
                        <td><?php echo formatCurrency($summary['Student'] * STUDENT_PRICE); ?></td>
                    </tr>
                    <tr>
                        <td>Staff</td>
                        <td><?php echo $summary['Staff']; ?></td>
                        <td><?php echo formatCurrency(STAFF_PRICE); ?></td>
                        <td><?php echo formatCurrency($summary['Staff'] * STAFF_PRICE); ?></td>
                    </tr>
                    <tr>
                        <td>Visitor</td>
                        <td><?php echo $summary['Visitor']; ?></td>
                        <td><?php echo formatCurrency(VISITOR_PRICE); ?></td>
                        <td><?php echo formatCurrency($summary['Visitor'] * VISITOR_PRICE); ?></td>
                    </tr>
                    <tr style="font-weight: bold; background-color: #d4edda;">
                        <td colspan="3">Total Revenue</td>
                        <td><?php echo formatCurrency($summary['total_revenue']); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <?php if (!empty($manager->getPermits())): ?>
        <h3>All Issued Permits</h3>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Type</th>
                    <th>Issue Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($manager->getPermits() as $index => $permit): ?>
                <tr>
                    <td><?php echo $index + 1; ?></td>
                    <td><?php echo htmlspecialchars($permit['name']); ?></td>
                    <td><?php echo $permit['age']; ?></td>
                    <td><?php echo $permit['type']; ?></td>
                    <td><?php echo $permit['issue_date']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</body>
</html>
