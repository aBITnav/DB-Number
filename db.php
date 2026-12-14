<?php
declare(strict_types=1);

/**
 * Load key=value pairs from a local .env file when present without overriding
 * environment variables already defined in the process.
 */
function load_env_file(string $path): void
{
    if (!is_file($path) || !is_readable($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || strpos($trimmed, '#') === 0) {
            continue;
        }

        $eqPos = strpos($trimmed, '=');
        if ($eqPos === false) {
            continue;
        }

        $key = trim(substr($trimmed, 0, $eqPos));
        $val = trim(substr($trimmed, $eqPos + 1));
        if ($key === '') {
            continue;
        }

        $len = strlen($val);
        if ($len >= 2 && (
            ($val[0] === '"' && $val[$len - 1] === '"') ||
            ($val[0] === "'" && $val[$len - 1] === "'")
        )) {
            $val = substr($val, 1, -1);
        }

        if (getenv($key) === false) {
            putenv($key . '=' . $val);
            $_ENV[$key] = $val;
        }
    }
}

/**
 * Read a configuration value from environment variables with a fallback default.
 */
function env_value(string $key, string $default, bool $allowEmpty = false): string
{
    $value = getenv($key);
    if ($value === false && array_key_exists($key, $_ENV)) {
        $value = (string) $_ENV[$key];
    }

    if ($value === false) {
        return $default;
    }

    if (!$allowEmpty && $value === '') {
        return $default;
    }

    return (string) $value;
}

/**
 * Create a PDO connection to MySQL using environment configuration and safe defaults.
 *
 * @throws PDOException When the database connection fails.
 */
function get_db_connection(): PDO
{
    load_env_file(__DIR__ . '/.env');

    $host = env_value('DB_HOST', '127.0.0.1');
    $port = env_value('DB_PORT', '3306');
    $dbname = env_value('DB_NAME', 'person');
    $user = env_value('DB_USER', 'root');
    $pass = env_value('DB_PASS', '', true);

    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $dbname);
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    return new PDO($dsn, $user, $pass, $options);
}
