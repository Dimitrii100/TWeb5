<?php
// ajax_contact.php — endpoint AJAX pentru trimiterea mesajului
require_once 'config.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Metodă nepermisă.']);
    exit;
}

$name    = trim($_POST['name']    ?? '');
$email   = trim($_POST['email']   ?? '');
$phone   = trim($_POST['phone']   ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

$errors = [];

if (strlen($name) < 3)
    $errors['name'] = 'Numele este obligatoriu (minim 3 caractere).';
if (!filter_var($email, FILTER_VALIDATE_EMAIL))
    $errors['email'] = 'Introduceți o adresă de email validă.';
if ($phone !== '' && !preg_match('/^\d{9}$/', preg_replace('/[\s\-]/', '', $phone)))
    $errors['phone'] = 'Numărul trebuie să conțină 9 cifre.';
if (!in_array($subject, ['recomandare', 'informatie', 'colaborare', 'altele']))
    $errors['subject'] = 'Vă rugăm alegeți un subiect.';
if (strlen($message) < 20)
    $errors['message'] = 'Mesajul trebuie să conțină cel puțin 20 de caractere.';

if (!empty($errors)) {
    echo json_encode(['status' => 'error', 'errors' => $errors]);
    exit;
}

$stmt = db()->prepare(
    'INSERT INTO mesaje (nume, email, telefon, subiect, mesaj)
     VALUES (:nume, :email, :telefon, :subiect, :mesaj)'
);
$stmt->execute([
    ':nume'    => $name,
    ':email'   => $email,
    ':telefon' => $phone,
    ':subiect' => $subject,
    ':mesaj'   => $message,
]);

echo json_encode(['status' => 'ok']);
