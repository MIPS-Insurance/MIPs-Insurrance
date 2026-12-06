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

const header = document.querySelector('.header');
window.addEventListener('scroll', () => {
  header.classList.toggle('scrolled', window.scrollY > 20);
});

const form = document.querySelector('#quoteForm');
const status = document.querySelector('.form-status');
form.addEventListener('submit', event => {
  event.preventEvent ? event.preventEvent() : event.preventDefault();
  const name = new FormData(form).get('name').trim();
  status.textContent = `Thank you${name ? `, ${name}` : ''}! An MIPS advisor will contact you shortly.`;
  form.reset();
});
