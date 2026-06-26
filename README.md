# Aegis It Solutions

Marketing & services website for **Aegis It Solutions** — _Smart IT. Seamless Support._

A server-rendered **PHP** site (custom front controller, no framework) with a
**Tailwind CSS v4** build step and **PHPMailer** for transactional email.

## Tech stack

- **PHP 8+** — front controller / router in `public_html/index.php`
- **Tailwind CSS v4** via `@tailwindcss/cli` (Node tooling, used only to build CSS)
- **MySQL / MariaDB** — schema in `sql/schema.sql`
- **PHPMailer** — `public_html/lib/PHPMailer`

## Project layout

```
public_html/        web root — pages, partials, api, assets, config
  ├─ index.php      front controller
  ├─ pages/         page templates
  ├─ partials/      head / navbar / footer / scripts
  ├─ api/           form + newsletter endpoints
  ├─ includes/      db, mailer, seo, helpers
  ├─ data/          services / pricing / faqs / portfolio content
  └─ assets/        css (built), js, img, fonts
src/input.css       Tailwind source → builds to public_html/assets/css/app.css
sql/schema.sql      database schema
start.sh            local dev startup helper
```

## Setup

1. **Install the CSS build tooling**

   ```bash
   npm install
   ```

2. **Build the stylesheet** (or `npm run watch` while developing)

   ```bash
   npm run build
   ```

3. **Create your app config** from the template and fill in real values

   ```bash
   cp public_html/config/config.sample.php public_html/config/config.php
   ```

4. **(Optional) Create the database**

   ```bash
   mysql -u root -p < sql/schema.sql
   ```

5. **Run locally** — easiest via the bundled helper:

   ```bash
   ./start.sh            # serves on http://localhost:8000
   ```

   …or directly with PHP's built-in server (router enables pretty URLs):

   ```bash
   php -S localhost:8000 -t public_html public_html/dev-router.php
   ```

   Then open <http://localhost:8000> (admin panel at `/admin`).

## Deployment

Copy `.env.example` → `.deploy/.env`, fill in SSH / cPanel / DB / SMTP
credentials, and run your deploy process.

> **Never commit** `.deploy/`, any `.env*`, or `public_html/config/config.php`.
> They are gitignored and hold live credentials.

## License

Proprietary — © Aegis It Solutions. All rights reserved.
