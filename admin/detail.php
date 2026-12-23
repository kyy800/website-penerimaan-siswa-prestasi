<?php
require_once '../config.php';
if (!admin_logged_in()) { header('Location: login.php'); exit; }

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM pendaftaran WHERE id=?");
$stmt->execute([$id]);
$r = $stmt->fetch();
if (!$r) { http_response_code(404); exit('Data tidak ditemukan.'); }

$allowedStatuses = ['Menunggu', 'Diverifikasi', 'Diterima', 'Ditolak'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $new = $_POST['status'] ?? '';
    if (in_array($new, $allowedStatuses, true)) {
        $u = $pdo->prepare("UPDATE pendaftaran SET status=? WHERE id=?");
        $u->execute([$new, $id]);
        $_SESSION['detail_flash'] = ['id' => $id, 'message' => 'Status pendaftaran berhasil diperbarui.'];
    }
    header("Location: detail.php?id=$id");
    exit;
}

$flash = '';
if (isset($_SESSION['detail_flash']) && (int)($_SESSION['detail_flash']['id'] ?? 0) === $id) {
    $flash = (string)($_SESSION['detail_flash']['message'] ?? '');
    unset($_SESSION['detail_flash']);
}

if (!function_exists('detail_initials')) {
    function detail_initials(string $name): string {
        $parts = preg_split('/\s+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        if (!$parts) return '?';
        $first = function_exists('mb_substr') ? mb_substr($parts[0], 0, 1) : substr($parts[0], 0, 1);
        $last = count($parts) > 1 ? (function_exists('mb_substr') ? mb_substr($parts[count($parts) - 1], 0, 1) : substr($parts[count($parts) - 1], 0, 1)) : '';
        $initials = $first . $last;
        return function_exists('mb_strtoupper') ? mb_strtoupper($initials) : strtoupper($initials);
    }
}

if (!function_exists('detail_tanggal')) {
    function detail_tanggal(?string $tanggal, bool $denganWaktu = false): string {
        if (!$tanggal) return '-';
        $ts = strtotime($tanggal);
        if (!$ts) return $tanggal;
        $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $hasil = date('j', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
        if ($denganWaktu) $hasil .= ', ' . date('H:i', $ts);
        return $hasil;
    }
}

$sidebarCount = (int)$pdo->query("SELECT COUNT(*) FROM pendaftaran")->fetchColumn();
$inisial = detail_initials($r['nama_lengkap']);
$statusSekarang = (string)$r['status'];
$statusDesc = [
    'Menunggu' => 'Belum ditinjau',
    'Diverifikasi' => 'Sedang diperiksa',
    'Diterima' => 'Lolos seleksi',
    'Ditolak' => 'Belum lolos',
];

$identitas = [
    ['label' => 'NISN', 'value' => $r['nisn'] ?: '-', 'wide' => false],
    ['label' => 'Jenis kelamin', 'value' => $r['jenis_kelamin'] ?: '-', 'wide' => false],
    ['label' => 'Tempat lahir', 'value' => $r['tempat_lahir'] ?: '-', 'wide' => false],
    ['label' => 'Tanggal lahir', 'value' => detail_tanggal($r['tanggal_lahir']), 'wide' => false],
    ['label' => 'Asal sekolah', 'value' => $r['asal_sekolah'] ?: '-', 'wide' => false],
    ['label' => 'Kelas asal', 'value' => $r['kelas_asal'] ?: '-', 'wide' => false],
    ['label' => 'Orang tua/wali', 'value' => $r['nama_ortu'] ?: '-', 'wide' => false],
    ['label' => 'Nomor HP', 'value' => $r['no_hp'] ?: '-', 'wide' => false],
    ['label' => 'Email', 'value' => $r['email'] ?: '-', 'wide' => false],
    ['label' => 'Alamat lengkap', 'value' => $r['alamat'] ?: '-', 'wide' => true],
];
$adaDeskripsi = trim((string)($r['deskripsi_prestasi'] ?? '')) !== '';
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#0a241c">
<script src="../assets/theme.js?v=<?= filemtime(__DIR__ . '/../assets/theme.js') ?>"></script>
<title>Detail <?= e($r['nama_lengkap']) ?> | Admin SMA Prestasi</title>
<meta name="robots" content="noindex, nofollow">
<link rel="icon" type="image/svg+xml" href="../assets/favicon.svg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/style.css?v=<?= filemtime(__DIR__ . '/../assets/style.css') ?>">
<link rel="stylesheet" href="../assets/admin.css?v=<?= filemtime(__DIR__ . '/../assets/admin.css') ?>">
<script src="../assets/app.js?v=<?= filemtime(__DIR__ . '/../assets/app.js') ?>" defer></script>
</head>
<body class="admin-body">
<a class="skip-link" href="#adminContent">Lewati ke konten</a>

<div class="admin-shell">
  <aside class="admin-sidebar" id="adminSidebar" aria-label="Navigasi admin">
    <div class="sidebar-head">
      <a class="brand brand-light" href="../index.php" aria-label="SMA Prestasi">
        <span class="brand-mark" aria-hidden="true">
          <svg viewBox="0 0 32 32" fill="none"><path d="M16 2.5c1.2 7.7 5.8 12.3 13.5 13.5C21.8 17.2 17.2 21.8 16 29.5 14.8 21.8 10.2 17.2 2.5 16 10.2 14.8 14.8 10.2 16 2.5Z" fill="currentColor"/></svg>
        </span>
        <span class="brand-text"><span class="brand-name">SMA <b>PRESTASI</b></span><small>Admin Panel</small></span>
      </a>
      <button class="icon-btn sidebar-close" type="button" aria-label="Tutup menu admin" data-admin-close>
        <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
      </button>
    </div>

    <div class="side-label">Menu Utama</div>
    <nav class="side-nav" aria-label="Menu admin">
      <a class="side-link side-active" href="index.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.6"/><rect x="14" y="3" width="7" height="7" rx="1.6"/><rect x="3" y="14" width="7" height="7" rx="1.6"/><rect x="14" y="14" width="7" height="7" rx="1.6"/></svg>
        <span>Dashboard</span>
        <span class="side-count"><?= $sidebarCount ?></span>
      </a>
      <a class="side-link" href="../index.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.5 3.8 5.5 3.8 9s-1.3 6.5-3.8 9c-2.5-2.5-3.8-5.5-3.8-9S9.5 5.5 12 3Z"/></svg>
        <span>Lihat Website</span>
      </a>
    </nav>

    <div class="sidebar-foot">
      <div class="sidebar-profile">
        <span class="side-avatar" aria-hidden="true">AD</span>
        <div><b>Administrator</b><small>Akun admin sekolah</small></div>
      </div>
      <a class="side-link side-logout" href="logout.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
        <span>Keluar</span>
      </a>
    </div>
  </aside>

  <div class="sidebar-overlay" data-admin-overlay></div>

  <div class="admin-content">
    <header class="admin-topbar">
      <button class="admin-menu-btn" type="button" aria-label="Buka menu admin" aria-controls="adminSidebar" aria-expanded="false" data-admin-open>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
      </button>
      <div class="topbar-title">
        <span class="topbar-kicker">Pusat Kontrol</span>
        <span class="topbar-page">Detail Pendaftar</span>
      </div>
      <div class="topbar-actions">
        <button class="theme-toggle topbar-theme" type="button" data-theme-toggle aria-label="Aktifkan mode gelap" title="Aktifkan mode gelap" aria-pressed="false">
          <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
          <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
        </button>
        <a class="btn btn-outline btn-sm" href="index.php" aria-label="Kembali ke dashboard">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5m6-6-6 6 6 6"/></svg>
          <span class="hide-sm">Dashboard</span>
        </a>
        <a class="btn btn-primary btn-sm" href="export.php" aria-label="Export Excel">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5M4 21h16"/></svg>
          <span class="hide-sm">Export Excel</span>
        </a>
      </div>
    </header>

    <main class="admin-main" id="adminContent">
      <div class="detail-top" data-reveal>
        <a class="back-pill" href="index.php">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5m6-6-6 6 6 6"/></svg>
          Kembali ke dashboard
        </a>
        <div class="detail-heading">
          <div class="detail-person">
            <span class="avatar avatar-lg" aria-hidden="true"><?= e($inisial) ?></span>
            <div>
              <span class="eyebrow">Detail Pendaftar</span>
              <h1><?= e($r['nama_lengkap']) ?></h1>
              <p>No. Pendaftaran <b><?= e($r['nomor_pendaftaran']) ?></b></p>
            </div>
          </div>
          <span class="badge badge-lg <?= e(strtolower($statusSekarang)) ?>"><i aria-hidden="true"></i><?= e($statusSekarang) ?></span>
        </div>
      </div>

      <?php if ($flash !== ''): ?>
      <div class="alert success flash-alert" role="status">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8.5 12 2.5 2.5 4.5-5"/></svg>
        <span><?= e($flash) ?></span>
      </div>
      <?php endif; ?>

      <div class="detail-layout">
        <div class="detail-content">
          <section class="detail-card" aria-labelledby="identitasTitle" data-reveal style="--delay:80ms">
            <div class="card-heading">
              <span class="heading-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2.5"/><circle cx="8.5" cy="11" r="2"/><path d="M6 16c.5-1.4 1.5-2 2.5-2s2 .6 2.5 2M13.5 10H18M13.5 14h3"/></svg>
              </span>
              <div><h2 id="identitasTitle">Identitas siswa</h2><p>Informasi pribadi, sekolah asal, dan kontak</p></div>
            </div>
            <div class="detail-grid">
              <?php foreach ($identitas as $item): ?>
              <div class="info-item<?= $item['wide'] ? ' info-wide' : '' ?>">
                <small><?= e($item['label']) ?></small>
                <b><?= e($item['value']) ?></b>
              </div>
              <?php endforeach; ?>
            </div>
          </section>

          <section class="detail-card" aria-labelledby="prestasiTitle" data-reveal style="--delay:150ms">
            <div class="card-heading">
              <span class="heading-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="m8.2 13.2-1.7 7.3L12 18l5.5 2.5-1.7-7.3"/></svg>
              </span>
              <div><h2 id="prestasiTitle">Informasi prestasi</h2><p>Capaian akademik maupun non-akademik</p></div>
            </div>
            <div class="achievement-highlight">
              <div class="achievement-top">
                <span class="achievement-badge">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3c.7 4.8 3.2 7.3 8 8-4.8.7-7.3 3.2-8 8-.7-4.8-3.2-7.3-8-8 4.8-.7 7.3-3.2 8-8Z"/></svg>
                  <?= e($r['jenis_prestasi']) ?>
                </span>
                <span class="achievement-badge secondary">Tingkat <?= e($r['tingkat_prestasi']) ?></span>
                <span class="achievement-badge secondary">Tahun <?= e((string)$r['tahun_prestasi']) ?></span>
              </div>
              <h3><?= e($r['nama_prestasi']) ?></h3>
              <?php if ($adaDeskripsi): ?>
                <p><?= e($r['deskripsi_prestasi']) ?></p>
              <?php else: ?>
                <p style="opacity:.75">Tidak ada keterangan tambahan yang dicantumkan oleh pendaftar.</p>
              <?php endif; ?>
            </div>
          </section>
        </div>

        <aside class="detail-aside" aria-label="Aksi dan informasi pendaftaran">
          <section class="detail-card action-card" aria-labelledby="statusTitle" data-reveal style="--delay:120ms">
            <div class="card-heading">
              <span class="heading-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h10M18 7h2M4 17h2M10 17h10"/><circle cx="16" cy="7" r="2"/><circle cx="8" cy="17" r="2"/></svg>
              </span>
              <div><h2 id="statusTitle">Status seleksi</h2><p>Perbarui tahap seleksi pendaftar</p></div>
            </div>
            <form method="post" class="status-form">
              <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
              <div class="status-options" role="radiogroup" aria-label="Pilih status seleksi">
                <?php foreach ($allowedStatuses as $s): ?>
                <label class="status-option" data-status="<?= e($s) ?>">
                  <input type="radio" name="status" value="<?= e($s) ?>"<?= $statusSekarang === $s ? ' checked' : '' ?>>
                  <span class="status-option-body">
                    <span class="opt-title"><span class="opt-dot" aria-hidden="true"></span><?= e($s) ?></span>
                    <small><?= e($statusDesc[$s]) ?></small>
                  </span>
                </label>
                <?php endforeach; ?>
              </div>
              <button class="btn btn-primary" type="submit">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4.5 4.5L19 7"/></svg>
                Simpan Status
              </button>
              <p class="action-note">Perubahan status langsung tersimpan dan tampil di dashboard.</p>
            </form>
            <?php if ($statusSekarang === 'Diterima'): ?>
            <a class="btn btn-outline" style="width:100%;margin-top:12px" href="surat_lulus.php?id=<?= (int)$r['id'] ?>">Unduh Surat Lulus (PDF)</a>
            <?php else: ?>
            <p class="action-note">Surat lulus (PDF) tersedia setelah status disimpan sebagai Diterima.</p>
            <?php endif; ?>
          </section>

          <section class="detail-card" aria-labelledby="metaTitle" data-reveal style="--delay:200ms">
            <div class="card-heading">
              <span class="heading-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l2.5 1.5"/></svg>
              </span>
              <div><h2 id="metaTitle">Informasi pendaftaran</h2><p>Rincian waktu dan status data</p></div>
            </div>
            <div class="meta-list">
              <div class="meta-row"><span>Nomor pendaftaran</span><b><?= e($r['nomor_pendaftaran']) ?></b></div>
              <div class="meta-row"><span>Tanggal daftar</span><b><?= e(detail_tanggal($r['created_at'], true)) ?></b></div>
              <div class="meta-row"><span>Status saat ini</span><span class="badge <?= e(strtolower($statusSekarang)) ?>"><i aria-hidden="true"></i><?= e($statusSekarang) ?></span></div>
            </div>
          </section>
        </aside>
      </div>
    </main>
  </div>
</div>
</body>
</html>
