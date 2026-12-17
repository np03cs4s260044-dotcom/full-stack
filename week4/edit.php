<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$resource = findResource($pdo);
$page = 'Edit resource';
$title = $resource['title'] ?? '';
$url = $resource['url'] ?? '';
$course = (string) ($resource['course_id'] ?? '');
$type = $resource['resource_type'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkPost();
    $title = field($_POST['title'] ?? '');
    $url = field($_POST['url'] ?? '');
    $type = field($_POST['resource_type'] ?? '');
    $course = field($_POST['course_id'] ?? '');
    $courseId = filter_var($course, FILTER_VALIDATE_INT);
    $errors = validateResource($pdo, $title, $url, $type, $courseId);
    $thumbnailFile = saveImage($_FILES['file'] ?? null, $errors);
    if (!$errors) {
        try {
            $fields = $localPreview ? 'title=?, url=?' : 'resource_title=?, resource_url=?';
            $stmt = $pdo->prepare(
                "UPDATE resources SET $fields, resource_type=?, course_id=?,
                 ThumbnailFile=COALESCE(?, ThumbnailFile) WHERE resource_id=?"
            );
            $stmt->execute([$title, $url, $type, $courseId, $thumbnailFile, $resource['resource_id']]);
            if ($thumbnailFile !== null) {
                removeImage($resource['ThumbnailFile']);
            }
            home();
        } catch (PDOException $ex) {
            removeImage($thumbnailFile);
            error_log($ex->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($page) ?> | LearnSpace</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
  <nav>
    <a class="logo" href="index.php">Learn<span>Space</span></a>
    <ul class="nav-links">
      <li><a href="index.php">Resources</a></li>
      <li><a href="add.php">Add resource</a></li>
      <li><a href="index.php#media">Media</a></li>
    </ul>
  </nav>
</header>
<main class="editor">
  <h1><?= e($page) ?></h1>
  <?php if ($errors): ?>
    <ul class="danger" role="alert">
      <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
    </ul>
  <?php endif; ?>
  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
    <label for="title">Title</label>
    <input id="title" name="title" required maxlength="150" value="<?= e($title) ?>">
    <label for="resource_type">Resource type</label>
    <input id="resource_type" name="resource_type" required maxlength="50" placeholder="Article, Tutorial, Reference…" value="<?= e($type) ?>">
    <label for="url">Resource URL</label>
    <input type="url" id="url" name="url" required maxlength="500" placeholder="https://…" value="<?= e($url) ?>">
    <label for="course_id">Course</label>
    <select name="course_id" id="course_id" required>
      <option value="">Choose a course</option>
      <?php foreach (courses($pdo) as $c): ?>
        <option value="<?= e($c['course_id']) ?>" <?= $course === (string)$c['course_id'] ? 'selected' : '' ?>><?= e($c['title']) ?></option>
      <?php endforeach; ?>
    </select>
    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
    <?php if ($resource['ThumbnailFile']): ?>
      <img class="preview" src="uploads/<?= e(rawurlencode(basename($resource['ThumbnailFile']))) ?>" alt="Current resource image">
      <p>Leave the file empty to keep this image.</p>
    <?php endif; ?>
    <div class="actions">
      <button class="button">Save changes</button>
      <a href="index.php">Cancel</a>
    </div>
  </form>
</main>
<footer>LearnSpace &nbsp; / &nbsp; Full Stack Web Development &nbsp; / &nbsp; Week 4</footer>
</body>
</html>
