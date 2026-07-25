<?php
/**
 * Seed script: creates test users with known passwords.
 * Run this after setup.sql has been executed.
 *
 * Usage: php sql\seed.php
 */

require_once __DIR__ . '/../config/database.php';

$users = [
    ['admin',     'admin@sysarch.edu',     'Hrm@2026!'],
    ['jdelacruz', 'jdelacruz@sysarch.edu', 'Hrm@2026!'],
    ['mreyes',    'mreyes@sysarch.edu',    'Hrm@2026!'],
];

try {
    $pdo = getDbConnection();

    $stmt = $pdo->prepare(
        'INSERT INTO users (username, email, password_hash)
         VALUES (:username, :email, :password_hash)
         ON DUPLICATE KEY UPDATE username = VALUES(username)'
    );

    foreach ($users as [$username, $email, $password]) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt->execute([
            ':username'      => $username,
            ':email'         => $email,
            ':password_hash' => $hash,
        ]);
        echo "Created user: {$username} / {$email} (password: {$password})\n";
    }

    echo "\nSeed complete. Test password for all users: Hrm@2026!\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
