<?php
session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => false, 'httponly' => true, 'samesite' => 'Lax']);
session_start();

function redirectWithError(string $message): never {
  $_SESSION['flash_error'] = $message;
  header('Location: ../quote-step2.php', true, 303);
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo 'POST required';
  exit;
}

if (!isset($_POST['csrf_token'], $_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], (string) $_POST['csrf_token'])) {
  http_response_code(403);
  echo 'Invalid CSRF token';
  exit;
}

if (!isset($_SESSION['quote_data'])) {
  redirectWithError('Please complete step 1 first.');
}

$address = trim((string) ($_POST['address'] ?? ''));
$phone = trim((string) ($_POST['phone'] ?? ''));
$birthDate = trim((string) ($_POST['birth_date'] ?? ''));
$documentType = trim((string) ($_POST['document_type'] ?? ''));

if ($address === '' || $phone === '' || $birthDate === '' || $documentType === '') {
  http_response_code(422);
  redirectWithError('Address, cellphone number, date of birth, and document type are required.');
}

if (!preg_match('/^[0-9+() -]{10,15}$/', $phone)) {
  http_response_code(422);
  redirectWithError('Enter a valid cellphone number.');
}

if (!isset($_FILES['document']) || $_FILES['document']['error'] === UPLOAD_ERR_NO_FILE) {
  http_response_code(422);
  redirectWithError('A document is required.');
}

$file = $_FILES['document'];
if ($file['error'] !== UPLOAD_ERR_OK) {
  http_response_code(422);
  redirectWithError('Upload failed.');
}

if ($file['size'] > 2 * 1024 * 1024) {
  http_response_code(413);
  redirectWithError('File exceeds the 2 MB limit.');
}

$allowedTypes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'application/pdf' => 'pdf'];
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file['tmp_name']);
if (!isset($allowedTypes[$mime])) {
  http_response_code(415);
  redirectWithError('Only JPG, PNG, and PDF files are allowed.');
}

$generatedName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mime];
$uploadDir = dirname(__DIR__) . '/uploads';
if (!move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $generatedName)) {
  http_response_code(500);
  redirectWithError('Could not store the upload.');
}

$submission = $_SESSION['quote_data'] ?? [];
$submission['address'] = $address;
$submission['phone'] = $phone;
$submission['birth_date'] = $birthDate;
$submission['document_type'] = $documentType;
$submission['document_original_name'] = basename($file['name']);
$submission['document_stored_name'] = $generatedName;
$submission['document_stored_path'] = 'uploads/' . $generatedName;
$submission['submitted_at'] = gmdate('Y-m-d\TH:i:s\Z');

$submissionDir = dirname(__DIR__) . '/data/submissions';
$submissionId = bin2hex(random_bytes(12));
$submissionFile = $submissionDir . '/quote-' . $submissionId . '.json';

if (file_put_contents($submissionFile, json_encode($submission, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX) === false) {
  http_response_code(500);
  redirectWithError('Could not save the quote details.');
}

$_SESSION['flash_success'] = 'Saved';
$_SESSION['last_upload'] = 'uploads/' . $generatedName;
$_SESSION['last_upload_original'] = basename($file['name']);
$_SESSION['submission_file'] = 'data/submissions/quote-' . $submissionId . '.json';
unset($_SESSION['quote_data']);
header('Location: ../success.php', true, 303);
exit;
