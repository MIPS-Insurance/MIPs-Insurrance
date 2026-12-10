<?php
session_set_cookie_params([
  'lifetime' => 0,
  'path' => '/',
  'secure' => false,
  'httponly' => true,
  'samesite' => 'Lax'
]);
session_start();
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['success' => false, 'error' => 'POST required']);
  exit;
}

if (!isset($_POST['csrf_token'], $_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], (string) $_POST['csrf_token'])) {
  http_response_code(403);
  echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
  exit;
}

$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$coverage = trim((string) ($_POST['coverage'] ?? ''));
$subject = trim((string) ($_POST['subject'] ?? ''));

if ($name === '' || $email === '' || $coverage === '' || $subject === '') {
  http_response_code(422);
  echo json_encode(['success' => false, 'error' => 'All fields are required']);
  exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  http_response_code(422);
  echo json_encode(['success' => false, 'error' => 'Invalid email address']);
  exit;
}

if (!isset($_SESSION['quote_data'])) {
  $_SESSION['quote_data'] = [];
}
$_SESSION['quote_data']['name'] = $name;
$_SESSION['quote_data']['email'] = $email;
$_SESSION['quote_data']['coverage'] = $coverage;
$_SESSION['quote_data']['subject'] = $subject;

http_response_code(303);
header('Location: ../quote-step2.php');
exit;
