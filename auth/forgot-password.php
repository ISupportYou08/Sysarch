<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || empty($input['email'])) {
    echo json_encode(['success' => false, 'message' => 'Please enter your registered email address.']);
    exit;
}

$email = trim($input['email']);

try {
    $pdo = getDbConnection();

    $stmt = $pdo->prepare('SELECT id, username FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if ($user) {
        $stmt = $pdo->prepare('UPDATE password_resets SET used = 1 WHERE user_id = :uid AND used = 0');
        $stmt->execute([':uid' => $user['id']]);

        $token = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', time() + 3600);

        $stmt = $pdo->prepare('INSERT INTO password_resets (user_id, token, expires_at) VALUES (:uid, :token, :expires)');
        $stmt->execute([
            ':uid'    => $user['id'],
            ':token'  => $token,
            ':expires' => $expiresAt,
        ]);

        $resetLink = rtrim(((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . dirname(dirname($_SERVER['SCRIPT_NAME'])) . '/reset-password.php?token=' . urlencode($token), '/');

        echo json_encode([
            'success' => true,
            'message' => 'If the email exists in our system, a reset link has been sent. Please check your inbox.<br><br><small style="color:#6b7280;">(Development mode: <a href="' . htmlspecialchars($resetLink, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($resetLink, ENT_QUOTES, 'UTF-8') . '</a>)</small>'
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'message' => 'If the email exists in our system, a reset link has been sent. Please check your inbox.'
        ]);
    }

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'A system error occurred. Please try again later.']);
}
