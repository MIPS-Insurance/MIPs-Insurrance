<?php
session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => false, 'httponly' => true, 'samesite' => 'Lax']);
session_start();
if (!isset($_SESSION['quote_data'])) {
  header('Location: quote.php', true, 303);
  exit;
}
$data = $_SESSION['quote_data'];
require __DIR__ . '/includes/layout.php';
renderHeader('Quote details | MIPS Insurance');
?>
<section class="quote-section">
  <div class="quote-copy">
    <span class="section-kicker">Step 2 of 2</span>
    <h1>Confirm your details</h1>
  </div>
  <?php
if (isset($_SESSION['flash_error'])) {
  echo '<div class="flash-message" role="alert"><strong>' . htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') . '</strong></div>';
  unset($_SESSION['flash_error']);
}
?>
  <form class="quote-form" id="quoteStep2Form" action="api/quote-save.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    <p><strong>Coverage:</strong> <?= htmlspecialchars($data['coverage'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Subject:</strong> <?= htmlspecialchars($data['subject'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Name:</strong> <?= htmlspecialchars($data['name'], ENT_QUOTES, 'UTF-8') ?></p>

    <label>Complete address<input name="address" type="text" placeholder="House no., street, barangay, city" required></label>
    <label>Cellphone number<input name="phone" type="tel" inputmode="tel" placeholder="09XX XXX XXXX" minlength="10" maxlength="15" required></label>
    <label>Date of birth<input name="birth_date" type="date" required></label>

    <label>Document type
      <select name="document_type" required>
        <option value="">Select document</option>
        <option value="Valid government ID">Valid government ID</option>
        <option value="Proof of billing">Proof of billing</option>
        <option value="Vehicle registration">Vehicle registration</option>
        <option value="Property document">Property document</option>
        <option value="Medical record">Medical record</option>
        <option value="Other supporting document">Other supporting document</option>
      </select>
    </label>

    <label>Upload supporting document (.jpg, .png, or .pdf, max 2 MB)
      <input name="document" type="file" accept=".jpg,.jpeg,.png,.pdf" required>
    </label>
    <p><small>For this laboratory exercise, use dummy or redacted documents only. Do not upload real IDs, billing records, or medical records.</small></p>

    <button class="btn btn-primary" type="submit">Submit quote <span>→</span></button>
    <p class="form-status" role="status"></p>
  </form>
</section>
<?php renderFooter(); ?>
