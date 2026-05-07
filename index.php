<?php
declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/functions.php';

$message = clean_input($_GET['message'] ?? '');
$students = $pdo->query('SELECT id, full_name, email, course, phone, edit_token, created_at FROM students ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Student CRUD</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="shell">
        <section class="toolbar">
            <div>
                <p class="eyebrow">ICE Activity 4</p>
                <h1>Secure Student Records</h1>
            </div>
            <a class="button" href="create.php">Add student</a>
        </section>

        <?php if ($message !== ''): ?>
            <p class="notice"><?= e($message) ?></p>
        <?php endif; ?>

        <section class="panel">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Phone</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($students) === 0): ?>
                        <tr>
                            <td colspan="6" class="empty">No records yet.</td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td data-label="Name"><?= e($student['full_name']) ?></td>
                            <td data-label="Email"><?= e($student['email']) ?></td>
                            <td data-label="Course"><?= e($student['course']) ?></td>
                            <td data-label="Phone"><?= e($student['phone']) ?></td>
                            <td data-label="Created"><?= e($student['created_at']) ?></td>
                            <td data-label="Actions" class="actions">
                                <a href="edit.php?id=<?= (int) $student['id'] ?>&token=<?= e($student['edit_token']) ?>">Edit</a>
                                <a class="danger" href="delete.php?id=<?= (int) $student['id'] ?>&token=<?= e($student['edit_token']) ?>">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
