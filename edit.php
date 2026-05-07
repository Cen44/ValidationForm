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

$stmt = $pdo->prepare('SELECT * FROM students WHERE id = :id AND edit_token = :token');
$stmt->execute([
    ':id' => $id,
    ':token' => $token,
]);
$student = $stmt->fetch();

if (!$student) {
    http_response_code(403);
    exit('Access denied.');
}

$errors = [];
$values = [
    'full_name' => $student['full_name'],
    'email' => $student['email'],
    'course' => $student['course'],
    'phone' => $student['phone'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = validate_student($_POST);
    $errors = $result['errors'];
    $values = $result['values'];

    if ($errors === []) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE students SET full_name = :full_name, email = :email, course = :course, phone = :phone WHERE id = :id AND edit_token = :token'
            );
            $stmt->execute([
                ':full_name' => $values['full_name'],
                ':email' => $values['email'],
                ':course' => $values['course'],
                ':phone' => $values['phone'],
                ':id' => $id,
                ':token' => $token,
            ]);

            header('Location: index.php?message=Student updated successfully');
            exit;
        } catch (PDOException $exception) {
            $errors['email'] = 'That email address is already saved.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
    <script defer src="validation.js"></script>
</head>
<body>
    <main class="shell">
        <section class="toolbar">
            <div>
                <p class="eyebrow">Update</p>
                <h1>Edit Student</h1>
            </div>
            <a class="button secondary" href="index.php">View records</a>
        </section>

        <?php include __DIR__ . '/student-form.php'; ?>
    </main>
</body>
</html>

