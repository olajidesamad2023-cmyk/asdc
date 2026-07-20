# AbdulSomod Digital Concepts — Website + Admin Dashboard

A full PHP/MySQL website with a working admin dashboard for managing leads,
portfolio projects, services, testimonials, and blog posts.

## 1. Requirements
- XAMPP, WAMP, or MAMP installed (PHP 8+ and MySQL/MariaDB)

## 2. Installation

1. Copy the whole `asdc` folder into your server's web root:
   - XAMPP (Windows): `C:\xampp\htdocs\asdc`
   - XAMPP (Mac): `/Applications/XAMPP/xamppfiles/htdocs/asdc`
   - WAMP: `C:\wamp64\www\asdc`

2. Start **Apache** and **MySQL** from the XAMPP/WAMP control panel.

3. Open **phpMyAdmin** (usually `http://localhost/phpmyadmin`).

4. Click **Import**, choose the file `database/schema.sql` from this project,
   and click **Go**. This creates the `asdc_digital` database with all tables
   and sample content already filled in.

5. Open the website: **http://localhost/asdc/index.php**

6. Open the admin dashboard: **http://localhost/asdc/admin/login.php**
   - Username: `admin`
   - Password: `Admin@123`
   - **Change this password after your first login** (see "Changing the admin
     password" below).

That's it — no code editing required for local use with default XAMPP
settings (MySQL user `root`, no password).

## 3. If your MySQL setup is different

If your MySQL uses a different username/password (common on shared hosting),
edit `includes/config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'asdc_digital');
define('DB_USER', 'root');
define('DB_PASS', '');
```

Also update `SITE_URL`, `SITE_EMAIL`, `SITE_PHONE`, `SITE_WHATSAPP`, and
`SITE_ADDRESS` in the same file with your real business details.

## 4. What the admin dashboard can manage

- **Leads & Messages** — every contact-form submission (including "Request
  Quote" and "Schedule Consultation") is saved here with a status of
  New / Read / Replied.
- **Portfolio** — add, edit, delete case studies (title, category, challenge,
  solution, results, client, image URL, featured flag).
- **Services** — add, edit, delete services shown on the homepage and
  Services page (icon, description, tags, active/hidden toggle).
- **Testimonials** — add, edit, delete client testimonials with a star
  rating and active/hidden toggle.
- **Blog Posts** — write and publish articles with title, excerpt, content,
  author, and a publish/draft toggle.

## 5. Changing the admin password

There's no "change password" screen yet, so update it directly in
phpMyAdmin:

1. Generate a new bcrypt hash for your chosen password (you can use any
   online "PHP password_hash bcrypt generator", or run this on a machine
   with PHP installed: `php -r "echo password_hash('YourNewPassword', PASSWORD_DEFAULT);"`)
2. In phpMyAdmin, open the `admins` table, edit the `admin` row, and paste
   the new hash into `password_hash`.

## 6. Folder structure

```
asdc/
├── index.php, about.php, services.php, portfolio.php, blog.php, faq.php, contact.php  (public pages)
├── portfolio-details.php, blog-single.php   (detail pages)
├── subscribe.php                            (newsletter form handler)
├── includes/                                (config, DB connection, header/footer, helpers)
├── assets/                                  (css, js)
├── database/schema.sql                      (import this once into MySQL)
└── admin/                                   (the admin dashboard)
    ├── login.php, logout.php, index.php
    ├── leads.php, lead-view.php
    ├── portfolio.php, portfolio-form.php
    ├── services.php, services-form.php
    ├── testimonials.php, testimonials-form.php
    ├── blog.php, blog-form.php
    └── includes/, assets/
```

## 7. Notes

- Passwords are stored using PHP's `password_hash` (bcrypt) — never in
  plain text.
- All database queries use PDO prepared statements to prevent SQL
  injection.
- The contact form validates name, email, and message server-side before
  saving.
- The Google Map on the Contact page is currently a placeholder — replace
  the `.map-placeholder` block in `contact.php` with a real Google Maps
  embed `<iframe>` once you have an embed URL for your address.
- Email notifications (e.g. "you have a new lead") are not wired up yet.
  If you want that, the cleanest option is PHPMailer with SMTP credentials
  from your host — ask and this can be added.
