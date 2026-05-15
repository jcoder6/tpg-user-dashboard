# User dashboard

Laravel app for managing users and roles with a simple dashboard (session login, Tailwind UI via Play CDN).

## Requirements

- **PHP 8.3+** with extensions Laravel needs (e.g. `openssl`, `pdo`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`)
- **Composer**
- A database: **MySQL** (recommended for this project) or **SQLite** with the `pdo_sqlite` extension

## Setup

1. **Install PHP dependencies**

   ```bash
   composer install
   ```

2. **Environment file**

   ```bash
   copy .env.example .env
   ```

   On macOS/Linux:

   ```bash
   cp .env.example .env
   ```

3. **Application key**

   ```bash
   php artisan key:generate
   ```

4. **Database**

   **Option A — MySQL**

   - Create an empty database (e.g. `user_dashboard`).
   - In `.env`, set:

     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=your_database_name
     DB_USERNAME=your_username
     DB_PASSWORD=your_password
     ```

5. **Migrations and seed data**

   ```bash
   php artisan migrate
   php artisan db:seed
   ```

   Seeders create **Administrator** and **Member** roles and a default admin user:

   - **Email:** `admin@example.com`
   - **Password:** `password`

6. **Run the app**

   ```bash
   php artisan serve
   ```

   Open **http://127.0.0.1:8000** (or the URL shown in the terminal). You should be redirected to login, then to the **Dashboard** after signing in.

## Roles

- **Administrator** (`slug: admin`): full access — dashboard, users (create/edit/delete), and **User role** management.
- **Member**: dashboard and read-only **Users** list; no role menu and no user mutations.

## Tests

```bash
php artisan test
```

Feature tests that use the database expect **`pdo_sqlite`** when PHPUnit uses the in-memory SQLite config from `phpunit.xml`. If SQLite is not enabled in PHP, those tests may be skipped.

## Optional: Composer “setup” script

This project includes a Composer `setup` script that installs dependencies, copies `.env` if missing, generates the key, migrates, and runs npm — useful on a fresh clone if you also use the Vite frontend toolchain:

```bash
composer run setup
```

The dashboard screens in this repo rely mainly on **Tailwind via CDN** in the Blade layout; `npm run dev` / `composer run dev` are optional unless you extend the app with Vite-built assets.
