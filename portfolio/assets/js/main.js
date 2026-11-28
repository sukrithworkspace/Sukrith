/* =========================================================
   NEXUS Portfolio — interactions, 3D scene, AI assistant
   ========================================================= */
(() => {
  'use strict';
  const $  = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const DATA = window.PORTFOLIO || {};

  /* ---------------- SPLASH ---------------- */
  const logs = ['booting neural interface…', 'loading 3D engine…', 'calibrating glass shaders…', 'syncing portfolio data…', 'ready.'];
  let pct = 0;
  const pctEl = $('#splashPct'), fill = $('#splashFill'), logEl = $('#splashLog');
  const tick = setInterval(() => {
    pct = Math.min(100, pct + Math.random() * 14 + 4);
    pctEl.textContent = Math.floor(pct);
    fill.style.width = pct + '%';
    logEl.textContent = logs[Math.min(logs.length - 1, Math.floor(pct / 22))];
    if (pct >= 100) {
      clearInterval(tick);
      setTimeout(() => {
        $('#splash').classList.add('hide');
        document.body.classList.remove('loading');
        startTyping();
        revealInView();
      }, 400);
    }
  }, 120);

  /* ---------------- THREE.JS BACKGROUND ---------------- */
  function initScene() {
    if (typeof THREE === 'undefined') return;
    const canvas = $('#bg3d');
    const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
    renderer.setPixelRatio(Math.min(devicePixelRatio, 2));
    const scene = new THREE.Scene();
    scene.fog = new THREE.FogExp2(0x03040a, 0.045);
    const camera = new THREE.PerspectiveCamera(60, 1, 0.1, 100);
    camera.position.z = 14;

    // particle field
    const COUNT = innerWidth < 700 ? 900 : 2200;
    const pos = new Float32Array(COUNT * 3), col = new Float32Array(COUNT * 3);
    const c1 = new THREE.Color(0x2f6bff), c2 = new THREE.Color(0x00c8ff);
    for (let i = 0; i < COUNT; i++) {
      const r = 6 + Math.random() * 22, t = Math.random() * Math.PI * 2, p = Math.acos(2 * Math.random() - 1);
      pos.set([r * Math.sin(p) * Math.cos(t), r * Math.sin(p) * Math.sin(t), r * Math.cos(p)], i * 3);
      const c = c1.clone().lerp(c2, Math.random());
      col.set([c.r, c.g, c.b], i * 3);
    }
    const pGeo = new THREE.BufferGeometry();
    pGeo.setAttribute('position', new THREE.BufferAttribute(pos, 3));
    pGeo.setAttribute('color', new THREE.BufferAttribute(col, 3));
    const particles = new THREE.Points(pGeo, new THREE.PointsMaterial({ size: 0.07, vertexColors: true, transparent: true, opacity: .85, blending: THREE.AdditiveBlending, depthWrite: false }));
    scene.add(particles);

    // AI core: wireframe icosahedron + inner glow + orbit rings
    const core = new THREE.Group();
    const ico = new THREE.Mesh(new THREE.IcosahedronGeometry(3, 1), new THREE.MeshBasicMaterial({ color: 0x2f6bff, wireframe: true, transparent: true, opacity: .35 }));
    const inner = new THREE.Mesh(new THREE.IcosahedronGeometry(1.6, 2), new THREE.MeshBasicMaterial({ color: 0x00c8ff, wireframe: true, transparent: true, opacity: .25 }));
    const nodes = new THREE.Points(new THREE.IcosahedronGeometry(3, 1), new THREE.PointsMaterial({ color: 0x9fd8ff, size: .12, transparent: true, opacity: .9, blending: THREE.AdditiveBlending }));
    core.add(ico, inner, nodes);
    const rings = [];
    [[4.2, 0x2f6bff], [5, 0x00c8ff], [5.8, 0x7a5cff]].forEach(([r, c], i) => {
      const ring = new THREE.Mesh(new THREE.TorusGeometry(r, 0.012, 8, 160), new THREE.MeshBasicMaterial({ color: c, transparent: true, opacity: .45 }));
      ring.rotation.x = Math.PI / 2 + i * 0.4; ring.rotation.y = i * 0.6;
      core.add(ring); rings.push(ring);
    });
    scene.add(core);

    const resize = () => {
      const w = innerWidth, h = innerHeight;
      renderer.setSize(w, h, false);
      camera.aspect = w / h; camera.updateProjectionMatrix();
      core.position.x = w > 960 ? 4.5 : 0;
      core.position.y = w > 960 ? 0 : 3;
      core.scale.setScalar(w > 960 ? 1 : .7);
    };
    resize(); addEventListener('resize', resize);

    const mouse = { x: 0, y: 0 };
    addEventListener('pointermove', e => { mouse.x = e.clientX / innerWidth - .5; mouse.y = e.clientY / innerHeight - .5; });

    const clock = new THREE.Clock();
    (function loop() {
      const t = clock.getElapsedTime();
      const scrollF = scrollY / (document.body.scrollHeight - innerHeight || 1);
      particles.rotation.y = t * 0.02 + scrollF * 1.5;
      particles.rotation.x = t * 0.01;
      ico.rotation.set(t * .15, t * .2, 0);
      inner.rotation.set(-t * .3, -t * .25, 0);
      nodes.rotation.copy(ico.rotation);
      rings.forEach((r, i) => { r.rotation.z = t * (0.2 + i * 0.1) * (i % 2 ? -1 : 1); });
      inner.scale.setScalar(1 + Math.sin(t * 2) * 0.06);
      core.rotation.y += ((mouse.x * .8) - core.rotation.y) * .05;
      core.rotation.x += ((mouse.y * .5) - core.rotation.x) * .05;
      camera.position.y = -scrollF * 6;
      camera.position.x += (mouse.x * 2 - camera.position.x) * .03;
      camera.lookAt(0, camera.position.y, 0);
      renderer.render(scene, camera);
      if (!reduce) requestAnimationFrame(loop);
    })();
  }
  initScene();

  /* ---------------- TYPING ---------------- */
  function startTyping() {
    const el = $('#typed'); if (!el) return;
    let roles = []; try { roles = JSON.parse(el.dataset.roles || '[]'); } catch (_) {}
    if (!roles.length) roles = ['Developer'];
    let r = 0, c = 0, del = false;
    (function step() {
      const word = roles[r];
      el.textContent = word.slice(0, c);
      if (!del && c === word.length) { del = true; return setTimeout(step, 1600); }
      if (del && c === 0) { del = false; r = (r + 1) % roles.length; }
      c += del ? -1 : 1;
      setTimeout(step, del ? 40 : 85);
    })();
  }

  /* ---------------- REVEAL / COUNTERS / BARS ---------------- */
  const io = new IntersectionObserver(entries => {
    entries.forEach(en => {
      if (!en.isIntersecting) return;
      const el = en.target;
      setTimeout(() => {
        el.classList.add('in');
        $$('.bar i', el).forEach(b => b.style.width = b.dataset.level + '%');
        $$('.count', el).forEach(countUp);
        if (el.classList.contains('count')) countUp(el);
      }, +(el.dataset.delay || 0));
      io.unobserve(el);
    });
  }, { threshold: .15 });
  function revealInView() { $$('.reveal').forEach(el => io.observe(el)); }
  function countUp(el) {
    if (el.dataset.done) return; el.dataset.done = 1;
    const to = +el.dataset.to || 0, start = performance.now();
    (function f(now) {
      const p = Math.min(1, (now - start) / 1400);
      el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3)));
      if (p < 1) requestAnimationFrame(f);
    })(start);
  }

  /* ---------------- 3D TILT ---------------- */
  if (matchMedia('(hover: hover)').matches && !reduce) {
    $$('[data-tilt]').forEach(card => {
      card.addEventListener('pointermove', e => {
        const r = card.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
        card.style.transform = `perspective(900px) rotateY(${x * 12}deg) rotateX(${-y * 12}deg) translateZ(10px)`;
        card.style.setProperty('--mx', (x + .5) * 100 + '%');
      });
      card.addEventListener('pointerleave', () => card.style.transform = '');
    });
  }

  /* ---------------- NAV / SCROLL ---------------- */
  const nav = $('#nav'), links = $('#navLinks'), toggle = $('#navToggle'), prog = $('#scrollProgress');
  toggle.addEventListener('click', () => { links.classList.toggle('open'); toggle.classList.toggle('open'); });
  $$('a', links).forEach(a => a.addEventListener('click', () => { links.classList.remove('open'); toggle.classList.remove('open'); }));
  const sections = $$('main section[id]');
  addEventListener('scroll', () => {
    nav.classList.toggle('scrolled', scrollY > 40);
    prog.style.width = (scrollY / (document.body.scrollHeight - innerHeight) * 100) + '%';
    let current = '';
    sections.forEach(s => { if (scrollY >= s.offsetTop - innerHeight / 3) current = s.id; });
    $$('a', links).forEach(a => a.classList.toggle('active', a.getAttribute('href') === '#' + current));
  }, { passive: true });

  const glow = $('#cursorGlow');
  addEventListener('pointermove', e => { glow.style.left = e.clientX + 'px'; glow.style.top = e.clientY + 'px'; });

  /* ---------------- CV MODAL ---------------- */
  const modal = $('#cvModal'), frame = $('iframe', modal);
  const openCv = () => {
    modal.classList.add('open'); modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    if (frame && !frame.src) {
      frame.addEventListener('load', () => { frame.classList.add('loaded'); $('.cv-loader', modal)?.remove(); }, { once: true });
      frame.src = frame.dataset.src;
    }
  };
  const closeCv = () => { modal.classList.remove('open'); modal.setAttribute('aria-hidden', 'true'); document.body.style.overflow = ''; };
  $$('[data-open-cv]').forEach(b => b.addEventListener('click', openCv));
  $$('[data-close]', modal).forEach(b => b.addEventListener('click', closeCv));
  modal.addEventListener('click', e => { if (e.target === modal) closeCv(); });
  addEventListener('keydown', e => { if (e.key === 'Escape') { closeCv(); aiPanel.classList.remove('open'); } });

  /* ---------------- CONTACT FORM ---------------- */
  const form = $('#contactForm'), status = $('#formStatus');
  form.addEventListener('submit', async e => {
    e.preventDefault();
    const fd = new FormData(form);
    if (!fd.get('name').trim() || !fd.get('message').trim() || !/^\S+@\S+\.\S+$/.test(fd.get('email'))) {
      status.className = 'form-status err'; status.textContent = 'Please fill in your name, a valid email and a message.'; return;
    }
    const btn = $('button', form); btn.disabled = true; $('span', btn).textContent = 'Transmitting…';
    try {
      const res = await fetch('contact.php', { method: 'POST', body: fd });
      const json = await res.json();
      status.className = 'form-status ' + (json.ok ? 'ok' : 'err');
      status.textContent = json.message;
      if (json.ok) form.reset();
    } catch (_) {
      status.className = 'form-status err'; status.textContent = 'Network error — please try again.';
    }
    btn.disabled = false; $('span', btn).textContent = 'Send message';
  });

  /* ---------------- AI ASSISTANT (NOVA) ---------------- */
  const aiFab = $('#aiFab'), aiPanel = $('#aiPanel'), aiBody = $('#aiBody'), aiForm = $('#aiForm');
  const first = (DATA.name || 'the candidate').split(' ')[0];
  const list = arr => arr && arr.length ? arr.join(', ') : 'nothing listed yet';
  const intents = [
    { k: /skill|stack|tech|know|language/, a: () => `${first}'s core skills: ${list(DATA.skills)}.` },
    { k: /project|work|built|portfolio/, a: () => `Highlighted projects: ${list(DATA.projects)}. Scroll to the Projects section for details and links.` },
    { k: /educat|degree|college|study|universit/, a: () => `Education: ${list(DATA.education)}.` },
    { k: /experience|intern|job|work history/, a: () => DATA.experience?.length ? `Experience: ${list(DATA.experience)}.` : `${first} is a fresher, eager to start their first role.` },
    { k: /contact|email|reach|hire|phone/, a: () => `You can reach ${first} at ${DATA.email || 'the contact form below'}. Or use the contact form, it lands straight in their inbox.` },
    { k: /resume|cv/, a: () => DATA.hasCv ? `Sure! Click "View Resume" to preview it, or "Download CV" to save the PDF.` : `The resume will be uploaded soon. Meanwhile, the contact form is open.` },
    { k: /where|location|based|live/, a: () => `${first} is based in ${DATA.location || 'India'} and open to remote or on-site roles.` },
    { k: /hello|hi|hey|namaste/, a: () => `Hello! 👋 I'm NOVA. Ask me about ${first}'s skills, projects, education or how to get in touch.` },
    { k: /why|hire|strength/, a: () => `${first} combines design sense with full-stack skills, learns fast and ships polished work. That's a strong mix for any team.` },
  ];
  const reply = q => {
    const s = q.toLowerCase();
    const hit = intents.find(i => i.k.test(s));
    return hit ? hit.a() : `I'm not sure about that one yet. Try asking about skills, projects, education, resume or contact.`;
  };
  const addMsg = (text, who) => {
    const m = document.createElement('div'); m.className = 'msg ' + who; m.textContent = text;
    aiBody.appendChild(m); aiBody.scrollTop = aiBody.scrollHeight; return m;
  };
  const botSay = text => {
    const t = document.createElement('div'); t.className = 'msg bot typing'; t.innerHTML = '<i></i><i></i><i></i>';
    aiBody.appendChild(t); aiBody.scrollTop = aiBody.scrollHeight;
    setTimeout(() => {
      t.remove(); const m = addMsg('', 'bot'); let i = 0;
      (function type() { m.textContent = text.slice(0, ++i); aiBody.scrollTop = aiBody.scrollHeight; if (i < text.length) setTimeout(type, 12); })();
    }, 600);
  };
  const ask = q => { if (!q.trim()) return; addMsg(q, 'user'); botSay(reply(q)); };
  let greeted = false;
  aiFab.addEventListener('click', () => {
    aiPanel.classList.toggle('open');
    if (!greeted) { greeted = true; botSay(`Hi! I'm NOVA, ${first}'s AI assistant. What would you like to know?`); }
    setTimeout(() => $('input', aiForm).focus(), 300);
  });
  $('[data-ai-close]').addEventListener('click', () => aiPanel.classList.remove('open'));
  $$('.ai-quick button').forEach(b => b.addEventListener('click', () => ask(b.textContent)));
  aiForm.addEventListener('submit', e => { e.preventDefault(); const inp = $('input', aiForm); ask(inp.value); inp.value = ''; });
})();
