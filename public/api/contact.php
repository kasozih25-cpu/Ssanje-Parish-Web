<?php
declare(strict_types=1);

$expectsJson = strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false;

function respond(int $status, string $message, bool $expectsJson): void
{
    http_response_code($status);

    if (!$expectsJson) {
        $result = $status >= 200 && $status < 300 ? 'sent' : 'error';
        header('Location: ../contact.html?status=' . $result . '#contact', true, 303);
        exit;
    }

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['message' => $message], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function postedString(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    respond(405, 'This endpoint only accepts form submissions.', $expectsJson);
}

$name = postedString('name');
$email = postedString('email');
$subject = postedString('subject');
$message = postedString('message');
$honeypot = postedString('website');

if ($honeypot !== '') {
    respond(200, 'Message sent successfully. We will get back to you soon.', $expectsJson);
}

$subjects = [
    'general' => 'General Inquiry',
    'parish' => 'Support - Parish',
    'farm' => 'Support - Ssanje Agricultural Institute',
    'health' => 'Support - Health Centre',
    'accommodation' => 'Support - Guest Inn',
    'organisations' => 'Support - Organisations',
    'donation' => 'Support - Education',
    'other' => 'Support - Community Projects',
];

if ($name === '' || strlen($name) > 120) {
    respond(422, 'Please enter your name (up to 120 characters).', $expectsJson);
}

if (strlen($email) > 254 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    respond(422, 'Please enter a valid email address.', $expectsJson);
}

if (!isset($subjects[$subject])) {
    respond(422, 'Please choose a valid message topic.', $expectsJson);
}

if ($message === '' || strlen($message) > 5000) {
    respond(422, 'Please enter a message of up to 5,000 characters.', $expectsJson);
}

$recipients = 'inlugesera@gmail.com, kasozih25@mru.ac.ug';
$mailSubject = 'Ssanje Parish Website: ' . $subjects[$subject];
$mailBody = "New message from the Ssanje Parish website\n\n"
    . "Name: {$name}\n"
    . "Email: {$email}\n"
    . "Topic: {$subjects[$subject]}\n\n"
    . "Message:\n{$message}\n";

$headers = [
    'Reply-To: ' . $email,
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
];

$fromEmail = getenv('CONTACT_FROM_EMAIL');
if ($fromEmail !== false && filter_var($fromEmail, FILTER_VALIDATE_EMAIL) !== false) {
    $headers[] = 'From: Ssanje Parish Website <' . $fromEmail . '>';
}

if (!@mail($recipients, $mailSubject, $mailBody, implode("\r\n", $headers))) {
    error_log('Ssanje Parish contact form could not send mail; check the PHP mail transport configuration.');
    respond(500, 'Your message could not be sent right now. Please try again later.', $expectsJson);
}

respond(200, 'Message sent successfully. We will get back to you soon.', $expectsJson);