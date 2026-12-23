<?php
require_once '../config.php';
if (admin_logged_in()) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    // Ganti password awal melalui pengaturan di bawah sebelum website dipublikasikan.
    $adminUser = 'admin';
    $adminHash = password_hash('admin123', PASSWORD_DEFAULT);
    if (hash_equals($adminUser, $_POST['username'] ?? '') && password_verify($_POST['password'] ?? '', $adminHash)) {
        session_regenerate_id(true); $_SESSION['admin_logged_in'] = true;
        header('Location: index.php'); exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#0c2a21">
<script src="../assets/theme.js?v=<?= filemtime(__DIR__ . '/../assets/theme.js') ?>"></script>
<title>Login Admin | SMA Prestasi</title>
<meta name="robots" content="noindex, nofollow">
<link rel="icon" type="image/svg+xml" href="../assets/favicon.svg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/style.css?v=<?= filemtime(__DIR__ . '/../assets/style.css') ?>">
<link rel="stylesheet" href="../assets/admin.css?v=<?= filemtime(__DIR__ . '/../assets/admin.css') ?>">
<script src="../assets/app.js?v=<?= filemtime(__DIR__ . '/../assets/app.js') ?>" defer></script>
</head>
<body class="login-page">
<div class="login-shell">
  <section class="login-showcase" aria-label="Tentang portal admin">
    <a class="brand brand-light showcase-brand" href="../index.php" aria-label="SMA Prestasi - Halaman utama">
      <span class="brand-mark" aria-hidden="true">
        <svg viewBox="0 0 32 32" fill="none"><path d="M16 2.5c1.2 7.7 5.8 12.3 13.5 13.5C21.8 17.2 17.2 21.8 16 29.5 14.8 21.8 10.2 17.2 2.5 16 10.2 14.8 14.8 10.2 16 2.5Z" fill="currentColor"/></svg>
      </span>
      <span class="brand-text"><span class="brand-name">SMA <b>PRESTASI</b></span><small>Portal Administrator</small></span>
    </a>

    <div class="showcase-inner">
      <span class="showcase-kicker"><i aria-hidden="true"></i> Pusat Kendali Penerimaan</span>
      <h1>Kelola setiap <em>potensi</em> dengan rapi.</h1>
      <p class="showcase-lead">Pantau pendaftar, verifikasi data, dan tetapkan hasil seleksi siswa berprestasi dalam satu dashboard yang terarah.</p>
      <ul class="showcase-list">
        <li>
          <span class="showcase-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4.5 4.5L19 7"/></svg></span>
          Ringkasan data pendaftar secara langsung
        </li>
        <li>
          <span class="showcase-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4.5 4.5L19 7"/></svg></span>
          Pencarian cepat dan filter status seleksi
        </li>
        <li>
          <span class="showcase-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4.5 4.5L19 7"/></svg></span>
          Ekspor seluruh data ke Excel
        </li>
      </ul>
    </div>

    <span class="showcase-art" aria-hidden="true"></span>
    <p class="showcase-foot">SMA Prestasi &middot; Sistem Penerimaan Siswa Berprestasi</p>
  </section>

  <main class="login-panel">
    <button class="theme-toggle login-theme-toggle" type="button" data-theme-toggle aria-label="Aktifkan mode gelap" title="Aktifkan mode gelap" aria-pressed="false">
      <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
      <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
    </button>
    <div class="login-form-wrap" data-reveal>
      <a class="login-back" href="../index.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5m6-6-6 6 6 6"/></svg>
        Kembali ke halaman utama
      </a>

      <span class="eyebrow">Portal Admin</span>
      <h2>Selamat datang kembali.</h2>
      <p class="login-lead">Masuk dengan akun administrator untuk mengelola data pendaftaran siswa.</p>

      <?php if ($error): ?>
      <div class="alert danger" role="alert" style="margin-top:22px;margin-bottom:-4px">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg>
        <span><?= e($error) ?></span>
      </div>
      <?php endif; ?>

      <form class="login-form" method="post" autocomplete="on">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <div class="login-field">
          <label for="username">Username</label>
          <div class="login-input-wrap">
            <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
            <input id="username" name="username" type="text" required autocomplete="username" placeholder="Masukkan username" autofocus>
          </div>
        </div>
        <div class="login-field">
          <label for="password">Password</label>
          <div class="login-input-wrap">
            <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2.5"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
            <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan password">
            <button class="password-toggle" type="button" data-toggle-password="password" aria-label="Tampilkan password" aria-pressed="false">
              <svg class="eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
              <svg class="eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 3 18 18M10.6 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a17 17 0 0 1-3.2 4.1M6.6 6.8C3.6 8.7 2 12 2 12s3.6 7 10 7c1.6 0 3-.4 4.3-1M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
            </button>
          </div>
        </div>
        <button class="btn btn-primary btn-lg login-submit" type="submit">
          Masuk Dashboard
          <span class="btn-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-5-5 5 5-5 5"/></svg></span>
        </button>
      </form>

      <p class="login-note">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 5 6v5c0 4.4 2.9 7.6 7 10 4.1-2.4 7-5.6 7-10V6l-7-3Z"/><path d="m9 12 2 2 4-4"/></svg>
        <span>Akses khusus administrator. Jangan bagikan informasi login kepada siapa pun.</span>
      </p>
    </div>
  </main>
</div>
</body>
</html>
