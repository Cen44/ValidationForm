<?php
declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$token = clean_input($_GET['token'] ?? '');

if (!$id || $token === '') {
    http_response_code(400);
    exit('Invalid request.');
}

$stmt = $pdo->prepare('SELECT id, full_name FROM students WHERE id = :id AND edit_token = :token');
$stmt->execute([
    ':id' => $id,
    ':token' => $token,
]);
$student = $stmt->fetch();

if (!$student) {
    http_response_code(403);
    exit('Access denied.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedToken = clean_input($_POST['token'] ?? '');

    if (!hash_equals($token, $postedToken)) {
        http_response_code(403);
        exit('Access denied.');
    }

    $stmt = $pdo->prepare('DELETE FROM students WHERE id = :id AND edit_token = :token');
    $stmt->execute([
        ':id' => $id,
        ':token' => $token,
    ]);

    header('Location: index.php?message=Student deleted successfully');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="shell narrow">
        <section class="panel confirm">
            <p class="eyebrow">Delete</p>
            <h1>Delete <?= e($student['full_name']) ?>?</h1>
            <p>This action removes the student record from the database.</p>
            <form method="post">
                <input type="hidden" name="token" value="<?= e($token) ?>">
                <div class="form-actions">
                    <button class="button danger-button" type="submit">Delete record</button>
                    <a class="button secondary" href="index.php">Cancel</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>

