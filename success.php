<?php
session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => false, 'httponly' => true, 'samesite' => 'Lax']);
session_start();
require __DIR__ . '/includes/layout.php';
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
renderHeader('Quote submitted | MIPS Insurance');

$flashSuccess = $_SESSION['flash_success'] ?? null;
$submissionFile = $_SESSION['submission_file'] ?? null;
$lastUpload = $_SESSION['last_upload'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['submission_file'], $_SESSION['last_upload'], $_SESSION['last_upload_original']);
?>

<?php if ($flashSuccess !== null): ?>
  <div class="flash-message"><strong><?= htmlspecialchars($flashSuccess, ENT_QUOTES, 'UTF-8') ?></strong></div>
<?php endif; ?>

<section class="quote-section">
  <div class="quote-copy">
    <span class="section-kicker">Complete</span>
    <h1>Your quote was submitted</h1>
  </div>
  <?php if ($submissionFile !== null && $lastUpload !== null): ?>
    <div class="submission-record">
      <p><strong>Saved!</strong> Your quote request has been recorded.</p>
      <p><strong>Submission record:</strong> <?= htmlspecialchars($submissionFile, ENT_QUOTES, 'UTF-8') ?></p>
      <p><strong>Uploaded document:</strong> <?= htmlspecialchars($lastUpload, ENT_QUOTES, 'UTF-8') ?></p>
    </div>
  <?php endif; ?>
  <a class="btn btn-primary" href="quote.php">Start another quote <span>→</span></a>
</section>

<?php renderFooter(); ?>
