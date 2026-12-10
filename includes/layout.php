<?php
function renderHeader(string $title = 'MIPS Insurance'): void {
  echo '<!DOCTYPE html><html lang="en"><head>';
  echo '<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">';
  echo '<title>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</title>';
  echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
  echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
  echo '<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">';
  echo '<link rel="stylesheet" href="styles.css"><link rel="stylesheet" href="theme.css"><link rel="stylesheet" href="responsive.css">';
  echo '</head><body><header class="header"><div class="nav-wrap">';
  echo '<a class="brand" href="index.html"><span class="brand-mark">MIPS</span><span class="brand-name">Insurance</span></a>';
  echo '<nav class="nav" aria-label="Main navigation"><a href="index.html#coverage">Coverage</a><a href="index.html#why-us">Why MIPS</a><a href="index.html#claims">Claims</a><a href="index.html#about">About</a></nav>';
  echo '<a class="nav-quote" href="quote.php">Get a quote <span>→</span></a></div></header><main>';
}

function renderFooter(): void {
  echo '</main><footer><div class="footer-main"><a class="brand footer-brand" href="index.html"><span class="brand-mark">MIPS</span><span class="brand-name">Insurance</span></a><p>Reliable protection for every chapter of life.</p></div><div class="footer-bottom"><span>© 2026 MIPS Insurance. All rights reserved.</span></div></footer><script src="script.js"></script></body></html>';
}
