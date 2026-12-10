<?php
session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => false, 'httponly' => true, 'samesite' => 'Lax']);
session_start();
if (!isset($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
require __DIR__ . '/includes/layout.php';
renderHeader('Request a quote | MIPS Insurance');
?>
<section class="quote-section" id="quote">
  <div class="quote-copy">
    <span class="section-kicker">Step 1 of 2</span>
    <h1>Get an insurance quote</h1>
  </div>
  <form class="quote-form" id="quoteForm" action="api/quote-handler.php" method="POST">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    <label>Full name<input name="name" type="text" required></label>
    <label>Email address<input name="email" type="email" required></label>
    <label>I'm interested in
      <select name="coverage" required>
        <option value="">Select coverage</option>
        <option>Home Insurance</option><option>Life Insurance</option><option>Health Insurance</option><option>Auto Insurance</option>
      </select>
    </label>
    <label>Subject<input name="subject" type="text" required></label>
    <button class="btn btn-primary" type="submit">Continue <span>→</span></button>
    <p class="form-status" role="status"></p>
  </form>
</section>
<?php renderFooter(); ?>
