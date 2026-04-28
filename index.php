<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nanda Pesona Putri — UI/UX Designer</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }

  :root {
    --lavender: #c9b8f0;
    --lavender-light: #ede7ff;
    --lavender-deep: #9b7ed4;
    --mint: #b8e8d8;
    --mint-light: #e3f8f0;
    --mint-deep: #5bbfa0;
    --blush: #f5c6d8;
    --blush-light: #fdeef4;
    --cream: #faf7f2;
    --peach: #ffd6c0;
    --lilac-text: #6b4fa0;
    --dark: #3a2d4a;
    --mid: #7a6a8a;
    --soft: #b0a0c0;
  }

  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--cream);
    color: var(--dark);
    overflow-x: hidden;
  }

  .bg-blobs {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    z-index: 0;
    pointer-events: none;
    overflow: hidden;
  }
  .blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(60px);
    opacity: 0.35;
    animation: floatBlob 8s ease-in-out infinite alternate;
  }
  .blob-1 { width: 380px; height: 380px; background: var(--lavender); top: -80px; left: -100px; animation-delay: 0s; }
  .blob-2 { width: 280px; height: 280px; background: var(--mint); top: 200px; right: -60px; animation-delay: 2s; }
  .blob-3 { width: 220px; height: 220px; background: var(--blush); bottom: 300px; left: 50px; animation-delay: 4s; }
  .blob-4 { width: 320px; height: 320px; background: var(--peach); bottom: -80px; right: 100px; animation-delay: 1s; }

  @keyframes floatBlob {
    from { transform: translate(0,0) scale(1); }
    to { transform: translate(20px, 30px) scale(1.05); }
  }

  nav {
    position: sticky;
    top: 0;
    z-index: 100;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 2rem;
    background: rgba(250,247,242,0.85);
    backdrop-filter: blur(20px);
    border-bottom: 1px solid rgba(201,184,240,0.3);
  }
  .nav-logo {
    font-family: 'Playfair Display', serif;
    font-size: 1.3rem;
    color: var(--lilac-text);
    letter-spacing: 0.02em;
  }
  .nav-links {
    display: flex;
    gap: 1.8rem;
    list-style: none;
  }
  .nav-links a {
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 500;
    color: var(--mid);
    letter-spacing: 0.05em;
    transition: color 0.3s;
  }
  .nav-links a:hover { color: var(--lavender-deep); }

  .hero {
    position: relative;
    z-index: 1;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 4rem 2rem 2rem;
    max-width: 900px;
    margin: 0 auto;
  }
  .hero-tag {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--lavender-light);
    border: 1px solid var(--lavender);
    color: var(--lilac-text);
    font-size: 0.78rem;
    font-weight: 500;
    letter-spacing: 0.08em;
    padding: 6px 14px;
    border-radius: 100px;
    margin-bottom: 1.5rem;
    width: fit-content;
    animation: fadeUp 0.6s ease both;
  }
  .hero-tag .dot {
    width: 6px; height: 6px;
    background: var(--mint-deep);
    border-radius: 50%;
    display: inline-block;
    animation: pulse 2s ease-in-out infinite;
  }
  @keyframes pulse {
    0%,100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.5; transform: scale(1.4); }
  }

  .hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2.8rem, 6vw, 5rem);
    line-height: 1.1;
    color: var(--dark);
    margin-bottom: 0.3rem;
    animation: fadeUp 0.7s 0.1s ease both;
  }
  .hero h1 em {
    font-style: italic;
    color: var(--lavender-deep);
  }
  .hero-subtitle {
    font-size: 1.05rem;
    color: var(--mid);
    max-width: 480px;
    line-height: 1.7;
    margin-top: 1.2rem;
    font-weight: 300;
    animation: fadeUp 0.7s 0.2s ease both;
  }
  .hero-cta {
    display: flex;
    gap: 1rem;
    margin-top: 2.5rem;
    flex-wrap: wrap;
    animation: fadeUp 0.7s 0.3s ease both;
  }
  .btn-primary {
    padding: 12px 28px;
    background: var(--lavender-deep);
    color: white;
    border: none;
    border-radius: 100px;
    font-size: 0.9rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s;
    font-family: 'DM Sans', sans-serif;
  }
  .btn-primary:hover { background: var(--lilac-text); transform: translateY(-2px); }
  .btn-outline {
    padding: 12px 28px;
    background: transparent;
    color: var(--lavender-deep);
    border: 1.5px solid var(--lavender);
    border-radius: 100px;
    font-size: 0.9rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s;
    font-family: 'DM Sans', sans-serif;
  }
  .btn-outline:hover { background: var(--lavender-light); transform: translateY(-2px); }

  .deco-star {
    position: absolute;
    font-size: 1.2rem;
    opacity: 0.5;
    animation: starFloat 5s ease-in-out infinite alternate;
  }
  .deco-star:nth-child(1) { top: 15%; right: 12%; animation-delay: 0s; }
  .deco-star:nth-child(2) { top: 35%; right: 5%; animation-delay: 1.5s; font-size: 0.8rem; }
  .deco-star:nth-child(3) { top: 60%; right: 20%; animation-delay: 0.8s; font-size: 1.5rem; }
  @keyframes starFloat {
    from { transform: translateY(0) rotate(0deg); }
    to { transform: translateY(-15px) rotate(20deg); }
  }

  .stats-strip {
    position: relative;
    z-index: 1;
    display: flex;
    gap: 0;
    max-width: 900px;
    margin: 0 auto 5rem;
    padding: 0 2rem;
    animation: fadeUp 0.7s 0.4s ease both;
  }
  .stat-item {
    flex: 1;
    padding: 1.5rem;
    text-align: center;
    border-right: 1px solid rgba(201,184,240,0.3);
  }
  .stat-item:last-child { border-right: none; }
  .stat-num {
    font-family: 'Playfair Display', serif;
    font-size: 2.2rem;
    color: var(--lavender-deep);
    display: block;
  }
  .stat-label {
    font-size: 0.78rem;
    color: var(--soft);
    letter-spacing: 0.05em;
    margin-top: 4px;
  }

  section {
    position: relative;
    z-index: 1;
    max-width: 900px;
    margin: 0 auto;
    padding: 0 2rem 5rem;
  }
  .section-title {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 2rem;
  }
  .section-title h2 {
    font-family: 'Playfair Display', serif;
    font-size: 1.8rem;
    color: var(--dark);
  }
  .section-title .pill {
    font-size: 0.75rem;
    color: var(--mint-deep);
    background: var(--mint-light);
    border: 1px solid var(--mint);
    padding: 3px 10px;
    border-radius: 100px;
    font-weight: 500;
  }

  /* ─── PROJECT CARDS ─── */
  .projects-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.2rem;
  }
  .project-card {
    background: white;
    border: 1px solid rgba(201,184,240,0.35);
    border-radius: 20px;
    overflow: hidden;
    cursor: pointer;
    transition: all 0.35s cubic-bezier(0.34,1.56,0.64,1);
    position: relative;
  }
  .project-card:hover { transform: translateY(-6px); box-shadow: 0 20px 60px rgba(155,126,212,0.15); }
  .project-card.featured { grid-column: 1 / -1; }

  /* ── Revamped card image area ── */
  .card-img {
    width: 100%;
    height: 220px;
    overflow: hidden;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .project-card.featured .card-img { height: 280px; }

  .card-img-bg-1 { background: linear-gradient(135deg, #ede7ff 0%, #d4ecff 100%); }
  .card-img-bg-2 { background: linear-gradient(135deg, #fdeef4 0%, #ffe8d5 100%); }
  .card-img-bg-3 { background: linear-gradient(135deg, #e3f8f0 0%, #ede7ff 100%); }

  /* All project images fill the card area properly */
  .card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center top;
    display: block;
    transition: transform 0.4s ease;
  }
  .project-card:hover .card-img img {
    transform: scale(1.04);
  }

  /* Subtle overlay so tags don't clash with photo */
  .card-img::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(to bottom, transparent 55%, rgba(0,0,0,0.18) 100%);
    pointer-events: none;
  }

  .card-deco {
    position: absolute;
    border-radius: 50%;
    opacity: 0.4;
  }
  .card-deco-1 { width: 100px; height: 100px; background: var(--lavender); bottom: -30px; right: -20px; }
  .card-deco-2 { width: 60px; height: 60px; background: var(--blush); top: -15px; left: 20px; }

  .card-body { padding: 1.2rem 1.4rem; }
  .card-tags { display: flex; gap: 6px; margin-bottom: 0.6rem; flex-wrap: wrap; }
  .tag {
    font-size: 0.7rem;
    padding: 3px 9px;
    border-radius: 100px;
    font-weight: 500;
    letter-spacing: 0.04em;
  }
  .tag-ux { background: var(--lavender-light); color: var(--lilac-text); }
  .tag-research { background: var(--mint-light); color: var(--mint-deep); }
  .tag-visual { background: var(--blush-light); color: #c2607a; }
  .tag-mobile { background: #fff4e0; color: #c08010; }

  .card-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.05rem;
    color: var(--dark);
    margin-bottom: 0.4rem;
  }
  .project-card.featured .card-title { font-size: 1.3rem; }
  .card-desc { font-size: 0.82rem; color: var(--mid); line-height: 1.6; }
  .card-arrow {
    position: absolute;
    top: 1.2rem; right: 1.2rem;
    width: 32px; height: 32px;
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(8px);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    color: var(--lavender-deep);
    transition: all 0.3s;
    z-index: 2;
    border: 1px solid rgba(201,184,240,0.4);
  }
  .project-card:hover .card-arrow { background: var(--lavender-deep); color: white; transform: scale(1.1); }

  /* ─── SKILLS ─── */
  .skills-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
  }
  .skill-card {
    background: white;
    border: 1px solid rgba(201,184,240,0.35);
    border-radius: 16px;
    padding: 1.4rem;
    transition: all 0.3s;
    position: relative;
    overflow: hidden;
  }
  .skill-card:hover { transform: translateY(-4px); border-color: var(--lavender); box-shadow: 0 12px 32px rgba(155,126,212,0.12); }
  .skill-icon { font-size: 1.6rem; margin-bottom: 0.8rem; display: block; }
  .skill-name { font-weight: 500; font-size: 0.9rem; color: var(--dark); margin-bottom: 4px; }
  .skill-desc { font-size: 0.78rem; color: var(--soft); line-height: 1.5; margin-bottom: 1rem; }

  /* ── Skill bar — thicker & labelled ── */
  .skill-bar-wrap {
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .skill-bar {
    flex: 1;
    height: 7px;
    background: var(--lavender-light);
    border-radius: 100px;
    overflow: hidden;
  }
  .skill-bar-fill {
    height: 100%;
    border-radius: 100px;
    background: linear-gradient(90deg, var(--lavender) 0%, var(--lavender-deep) 100%);
    position: relative;
    transition: width 1.2s cubic-bezier(0.22,1,0.36,1);
  }
  /* shimmer on bar */
  .skill-bar-fill::after {
    content: '';
    position: absolute;
    top: 0; left: -60px;
    width: 40px; height: 100%;
    background: rgba(255,255,255,0.4);
    transform: skewX(-20deg);
    animation: shimmer 2.5s ease-in-out infinite;
  }
  @keyframes shimmer {
    0% { left: -60px; opacity: 0; }
    30% { opacity: 1; }
    100% { left: 110%; opacity: 0; }
  }
  .skill-pct {
    font-size: 0.72rem;
    font-weight: 600;
    color: var(--lavender-deep);
    min-width: 30px;
    text-align: right;
    letter-spacing: 0.02em;
  }

  /* ─── ABOUT ─── */
  .about-wrap {
    display: grid;
    grid-template-columns: 1fr 1.4fr;
    gap: 2.5rem;
    align-items: center;
  }
  .about-avatar-wrap {
    display: flex;
    justify-content: center;
  }
  .about-avatar {
    width: 260px;
    height: 260px;
    border-radius: 40% 60% 55% 45% / 40% 45% 55% 60%;
    overflow: hidden;
    border: 3px solid rgba(201,184,240,0.5);
    position: relative;
    animation: morphBlob 8s ease-in-out infinite alternate;
    box-shadow: 0 16px 48px rgba(155,126,212,0.2);
  }
  .about-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center top;
    display: block;
  }
  @keyframes morphBlob {
    from { border-radius: 40% 60% 55% 45% / 40% 45% 55% 60%; }
    to { border-radius: 60% 40% 45% 55% / 55% 60% 40% 45%; }
  }
  .about-badge {
    position: absolute;
    bottom: -12px; right: -14px;
    background: white;
    border: 1px solid var(--lavender);
    border-radius: 100px;
    padding: 5px 12px;
    font-size: 0.75rem;
    color: var(--lilac-text);
    font-weight: 500;
    white-space: nowrap;
    box-shadow: 0 4px 12px rgba(155,126,212,0.15);
  }
  .about-text h2 { font-family: 'Playfair Display', serif; font-size: 1.8rem; margin-bottom: 1rem; color: var(--dark); }
  .about-text p { font-size: 0.92rem; color: var(--mid); line-height: 1.8; margin-bottom: 1rem; font-weight: 300; }
  .about-chips { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 1.2rem; }
  .chip {
    font-size: 0.78rem;
    padding: 5px 12px;
    border-radius: 100px;
    background: var(--cream);
    border: 1px solid rgba(201,184,240,0.5);
    color: var(--mid);
  }

  /* ─── CONTACT ─── */
  .contact-box {
    background: linear-gradient(135deg, var(--lavender-light) 0%, var(--mint-light) 100%);
    border: 1px solid rgba(201,184,240,0.4);
    border-radius: 24px;
    padding: 3rem;
    text-align: center;
  }
  .contact-box h2 { font-family: 'Playfair Display', serif; font-size: 2rem; color: var(--dark); margin-bottom: 0.8rem; }
  .contact-box p { font-size: 0.92rem; color: var(--mid); margin-bottom: 2rem; font-weight: 300; }
  .contact-links { display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap; }
  .contact-link {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 22px;
    background: white;
    border: 1px solid rgba(201,184,240,0.5);
    border-radius: 100px;
    text-decoration: none;
    color: var(--dark);
    font-size: 0.85rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s;
    font-family: 'DM Sans', sans-serif;
  }
  .contact-link:hover { background: var(--lavender-deep); color: white; transform: translateY(-3px); }

  footer {
    position: relative;
    z-index: 1;
    text-align: center;
    padding: 2rem;
    font-size: 0.8rem;
    color: var(--soft);
    border-top: 1px solid rgba(201,184,240,0.2);
  }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(24px); }
    to { opacity: 1; transform: translateY(0); }
  }

  ::-webkit-scrollbar { width: 6px; }
  ::-webkit-scrollbar-track { background: transparent; }
  ::-webkit-scrollbar-thumb { background: var(--lavender); border-radius: 100px; }
</style>
</head>
<body>

<div class="bg-blobs">
  <div class="blob blob-1"></div>
  <div class="blob blob-2"></div>
  <div class="blob blob-3"></div>
  <div class="blob blob-4"></div>
</div>

<nav>
  <div class="nav-logo">✦ Nanda Pesona Putri</div>
  <ul class="nav-links">
    <li><a href="#work">Work</a></li>
    <li><a href="#skills">Skills</a></li>
    <li><a href="#about">About</a></li>
    <li><a href="#contact">Contact</a></li>
  </ul>
</nav>

<div class="hero">
  <div class="deco-star">✦</div>
  <div class="deco-star">✧</div>
  <div class="deco-star">✦</div>
   <div class="deco-star">✦</div>

  <div class="hero-tag">
    <span class="dot"></span>
    Available for freelance
  </div>

  <h1>Designing with<br><em>heart & soul</em></h1>

  <p class="hero-subtitle">
    Information Systems student from Samarinda, passionate about creating meaningful digital products through thoughtful design and problem-solving ✿
  </p>

  <div class="hero-cta">
    <button class="btn-primary" onclick="document.getElementById('work').scrollIntoView({behavior:'smooth'})">View my work →</button>
    <button class="btn-outline" onclick="document.getElementById('contact').scrollIntoView({behavior:'smooth'})">Say hello ˚✧</button>
  </div>
</div>

<div class="stats-strip">
  <div class="stat-item">
    <span class="stat-num">2+</span>
    <span class="stat-label">years experience</span>
  </div>
  <div class="stat-item">
    <span class="stat-num">4</span>
    <span class="stat-label">projects done</span>
  </div>
  <div class="stat-item">
    <span class="stat-num">waiting</span>
    <span class="stat-label">happy clients</span>
  </div>
  <div class="stat-item">
    <span class="stat-num">♡</span>
    <span class="stat-label">100% passion</span>
  </div>
</div>

<!-- WORK -->
<section id="work">
  <div class="section-title">
    <h2>Selected Work</h2>
    <span class="pill">2022 – 2025</span>
  </div>
  <div class="projects-grid">

    <!-- Featured card -->
    <div class="project-card featured">
      <div class="card-arrow">↗</div>
      <div class="card-img card-img-bg-1">
        <img src="images/MYGOAT.jpg" alt="MyGoat App" />
      </div>
      <div class="card-body">
        <div class="card-tags">
          <span class="tag tag-ux">UX Design</span>
          <span class="tag tag-mobile">Mobile</span>
          <span class="tag tag-research">IoT</span>
        </div>
        <div class="card-title">MyGoat — Livestock Management App</div>
        <p class="card-desc">Mobile app concept for livestock management integrated with Android sensor technology. Designed to help farmers monitor and manage their goats efficiently through an intuitive, user-centered interface.</p>
      </div>
    </div>

    <!-- Card 2 -->
    <div class="project-card">
      <div class="card-arrow">↗</div>
      <div class="card-img card-img-bg-2">
        <img src="images/ReVibes (1).jpg" alt="Revibes Platform" />
      </div>
      <div class="card-body">
        <div class="card-tags">
          <span class="tag tag-ux">UI Design</span>
          <span class="tag tag-visual">Feature Planning</span>
        </div>
        <div class="card-title">Revibes — Sustainable Fashion Platform</div>
        <p class="card-desc">Fashion digital platform concept focused on sustainable clothing experience. Designed to connect eco-conscious shoppers with curated secondhand & ethical fashion.</p>
      </div>
    </div>

    <!-- Card 3 -->
    <div class="project-card">
      <div class="card-arrow">↗</div>
      <div class="card-img card-img-bg-3">
        <img src="images/foto 3.jpeg" alt="SmartNota KJ App" />
      </div>
      <div class="card-body">
        <div class="card-tags">
          <span class="tag tag-research">Research</span>
          <span class="tag tag-ux">UX Design</span>
        </div>
        <div class="card-title">SmartNota KJ — Digital Receipt Archiving</div>
        <p class="card-desc">Application for storing and organizing transaction records efficiently. Designed to simplify financial record-keeping for small businesses through a clean, accessible interface.</p>
      </div>
    </div>

  </div>
</section>

<!-- SKILLS -->
<section id="skills">
  <div class="section-title">
    <h2>What I Do</h2>
    <span class="pill">Toolkit</span>
  </div>
  <div class="skills-grid">

    <div class="skill-card">
      <span class="skill-icon">🎨</span>
      <div class="skill-name">UI Design</div>
      <div class="skill-desc">Visual design, user interfaces, design systems</div>
      <div class="skill-bar-wrap">
        <div class="skill-bar"><div class="skill-bar-fill" style="width:90%"></div></div>
        <span class="skill-pct">90%</span>
      </div>
    </div>

    <div class="skill-card">
      <span class="skill-icon">✏️</span>
      <div class="skill-name">Wireframing</div>
      <div class="skill-desc">Lo-fi to hi-fi prototypes, rapid iteration</div>
      <div class="skill-bar-wrap">
        <div class="skill-bar"><div class="skill-bar-fill" style="width:88%"></div></div>
        <span class="skill-pct">88%</span>
      </div>
    </div>

    <div class="skill-card">
      <span class="skill-icon">⚡</span>
      <div class="skill-name">Prototyping</div>
      <div class="skill-desc">Interactive prototypes, user flows, dev handoff</div>
      <div class="skill-bar-wrap">
        <div class="skill-bar"><div class="skill-bar-fill" style="width:85%"></div></div>
        <span class="skill-pct">85%</span>
      </div>
    </div>

    <div class="skill-card">
      <span class="skill-icon">🗺️</span>
      <div class="skill-name">User Flow</div>
      <div class="skill-desc">Journey mapping, task analysis, information architecture</div>
      <div class="skill-bar-wrap">
        <div class="skill-bar"><div class="skill-bar-fill" style="width:87%"></div></div>
        <span class="skill-pct">87%</span>
      </div>
    </div>

    <div class="skill-card">
      <span class="skill-icon">🔍</span>
      <div class="skill-name">Problem Solving</div>
      <div class="skill-desc">UX research, usability testing, ideation</div>
      <div class="skill-bar-wrap">
        <div class="skill-bar"><div class="skill-bar-fill" style="width:92%"></div></div>
        <span class="skill-pct">92%</span>
      </div>
    </div>

    <div class="skill-card">
      <span class="skill-icon">📋</span>
      <div class="skill-name">Feature Planning</div>
      <div class="skill-desc">Product thinking, scoping, documentation</div>
      <div class="skill-bar-wrap">
        <div class="skill-bar"><div class="skill-bar-fill" style="width:83%"></div></div>
        <span class="skill-pct">83%</span>
      </div>
    </div>

  </div>
</section>

<section id="about">
  <div class="about-wrap">
    <div class="about-avatar-wrap">
      <div class="about-avatar" style="position:relative;">
        <img src="images/foto2.jpeg" alt="Nanda Pesona Putri" />
        <div class="about-badge">✦ Based in Samarinda</div>
      </div>
    </div>
    <div class="about-text">
      <h2>Hey, I'm Nanda! ˚✧</h2>
      <p>I'm a UI/UX Designer and Information Systems student at Universitas Mulawarman who believes great design should spark joy — not just solve problems.</p>
      <p>When I'm not in Figma, you'll find me at indie cafes, collecting stationery, or rewatching Studio Ghibli films for the 100th time.</p>
      <div class="about-chips">
        <span class="chip">Figma ✦</span>
        <span class="chip">Canva</span>
        <span class="chip">VS Code</span>
        <span class="chip">GitHub</span>
        <span class="chip">MySQL</span>
        <span class="chip">Flutter</span>
      </div>
    </div>
  </div>
</section>

<!-- CONTACT -->
<section id="contact">
  <div class="contact-box">
    <h2>Let's create something<br><em style="color:var(--lavender-deep);font-style:italic">beautiful</em> together</h2>
    <p>Open to freelance projects, full-time roles, and creative collabs ✿</p>
    <div class="contact-links">
      <a class="contact-link" href="mailto:nandapesonap@gmail.com">✉ Email me</a>
      <a class="contact-link" href="https://linkedin.com/in/nanda-pesona-putri" target="_blank">in LinkedIn</a>
      <a class="contact-link" href="https://wa.me/082237051073" target="_blank">💬 WhatsApp</a>
    </div>
  </div>
</section>

<footer>
  crafted with ♡ & lots of tomoro matcha · Nanda Pesona Putri © 2025
</footer>

</body>
</html>