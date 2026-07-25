<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || empty($input['token']) || empty($input['password'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

$token = $input['token'];
$password = $input['password'];

$validationError = validatePasswordStrength($password);
if ($validationError !== null) {
    echo json_encode(['success' => false, 'message' => $validationError]);
    exit;
}

try {
    $pdo = getDbConnection();

    $stmt = $pdo->prepare('SELECT pr.user_id, pr.expires_at FROM password_resets pr WHERE pr.token = :token AND pr.used = 0 LIMIT 1');
    $stmt->execute([':token' => $token]);
    $reset = $stmt->fetch();

    if (!$reset) {
        echo json_encode(['success' => false, 'message' => 'Invalid or expired reset link. Please request a new password reset.']);
        exit;
    }

    if (strtotime($reset['expires_at']) < time()) {
        echo json_encode(['success' => false, 'message' => 'Reset link has expired. Please request a new password reset.']);
        exit;
    }

    $passwordHash = password_hash($password, PASSWORD_BCRYPT);

    $pdo->beginTransaction();

    $stmt = $pdo->prepare('UPDATE users SET password_hash = :hash, password_changed_at = NOW(), failed_attempts = 0, locked_until = NULL WHERE id = :id');
    $stmt->execute([':hash' => $passwordHash, ':id' => $reset['user_id']]);

    $stmt = $pdo->prepare('UPDATE password_resets SET used = 1 WHERE token = :token');
    $stmt->execute([':token' => $token]);

    $pdo->commit();

    echo json_encode(['success' => true, 'message' => 'Password has been reset successfully. You may now sign in with your new password.']);

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode(['success' => false, 'message' => 'A system error occurred. Please try again later.']);
}
