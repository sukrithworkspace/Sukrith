# NEXUS — Futuristic Fresher Portfolio (PHP + MySQLi)

Midnight black · electric cobalt blue · glassmorphism · 3D · AI assistant · admin panel.

## Features
**Frontend**
- Animated splash/loader screen (3D spinning rings + boot log)
- Three.js 3D "AI core" background (wireframe icosahedron, orbit rings, 2,000+ particles) that reacts to the mouse and to scrolling
- Glassmorphism UI, 3D tilt cards, scroll-reveal animations, animated skill bars and counters
- Typing animation for your roles
- Holographic profile avatar with floating badges
- Projects, Skills, Education/Experience/Certification timeline
- **Resume viewer** (animated 3D modal with an embedded PDF) plus a **Download CV** button that counts downloads
- AJAX contact form saved to MySQL (with a honeypot anti-spam field)
- **NOVA AI assistant**: a floating chatbot that answers recruiter questions using your portfolio data
- Fully responsive, respects reduced-motion settings

**Admin panel** (`/admin`)
- Secure login (password_hash, CSRF tokens, session regeneration, lock-out after 5 failed attempts)
- Dashboard: stats, latest messages, "portfolio strength" checklist
- Edit profile and upload a photo
- Upload, preview or remove your resume (PDF)
- Add, edit and delete Skills, Projects (with cover image) and Journey entries
- Messages inbox: read/unread, reply by email, delete
- Change username/password

## Installation (XAMPP / WAMP / Laragon)
1. Copy the `portfolio` folder into `htdocs` (XAMPP) or `www` (WAMP).
2. Start Apache and MySQL.
3. Open **phpMyAdmin**, go to **Import**, and choose `database.sql`. This creates `portfolio_db` with sample data.
4. If your MySQL user or password is different, edit `config/db.php`.
5. Visit `http://localhost/portfolio/`
6. Admin: `http://localhost/portfolio/admin/login.php`
   **Username:** `admin` **Password:** `admin123` (change it under *Security*!)
7. In the admin panel, upload your photo and your resume PDF, then replace the sample content.

## Requirements
PHP 7.4+ (8.x recommended) with the `mysqli` and `fileinfo` extensions, and MySQL 5.7+ / MariaDB.
Make the `uploads/` folder writable on Linux hosting: `chmod -R 755 uploads`.

## Structure
```
portfolio/
├── index.php            # main portfolio page
├── contact.php          # AJAX contact handler
├── download.php         # resume download (counts downloads)
├── database.sql
├── config/db.php        # DB credentials + helpers
├── assets/css/style.css
├── assets/js/main.js    # splash, Three.js scene, animations, AI assistant
├── uploads/             # avatar, project images, resume (script execution blocked)
└── admin/
    ├── login.php  logout.php  index.php (dashboard)
    ├── profile.php  resume.php  skills.php  projects.php
    ├── timeline.php  messages.php  password.php
    ├── admin.css
    └── includes/ (auth.php, header.php, footer.php)
```

## Customising colours
Edit the CSS variables at the top of `assets/css/style.css` (`--cobalt`, `--electric`, `--bg` …).
