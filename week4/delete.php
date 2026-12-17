<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$resource = findResource($pdo);
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkPost();
    try {
        $stmt = $pdo->prepare('DELETE FROM resources WHERE resource_id = ?');
        $stmt->execute([$resource['resource_id']]);
        removeImage($resource['ThumbnailFile']);
        home();
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        $error = 'This resource could not be deleted. It may still be in use.';
    }
}
$page = 'Delete resource';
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
  <h1>Delete resource?</h1>
  <?php if ($error): ?><p class="danger" role="alert"><?= e($error) ?></p><?php endif; ?>
  <p>Are you sure you want to delete <strong><?= e($resource['title']) ?></strong>?</p>
  <p><?= e($resource['url']) ?></p>
  <form method="post" class="actions">
    <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
    <button class="button remove">Yes, delete</button>
    <a href="index.php">Cancel</a>
  </form>
</main>
<footer>LearnSpace &nbsp; / &nbsp; Full Stack Web Development &nbsp; / &nbsp; Week 4</footer>
</body>
</html>
