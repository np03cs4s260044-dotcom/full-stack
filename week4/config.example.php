<?php
// Enter your Herald username, database name and password below.
$user = '';
$db = $user;
$pass = '';
$host = PHP_SAPI === 'cli-server' ? '127.0.0.1;port=3307' : 'localhost';
$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

// Local preview only until MySQL credentials are configured.
if (($user === '' || $db === '' || $pass === '') && in_array(PHP_SAPI, ['cli-server', 'cli'], true)) {
    // Keep the local database outside the public directory.
    $dsn = 'sqlite:' . dirname(__DIR__) . '/week4.sqlite';
}
