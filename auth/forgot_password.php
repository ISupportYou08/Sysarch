<?php

session_start();
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $email = trim($input['email'] ?? '');

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
        exit;
    }

    $pdo = getDbConnection();
    $stmt = $pdo->prepare('SELECT id, username FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if (!$user) {
        echo json_encode(['success' => true, 'message' => 'If the email is registered, you will receive a password reset link.']);
        exit;
    }

    $stmt = $pdo->prepare('DELETE FROM password_resets WHERE user_id = :uid AND used = 0 AND expires_at <= NOW()');
    $stmt->execute([':uid' => $user['id']]);

    $token = bin2hex(random_bytes(32));
    $expiresAt = new DateTime('+1 hour');

    $stmt = $pdo->prepare('INSERT INTO password_resets (user_id, token, expires_at) VALUES (:uid, :token, :expires)');
    $stmt->execute([
        ':uid'     => $user['id'],
        ':token'   => $token,
        ':expires' => $expiresAt->format('Y-m-d H:i:s'),
    ]);

    $resetLink = sprintf(
        'http://%s%s/reset-password.php?token=%s',
        $_SERVER['HTTP_HOST'],
        rtrim(dirname($_SERVER['PHP_SELF']), '/\\'),
        $token
    );

    $subject = 'Password Reset Request';
    $message = "Hello {$user['username']},\n\n";
    $message .= "You requested a password reset. Click the link below to reset your password:\n\n";
    $message .= "$resetLink\n\n";
    $message .= "This link will expire in 1 hour.\n\n";
    $message .= "If you did not request this, please ignore this email.\n";

    mail($email, $subject, $message, "From: noreply@" . ($_SERVER['HTTP_HOST'] ?? 'localhost'));

    echo json_encode(['success' => true, 'message' => 'If the email is registered, you will receive a password reset link.']);
    exit;
}
