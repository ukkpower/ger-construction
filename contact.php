<?php
$recipient = 'info@jerconstruction.ie';
$redirect = 'contact-us.html';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method Not Allowed';
    exit;
}

$honeypot = trim($_POST['company'] ?? '');
if ($honeypot !== '') {
    header('Location: ' . $redirect . '?sent=1');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

$errors = [];
if ($name === '') {
    $errors[] = 'name';
}
if ($message === '') {
    $errors[] = 'message';
}
if ($email === '' && $phone === '') {
    $errors[] = 'contact';
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'email';
}

if ($errors) {
    header('Location: ' . $redirect . '?error=1');
    exit;
}

$clean = static function ($value) {
    $value = str_replace(["\r", "\n"], ' ', $value);
    return trim($value);
};

$subjectLine = $subject !== '' ? $subject : 'New contact form enquiry';
$subjectLine = $clean($subjectLine);

$bodyLines = [
    'New enquiry from the website contact form:',
    '',
    'Name: ' . $clean($name),
    'Email: ' . ($email !== '' ? $clean($email) : 'Not provided'),
    'Phone: ' . ($phone !== '' ? $clean($phone) : 'Not provided'),
    'Subject: ' . ($subject !== '' ? $clean($subject) : 'Not provided'),
    '',
    'Message:',
    $message,
];

$headers = [
    'From: JER Construction Website <no-reply@jerconstruction.ie>',
    'Reply-To: ' . ($email !== '' ? $clean($email) : 'no-reply@jerconstruction.ie'),
    'Content-Type: text/plain; charset=UTF-8',
];

$sent = mail($recipient, $subjectLine, implode("\n", $bodyLines), implode("\r\n", $headers));

if ($sent) {
    header('Location: ' . $redirect . '?sent=1');
    exit;
}

header('Location: ' . $redirect . '?error=1');
exit;
