# MIPS Insurance — PHP Laboratory Setup

## Setup

1. Install PHP 8 or use the PHP included with XAMPP.
2. Open a terminal in this folder.
3. Copy `.env.example` to `.env`. No secret values are required for the local lab.
4. Start the website with the private-file router:
   - Windows/XAMPP: double-click `run-website.bat`. It starts the local server and opens the home page.
   - Other environments: run `php -S 127.0.0.1:8000 router.php`.
5. Open `http://localhost:8000/index.html`.

The router blocks direct web access to uploaded documents and saved submissions.
Apache deployments should also keep the included `.htaccess` protection files enabled.

## Stack

- PHP 8 server-side handlers
- PHP sessions for CSRF and multi-screen form state
- SameSite=Lax session cookies
- Local `uploads/` folder for allowed document uploads
- Shared layout include: `includes/layout.php`

## Main routes

- Home page: `index.html`
- Quote step 1: `quote.php`
- Server handler: `api/quote-handler.php`
- Quote step 2: `quote-step2.php`
- Save/upload handler: `api/quote-save.php`
- Success/flash page: `success.php`

Do not commit real environment values or uploaded personal documents, for your safety since this is a working site, and for the school purposes only. The repository includes only `.env.example` variable names.
