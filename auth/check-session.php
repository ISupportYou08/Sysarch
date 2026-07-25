<?php
header('Content-Type: application/json');

session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['valid' => false, 'message' => 'Session expired. Please log in again.']);
    exit;
}

$inactive = SESSION_TIMEOUT_MINUTES * 60;
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $inactive)) {
    $_SESSION = [];
    session_destroy();
    echo json_encode(['valid' => false, 'message' => 'Session expired. Please log in again.']);
    exit;
}

$_SESSION['last_activity'] = time();

echo json_encode([
    'valid'    => true,
    'username' => $_SESSION['username'],
    'timeout'  => SESSION_TIMEOUT_MINUTES,
]);
