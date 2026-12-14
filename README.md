# DB-Number

A minimal PHP and MySQL form submission and record-listing demo.

> **Historical Note:** This project was originally created in 2018 as a PHP/MySQL learning exercise. It has been updated to address security vulnerabilities, and can be archived as a 2018 learning project if desired.

## Security Fixes Applied

- **SQL Injection Prevention (`db.php`, `index.php`, `dis.php`):** Replaced raw `mysqli_query` string interpolation with PDO prepared statements (`PDO::ATTR_EMULATE_PREPARES => false`).
- **Environment-Based DB Configuration (`db.php`, `.env.example`):** Loaded `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASS` from environment variables (or an optional local `.env` file) with safe local defaults instead of hardcoded inline credentials.
- **POST-Only Insert Guard & Validation (`index.php`):** Guarded `INSERT` execution behind `$_SERVER['REQUEST_METHOD'] === 'POST'` with server-side type, presence, and length validation so `GET` requests never insert rows.
- **Password Hashing (`index.php`, `schema.sql`):** Hashed submitted passwords using `password_hash($password, PASSWORD_DEFAULT)` before database insertion and defined `Password` as `VARCHAR(255)` in `schema.sql`.
- **Stored XSS & Password Exposure Prevention (`dis.php`, `index.php`):** Escaped all rendered output with `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` and removed password selection and rendering from `dis.php` so passwords are never displayed in the table.

## Project Structure

- `index.php` — HTML form and `POST` handler for inserting user records.
- `dis.php` — HTML table displaying stored user IDs and names (without passwords).
- `db.php` — Shared PDO connection and `.env` loader helper.
- `schema.sql` — MySQL database (`person`) and table (`info`) schema.
- `.env.example` — Example environment variables for local database configuration.
- `a.jpg` — Background image used by `index.php`.
- `LICENSE` — MIT License.

## Local Setup & Run Instructions

### Prerequisites

- PHP 7.4+ (or PHP 8.x) with the `pdo_mysql` extension enabled
- MySQL or MariaDB

### 1. Create the Database Schema

```bash
mysql -u root -p < schema.sql
```

### 2. Configure Database Credentials

Copy `.env.example` to `.env` and adjust values as needed:

```bash
cp .env.example .env
```

Default local values used if no environment variables or `.env` are set:

- `DB_HOST=127.0.0.1`
- `DB_PORT=3306`
- `DB_NAME=person`
- `DB_USER=root`
- `DB_PASS=` (empty)

### 3. Start the Local PHP Development Server

```bash
php -S 127.0.0.1:8000
```

Then visit:

- Form page: `http://127.0.0.1:8000/index.php`
- Display page: `http://127.0.0.1:8000/dis.php`

## License

Licensed under the [MIT License](LICENSE).
