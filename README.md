# Jajini Website (`jajini.com`)

WordPress website and custom theme for **Ms Jajini Susan Varghese**, Consultant Oncoplastic Breast Surgeon in London.

## Structure

- `wp-content/themes/jajini/` — Custom WordPress theme
  - `front-page.php` — Front page template including Hero, Meet Surgeon, Patient Outcomes, Book Consultation, **Seen Across London** campaign gallery, Featured in Media, Research & Publications, and Insurance Providers
  - `functions.php` — Theme setup, SMTP mail configuration, and **Home Sections** admin options page
  - `images/` — Theme assets (including `images/campaign/` for London Underground campaign photos)

## WordPress Admin Features

- **Home Sections (`WP Admin → Home Sections`)**: Dynamic editor for front-page sections (Meet Surgeon, Outcomes, Consultation CTA, Seen Across London Campaign with repeatable photo uploads, Media Videos & Press Clippings, Research Cards, and Insurance Logos).

## Environment & Security Notes

Sensitive configuration and runtime directories are excluded via `.gitignore`:

- `wp-config.php` (database & SMTP credentials)
- `.htaccess`, `php.ini`, `.user.ini`
- `wp-content/uploads/`, `wp-content/cache/`, `wp-content/wflogs/`
- `scratch/`, logs, and backup archives

### SMTP Configuration (`wp-config.php`)

Define these constants in `wp-config.php` on each environment:

```php
define( 'JAJINI_SMTP_HOST',   'mail.jajini.com' );
define( 'JAJINI_SMTP_PORT',   465 );
define( 'JAJINI_SMTP_SECURE', 'ssl' );
define( 'JAJINI_SMTP_USER',   'info@jajini.com' );
define( 'JAJINI_SMTP_PASS',   'YOUR_EMAIL_PASSWORD' );
```

## Local Development

- **Stack:** WAMP64 / Apache, PHP 8.2, MySQL/MariaDB, WordPress
- **Custom Admin Login:** `/portal/`

