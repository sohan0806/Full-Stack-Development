<?php
  require_once 'functions.php';

  $featuredCourses = [
    [
      "title" => "Responsive Web Design",
      "description" => "HTML5 structure, Flexbox, CSS Grid, and media queries for different screen sizes.",
      "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1000&q=80",
      "alt" => "Laptop showing HTML and CSS code on a desk",
      "featured" => true,
      "category" => [
        "Topic" => "HTML & CSS",
        "Length" => "6 weeks",
        "Level" => "Beginner"
      ]
    ],
    [
      "title" => "Data Structures",
      "description" => "Arrays, linked lists, stacks, queues, trees, and basic time complexity.",
      "image" => "https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=700&q=80",
      "alt" => "Code shown on a computer monitor",
      "featured" => false,
      "category" => [
        "Topic" => "Algorithms",
        "Length" => "4 weeks",
        "Level" => "Intermediate"
      ]
    ],
    [
      "title" => "Database & SQL Basics",
      "description" => "ER diagrams, tables, SELECT queries, JOINs, and grouping data.",
      "image" => "https://images.unsplash.com/photo-1544383835-bda2bc66a55d?auto=format&fit=crop&w=700&q=80",
      "alt" => "Server racks in a data room",
      "featured" => false,
      "category" => [
        "Topic" => "SQL",
        "Length" => "5 weeks",
        "Level" => "Intermediate"
      ]
    ],
    [
      "title" => "Git & Server Upload",
      "description" => "Basic Git commands, SSH access, and uploading files to the BIC server with SCP.",
      "image" => "https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=700&q=80",
      "alt" => "Students working together with laptops",
      "featured" => false,
      "category" => [
        "Topic" => "Git & Linux",
        "Length" => "3 weeks",
        "Level" => "Beginner"
      ]
    ]
  ];

  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>EduPulse — Student Learning Resources</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>

  <header class="site-header">
    <a href="#" class="brand">
      <span class="brand-logo" aria-hidden="true">EP</span>
      <div class="brand-text">
        <h1>EduPulse</h1>
        <p class="tagline">Student Resource Hub</p>
      </div>
    </a>

    <nav class="main-nav" aria-label="Primary Navigation">
      <ul>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#beginner-courses">Beginner</a></li>
        <li><a href="#course-overview">Summary</a></li>
        <li><a href="#multimedia">Media</a></li>
        <li><a href="#resources">Guides</a></li>
        <li><a href="#sidebar-info">Notices</a></li>
      </ul>
    </nav>
  </header>

  <section class="hero" aria-labelledby="hero-heading">
    <div class="hero-content">
      <h2 id="hero-heading">Student Learning Resource Platform</h2>
      <p>
        Course notes, study links, a video walkthrough, and an audio clip for revision.
      </p>
      <div class="hero-actions">
        <a href="#courses" class="btn btn-primary">View Courses</a>
        <a href="#beginner-courses" class="btn btn-secondary">Beginner Courses</a>
      </div>
    </div>
  </section>

  <div class="page-layout">
    <main>

      <section id="courses" class="content-section">
        <div class="section-header">
          <h2>All Courses</h2>
          <p>Course cards rendered from a PHP array using foreach.</p>
        </div>

        <div class="course-grid">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="course-card<?= $course['featured'] ? ' featured' : '' ?>">
              <img
                src="<?= htmlspecialchars($course['image']) ?>"
                alt="<?= htmlspecialchars($course['alt']) ?>"
              />

              <div class="card-body">
                <div class="tag-list">
                  <span class="tag"><?= htmlspecialchars($course['category']['Topic']) ?></span>
                  <span class="tag"><?= htmlspecialchars($course['category']['Length']) ?></span>
                  <span class="tag"><?= htmlspecialchars($course['category']['Level']) ?></span>
                </div>

                <h3><?= htmlspecialchars($course['title']) ?></h3>
                <p><?= htmlspecialchars($course['description']) ?></p>
                <a href="#resources" class="card-link">Study Notes &rarr;</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner-courses" class="content-section">
        <div class="section-header">
          <h2>Beginner Courses</h2>
          <p>Filtered to show only courses marked as Beginner.</p>
        </div>

        <div class="course-grid beginner-grid">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="course-card">
              <img
                src="<?= htmlspecialchars($course['image']) ?>"
                alt="<?= htmlspecialchars($course['alt']) ?>"
              />

              <div class="card-body">
                <div class="tag-list">
                  <span class="tag"><?= htmlspecialchars($course['category']['Topic']) ?></span>
                  <span class="tag"><?= htmlspecialchars($course['category']['Length']) ?></span>
                  <span class="tag"><?= htmlspecialchars($course['category']['Level']) ?></span>
                </div>

                <h3><?= htmlspecialchars($course['title']) ?></h3>
                <p><?= htmlspecialchars($course['description']) ?></p>
                <a href="#resources" class="card-link">Study Notes &rarr;</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="course-overview" class="content-section">
        <div class="section-header">
          <h2>Courses at a Glance</h2>
          <p>Title and duration for each course, plus the combined time.</p>
        </div>

        <div class="overview-card">
          <ul class="glance-list">
            <?php foreach ($courseSummaries as $summary): ?>
              <li><?= htmlspecialchars($summary) ?></li>
            <?php endforeach; ?>
          </ul>

          <p class="total-time">
            Total study time: <strong><?= formatDuration($totalWeeks) ?></strong>
          </p>
        </div>
      </section>

      <section id="multimedia" class="content-section">
        <div class="section-header">
          <h2>Image, Video, and Audio</h2>
          <p>Sample media elements included for the workshop.</p>
        </div>

        <figure class="featured-figure">
          <img
            src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1100&q=80"
            alt="Laptop open on a desk with code"
          />
          <figcaption>
            <strong>Figure 1:</strong> Testing layouts on different screen sizes before uploading.
          </figcaption>
        </figure>

        <div class="media-grid">
          <article class="media-card">
            <h3>Sample Video Clip</h3>
            <p>HTML5 video element with playback controls.</p>
            <video
              controls
              preload="metadata"
              poster="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=700&q=80"
            >
              <source
                src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                type="video/mp4"
              />
              Your browser does not support the video tag.
            </video>
          </article>

          <article class="media-card">
            <h3>Sample Audio Clip</h3>
            <p>HTML5 audio element with playback controls.</p>
            <audio controls preload="metadata">
              <source
                src="https://interactive-examples.mdn.mozilla.net/media/cc0-audio/t-rex-roar.mp3"
                type="audio/mpeg"
              />
              Your browser does not support the audio tag.
            </audio>
          </article>
        </div>
      </section>

      <section id="resources" class="content-section">
        <div class="section-header">
          <h2>Reference Links</h2>
          <p>Documentation pages used while working on HTML, CSS, and PHP.</p>
        </div>

        <div class="resource-flex">
          <article class="resource-card">
            <h3>HTML Elements</h3>
            <p>Reference list of HTML tags and attributes on MDN.</p>
            <a href="https://developer.mozilla.org/en-US/docs/Web/HTML/Element" target="_blank" rel="noopener noreferrer">
              MDN HTML Docs &rarr;
            </a>
          </article>

          <article class="resource-card">
            <h3>PHP Array Functions</h3>
            <p>Docs for array_filter, array_map, array_reduce, and other array helpers.</p>
            <a href="https://www.php.net/manual/en/ref.array.php" target="_blank" rel="noopener noreferrer">
              PHP Array Manual &rarr;
            </a>
          </article>

          <article class="resource-card">
            <h3>CSS Grid</h3>
            <p>Guide to rows, columns, and grid placement in CSS.</p>
            <a href="https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_grid_layout" target="_blank" rel="noopener noreferrer">
              MDN Grid Guide &rarr;
            </a>
          </article>
        </div>
      </section>

    </main>

    <aside id="sidebar-info" class="sidebar" aria-label="Sidebar">
      <section class="sidebar-widget">
        <h3>Notices</h3>
        <ul class="info-list">
          <li>
            <strong>Week 2 Workshop</strong>
            <span>Upload folder to <code>~/workshops/week2/</code>.</span>
          </li>
          <li>
            <strong>Lab Session</strong>
            <span>Room 204 &bull; Wednesday, 2:00 PM.</span>
          </li>
          <li>
            <strong>Library</strong>
            <span>Open until 9:00 PM on weekdays.</span>
          </li>
        </ul>
      </section>

      <section class="sidebar-widget">
        <h3>Dates</h3>
        <ul class="deadline-list">
          <li><span>Week 2 Upload</span> <time datetime="2026-12-18">Dec 18</time></li>
          <li><span>SQL Practice</span> <time datetime="2026-12-22">Dec 22</time></li>
          <li><span>Draft Review</span> <time datetime="2026-12-25">Dec 25</time></li>
        </ul>
      </section>

      <section class="sidebar-widget">
        <h3>Useful Links</h3>
        <ul class="link-list">
          <li><a href="https://www.php.net/manual/en/" target="_blank" rel="noopener noreferrer">PHP Manual</a></li>
          <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener noreferrer">MDN Web Docs</a></li>
          <li><a href="https://validator.w3.org/" target="_blank" rel="noopener noreferrer">HTML Validator</a></li>
        </ul>
      </section>
    </aside>
  </div>

  <footer class="site-footer">
    <div class="footer-grid">
      <div>
        <h3>EduPulse</h3>
        <p>Student learning resource page for 5CS045 Week 2.</p>
      </div>

      <div>
        <h4>Sections</h4>
        <ul>
          <li><a href="#courses">Courses</a></li>
          <li><a href="#beginner-courses">Beginner</a></li>
          <li><a href="#course-overview">Summary</a></li>
          <li><a href="#multimedia">Media</a></li>
        </ul>
      </div>

      <div>
        <h4>Course Info</h4>
        <p>Module: 5CS045 Full Stack Web Development</p>
        <p>Workshop: Week 2 (PHP Arrays &amp; Functions)</p>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; 2026 EduPulse &bull; Week 2 Workshop</p>
    </div>
  </footer>

</body>
</html>