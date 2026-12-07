<?php
require_once 'functions.php';
require_once 'functions.php'; // Workshop check: the second include is harmless.

$featuredCourses = [
    [
        'title' => 'HTML and CSS Fundamentals',
        'description' => 'Learn how to structure webpages with HTML and style them using CSS, layouts, colors and responsive design.',
        'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=900&q=80',
        'alt' => 'Laptop and notebook on a study desk',
        'category' => [
            'Subject' => 'Web development',
            'Level' => 'Beginner',
            'Length' => formatDuration(6),
        ],
        'number' => '01',
        'featured' => true,
        'link' => 'https://developer.mozilla.org/en-US/docs/Learn',
        'linkText' => 'Start learning',
    ],
    [
        'title' => 'Programming Basics',
        'description' => 'Understand variables, conditions, loops and problem-solving.',
        'image' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=800&q=80',
        'alt' => 'Programming code displayed on a computer screen',
        'category' => [
            'Subject' => 'Programming',
            'Level' => 'Beginner',
            'Length' => formatDuration(4),
        ],
        'number' => '02',
        'featured' => false,
        'link' => 'https://www.w3schools.com/',
        'linkText' => 'View resources',
    ],
    [
        'title' => 'Introduction to Data',
        'description' => 'Discover how information can be collected, organized and understood.',
        'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80',
        'alt' => 'Charts and data displayed on a computer',
        'category' => [
            'Subject' => 'Data skills',
            'Level' => 'Beginner',
            'Length' => formatDuration(3),
        ],
        'number' => '03',
        'featured' => false,
        'link' => 'https://www.khanacademy.org/',
        'linkText' => 'View resources',
    ],
    [
        'title' => 'Effective Study Methods',
        'description' => 'Build useful study habits, plan your time and prepare for assessments.',
        'image' => 'https://images.unsplash.com/photo-1456324504439-367cee3b3c32?auto=format&fit=crop&w=800&q=80',
        'alt' => 'Open notebook and books ready for studying',
        'category' => [
            'Subject' => 'Study skills',
            'Level' => 'Beginner',
            'Length' => formatDuration(1),
        ],
        'number' => '04',
        'featured' => false,
        'link' => 'https://www.open.edu/openlearn/',
        'linkText' => 'Read more',
    ],
    [
        'title' => 'Working in Teams',
        'description' => 'Improve communication, teamwork and collaborative project skills.',
        'image' => 'https://images.unsplash.com/photo-1516321497487-e288fb19713f?auto=format&fit=crop&w=800&q=80',
        'alt' => 'People collaborating and learning together',
        'category' => [
            'Subject' => 'Collaboration',
            'Level' => 'Intermediate',
            'Length' => formatDuration(2),
        ],
        'number' => '05',
        'featured' => false,
        'link' => 'https://www.coursera.org/',
        'linkText' => 'Explore course',
    ],
    [
        'title' => 'Build Your First Website',
        'description' => 'Apply what you learn by planning and creating a simple website.',
        'image' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80',
        'alt' => 'Desktop computer used for a web development project',
        'category' => [
            'Subject' => 'Practical skills',
            'Level' => 'Intermediate',
            'Length' => formatDuration(3),
        ],
        'number' => '06',
        'featured' => false,
        'link' => 'https://developer.mozilla.org/en-US/docs/Web/HTML',
        'linkText' => 'Start project',
    ],
];

$beginnerCourses = getCoursesByLevel($featuredCourses, 'Beginner');
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Full Stack Development Learning Hub</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <nav>
      <a href="#" class="logo">Learn<span>Space</span></a>

      <ul class="nav-links">
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#media">Media</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <div class="content">

      <section class="hero" id="home">
        
        <div class="hero-text">
          
          <h1>Your learning journey starts here.</h1>
          <p>Explore useful courses, study materials, tutorials and learning
             resources to help you develop new skills at your own pace.</p>
          <a href="#courses" class="button">Explore courses</a>
        </div>
      </section>

      <section class="gallery-section" id="courses">
        <h2>Explore our courses</h2>
        <p class="section-intro">Start learning with resources selected for students.</p>

        <div class="gallery">
          <?php foreach ($featuredCourses as $course): ?>
          <article class="card<?= $course['featured'] ? ' feature' : '' ?>">
            <img src="<?= htmlspecialchars($course['image']) ?>"
                 alt="<?= htmlspecialchars($course['alt']) ?>">
            <div class="card-body">
              <p class="card-meta"><span><?= htmlspecialchars($course['number']) ?></span><?= htmlspecialchars($course['category']['Subject']) ?></p>
              <h3><?= htmlspecialchars($course['title']) ?></h3>
              <p><?= htmlspecialchars($course['description']) ?></p>
              <p><?= htmlspecialchars($course['category']['Level']) ?> · <?= htmlspecialchars($course['category']['Length']) ?></p>
              <a href="<?= htmlspecialchars($course['link']) ?>" class="card-link"><?= htmlspecialchars($course['linkText']) ?></a>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="gallery-section" id="beginner-courses">
        <h2>Beginner Courses</h2>

        <div class="gallery">
          <?php foreach ($beginnerCourses as $course): ?>
          <article class="card<?= $course['featured'] ? ' feature' : '' ?>">
            <img src="<?= htmlspecialchars($course['image']) ?>"
                 alt="<?= htmlspecialchars($course['alt']) ?>">
            <div class="card-body">
              <p class="card-meta"><span><?= htmlspecialchars($course['number']) ?></span><?= htmlspecialchars($course['category']['Subject']) ?></p>
              <h3><?= htmlspecialchars($course['title']) ?></h3>
              <p><?= htmlspecialchars($course['description']) ?></p>
              <p><?= htmlspecialchars($course['category']['Level']) ?> · <?= htmlspecialchars($course['category']['Length']) ?></p>
              <a href="<?= htmlspecialchars($course['link']) ?>" class="card-link"><?= htmlspecialchars($course['linkText']) ?></a>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="gallery-section" id="course-summaries">
        <h2>Course at a glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p>Total study time: <?= htmlspecialchars(formatDuration($totalWeeks)) ?></p>
      </section>

      <section class="resources-section" id="resources">
        <h2>Learning resources</h2>
        <div class="resource-layout">
          <article class="resource-item">
            <h3>Studying material</h3>
            <p>Use notes and reference materials to revise important topics</p>
            <ul>
              <li>HTML element reference</li>
              <li>CSS properties and selectors</li>
              <li>Programming revision notes</li>
            </ul>
          </article>

          <article class="resource-item">
            <h3>Useful learning websites Names</h3>
            <p>Continue learning with these platforms</p>
            <ul>
    <li>MDN Web Docs</li>
    <li>W3Schools</li>
    <li>Khan Academy</li>
</ul>
          </article>
        </div>
      </section>

      <section class="media-section" id="media">
        <h2>Multimedia learning</h2>
        <div class="media-layout">
          <article class="media-card">
            <h3>Watch a learning video</h3>
            <p>Use the video controls to play, pause or adjust the volume.</p>
            <video controls poster="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=900&q=80">
              <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4">
              Your browser does not support the video element.
            </video>
          </article>

          <article class="media-card">
            <h3>Listen while you study</h3>
            <p>Use the audio player to listen to the sample audio.</p>
            <audio controls>
              <source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3" type="audio/mpeg">
              
            </audio>
          </article>
        </div>

        
      </section>

      <section class="announcements-section" id="announcements">
        <h2>Latest announcements</h2>
        <article class="announcement">
          <p class="card-meta">01 / Workshop update</p>
          <h3>Keep practising your HTML and CSS</h3>
          <p>Review your webpage structure and test your layout on mobile,
             tablet and desktop screens.</p>
        </article>
        <article class="announcement">
          <p class="card-meta">02 / Study reminder</p>
          <h3>Make time for independent learning</h3>
          <p>Set a weekly learning goal and use the resource links to explore
             topics beyond your classroom lessons.</p>
        </article>
      </section>

    </div>

    <aside id="about">
      <h2>About Learnhub</h2>

      <figure>
        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=700&q=80"
             alt="Students studying together around a table">
        <figcaption>Learn together, grow together.</figcaption>
      </figure>

      <p>Learnhub is a student learning resource platform designed to make
         educational materials and useful learning links easier to explore.</p>

      <h3>Platform features</h3>
      <ul class="sidebar-list">
        <li>Course resources</li>
        <li>Study materials</li>
        <li>Video and audio content</li>
        <li>External learning links</li>
      </ul>

      <h3>Study tip</h3>
      <p>Set a small learning goal, take regular breaks and practise what
         you learn through simple projects.</p>

      <h3>Quick links</h3>
      <ul class="sidebar-list">
        <li><a href="#courses">Courses</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#media">Multimedia</a></li>
        <li><a href="#announcements">Announcements</a></li>
      </ul>
    </aside>
  </main>

  <footer id="contact">
    <p>Learnhub Student Resource Platform</p>
    <p class="footer-mail"><a href="mailto:learnspace@example.com">learnhub@example.com</a></p>
    <small> Full Stack Web Development - Week 2 Workshop.</small>
  </footer>

</body>
</html>
