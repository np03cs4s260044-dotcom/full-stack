<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$q = field($_GET['q'] ?? '');
$courseId = filter_var($_GET['course'] ?? $_GET['course_id'] ?? '', FILTER_VALIDATE_INT);
$pageNumber = max(1, (int) field($_GET['page'] ?? '1'));
$perPage = 10;
$from = ' FROM resources r INNER JOIN courses c ON c.course_id = r.course_id';
if (!$localPreview) {
    $from .= ' LEFT JOIN subjects s ON s.subject_id = c.subject_id';
}
$where = [];
$params = [];
$filters = [];
if ($q !== '') {
    $titleColumn = $localPreview ? 'r.title' : 'r.resource_title';
    $where[] = "$titleColumn LIKE :search ESCAPE '!'";
    $params['search'] = '%' . strtr($q, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
    $filters['q'] = $q;
}
if ($courseId > 0) {
    $where[] = 'r.course_id = :course';
    $params['course'] = $courseId;
    $filters['course'] = $courseId;
}
if ($where) $from .= ' WHERE ' . implode(' AND ', $where);

$count = $pdo->prepare('SELECT COUNT(*)' . $from);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$pageNumber = min($pageNumber, $totalPages);
$offset = ($pageNumber - 1) * $perPage;

$columns = $localPreview
    ? 'r.title, r.url, c.subject, c.image_url, c.image_alt'
    : 'r.resource_title AS title, r.resource_url AS url, s.subject_name AS subject';
$sql = 'SELECT r.resource_id, r.ThumbnailFile, r.resource_type, c.title AS course_title,
               c.level, c.duration_weeks, c.description, ' . $columns
     . $from . ' ORDER BY r.resource_id DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
$page = 'Course resources';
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
      <li><a href="#media">Media</a></li>
    </ul>
  </nav>
</header>
<main>
  <div class="content">
    <h1>Course resources</h1>
    <form class="filters" method="get">
      <label>Search
        <input type="search" name="q" placeholder="Search resource titles" value="<?= e($q) ?>">
      </label>
      <label>Course
        <select name="course">
          <option value="">All courses</option>
          <?php foreach (courses($pdo) as $c): ?>
            <option value="<?= e($c['course_id']) ?>" <?= $courseId === (int)$c['course_id'] ? 'selected' : '' ?>><?= e($c['title']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <button class="button">Search</button>
      <a href="index.php">Reset</a>
    </form>
    <div id="results">
    <section class="gallery-section">
      <h2>Learning links (<?= e($totalRecords) ?>)</h2>
      <?php if (!$rows): ?><p>No records found.</p><?php endif; ?>
      <div class="gallery">
        <?php foreach ($rows as $i => $row):
            $file = basename($row['ThumbnailFile'] ?? '');
            $image = $row['image_url'] ?? '';
            $alt = $row['image_alt'] ?? '';
            if ($file && is_file(__DIR__ . '/uploads/' . $file)) {
                $image = 'uploads/' . rawurlencode($file);
                $alt = $row['title'];
            } elseif (!validUrl($image)) {
                $image = '';
                $alt = '';
            }
        ?>
          <article class="card<?= $i === 0 ? ' feature' : '' ?>">
            <?php if ($image !== ''): ?>
              <img src="<?= e($image) ?>" alt="<?= e($alt) ?>" onerror="this.remove()">
            <?php endif; ?>
            <div class="card-body">
              <p class="card-meta"><span><?= e(sprintf('%02d', $offset + $i + 1)) ?></span><?= e($row['subject']) ?> · <?= e($row['resource_type']) ?></p>
              <h3><?= e($row['course_title']) ?></h3>
              <p><?= e($row['description']) ?></p>
              <p><?= e($row['level']) ?> · <?= e(formatDuration($row['duration_weeks'])) ?></p>
              <?php if (validUrl($row['url'])): ?>
                <a class="card-link" href="<?= e($row['url']) ?>"><?= e($row['title']) ?> ↗</a>
              <?php else: ?>
                <strong><?= e($row['title']) ?></strong>
              <?php endif; ?>
              <div class="actions">
                <a href="edit.php?id=<?= (int) $row['resource_id'] ?>">Edit</a>
                <a class="danger" href="delete.php?id=<?= (int) $row['resource_id'] ?>">Delete</a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
    <?php if ($totalRecords): ?>
      <nav class="pagination" aria-label="Resource pages">
        <?php for ($n = 1; $n <= $totalPages; $n++):
            $link = 'index.php?' . http_build_query(['page' => $n] + $filters);
        ?>
          <a href="<?= e($link) ?>" <?= $n === $pageNumber ? 'aria-current="page"' : '' ?>><?= e($n) ?></a>
        <?php endfor; ?>
      </nav>
    <?php endif; ?>
    </div>
      <section class="media-section" id="media">
        <h2>Multimedia learning</h2>
        <div class="media-layout">
          <article class="media-card">
            <h3>Watch a learning video</h3>
            <p>Use the video controls to play, pause or adjust the volume.</p>
            <video controls preload="none" poster="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&amp;fit=crop&amp;w=900&amp;q=80">
              <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4">
              Your browser does not support the video element.
            </video>
          </article>

          <article class="media-card">
            <h3>Listen while you study</h3>
            <p>Use the audio player to listen to the sample audio.</p>
            <audio controls preload="none">
              <source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3" type="audio/mpeg">
              
            </audio>
          </article>
        </div>

        
      </section>
  </div>
  <aside>
    <h2>Study guide</h2>
    <p>Choose a course to see its links. Select a resource title to open the study material.</p>
  </aside>
</main>

<footer>LearnSpace &nbsp; / &nbsp; Full Stack Web Development &nbsp; / &nbsp; Week 4</footer>
</body>
</html>
