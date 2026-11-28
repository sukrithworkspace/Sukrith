<?php
require_once __DIR__ . '/config/db.php';

$profile  = $conn->query("SELECT * FROM profile WHERE id = 1")->fetch_assoc() ?? [];
$skills   = fetch_all($conn, "SELECT * FROM skills ORDER BY sort_order, id");
$projects = fetch_all($conn, "SELECT * FROM projects ORDER BY sort_order, id");
$timeline = fetch_all($conn, "SELECT * FROM timeline ORDER BY sort_order, id");

$grouped = [];
foreach ($skills as $s) { $grouped[$s['category']][] = $s; }

$name     = $profile['full_name'] ?? 'Your Name';
$initials = implode('', array_map(fn($w) => mb_substr($w, 0, 1), array_slice(explode(' ', $name), 0, 2)));
$roles    = array_filter(array_map('trim', explode(',', $profile['typed_roles'] ?? '')));
$hasCv    = !empty($profile['resume_file']) && is_file(UPLOAD_DIR . 'resume/' . $profile['resume_file']);
$cvUrl    = $hasCv ? 'uploads/resume/' . rawurlencode($profile['resume_file']) : '';
$icons    = ['education' => '🎓', 'experience' => '💼', 'certification' => '🏅'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($name) ?> · Portfolio</title>
<meta name="description" content="<?= e($profile['tagline'] ?? '') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="loading">

<!-- ================= SPLASH ================= -->
<div id="splash">
  <div class="splash-core">
    <div class="ring r1"></div><div class="ring r2"></div><div class="ring r3"></div>
    <div class="splash-logo"><?= e($initials) ?></div>
  </div>
  <p class="splash-text">INITIALISING <span id="splashPct">0</span>%</p>
  <div class="splash-bar"><span id="splashFill"></span></div>
  <p class="splash-sub" id="splashLog">booting neural interface…</p>
</div>

<canvas id="bg3d"></canvas>
<div class="grid-overlay"></div>
<div class="cursor-glow" id="cursorGlow"></div>
<div class="scroll-progress" id="scrollProgress"></div>

<!-- ================= NAV ================= -->
<header class="nav glass" id="nav">
  <a href="#home" class="brand"><span class="brand-dot"></span><?= e($initials) ?><b>.dev</b></a>
  <nav class="nav-links" id="navLinks">
    <a href="#about">About</a><a href="#skills">Skills</a><a href="#projects">Projects</a>
    <a href="#journey">Journey</a><a href="#resume">Resume</a><a href="#contact">Contact</a>
  </nav>
  <button class="nav-toggle" id="navToggle" aria-label="Menu"><span></span><span></span></button>
</header>

<main>
<!-- ================= HERO ================= -->
<section id="home" class="hero">
  <div class="hero-text reveal">
    <span class="chip"><span class="pulse"></span> Open to work · Fresher 2026</span>
    <h1>Hi, I'm <span class="grad"><?= e($name) ?></span></h1>
    <h2 class="typed-line">I am a <span id="typed" data-roles='<?= e(json_encode(array_values($roles))) ?>'></span><span class="caret">|</span></h2>
    <p class="lead"><?= e($profile['tagline'] ?? '') ?></p>
    <div class="hero-cta">
      <button class="btn btn-primary" data-open-cv><span>View Resume</span> ◉</button>
      <a class="btn btn-ghost" href="<?= $hasCv ? 'download.php' : '#resume' ?>"><span>Download CV</span> ↓</a>
    </div>
    <div class="socials">
      <?php if (!empty($profile['github'])): ?><a href="<?= e($profile['github']) ?>" target="_blank" rel="noopener" aria-label="GitHub"><svg viewBox="0 0 24 24"><path d="M12 .5a12 12 0 0 0-3.8 23.4c.6.1.8-.3.8-.6v-2c-3.3.7-4-1.6-4-1.6-.6-1.4-1.4-1.8-1.4-1.8-1-.7.1-.7.1-.7 1.2.1 1.8 1.2 1.8 1.2 1 1.8 2.8 1.3 3.5 1 .1-.8.4-1.3.7-1.6-2.7-.3-5.5-1.3-5.5-6 0-1.2.5-2.3 1.2-3.1-.1-.4-.5-1.6.1-3.2 0 0 1-.3 3.3 1.2a11.5 11.5 0 0 1 6 0C17.3 4.7 18.3 5 18.3 5c.7 1.6.2 2.8.1 3.2.8.8 1.2 1.9 1.2 3.1 0 4.6-2.8 5.6-5.5 5.9.4.4.8 1.1.8 2.2v3.3c0 .3.2.7.8.6A12 12 0 0 0 12 .5z"/></svg></a><?php endif; ?>
      <?php if (!empty($profile['linkedin'])): ?><a href="<?= e($profile['linkedin']) ?>" target="_blank" rel="noopener" aria-label="LinkedIn"><svg viewBox="0 0 24 24"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9h4v12H3zM9 9h3.8v1.7h.1c.5-1 1.8-2 3.8-2 4 0 4.8 2.7 4.8 6.1V21h-4v-5.4c0-1.3 0-3-1.8-3s-2.1 1.4-2.1 2.9V21H9z"/></svg></a><?php endif; ?>
      <?php if (!empty($profile['email'])): ?><a href="mailto:<?= e($profile['email']) ?>" aria-label="Email"><svg viewBox="0 0 24 24"><path d="M2 5h20v14H2zm2 2v.5l8 5 8-5V7l-8 5z"/></svg></a><?php endif; ?>
    </div>
  </div>

  <div class="hero-visual reveal" data-delay="200">
    <div class="holo tilt" data-tilt>
      <div class="holo-ring"></div><div class="holo-ring two"></div>
      <div class="holo-img">
        <?php if (!empty($profile['avatar']) && is_file(UPLOAD_DIR . $profile['avatar'])): ?>
          <img src="uploads/<?= e($profile['avatar']) ?>" alt="<?= e($name) ?>">
        <?php else: ?>
          <span><?= e($initials) ?></span>
        <?php endif; ?>
      </div>
      <div class="float-card glass fc1"><b>Welcome to</b> AI World </div>
      <div class="float-card glass fc2"><b><?= count($projects) ?>+</b> Projects</div>
      <div class="float-card glass fc3"><b>Create</b> Mind</div>
    </div>
  </div>
  <a href="#about" class="scroll-hint"><span></span>scroll</a>
</section>

<!-- ================= ABOUT ================= -->
<section id="about" class="section">
  <div class="section-head reveal"><span class="kicker">01 // About</span><h2>Who I <span class="grad">am</span></h2></div>
  <div class="about-grid">
    <div class="glass card about-card reveal tilt" data-tilt>
      <p><?= nl2br(e($profile['about'] ?? '')) ?></p>
      <ul class="info-list">
        <?php if (!empty($profile['location'])): ?><li><span>Location</span><?= e($profile['location']) ?></li><?php endif; ?>
        <?php if (!empty($profile['email'])): ?><li><span>Email</span><?= e($profile['email']) ?></li><?php endif; ?>
        <?php if (!empty($profile['phone'])): ?><li><span>Phone</span><?= e($profile['phone']) ?></li><?php endif; ?>
      </ul>
    </div>
    <div class="stats">
      <div class="glass card stat reveal" data-delay="100"><b class="count" data-to="<?= count($projects) ?>">0</b><span>Projects built</span></div>
      <div class="glass card stat reveal" data-delay="200"><b class="count" data-to="<?= count($skills) ?>">0</b><span>Core skills</span></div>
      <div class="glass card stat reveal" data-delay="300"><b class="count" data-to="<?= count(array_filter($timeline, fn($t) => $t['type'] === 'certification')) ?>">0</b><span>Certifications</span></div>
      <div class="glass card stat reveal" data-delay="400"><b>∞</b><span>Curiosity</span></div>
    </div>
  </div>
</section>

<!-- ================= SKILLS ================= -->
<section id="skills" class="section">
  <div class="section-head reveal"><span class="kicker">02 // Skills</span><h2>Tech <span class="grad">stack</span></h2></div>
  <div class="skills-grid">
    <?php $i = 0; foreach ($grouped as $cat => $list): ?>
    <div class="glass card skill-group reveal tilt" data-tilt data-delay="<?= ($i++) * 100 ?>">
      <h3><span class="dot"></span><?= e($cat) ?></h3>
      <?php foreach ($list as $s): ?>
      <div class="skill">
        <div class="skill-top"><span><?= e($s['name']) ?></span><span><?= (int)$s['level'] ?>%</span></div>
        <div class="bar"><i data-level="<?= (int)$s['level'] ?>"></i></div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ================= PROJECTS ================= -->
<section id="projects" class="section">
  <div class="section-head reveal"><span class="kicker">03 // Projects</span><h2>Selected <span class="grad">work</span></h2></div>
  <div class="projects-grid">
    <?php foreach ($projects as $k => $p): ?>
    <article class="project glass reveal tilt" data-tilt data-delay="<?= ($k % 3) * 120 ?>">
      <div class="project-media">
        <?php if (!empty($p['image']) && is_file(UPLOAD_DIR . 'projects/' . $p['image'])): ?>
          <img src="uploads/projects/<?= e($p['image']) ?>" alt="<?= e($p['title']) ?>" loading="lazy">
        <?php else: ?>
          <div class="project-placeholder"><span><?= str_pad($k + 1, 2, '0', STR_PAD_LEFT) ?></span></div>
        <?php endif; ?>
      </div>
      <div class="project-body">
        <h3><?= e($p['title']) ?></h3>
        <p><?= e($p['description']) ?></p>
        <div class="tags"><?php foreach (array_filter(array_map('trim', explode(',', $p['tech']))) as $t): ?><span><?= e($t) ?></span><?php endforeach; ?></div>
        <div class="project-links">
          <?php if (!empty($p['live_url'])): ?><a href="<?= e($p['live_url']) ?>" target="_blank" rel="noopener">Live ↗</a><?php endif; ?>
          <?php if (!empty($p['github_url'])): ?><a href="<?= e($p['github_url']) ?>" target="_blank" rel="noopener">Code ⟨/⟩</a><?php endif; ?>
        </div>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</section>

<!-- ================= JOURNEY ================= -->
<section id="journey" class="section">
  <div class="section-head reveal"><span class="kicker">04 // Journey</span><h2>Education & <span class="grad">experience</span></h2></div>
  <div class="timeline">
    <?php foreach ($timeline as $k => $t): ?>
    <div class="tl-item reveal <?= $k % 2 ? 'right' : 'left' ?>">
      <div class="tl-dot"><?= $icons[$t['type']] ?? '•' ?></div>
      <div class="glass card tl-card">
        <span class="tl-period"><?= e($t['period']) ?> · <?= e(ucfirst($t['type'])) ?></span>
        <h3><?= e($t['title']) ?></h3>
        <h4><?= e($t['organization']) ?></h4>
        <p><?= e($t['details']) ?></p>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ================= RESUME ================= -->
<section id="resume" class="section">
  <div class="glass resume-panel reveal">
    <div class="resume-scan"></div>
    <div class="resume-doc" data-open-cv>
      <div class="doc-page">
        <i></i><i></i><i class="s"></i><i></i><i class="s"></i><i></i><i></i><i class="s"></i>
      </div>
      <span class="doc-badge">PDF</span>
    </div>
    <div class="resume-info">
      <span class="kicker">05 // Resume</span>
      <h2>My <span class="grad">curriculum vitae</span></h2>
      <p>Preview my resume right here, or download a copy for your hiring team.</p>
      <div class="hero-cta">
        <button class="btn btn-primary" data-open-cv><span>View Resume</span> ◉</button>
        <?php if ($hasCv): ?>
          <a class="btn btn-ghost" href="download.php"><span>Download PDF</span> ↓</a>
        <?php else: ?>
          <span class="muted">Resume will be available soon.</span>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<!-- ================= CONTACT ================= -->
<section id="contact" class="section">
  <div class="section-head reveal"><span class="kicker">06 // Contact</span><h2>Let's <span class="grad">connect</span></h2></div>
  <div class="contact-grid">
    <div class="glass card reveal contact-info">
      <h3>Have an opportunity or idea?</h3>
      <p>I'm actively looking for internships and entry-level roles. My inbox is always open.</p>
      <?php if (!empty($profile['email'])): ?><a class="contact-line" href="mailto:<?= e($profile['email']) ?>">✉ <?= e($profile['email']) ?></a><?php endif; ?>
      <?php if (!empty($profile['phone'])): ?><a class="contact-line" href="tel:<?= e(preg_replace('/\s+/', '', $profile['phone'])) ?>">☏ <?= e($profile['phone']) ?></a><?php endif; ?>
      <?php if (!empty($profile['location'])): ?><span class="contact-line">⌖ <?= e($profile['location']) ?></span><?php endif; ?>
    </div>
    <form class="glass card reveal contact-form" id="contactForm" data-delay="150" novalidate>
      <div class="field"><input type="text" name="name" required placeholder=" " maxlength="100"><label>Your name</label></div>
      <div class="field"><input type="email" name="email" required placeholder=" " maxlength="120"><label>Email address</label></div>
      <div class="field"><input type="text" name="subject" placeholder=" " maxlength="150"><label>Subject</label></div>
      <div class="field"><textarea name="message" rows="5" required placeholder=" " maxlength="3000"></textarea><label>Message</label></div>
      <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off">
      <button class="btn btn-primary full" type="submit"><span>Send message</span> ➤</button>
      <p class="form-status" id="formStatus" role="status"></p>
    </form>
  </div>
</section>
</main>

<footer class="footer">
  <p>© <?= date('Y') ?> <?= e($name) ?> · Designed & built with ♥ and a bit of AI</p>
  <a href="admin/login.php" class="admin-link">Admin</a>
</footer>

<!-- ================= CV MODAL ================= -->
<div class="modal" id="cvModal" aria-hidden="true">
  <div class="modal-box glass">
    <div class="modal-head">
      <h3>Resume — <?= e($name) ?></h3>
      <div>
        <?php if ($hasCv): ?><a class="btn btn-ghost sm" href="download.php">Download ↓</a><?php endif; ?>
        <button class="modal-close" data-close aria-label="Close">✕</button>
      </div>
    </div>
    <div class="modal-body">
      <?php if ($hasCv): ?>
        <div class="cv-loader"><span></span>Rendering document…</div>
        <iframe data-src="<?= e($cvUrl) ?>#toolbar=0&view=FitH" title="Resume preview"></iframe>
      <?php else: ?>
        <div class="empty-cv"><div class="doc-page"><i></i><i></i><i class="s"></i><i></i></div><p>No resume uploaded yet. Upload one from the admin panel.</p></div>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- ================= AI ASSISTANT ================= -->
<button class="ai-fab" id="aiFab" aria-label="Ask my AI assistant"><span class="ai-orb"></span></button>
<div class="ai-panel glass" id="aiPanel">
  <div class="ai-head"><span class="ai-orb sm"></span><div><b>NOVA</b><small>AI portfolio assistant</small></div><button data-ai-close>✕</button></div>
  <div class="ai-body" id="aiBody"></div>
  <div class="ai-quick">
    <button>Skills?</button><button>Projects?</button><button>Education?</button><button>Contact?</button>
  </div>
  <form class="ai-input" id="aiForm"><input type="text" placeholder="Ask about <?= e(explode(' ', $name)[0]) ?>…" autocomplete="off"><button>➤</button></form>
</div>

<script>
window.PORTFOLIO = <?= json_encode([
  'name'     => $name,
  'email'    => $profile['email'] ?? '',
  'location' => $profile['location'] ?? '',
  'skills'   => array_column($skills, 'name'),
  'projects' => array_column($projects, 'title'),
  'education'=> array_map(fn($t) => $t['title'] . ' — ' . $t['organization'], array_values(array_filter($timeline, fn($t) => $t['type'] === 'education'))),
  'experience'=> array_map(fn($t) => $t['title'] . ' at ' . $t['organization'], array_values(array_filter($timeline, fn($t) => $t['type'] === 'experience'))),
  'hasCv'    => $hasCv,
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
