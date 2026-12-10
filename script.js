// ============================================================
// MIPS Insurance — JavaScript behavior
// Sections: mobile menu, header scroll state, quote form, icons
// ============================================================

// Mobile navigation menu: open/close the menu and close after a link is selected
const menuToggle = document.querySelector('.menu-toggle');
const nav = document.querySelector('.nav');

if (menuToggle && nav) {
  menuToggle.addEventListener('click', () => {
    const open = menuToggle.getAttribute('aria-expanded') === 'true';
    menuToggle.setAttribute('aria-expanded', String(!open));
    nav.classList.toggle('open');
  });
}

// Close mobile navigation when a visitor chooses a page section
document.querySelectorAll('.nav a').forEach(link => {
  link.addEventListener('click', () => {
    if (nav) nav.classList.remove('open');
    if (menuToggle) menuToggle.setAttribute('aria-expanded', 'false');
  });
});

// Header shadow: appear when the visitor scrolls down
const header = document.querySelector('.header');
if (header) {
  window.addEventListener('scroll', () => {
    header.classList.toggle('scrolled', window.scrollY > 20);
  });
}

// Quote form navigation: open the PHP two-step quote flow
const form = document.querySelector('#quoteForm');
if (form) {
  form.addEventListener('submit', () => {
    const submitButton = form.querySelector('button[type="submit"]');
    if (submitButton) submitButton.disabled = true;
  });
}

// Optional icon rendering: initializes Lucide icons when the library is available
function renderLucideIcons(){
  if (window.lucide) window.lucide.createIcons({attrs:{'aria-hidden':'true'}});
}
window.addEventListener('DOMContentLoaded', renderLucideIcons);
window.addEventListener('load', renderLucideIcons);
