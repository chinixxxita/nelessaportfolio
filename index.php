<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$info = $pdo->query("SELECT * FROM personal_info ORDER BY id ASC LIMIT 1")->fetch() ?: [];
$skills = $pdo->query("SELECT * FROM skills ORDER BY proficiency DESC, skill_name ASC")->fetchAll();
$projects = $pdo->query("SELECT * FROM projects ORDER BY id DESC")->fetchAll();
$experience = $pdo->query("SELECT * FROM experience ORDER BY start_date DESC, id DESC")->fetchAll();

$name = $info['full_name'] ?? $info['name'] ?? 'Nelessa P. Morillo';
$profileTitle = $info['title'] ?? 'BSIT Student & Network Developer';
$profileBio = $info['short_bio'] ?? 'Hello! I am an Information Technology student who is passionate about technology and learning new skills. I have basic experience in CCTV installation, cable wiring, and troubleshooting. I aim to improve my knowledge and become a successful IT professional in the future.';
$initials = strtoupper(substr(trim($name), 0, 1)) ?: 'N';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($name) ?> | IT Portfolio</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="#home">NM<span>.</span></a>
  <nav><a href="#profile">Profile</a><a href="#about">About</a><a href="#skills">Skills</a><a href="#projects">Projects</a><a href="#experience">Experience</a><a href="#contact">Contact</a></nav>
  <a class="admin-link" href="admin/login.php">Admin Login ↗</a>
</header>

<main>

<section class="nm-profile section-wrap" id="profile" aria-label="NM Profile">
  <div class="nm-profile-card">
    <div class="nm-profile-photo">
      <?php if (!empty($info['profile_picture'])): ?>
        <img src="<?= e($info['profile_picture']) ?>" alt="Profile photo of <?= e($name) ?>">
      <?php else: ?>
        <span><?= e($initials) ?></span>
      <?php endif; ?>
    </div>
    <div class="nm-profile-content">
      <p class="nm-profile-label">NM PROFILE</p>
      <h1><?= e($name) ?></h1>
      <h2><?= e($profileTitle) ?></h2>
      <p class="nm-profile-bio"><?= e($profileBio) ?></p>
      <div class="nm-profile-contact">
        <?php if (!empty($info['email'])): ?><a href="mailto:<?= e($info['email']) ?>">✉ <?= e($info['email']) ?></a><?php endif; ?>
        <?php if (!empty($info['phone'])): ?><a href="tel:<?= e(preg_replace('/[^+0-9]/', '', $info['phone'])) ?>">☎ <?= e($info['phone']) ?></a><?php endif; ?>
        <?php if (!empty($info['location'])): ?><span>⌖ <?= e($info['location']) ?></span><?php endif; ?>
      </div>
    </div>
  </div>
</section>

<section class="projects section-wrap" id="projects">
  <div class="section-heading">
    <p class="eyebrow">SELECTED WORK</p>
    <h2>Projects I've <em>worked on</em></h2>
  </div>

  <div class="project-grid">
  <?php if ($projects): foreach ($projects as $i => $project): ?>

    <article class="project-card <?= $i % 2 ? 'project-pink' : 'project-yellow' ?>">

      <div class="project-number">
        <?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?>
      </div>

      <p class="eyebrow">
        <?= e($project['tech_stack'] ?? 'PROJECT') ?>
      </p>

      <h3><?= e($project['title']) ?></h3>

      <p><?= e($project['description'] ?? '') ?></p>

      <?php if (!empty($project['project_url'])): ?>
        <a href="<?= e($project['project_url']) ?>"
           target="_blank" rel="noopener">
          View project ↗
        </a>
      <?php endif; ?>

    </article>

  <?php endforeach; else: ?>

    <article class="project-card project-yellow">
      <div class="project-number">01</div>
      <p class="eyebrow">WEB DEVELOPMENT</p>
      <h3>Dynamic Portfolio Website</h3>
      <p>A personal website with a PHP and MySQL-powered administration dashboard.</p>
    </article>

    <article class="project-card project-pink">
      <div class="project-number">02</div>
      <p class="eyebrow">IT SUPPORT</p>
      <h3>CCTV Installation</h3>
      <p>Hands-on work involving camera setup, cable installation, and troubleshooting.</p>
    </article>

  <?php endif; ?>
  </div>
</section>


<section class="about section-wrap" id="about">
  <div class="section-heading"><p class="eyebrow">GET TO KNOW ME</p><h2>A little <em>about me</em></h2></div>
  <div class="about-grid">
    <div class="about-card pink-card"><span class="flower">✿</span><p class="eyebrow">MY STORY</p><h3>Technology with purpose.</h3><p><?= e($info['about_me'] ?? 'I am a Bachelor of Science in Information Technology student who enjoys learning how technology works and how it can make everyday tasks easier. I am continuously developing my technical, communication, and problem-solving skills as I prepare for a career in the IT industry.') ?></p></div>
    <div class="facts-card">
      <div><small>EDUCATION</small><strong><?= e($info['education'] ?? 'BS Information Technology') ?></strong></div>
      <div><small>LOCATION</small><strong><?= e($info['location'] ?? 'Zone 2, Buluang Bato Camarines Sur') ?></strong></div>
      <div><small>CAREER INTEREST</small><strong><?= e($info['career_interest'] ?? 'Web Development • IT Support') ?></strong></div>
      <div><small>EMAIL</small><strong><?= e($info['email'] ?? 'nemorillo@my.cspc.edu.ph') ?></strong></div>
    </div>
  </div>
</section>

<section class="skills section-wrap" id="skills">
  <div class="section-heading"><p class="eyebrow">WHAT I CAN DO</p><h2>Skills & <em>interests</em></h2></div>
  <div class="skill-grid">
  <?php if ($skills): foreach ($skills as $skill): ?>
    <article class="skill-card"><div class="skill-top"><h3><?= e($skill['skill_name']) ?></h3><span><?= (int)$skill['proficiency'] ?>%</span></div><div class="meter"><span style="width:<?= max(0,min(100,(int)$skill['proficiency'])) ?>%"></span></div><p><?= e($skill['category']) ?></p></article>
  <?php endforeach; else: ?>
    <article class="skill-card"><h3>Web Development</h3><p>HTML, CSS, PHP, and building responsive websites.</p></article>
    <article class="skill-card"><h3>Technical Support</h3><p>Basic troubleshooting, computer setup, and maintenance.</p></article>
    <article class="skill-card"><h3>CCTV & Cabling</h3><p>Camera installation, wiring, and connection troubleshooting.</p></article>
  <?php endif; ?>
  </div>
</section>

<section class="projects section-wrap" id="projects">
  <div class="section-heading"><p class="eyebrow">SELECTED WORK</p><h2>Projects I've <em>worked on</em></h2></div>
  <div class="project-grid">
  <?php if ($projects): foreach ($projects as $i => $project): ?>
    <article class="project-card <?= $i % 2 ? 'project-pink' : 'project-yellow' ?>"><div class="project-number">0<?= $i+1 ?></div><p class="eyebrow"><?= e($project['tech_stack'] ?? '') ?></p><h3><?= e($project['title']) ?></h3><p><?= e($project['description']) ?></p><?php if (!empty($project['project_link'])): ?><a href="<?= e($project['project_link']) ?>" target="_blank" rel="noopener">View project ↗</a><?php endif; ?></article>
  <?php endforeach; else: ?>
    <article class="project-card project-yellow"><div class="project-number">01</div><p class="eyebrow">WEB DEVELOPMENT</p><h3>Dynamic Portfolio Website</h3><p>A personal website with a PHP and MySQL-powered administration dashboard.</p></article>
    <article class="project-card project-pink"><div class="project-number">02</div><p class="eyebrow">IT SUPPORT</p><h3>CCTV Installation</h3><p>Hands-on work involving camera setup, cable installation, and troubleshooting.</p></article>
  <?php endif; ?>
  </div>
</section>

<section class="experience section-wrap" id="experience">
  <div class="section-heading"><p class="eyebrow">MY JOURNEY</p><h2>Experience & <em>education</em></h2></div>
  <div class="timeline">
  <?php if ($experience): foreach ($experience as $item): ?>
    <article class="timeline-item"><span class="timeline-dot"></span><div><p class="eyebrow"><?= e($item['start_date']) ?> <?= $item['end_date'] ? '— '.e($item['end_date']) : '— PRESENT' ?></p><h3><?= e($item['position']) ?></h3><h4><?= e($item['organization']) ?></h4><p><?= e($item['description']) ?></p></div></article>
  <?php endforeach; else: ?>
    <article class="timeline-item"><span class="timeline-dot"></span><div><p class="eyebrow">CURRENT STUDIES</p><h3>Bachelor of Science in Information Technology</h3><h4>College Student</h4><p>Developing knowledge in web systems, programming, databases, and information security.</p></div></article>
    <article class="timeline-item"><span class="timeline-dot"></span><div><p class="eyebrow">PRACTICAL EXPERIENCE</p><h3>CCTV Installer and Technician</h3><h4>Hands-on Technical Experience</h4><p>Installed and repaired CCTV camera systems; performed cable installation, wiring, and maintenance; assisted in troubleshooting CCTV and network connections.</p></div></article>
  <?php endif; ?>
  </div>
</section>

<section class="contact section-wrap" id="contact">
  <div class="contact-panel"><span class="flower">✿</span><p class="eyebrow">HAVE A PROJECT IN MIND?</p><h2>Let's create<br><em>something meaningful.</em></h2><p>I'm always open to learning, collaboration, and opportunities to grow in the IT field.</p><a class="btn btn-dark" href="mailto:<?= e($info['email'] ?? 'your.email@example.com') ?>">Send me an email ↗</a></div>
</section>
</main>
<footer><span>© <?= date('Y') ?> <?= e($name) ?></span><span>Made with curiosity & code <b>✿</b></span></footer>
</body></html>
