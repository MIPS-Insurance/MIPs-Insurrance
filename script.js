// Mobile navigation menu
const menuToggle = document.querySelector('.menu-toggle');
const nav = document.querySelector('.nav');

menuToggle.addEventListener('click', () => {
  const open = menuToggle.getAttribute('aria-expanded') === 'true';
  menuToggle.setAttribute('aria-expanded', String(!open));
  nav.classList.toggle('open');
});

document.querySelectorAll('.nav a').forEach(link => {
  link.addEventListener('click', () => {
    nav.classList.remove('open');
    menuToggle.setAttribute('aria-expanded', 'false');
  });
});

// Header shadow while scrolling
const header = document.querySelector('.header');
window.addEventListener('scroll', () => {
  header.classList.toggle('scrolled', window.scrollY > 20);
});

// Quote form submission through Formspree
const form = document.querySelector('#quoteForm');
const status = document.querySelector('.form-status');

form.addEventListener('submit', async event => {
  event.preventDefault();

  const submitButton = form.querySelector('button[type="submit"]');
  submitButton.disabled = true;
  submitButton.textContent = 'Sending...';
  status.textContent = '';

  const controller = new AbortController();
  const timeout = setTimeout(() => controller.abort(), 12000);

  try {
    const formData = new FormData(form);
    const subject = formData.get('subject')?.trim();
    const customerEmail = formData.get('email')?.trim();

    // Use the brief description as the email subject and enable replies to the customer.
    formData.set('_subject', subject ? `MIPS Quote: ${subject}` : 'New MIPS Insurance Quote Request');
    formData.set('_replyto', customerEmail || '');

    const response = await fetch(form.action, {
      method: 'POST',
      body: formData,
      headers: { Accept: 'application/json' },
      signal: controller.signal
    });

    if (!response.ok) throw new Error('Submission failed');

    const name = new FormData(form).get('name').trim();
    status.textContent = `Thank you${name ? `, ${name}` : ''}! An MIPS advisor will contact you shortly.`;
    form.reset();
  } catch (error) {
    status.textContent = 'Sorry, your request could not be sent. Please try again.';
  } finally {
    clearTimeout(timeout);
    submitButton.disabled = false;
    submitButton.innerHTML = 'Request a quote <span>→</span>';
  }
});

// Render realistic Lucide line icons. Retry briefly if the CDN script loads late.
function renderLucideIcons(){
  if (window.lucide) window.lucide.createIcons({attrs:{'aria-hidden':'true'}});
}
window.addEventListener('DOMContentLoaded', renderLucideIcons);
window.addEventListener('load', renderLucideIcons);
