<?php
$token = $_GET['token'] ?? '';
if (empty($token)) {
    header('Location: forgot-password.php');
    exit;
}
header('Location: reset-password.php?token=' . urlencode($token));
exit;
