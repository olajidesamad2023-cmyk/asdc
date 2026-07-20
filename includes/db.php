<?php
require_once __DIR__ . '/config.php';

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die(
        '<div style="font-family:sans-serif;max-width:640px;margin:80px auto;padding:30px;border:1px solid #f3c2c2;background:#fff5f5;border-radius:10px;">' .
        '<h2 style="color:#b42318;margin-top:0;">Database connection failed</h2>' .
        '<p>Could not connect to the <code>' . DB_NAME . '</code> database. Please check that:</p>' .
        '<ul><li>MySQL is running in XAMPP/WAMP/MAMP</li>' .
        '<li>You have imported <code>database/schema.sql</code></li>' .
        '<li>The credentials in <code>includes/config.php</code> match your MySQL setup</li></ul>' .
        '<p style="color:#888;font-size:13px;">Technical detail: ' . htmlspecialchars($e->getMessage()) . '</p>' .
        '</div>'
    );
}
