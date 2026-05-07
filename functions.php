<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function clean_input(string $value): string
{
    return trim($value);
}

function validate_student(array $data): array
{
    $errors = [];

    $fullName = clean_input($data['full_name'] ?? '');
    $email = clean_input($data['email'] ?? '');
    $course = clean_input($data['course'] ?? '');
    $phone = clean_input($data['phone'] ?? '');

    if ($fullName === '' || !preg_match('/^[a-zA-Z\s\'-]{2,80}$/', $fullName)) {
        $errors['full_name'] = 'Enter a valid name using letters, spaces, hyphens, or apostrophes.';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
        $errors['email'] = 'Enter a valid email address.';
    }

    if ($course === '' || !preg_match('/^[a-zA-Z0-9\s#&().+-]{2,80}$/', $course)) {
        $errors['course'] = 'Enter a valid course name.';
    }

    if ($phone === '' || !preg_match('/^[0-9+\s-]{7,20}$/', $phone)) {
        $errors['phone'] = 'Enter a valid phone number.';
    }

    return [
        'errors' => $errors,
        'values' => [
            'full_name' => $fullName,
            'email' => $email,
            'course' => $course,
            'phone' => $phone,
        ],
    ];
}

function create_edit_token(): string
{
    return bin2hex(random_bytes(32));
}

