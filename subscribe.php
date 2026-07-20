<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$email = trim($_POST['email'] ?? '');
$referer = $_SERVER['HTTP_REFERER'] ?? asset('index.php');

if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
    try {
        $stmt = $pdo->prepare("INSERT IGNORE INTO subscribers (email) VALUES (?)");
        $stmt->execute([$email]);
        $status = 'subscribed';
    } catch (Exception $e) {
        $status = 'error';
    }
} else {
    $status = 'invalid';
}

$separator = strpos($referer, '?') !== false ? '&' : '?';
header('Location: ' . $referer . $separator . 'newsletter=' . $status);
exit;
