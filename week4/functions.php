<?php

function formatDuration(int $weeks): string
{
    return $weeks === 1 ? '1 week' : $weeks . ' weeks';
}

session_start();
$_SESSION['token'] ??= bin2hex(random_bytes(32));

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function field($value): string
{
    return is_string($value) ? trim($value) : '';
}

function validUrl(string $url): bool
{
    return filter_var($url, FILTER_VALIDATE_URL)
        && in_array(strtolower(parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true);
}

function checkPost(): void
{
    if (!hash_equals($_SESSION['token'], field($_POST['token'] ?? ''))) {
        http_response_code(403);
        exit('Please reload the form and try again.');
    }
}

function home(): void
{
    header('Location: index.php', true, 303);
    exit;
}

function findResource(PDO $pdo): array
{
    $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        home();
    }
    $stmt = $pdo->prepare('SELECT * FROM resources WHERE resource_id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) {
        http_response_code(404);
        exit('Record not found. <a href="index.php">Return to resources</a>');
    }
    $row['title'] = $row['resource_title'] ?? $row['title'];
    $row['url'] = $row['resource_url'] ?? $row['url'];
    return $row;
}

function courses(PDO $pdo): array
{
    return $pdo->query('SELECT course_id, title FROM courses ORDER BY title')->fetchAll();
}

function saveImage(?array $file, array &$errors): ?string
{
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
        || ($file['error'] === UPLOAD_ERR_OK && $file['size'] > 2 * 1024 * 1024)) {
        $errors[] = 'File is too large (maximum 2 MB).';
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        $errors[] = 'The upload failed. Please try again.';
        return null;
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $info = @getimagesize($file['tmp_name']);
    if (!isset($allowed[$mime]) || !$info || $info['mime'] !== $mime) {
        $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
    }
    // Never move an upload when another field failed validation.
    if ($errors) return null;
    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $name)) {
        $errors[] = 'The image could not be saved.';
        return null;
    }
    return $name;
}

function removeImage(?string $name): void
{
    if (!$name || !preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D', $name)) return;
    $path = __DIR__ . '/uploads/' . basename($name);
    if (is_file($path) && !unlink($path)) {
        error_log('Could not remove image ' . $name);
    }
}

function validateResource(PDO $pdo, string $title, string $url, string $type, $courseId): array
{
    $errors = [];
    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Enter a title of 1 to 150 characters.';
    }
    if ($type === '' || mb_strlen($type) > 50) {
        $errors[] = 'Enter a resource type of 1 to 50 characters.';
    }
    if (mb_strlen($url) > 500 || !validUrl($url)) {
        $errors[] = 'Enter an HTTP or HTTPS link of up to 500 characters.';
    }
    if (!$courseId || $courseId < 1) {
        $errors[] = 'Choose a valid course.';
    } else {
        $check = $pdo->prepare('SELECT 1 FROM courses WHERE course_id = ?');
        $check->execute([$courseId]);
        if (!$check->fetchColumn()) $errors[] = 'Choose an existing course.';
    }
    return $errors;
}
