<?php

define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'sysarch_db');
define('DB_USER', 'root');
define('DB_PASS', '');

define('MAX_LOGIN_ATTEMPTS', 5);
define('LOCKOUT_DURATION_MINUTES', 15);
define('SESSION_TIMEOUT_MINUTES', 30);
define('PASSWORD_MIN_LENGTH', 8);
define('PASSWORD_EXPIRY_DAYS', 90);

define('COMMON_PASSWORDS', serialize([
    'password', 'password123', '12345678', 'admin123', 'password1',
    'qwerty123', 'abc12345', 'letmein', 'welcome1', 'monkey123',
    'dragon123', 'master123', 'passw0rd', 'P@ssw0rd',
    '123456789', 'qwerty12345', 'iloveyou', 'trustno1', 'sunshine',
    'princess', 'football', 'shadow', 'superman', 'michael',
]));

function validatePasswordStrength(string $password, string $username = '', string $email = ''): ?string
{
    if (strlen($password) < PASSWORD_MIN_LENGTH) {
        return 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters long.';
    }
    if (!preg_match('/[A-Z]/', $password)) {
        return 'Password must include at least one uppercase letter.';
    }
    if (!preg_match('/[a-z]/', $password)) {
        return 'Password must include at least one lowercase letter.';
    }
    if (!preg_match('/[0-9]/', $password)) {
        return 'Password must include at least one number.';
    }
    if (!preg_match('/[!@#$%^&*()_+\-=\[\]{};:\'\\\\|,.<>\/?`~]/', $password)) {
        return 'Password must include at least one special character.';
    }

    $lowerPw = strtolower($password);
    $commonPasswords = unserialize(COMMON_PASSWORDS);
    if (in_array($lowerPw, $commonPasswords, true)) {
        return 'Password is too common. Please choose a more unique password.';
    }

    if ($username !== '' && strpos($lowerPw, strtolower($username)) !== false) {
        return 'Password must not contain your username.';
    }

    if ($email !== '') {
        $localPart = strtolower(explode('@', $email)[0]);
        if (strpos($lowerPw, $localPart) !== false) {
            return 'Password must not contain your email address.';
        }
    }

    return null;
}

function getDbConnection(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }

    return $pdo;
}
