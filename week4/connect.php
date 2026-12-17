<?php
ini_set('display_errors', '0');
set_exception_handler(function (Throwable $error) {
    error_log($error->getMessage());
    http_response_code(500);
    exit('Something went wrong. Please try again.');
});
require __DIR__ . '/config.php';
$pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);

$localPreview = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite';
if ($localPreview) {
    $pdo->exec('PRAGMA foreign_keys = ON');
    if (!$pdo->query("SELECT 1 FROM sqlite_master WHERE type='table' AND name='resources'")->fetchColumn()) {
        $pdo->beginTransaction();
        $pdo->exec(file_get_contents(__DIR__ . '/local.sql'));
        $pdo->commit();
    }
    $columns = $pdo->query('PRAGMA table_info(resources)')->fetchAll(PDO::FETCH_COLUMN, 1);
    if (!in_array('resource_type', $columns, true)) {
        $pdo->exec("ALTER TABLE resources ADD COLUMN resource_type VARCHAR(50) NOT NULL DEFAULT 'Reference'");
    }
}
