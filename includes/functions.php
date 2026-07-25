<?php

function logActivity(PDO $pdo, int $userId, string $username, string $action, ?string $details = null): void
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $stmt = $pdo->prepare('INSERT INTO audit_logs (user_id, username, action, details, ip_address) VALUES (:uid, :uname, :action, :details, :ip)');
    $stmt->execute([
        ':uid'    => $userId,
        ':uname'  => $username,
        ':action' => $action,
        ':details'=> $details,
        ':ip'     => $ip,
    ]);
}

function getInitials(string $name): string
{
    $parts = explode(' ', $name);
    if (count($parts) >= 2) {
        return strtoupper(substr($parts[0], 0, 1) . substr($parts[count($parts) - 1], 0, 1));
    }
    return strtoupper(substr($name, 0, 2));
}

function getRecentLogs(PDO $pdo, int $userId, int $limit = 10): array
{
    $stmt = $pdo->prepare('SELECT action, details, created_at FROM audit_logs WHERE user_id = :uid ORDER BY created_at DESC LIMIT :lim');
    $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
    $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function sessionCheck(): void
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php');
        exit;
    }

    $inactive = 30 * 60;
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $inactive)) {
        session_unset();
        session_destroy();
        header('Location: index.php?expired=1');
        exit;
    }
    $_SESSION['last_activity'] = time();

    if (!empty($_SESSION['password_expired'])) {
        header('Location: reset-password.php');
        exit;
    }
}
