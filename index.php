<?php
require_once 'config.php';
$success = is_string($_GET['success'] ?? null) ? $_GET['success'] : '';
$error = is_string($_GET['error'] ?? null) ? $_GET['error'] : '';
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#0c2a21">
<script src="assets/theme.js?v=<?= filemtime(__DIR__ . '/assets/theme.js') ?>"></script>
<title>Penerimaan Siswa Berprestasi | SMA Prestasi</title>
<meta name="description" content="Penerimaan siswa berprestasi SMA Prestasi tahun ajaran 2026/2027. Daftar online untuk bidang akademik, olahraga, seni, teknologi, dan keagamaan.">
<link rel="icon" type="image/svg+xml" href="assets/favicon.svg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css?v=<?= filemtime(__DIR__ . '/assets/style.css') ?>">
<script src="assets/app.js?v=<?= filemtime(__DIR__ . '/assets/app.js') ?>" defer></script>
</head>
<body class="site-body">
<a class="skip-link" href="#konten">Lewati ke konten utama</a>

<div class="scroll-progress" aria-hidden="true"><span data-scroll-progress></span></div>

<header class="site-header" data-header>
  <div class="container nav-shell">
    <a class="brand" href="#beranda" aria-label="SMA Prestasi - Beranda">
      <span class="brand-mark" aria-hidden="true">
        <svg viewBox="0 0 32 32" fill="none"><path d="M16 2.5c1.2 7.7 5.8 12.3 13.5 13.5C21.8 17.2 17.2 21.8 16 29.5 14.8 21.8 10.2 17.2 2.5 16 10.2 14.8 14.8 10.2 16 2.5Z" fill="currentColor"/></svg>
      </span>
      <span class="brand-text">
        <span class="brand-name">SMA <b>PRESTASI</b></span>
        <small>Penerimaan Siswa Baru</small>
      </span>
    </a>

    <nav class="nav-desktop" aria-label="Navigasi utama">
      <a href="#keunggulan" data-nav-link>Keunggulan</a>
      <a href="#alur" data-nav-link>Alur Pendaftaran</a>
      <a href="#daftar" data-nav-link>Formulir</a>
    </nav>

    <div class="nav-actions">
      <button class="theme-toggle" type="button" data-theme-toggle aria-label="Aktifkan mode gelap" title="Aktifkan mode gelap" aria-pressed="false">
        <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
        <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
      </button>
      <a class="nav-admin" href="admin/login.php" aria-label="Login admin">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2.5"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
        <span>Admin</span>
      </a>
      <a class="btn btn-primary btn-sm nav-cta" href="#daftar">
        Daftar
        <span class="btn-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M8 7h9v9"/></svg></span>
      </a>
      <button class="nav-toggle" type="button" aria-label="Buka menu navigasi" aria-controls="mobileNav" aria-expanded="false" data-nav-toggle>
        <span></span><span></span>
      </button>
    </div>
  </div>
</header>

<div class="nav-backdrop" data-nav-backdrop></div>
<aside class="mobile-drawer" id="mobileNav" aria-label="Menu seluler" aria-hidden="true" inert>
  <div class="drawer-head">
    <a class="brand" href="#beranda">
      <span class="brand-mark" aria-hidden="true">
        <svg viewBox="0 0 32 32" fill="none"><path d="M16 2.5c1.2 7.7 5.8 12.3 13.5 13.5C21.8 17.2 17.2 21.8 16 29.5 14.8 21.8 10.2 17.2 2.5 16 10.2 14.8 14.8 10.2 16 2.5Z" fill="currentColor"/></svg>
      </span>
      <span class="brand-text"><span class="brand-name">SMA <b>PRESTASI</b></span><small>Penerimaan Siswa Baru</small></span>
    </a>
    <button class="icon-btn" type="button" aria-label="Tutup menu" data-nav-close>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
    </button>
  </div>
  <nav class="drawer-nav" aria-label="Navigasi seluler">
    <a href="#keunggulan"><span>01</span>Keunggulan</a>
    <a href="#alur"><span>02</span>Alur Pendaftaran</a>
    <a href="#daftar"><span>03</span>Formulir Pendaftaran</a>
  </nav>
  <div class="drawer-foot">
    <button class="theme-toggle drawer-theme" type="button" data-theme-toggle aria-label="Aktifkan mode gelap" title="Aktifkan mode gelap" aria-pressed="false">
      <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
      <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
      <span class="theme-toggle-text" data-theme-toggle-label>Mode gelap</span>
    </button>
    <p>Punya pertanyaan seputar pendaftaran? Hubungi pihak sekolah saat jam layanan.</p>
    <a class="btn btn-primary btn-lg btn-block" href="#daftar">Daftar Sekarang <span class="btn-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M8 7h9v9"/></svg></span></a>
    <a class="drawer-admin" href="admin/login.php">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2.5"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
      Login Admin
    </a>
  </div>
</aside>

<main id="konten">

  <!-- HERO -->
  <section class="hero" id="beranda">
    <div class="container hero-grid">
      <div class="hero-copy">
        <div class="pill-badge" data-reveal>
          <span class="pulse-dot" aria-hidden="true"></span>
          Penerimaan Siswa Berprestasi 2026/2027
        </div>
        <h1 data-reveal style="--delay:80ms">Prestasi hari ini,<br><em>pemimpin esok hari.</em></h1>
        <p data-reveal style="--delay:160ms">Kesempatan bagi siswa berprestasi untuk berkembang, berkarya, dan meraih masa depan bersama lingkungan belajar yang inspiratif.</p>
        <div class="hero-actions" data-reveal style="--delay:240ms">
          <a class="btn btn-primary btn-lg" href="#daftar">
            Daftar Sekarang
            <span class="btn-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M8 7h9v9"/></svg></span>
          </a>
          <a class="btn btn-ghost btn-lg" href="#alur">
            Pelajari Alurnya
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14m-5-5 5 5 5-5"/></svg>
          </a>
        </div>
        <div class="hero-assurance" data-reveal style="--delay:320ms">
          <span class="assurance-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 5 6v5c0 4.4 2.9 7.6 7 10 4.1-2.4 7-5.6 7-10V6l-7-3Z"/><path d="m9 12 2 2 4-4"/></svg>
          </span>
          <span><b>Formulir online &middot; Data terjaga</b><small>Informasi hanya digunakan untuk keperluan seleksi sekolah.</small></span>
        </div>
      </div>

      <div class="hero-visual" data-reveal style="--delay:200ms" aria-hidden="true">
        <div class="hero-stage">
          <div class="stage-glow"></div>
          <div class="orbit-ring ring-1"></div>
          <div class="orbit-ring ring-2"></div>

          <div class="hero-card">
            <div class="hero-main-card">
              <div class="hm-top">
                <span class="hm-kicker">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3c.7 4.8 3.2 7.3 8 8-4.8.7-7.3 3.2-8 8-.7-4.8-3.2-7.3-8-8 4.8-.7 7.3-3.2 8-8Z"/></svg>
                  PPDB 2026/2027
                </span>
                <span class="hm-dot"></span>
              </div>
              <div class="hm-body">
                <span class="hm-overline">Penerimaan siswa berprestasi</span>
                <p class="hm-title">Ruang bagi <em>prestasi</em> terbaikmu.</p>
              </div>
              <div class="hm-foot">
                <div class="hm-tags"><span>Akademik</span><span>Seni</span><span>Olahraga</span></div>
                <span class="hm-arrow">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M8 7h9v9"/></svg>
                </span>
              </div>
            </div>

            <div class="float-card float-a">
              <span class="float-icon lime">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0V4ZM7 6H4v1a3 3 0 0 0 3 3M17 6h3v1a3 3 0 0 1-3 3"/></svg>
              </span>
              <span><b>Prestasi dihargai</b><small>Akademik &amp; non-akademik</small></span>
            </div>
            <div class="float-card float-b">
              <span class="float-icon amber">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="m8.2 13.2-1.7 7.3L12 18l5.5 2.5-1.7-7.3"/></svg>
              </span>
              <span><b>Talenta terbaik</b><small>Ruang untuk berkembang</small></span>
            </div>
          </div>

          <div class="hero-seal">
            <svg class="seal-ring" viewBox="0 0 120 120">
              <defs><path id="sealCircle" d="M60,60 m-43,0 a43,43 0 1,1 86,0 a43,43 0 1,1 -86,0"/></defs>
              <text><textPath href="#sealCircle" startOffset="0">PRESTASI &#8226; KARAKTER &#8226; INOVASI &#8226; </textPath></text>
            </svg>
            <span class="seal-core">
              <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.5c.8 5.6 3.9 8.7 9.5 9.5-5.6.8-8.7 3.9-9.5 9.5-.8-5.6-3.9-8.7-9.5-9.5 5.6-.8 8.7-3.9 9.5-9.5Z"/></svg>
            </span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- MARQUEE -->
  <div class="marquee" aria-label="Bidang prestasi yang dapat dipilih">
    <p class="sr-only">Bidang prestasi: Akademik, Olahraga, Seni dan Budaya, Teknologi dan Inovasi, Keagamaan, Lainnya.</p>
    <div class="marquee-track" aria-hidden="true">
      <div class="marquee-group">
        <span class="marquee-item">Akademik <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c.8 5.6 3.9 8.7 9.5 9.5-5.6.8-8.7 3.9-9.5 9.5-.8-5.6-3.9-8.7-9.5-9.5C8.1 10.7 11.2 7.6 12 2Z"/></svg></span>
        <span class="marquee-item">Olahraga <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c.8 5.6 3.9 8.7 9.5 9.5-5.6.8-8.7 3.9-9.5 9.5-.8-5.6-3.9-8.7-9.5-9.5C8.1 10.7 11.2 7.6 12 2Z"/></svg></span>
        <span class="marquee-item">Seni &amp; Budaya <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c.8 5.6 3.9 8.7 9.5 9.5-5.6.8-8.7 3.9-9.5 9.5-.8-5.6-3.9-8.7-9.5-9.5C8.1 10.7 11.2 7.6 12 2Z"/></svg></span>
        <span class="marquee-item">Teknologi &amp; Inovasi <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c.8 5.6 3.9 8.7 9.5 9.5-5.6.8-8.7 3.9-9.5 9.5-.8-5.6-3.9-8.7-9.5-9.5C8.1 10.7 11.2 7.6 12 2Z"/></svg></span>
        <span class="marquee-item">Keagamaan <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c.8 5.6 3.9 8.7 9.5 9.5-5.6.8-8.7 3.9-9.5 9.5-.8-5.6-3.9-8.7-9.5-9.5C8.1 10.7 11.2 7.6 12 2Z"/></svg></span>
      </div>
      <div class="marquee-group">
        <span class="marquee-item">Akademik <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c.8 5.6 3.9 8.7 9.5 9.5-5.6.8-8.7 3.9-9.5 9.5-.8-5.6-3.9-8.7-9.5-9.5C8.1 10.7 11.2 7.6 12 2Z"/></svg></span>
        <span class="marquee-item">Olahraga <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c.8 5.6 3.9 8.7 9.5 9.5-5.6.8-8.7 3.9-9.5 9.5-.8-5.6-3.9-8.7-9.5-9.5C8.1 10.7 11.2 7.6 12 2Z"/></svg></span>
        <span class="marquee-item">Seni &amp; Budaya <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c.8 5.6 3.9 8.7 9.5 9.5-5.6.8-8.7 3.9-9.5 9.5-.8-5.6-3.9-8.7-9.5-9.5C8.1 10.7 11.2 7.6 12 2Z"/></svg></span>
        <span class="marquee-item">Teknologi &amp; Inovasi <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c.8 5.6 3.9 8.7 9.5 9.5-5.6.8-8.7 3.9-9.5 9.5-.8-5.6-3.9-8.7-9.5-9.5C8.1 10.7 11.2 7.6 12 2Z"/></svg></span>
        <span class="marquee-item">Keagamaan <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c.8 5.6 3.9 8.7 9.5 9.5-5.6.8-8.7 3.9-9.5 9.5-.8-5.6-3.9-8.7-9.5-9.5C8.1 10.7 11.2 7.6 12 2Z"/></svg></span>
      </div>
    </div>
  </div>

  <!-- QUICK FACTS -->
  <section class="stats-section" aria-label="Ringkasan pendaftaran">
    <div class="container">
      <div class="stats-card" data-reveal>
        <div class="stat-item">
          <span class="stat-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m2 9 10-5 10 5-10 5L2 9Z"/><path d="M6 11.5V16c3 2 9 2 12 0v-4.5"/><path d="M22 9v6"/></svg>
          </span>
          <span class="stat-copy"><b>Bidang prestasi</b><span>Pilih sesuai bakat &amp; minat</span></span>
          <strong class="stat-number" data-count="6">6</strong>
        </div>
        <div class="stat-item">
          <span class="stat-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="m8.2 13.2-1.7 7.3L12 18l5.5 2.5-1.7-7.3"/></svg>
          </span>
          <span class="stat-copy"><b>Tingkat penghargaan</b><span>Dari sekolah hingga internasional</span></span>
          <strong class="stat-number" data-count="6">6</strong>
        </div>
        <div class="stat-item">
          <span class="stat-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H12v17H6.5A2.5 2.5 0 0 0 4 22V5.5ZM20 5.5A2.5 2.5 0 0 0 17.5 3H12v17h5.5a2.5 2.5 0 0 1 2.5 2V5.5Z"/></svg>
          </span>
          <span class="stat-copy"><b>Pendaftaran online</b><span>Isi formulir kapan saja</span></span>
          <strong class="stat-number" data-count="100" data-count-suffix="%">100%</strong>
        </div>
      </div>
    </div>
  </section>

  <!-- KEUNGGULAN -->
  <section class="section benefits-section" id="keunggulan">
    <div class="container">
      <div class="section-head">
        <div data-reveal>
          <span class="eyebrow">Mengapa Bergabung?</span>
          <h2>Tempat terbaik untuk <em>potensi luar biasa.</em></h2>
        </div>
        <p class="section-lead" data-reveal style="--delay:120ms">Kami percaya setiap siswa memiliki keunggulan unik. Di SMA Prestasi, bakat dan kerja keras mendapat ruang untuk tumbuh menjadi sesuatu yang berarti.</p>
      </div>

      <div class="bento">
        <article class="bento-main spotlight" data-reveal data-spotlight>
          <div class="bento-main-copy">
            <div class="bento-card-top">
              <span class="bento-icon lime" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3c.7 4.8 3.2 7.3 8 8-4.8.7-7.3 3.2-8 8-.7-4.8-3.2-7.3-8-8 4.8-.7 7.3-3.2 8-8Z"/><path d="M19 3v3M17.5 4.5h3M5 17v3M3.5 18.5h3"/></svg>
              </span>
              <span class="bento-index">01 &mdash; Pengembangan Potensi</span>
            </div>
            <h3>Potensi tidak berhenti di satu bidang.</h3>
            <p>Dukungan untuk mengembangkan kemampuan akademik, seni, olahraga, dan bidang lainnya melalui lingkungan yang suportif dan terarah.</p>
          </div>

          <div class="potential-card" aria-hidden="true">
            <div class="potential-head">
              <span>Peta potensi siswa</span>
              <span class="potential-status"><i></i>Terus berkembang</span>
            </div>
            <div class="pot-row">
              <span class="pot-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H12v17H6.5A2.5 2.5 0 0 0 4 22V5.5ZM20 5.5A2.5 2.5 0 0 0 17.5 3H12v17h5.5a2.5 2.5 0 0 1 2.5 2V5.5Z"/></svg></span>
              <div class="pot-info">
                <div class="pot-label"><b>Akademik</b><small>Olimpiade &amp; riset</small></div>
                <span class="pot-bar"><i style="--w:.92"></i></span>
              </div>
            </div>
            <div class="pot-row">
              <span class="pot-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a9 9 0 1 0 0 18c1.4 0 2.2-1 2.2-2.2 0-.6-.2-1.1-.5-1.5-.3-.4-.5-.9-.5-1.5 0-1.2 1-2.2 2.2-2.2H18a3 3 0 0 0 3-3c0-4.3-4-7.6-9-7.6Z"/><circle cx="7.5" cy="11.5" r="1"/><circle cx="10.5" cy="7.5" r="1"/><circle cx="15.5" cy="8.5" r="1"/></svg></span>
              <div class="pot-info">
                <div class="pot-label"><b>Seni &amp; Budaya</b><small>Ekspresi &amp; kreativitas</small></div>
                <span class="pot-bar"><i style="--w:.78"></i></span>
              </div>
            </div>
            <div class="pot-row">
              <span class="pot-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0V4ZM7 6H4v1a3 3 0 0 0 3 3M17 6h3v1a3 3 0 0 1-3 3"/></svg></span>
              <div class="pot-info">
                <div class="pot-label"><b>Olahraga</b><small>Sportivitas &amp; prestasi</small></div>
                <span class="pot-bar"><i style="--w:.85"></i></span>
              </div>
            </div>
          </div>
        </article>

        <div class="bento-side">
          <article class="bento-card bento-light" data-reveal style="--delay:110ms">
            <div class="bento-card-top">
              <span class="bento-icon sage" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="m8.2 13.2-1.7 7.3L12 18l5.5 2.5-1.7-7.3"/></svg>
              </span>
              <span class="bento-index">02</span>
            </div>
            <div>
              <h3>Apresiasi Prestasi</h3>
              <p>Setiap pencapaian menjadi bagian penting dalam proses seleksi dan pengembangan siswa.</p>
            </div>
          </article>

          <article class="bento-card bento-lime" data-reveal style="--delay:200ms">
            <svg class="bento-watermark" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2c.8 5.6 3.9 8.7 9.5 9.5-5.6.8-8.7 3.9-9.5 9.5-.8-5.6-3.9-8.7-9.5-9.5C8.1 10.7 11.2 7.6 12 2Z"/></svg>
            <div class="bento-card-top">
              <span class="bento-icon forest" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9.5" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
              </span>
              <span class="bento-index">03</span>
            </div>
            <div>
              <h3>Lingkungan Inspiratif</h3>
              <p>Belajar, berkolaborasi, dan tumbuh bersama teman-teman yang memiliki semangat berprestasi.</p>
            </div>
          </article>
        </div>
      </div>
    </div>
  </section>

  <!-- ALUR -->
  <section class="section process-section" id="alur">
    <div class="container">
      <div class="section-head section-head--center">
        <div data-reveal>
          <span class="eyebrow">Langkah Pendaftaran</span>
          <h2 style="color:#fff">Mudah, jelas, dan <em>terarah.</em></h2>
        </div>
        <p class="section-lead section-lead--center" data-reveal style="--delay:120ms">Tiga langkah sederhana untuk memulai perjalananmu bersama SMA Prestasi.</p>
      </div>

      <div class="timeline" data-reveal="timeline">
        <div class="timeline-rail" aria-hidden="true"><span class="timeline-fill"></span></div>

        <article class="timeline-step">
          <div class="step-marker"><span>01</span></div>
          <div class="step-card">
            <h3>Isi formulir</h3>
            <p>Lengkapi identitas, data sekolah asal, dan informasi prestasi melalui formulir online.</p>
          </div>
        </article>
        <article class="timeline-step">
          <div class="step-marker"><span>02</span></div>
          <div class="step-card">
            <h3>Verifikasi data</h3>
            <p>Tim sekolah memeriksa kelengkapan dan kesesuaian data pendaftaran yang kamu kirimkan.</p>
          </div>
        </article>
        <article class="timeline-step">
          <div class="step-marker"><span>03</span></div>
          <div class="step-card">
            <h3>Hasil seleksi</h3>
            <p>Pantau informasi hasil seleksi dan langkah selanjutnya melalui pihak sekolah.</p>
          </div>
        </article>
      </div>

      <div class="timeline-note" data-reveal>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8h.01M11 12h1v4h1"/></svg>
        <span>Siapkan informasi prestasi dan dokumen pendukung sebelum mengisi formulir pendaftaran.</span>
      </div>
    </div>
  </section>

  <!-- FORMULIR -->
  <section class="section form-section" id="daftar">
    <div class="container form-layout">
      <aside class="form-intro">
        <div data-reveal>
          <span class="eyebrow">Formulir Online</span>
          <h2>Ceritakan <em>prestasi terbaikmu.</em></h2>
          <p>Isi seluruh bagian bertanda wajib. Pastikan informasi yang kamu berikan sesuai dengan dokumen pendukung.</p>
        </div>
        <ul class="prep-list" data-reveal style="--delay:100ms">
          <li><span class="check-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" width="13" height="13"><path d="m5 12 4.5 4.5L19 7"/></svg></span>Identitas diri &amp; sekolah asal</li>
          <li><span class="check-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" width="13" height="13"><path d="m5 12 4.5 4.5L19 7"/></svg></span>Data orang tua/wali &amp; kontak aktif</li>
          <li><span class="check-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" width="13" height="13"><path d="m5 12 4.5 4.5L19 7"/></svg></span>Informasi prestasi yang pernah diraih</li>
        </ul>
        <div class="secure-note" data-reveal style="--delay:160ms">
          <span class="secure-ico" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 5 6v5c0 4.4 2.9 7.6 7 10 4.1-2.4 7-5.6 7-10V6l-7-3Z"/><path d="m9 12 2 2 4-4"/></svg>
          </span>
          <div><b>Data kamu aman</b><span>Digunakan hanya untuk keperluan seleksi sekolah dan tidak dibagikan kepada pihak lain.</span></div>
        </div>
        <div class="progress-card" data-progress-card aria-hidden="true">
          <div class="progress-head"><span>Kelengkapan formulir</span><b data-progress-label>0%</b></div>
          <div class="progress-track" role="progressbar" aria-label="Kelengkapan formulir" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" data-progress-bar><i data-progress-fill></i></div>
          <small>Lengkapi kolom wajib dan centang pernyataan untuk mengirim pendaftaran.</small>
        </div>
      </aside>

      <div class="form-card" data-reveal style="--delay:120ms">
        <?php if ($success): ?>
        <div class="ticket" role="status">
          <div class="ticket-main">
            <span class="ticket-check" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4.5 4.5L19 7"/></svg>
            </span>
            <div>
              <span class="ticket-kicker">Pendaftaran berhasil</span>
              <h3>Data kamu sudah kami terima.</h3>
              <p>Simpan nomor pendaftaran berikut dan gunakan saat melakukan konfirmasi dengan pihak sekolah.</p>
            </div>
          </div>
          <div class="ticket-stub">
            <small>Nomor pendaftaran</small>
            <strong id="regNumber"><?= e($success) ?></strong>
            <button type="button" class="copy-btn" data-copy-target="regNumber">
              <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
              <span data-copy-label>Salin nomor</span>
            </button>
          </div>
        </div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="alert danger" role="alert">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg>
          <span><?= e($error) ?></span>
        </div>
        <?php endif; ?>

        <form action="proses_daftar.php" method="post" data-registration-form>
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

          <fieldset class="form-block">
            <legend class="sr-only">Identitas calon siswa</legend>
            <div class="form-block-head">
              <span class="block-num" aria-hidden="true">01</span>
              <div><h3>Identitas calon siswa</h3><p>Informasi pribadi, sekolah asal, dan kontak yang dapat dihubungi.</p></div>
            </div>
            <div class="fields-grid">
              <div class="field field-wide">
                <label for="nama_lengkap">Nama lengkap <span class="req" aria-hidden="true">*</span></label>
                <div class="input-shell">
                  <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                  <input id="nama_lengkap" name="nama_lengkap" type="text" required maxlength="120" placeholder="Nama sesuai dokumen" autocomplete="name">
                </div>
              </div>
              <div class="field">
                <label for="nisn">NISN <span class="req" aria-hidden="true">*</span></label>
                <div class="input-shell">
                  <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2.5"/><circle cx="8.5" cy="11" r="2"/><path d="M6 16c.5-1.4 1.5-2 2.5-2s2 .6 2.5 2M13.5 10H18M13.5 14h3"/></svg>
                  <input id="nisn" name="nisn" type="text" required maxlength="20" placeholder="10 digit NISN" inputmode="numeric" autocomplete="off">
                </div>
              </div>
              <div class="field">
                <label for="tempat_lahir">Tempat lahir <span class="req" aria-hidden="true">*</span></label>
                <div class="input-shell">
                  <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                  <input id="tempat_lahir" name="tempat_lahir" type="text" required maxlength="80" placeholder="Contoh: Bandung" autocomplete="address-level2">
                </div>
              </div>
              <div class="field">
                <label for="tanggal_lahir">Tanggal lahir <span class="req" aria-hidden="true">*</span></label>
                <div class="input-shell">
                  <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2.5"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
                  <input id="tanggal_lahir" name="tanggal_lahir" type="date" required autocomplete="bday">
                </div>
              </div>
              <div class="field">
                <label for="jenis_kelamin">Jenis kelamin <span class="req" aria-hidden="true">*</span></label>
                <div class="input-shell">
                  <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="10" cy="14" r="5"/><path d="m14 10 5-5M15 5h4v4"/><path d="m8 2 3 3"/></svg>
                  <select id="jenis_kelamin" name="jenis_kelamin" required>
                    <option value="">Pilih jenis kelamin</option>
                    <option>Laki-laki</option>
                    <option>Perempuan</option>
                  </select>
                  <svg class="select-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </div>
              </div>
              <div class="field">
                <label for="asal_sekolah">Asal sekolah <span class="req" aria-hidden="true">*</span></label>
                <div class="input-shell">
                  <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18M5 21V9l7-5 7 5v12M10 21v-6h4v6M9 11h.01M15 11h.01"/></svg>
                  <input id="asal_sekolah" name="asal_sekolah" type="text" required maxlength="150" placeholder="Nama sekolah asal">
                </div>
              </div>
              <div class="field">
                <label for="kelas_asal">Kelas saat ini <span class="req" aria-hidden="true">*</span></label>
                <div class="input-shell">
                  <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m2 9 10-5 10 5-10 5L2 9Z"/><path d="M6 11.5V16c3 2 9 2 12 0v-4.5"/></svg>
                  <input id="kelas_asal" name="kelas_asal" type="text" required maxlength="30" placeholder="Contoh: IX">
                </div>
              </div>
              <div class="field">
                <label for="nama_ortu">Nama orang tua/wali <span class="req" aria-hidden="true">*</span></label>
                <div class="input-shell">
                  <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9.5" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                  <input id="nama_ortu" name="nama_ortu" type="text" required maxlength="120" placeholder="Nama orang tua/wali">
                </div>
              </div>
              <div class="field">
                <label for="no_hp">Nomor HP aktif <span class="req" aria-hidden="true">*</span></label>
                <div class="input-shell">
                  <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8 10a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2Z"/></svg>
                  <input id="no_hp" name="no_hp" type="tel" required maxlength="25" placeholder="08xxxxxxxxxx" inputmode="tel" autocomplete="tel">
                </div>
              </div>
              <div class="field field-wide">
                <label for="email">Email <span class="field-optional">(opsional)</span></label>
                <div class="input-shell">
                  <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2.5"/><path d="m22 7-10 6L2 7"/></svg>
                  <input id="email" name="email" type="email" maxlength="120" placeholder="nama@email.com" autocomplete="email" inputmode="email">
                </div>
              </div>
              <div class="field field-wide">
                <label for="alamat">Alamat lengkap <span class="req" aria-hidden="true">*</span></label>
                <div class="input-shell has-textarea">
                  <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                  <textarea id="alamat" name="alamat" rows="3" required placeholder="Jalan, RT/RW, kelurahan, kecamatan, kota/kabupaten" autocomplete="street-address"></textarea>
                </div>
              </div>
            </div>
          </fieldset>

          <fieldset class="form-block">
            <legend class="sr-only">Informasi prestasi</legend>
            <div class="form-block-head">
              <span class="block-num" aria-hidden="true">02</span>
              <div><h3>Informasi prestasi</h3><p>Jelaskan pencapaian terbaik yang pernah kamu raih.</p></div>
            </div>
            <div class="fields-grid">
              <div class="field">
                <label for="jenis_prestasi">Bidang prestasi <span class="req" aria-hidden="true">*</span></label>
                <div class="input-shell">
                  <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3c.7 4.8 3.2 7.3 8 8-4.8.7-7.3 3.2-8 8-.7-4.8-3.2-7.3-8-8 4.8-.7 7.3-3.2 8-8Z"/></svg>
                  <select id="jenis_prestasi" name="jenis_prestasi" required>
                    <option value="">Pilih bidang prestasi</option>
                    <option>Akademik</option>
                    <option>Olahraga</option>
                    <option>Seni dan Budaya</option>
                    <option>Teknologi dan Inovasi</option>
                    <option>Keagamaan</option>
                    <option>Lainnya</option>
                  </select>
                  <svg class="select-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </div>
              </div>
              <div class="field">
                <label for="tingkat_prestasi">Tingkat prestasi <span class="req" aria-hidden="true">*</span></label>
                <div class="input-shell">
                  <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0V4ZM7 6H4v1a3 3 0 0 0 3 3M17 6h3v1a3 3 0 0 1-3 3"/></svg>
                  <select id="tingkat_prestasi" name="tingkat_prestasi" required>
                    <option value="">Pilih tingkat</option>
                    <option>Sekolah</option>
                    <option>Kecamatan</option>
                    <option>Kabupaten/Kota</option>
                    <option>Provinsi</option>
                    <option>Nasional</option>
                    <option>Internasional</option>
                  </select>
                  <svg class="select-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </div>
              </div>
              <div class="field field-wide">
                <label for="nama_prestasi">Nama prestasi/lomba <span class="req" aria-hidden="true">*</span></label>
                <div class="input-shell">
                  <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="m8.2 13.2-1.7 7.3L12 18l5.5 2.5-1.7-7.3"/></svg>
                  <input id="nama_prestasi" name="nama_prestasi" type="text" required maxlength="180" placeholder="Juara 1 Olimpiade Sains">
                </div>
              </div>
              <div class="field">
                <label for="tahun_prestasi">Tahun prestasi <span class="req" aria-hidden="true">*</span></label>
                <div class="input-shell">
                  <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2.5"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
                  <input id="tahun_prestasi" name="tahun_prestasi" type="number" min="2000" max="2026" value="2026" required inputmode="numeric">
                </div>
              </div>
              <div class="field">
                <label for="deskripsi_prestasi">Keterangan <span class="field-optional">(opsional)</span></label>
                <div class="input-shell">
                  <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H8l-5 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v10Z"/></svg>
                  <input id="deskripsi_prestasi" name="deskripsi_prestasi" type="text" placeholder="Nama penyelenggara">
                </div>
              </div>
            </div>
          </fieldset>

          <label class="terms" for="pernyataan">
            <input type="checkbox" id="pernyataan" required>
            <span>Saya menyatakan bahwa data yang diisi benar dan dapat dipertanggungjawabkan.</span>
          </label>

          <button class="btn btn-primary btn-lg btn-submit" type="submit">
            <span class="btn-label">Kirim Pendaftaran</span>
            <span class="btn-loader" aria-hidden="true"></span>
            <span class="btn-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M8 7h9v9"/></svg></span>
          </button>
          <p class="form-foot">Dengan mengirim formulir, kamu menyetujui penggunaan data untuk proses penerimaan siswa.</p>
        </form>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="cta-section">
    <div class="container">
      <div class="cta-card" data-reveal>
        <div class="cta-copy">
          <span class="eyebrow">Siap Bergabung?</span>
          <h2>Prestasimu layak mendapat <em>tempat terbaik.</em></h2>
          <p>Lengkapi formulir pendaftaran dan tunjukkan potensi terbaikmu bersama SMA Prestasi.</p>
        </div>
        <a class="btn btn-lime btn-lg" href="#daftar">
          Isi Formulir
          <span class="btn-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M8 7h9v9"/></svg></span>
        </a>
      </div>
    </div>
  </section>

</main>

<footer class="site-footer">
  <div class="container">
    <div class="footer-top">
      <div class="footer-brand">
        <a class="brand brand-light" href="#beranda">
          <span class="brand-mark" aria-hidden="true">
            <svg viewBox="0 0 32 32" fill="none"><path d="M16 2.5c1.2 7.7 5.8 12.3 13.5 13.5C21.8 17.2 17.2 21.8 16 29.5 14.8 21.8 10.2 17.2 2.5 16 10.2 14.8 14.8 10.2 16 2.5Z" fill="currentColor"/></svg>
          </span>
          <span class="brand-text"><span class="brand-name">SMA <b>PRESTASI</b></span><small>Penerimaan Siswa Baru</small></span>
        </a>
        <p>Ruang bagi siswa berprestasi untuk tumbuh, berkarya, dan meraih masa depan yang lebih cerah.</p>
      </div>
      <div class="footer-col">
        <h4>Navigasi</h4>
        <a href="#keunggulan">Keunggulan</a>
        <a href="#alur">Alur Pendaftaran</a>
        <a href="#daftar">Formulir Pendaftaran</a>
      </div>
      <div class="footer-col">
        <h4>Akses</h4>
        <a href="admin/login.php">Login Admin</a>
        <a href="#beranda">Kembali ke Atas</a>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2026 SMA Prestasi &middot; Sistem Penerimaan Siswa Berprestasi</p>
      <p>Dibuat untuk proses penerimaan siswa yang lebih mudah dan transparan.</p>
    </div>
  </div>
</footer>

<button class="to-top" type="button" aria-label="Kembali ke atas" data-to-top>
  <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5m-6 6 6-6 6 6"/></svg>
</button>
</body>
</html>
