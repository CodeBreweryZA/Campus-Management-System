<?php
session_start();
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/Library/LibraryManager.php';

$manager = new LibraryManager($_SESSION['library_data']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    switch ($action) {
        case 'add_user':
            $manager->addUser($_POST['new_user_name'] ?? '');
            break;
        case 'borrow_book':
            $manager->borrowBook(
                $_POST['borrow_user'] ?? '',
                $_POST['book_title'] ?? '',
                $_POST['book_category'] ?? '',
                $_POST['due_date'] ?? ''
            );
            break;
        case 'return_book':
            $manager->returnBook(
                $_POST['return_user'] ?? '',
                $_POST['return_book_title'] ?? '',
                $_POST['return_date'] ?? ''
            );
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Borrowing & Fine Management</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="nav-bar">
            <span class="title">Library Borrowing &amp; Fine Management</span>
            <a href="index.php" class="btn btn-secondary">&larr; Main Menu</a>
        </div>

        <?php if ($manager->getMessage()): ?>
            <div class="success"><?php echo $manager->getMessage(); ?></div>
        <?php endif; ?>

        <?php if ($manager->hasErrors()): ?>
            <div class="error"><?php echo implode('<br>', $manager->getErrors()); ?></div>
        <?php endif; ?>

        <div class="section">
            <h3>Add New Library User</h3>
            <form method="POST" action="">
                <input type="hidden" name="action" value="add_user">
                <div class="form-row">
                    <div class="form-group">
                        <label for="new_user_name">User Name:</label>
                        <input type="text" name="new_user_name" id="new_user_name" class="form-control" required placeholder="Enter user name">
                    </div>
                    <div class="form-group" style="display: flex; align-items: flex-end;">
                        <button type="submit" class="btn">Add User</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="section">
            <h3>Borrow a Book</h3>
            <form method="POST" action="">
                <input type="hidden" name="action" value="borrow_book">
                <div class="form-group">
                    <label for="borrow_user">Select User:</label>
                    <select name="borrow_user" id="borrow_user" class="form-control" required>
                        <option value="">-- Select User --</option>
                        <?php foreach ($manager->getUsers() as $user): ?>
                            <option value="<?php echo htmlspecialchars($user['name']); ?>">
                                <?php echo htmlspecialchars($user['name']); ?>
                                (Fines: <?php echo formatCurrency($user['fines']); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="book_title">Book Title:</label>
                        <input type="text" name="book_title" id="book_title" class="form-control" required placeholder="Enter book title">
                    </div>
                    <div class="form-group">
                        <label for="book_category">Category:</label>
                        <select name="book_category" id="book_category" class="form-control" required>
                            <option value="">-- Select Category --</option>
                            <option value="Textbook">Textbook (<?php echo formatCurrency(TEXTBOOK_RATE); ?>/day late)</option>
                            <option value="Journal">Journal (<?php echo formatCurrency(JOURNAL_RATE); ?>/day late)</option>
                            <option value="Reference">Reference Book (<?php echo formatCurrency(REFERENCE_RATE); ?>/day late)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="due_date">Due Date:</label>
                        <input type="date" name="due_date" id="due_date" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn">Borrow Book</button>
            </form>
        </div>

        <div class="section">
            <h3>Return a Book</h3>
            <form method="POST" action="">
                <input type="hidden" name="action" value="return_book">
                <div class="form-group">
                    <label for="return_user">Select User:</label>
                    <select name="return_user" id="return_user" class="form-control" required>
                        <option value="">-- Select User --</option>
                        <?php foreach ($manager->getUsers() as $user): ?>
                            <option value="<?php echo htmlspecialchars($user['name']); ?>">
                                <?php echo htmlspecialchars($user['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="return_book_title">Book Title (exact match):</label>
                        <input type="text" name="return_book_title" id="return_book_title" class="form-control" required placeholder="Enter exact book title">
                    </div>
                    <div class="form-group">
                        <label for="return_date">Return Date:</label>
                        <input type="date" name="return_date" id="return_date" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn">Return Book</button>
            </form>
        </div>

        <h3>All Library Users</h3>
        <?php $users = $manager->getUsers(); if (empty($users)): ?>
            <p>No users registered yet. Add a user to begin.</p>
        <?php else: ?>
            <?php foreach ($users as $user): ?>
            <div class="user-card">
                <h4><?php echo htmlspecialchars($user['name']); ?></h4>
                <p>
                    <strong>Outstanding Fines:</strong>
                    <span class="<?php echo $user['fines'] > MAX_OUTSTANDING_FINE ? 'fine-high' : ''; ?>">
                        <?php echo formatCurrency($user['fines']); ?>
                    </span>
                    <?php if ($user['fines'] > MAX_OUTSTANDING_FINE): ?>
                        <span class="fine-high">(BORROWING BLOCKED)</span>
                    <?php endif; ?>
                </p>
                <h5>Currently Borrowed Books (<?php echo count($user['books']); ?>):</h5>
                <?php if (empty($user['books'])): ?>
                    <p>No books currently borrowed.</p>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Due Date</th>
                                <th>Borrow Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($user['books'] as $book): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($book['title']); ?></td>
                                <td><?php echo $book['category']; ?></td>
                                <td><?php echo $book['due_date']; ?></td>
                                <td><?php echo $book['borrow_date']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>
