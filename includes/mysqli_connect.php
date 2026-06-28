<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'jcmotodrive');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die('<div style="font-family:sans-serif;padding:40px;background:#1a0000;color:#ff4444;text-align:center;">
        <h2>⚠ Database Connection Failed</h2>
        <p>' . mysqli_connect_error() . '</p>
        <p>Please ensure MySQL is running and the database <strong>' . DB_NAME . '</strong> exists.</p>
    </div>');
}

mysqli_set_charset($conn, 'utf8mb4');
