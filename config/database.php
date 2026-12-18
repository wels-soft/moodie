<?php

declare(strict_types=1);

class Database
{
    private static ?PDO $connection = null;

    public static function getConnection(): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        $config = self::loadConfig();

        $dsn = sprintf(
            'pgsql:host=%s;port=%s;dbname=%s',
            $config['host'],
            $config['port'],
            $config['dbname']
        );

        self::$connection = new PDO(
            $dsn,
            $config['user'],
            $config['pass'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );

        return self::$connection;
    }

    /**
     * Carga la configuración desde variables de entorno, .env o config/config.local.php.
     *
     * @return array{host: string, port: string, dbname: string, user: string, pass: string}
     */
    private static function loadConfig(): array
    {
        $rootDir = dirname(__DIR__);
        $envFile = $rootDir . '/.env';

        if (is_file($envFile) && is_readable($envFile)) {
            self::loadEnvFile($envFile);
        }

        $localConfig = [];
        $localConfigFile = __DIR__ . '/config.local.php';
        if (is_file($localConfigFile) && is_readable($localConfigFile)) {
            $loaded = require $localConfigFile;
            if (is_array($loaded)) {
                $localConfig = $loaded;
            }
        }

        return [
            'host' => (string) ($localConfig['DB_HOST'] ?? self::getEnvValue('DB_HOST', '127.0.0.1')),
            'port' => (string) ($localConfig['DB_PORT'] ?? self::getEnvValue('DB_PORT', '5432')),
            'dbname' => (string) ($localConfig['DB_NAME'] ?? self::getEnvValue('DB_NAME', 'moodie_db')),
            'user' => (string) ($localConfig['DB_USER'] ?? self::getEnvValue('DB_USER', 'moodie_user')),
            'pass' => (string) ($localConfig['DB_PASS'] ?? self::getEnvValue('DB_PASS', '')),
        ];
    }

    private static function loadEnvFile(string $path): void
    {
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                continue;
            }

            $parts = explode('=', $trimmed, 2);
            if (count($parts) !== 2) {
                continue;
            }

            $key = trim($parts[0]);
            $value = trim($parts[1]);

            if (
                (str_starts_with($value, '"') && str_ends_with($value, '"')) ||
                (str_starts_with($value, "'") && str_ends_with($value, "'"))
            ) {
                $value = substr($value, 1, -1);
            }

            if ($key !== '' && getenv($key) === false && !array_key_exists($key, $_ENV)) {
                $_ENV[$key] = $value;
            }
        }
    }

    private static function getEnvValue(string $key, string $default): string
    {
        if (array_key_exists($key, $_ENV)) {
            return (string) $_ENV[$key];
        }

        $value = getenv($key);
        return $value !== false ? $value : $default;
    }
}
