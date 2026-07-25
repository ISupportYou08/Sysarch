<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || empty($input['username']) || empty($input['password'])) {
    echo json_encode(['success' => false, 'message' => 'Please enter both username and password.']);
    exit;
}

$username = trim($input['username']);
$password = $input['password'];

try {
    $pdo = getDbConnection();

    $stmt = $pdo->prepare('SELECT id, username, email, password_hash, failed_attempts, locked_until, created_at, password_changed_at FROM users WHERE username = :username OR email = :email LIMIT 1');
    $stmt->execute([':username' => $username, ':email' => $username]);
    $user = $stmt->fetch();

    if (!$user) {
        logFailedAttempt($pdo, $username);
        echo json_encode(['success' => false, 'message' => 'Invalid username or password.']);
        exit;
    }

    if ($user['locked_until'] !== null) {
        $lockedUntil = strtotime($user['locked_until']);
        if (time() < $lockedUntil) {
            $remaining = ceil(($lockedUntil - time()) / 60);
            echo json_encode(['success' => false, 'message' => "Your account has been locked due to multiple failed login attempts. Please try again in {$remaining} minute(s) or contact the system administrator."]);
            exit;
        }
        $stmt = $pdo->prepare('UPDATE users SET failed_attempts = 0, locked_until = NULL WHERE id = :id');
        $stmt->execute([':id' => $user['id']]);
    }

    if (!password_verify($password, $user['password_hash'])) {
        $failedAttempts = $user['failed_attempts'] + 1;
        $lockedUntil = null;

        if ($failedAttempts >= MAX_LOGIN_ATTEMPTS) {
            $lockedUntil = date('Y-m-d H:i:s', time() + (LOCKOUT_DURATION_MINUTES * 60));
        }

        $stmt = $pdo->prepare('UPDATE users SET failed_attempts = :attempts, locked_until = :locked WHERE id = :id');
        $stmt->execute([
            ':attempts' => $failedAttempts,
            ':locked'   => $lockedUntil,
            ':id'       => $user['id'],
        ]);

        logFailedAttempt($pdo, $username);

        if ($lockedUntil) {
            echo json_encode(['success' => false, 'message' => 'Your account has been locked due to multiple failed login attempts. Please try again after ' . LOCKOUT_DURATION_MINUTES . ' minutes or contact the system administrator.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid username or password.']);
        }
        exit;
    }

    $stmt = $pdo->prepare('UPDATE users SET failed_attempts = 0, locked_until = NULL, last_login = NOW(), last_activity = NOW() WHERE id = :id');
    $stmt->execute([':id' => $user['id']]);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['created_at'] = $user['created_at'];
    $_SESSION['login_time'] = time();
    $_SESSION['last_activity'] = time();

    $passwordExpired = false;
    if ($user['password_changed_at'] !== null) {
        $changedAt = new DateTime($user['password_changed_at']);
        $now = new DateTime();
        $daysSinceChange = (int) $changedAt->diff($now)->days;
        if ($daysSinceChange >= PASSWORD_EXPIRY_DAYS) {
            $passwordExpired = true;
            $_SESSION['password_expired'] = true;
        }
    }
    $_SESSION['password_expired'] = $passwordExpired;

    if (!empty($input['remember'])) {
        setcookie(session_name(), session_id(), time() + (30 * 24 * 60 * 60), '/');
    }

    echo json_encode(['success' => true, 'message' => 'Login successful.']);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'A system error occurred. Please try again later.']);
}

function logFailedAttempt(PDO $pdo, string $usernameOrEmail): void
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $stmt = $pdo->prepare('INSERT INTO login_attempts (username_or_email, ip_address) VALUES (:ue, :ip)');
    $stmt->execute([':ue' => $usernameOrEmail, ':ip' => $ip]);
}
