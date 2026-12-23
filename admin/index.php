<?php
require_once '../config.php';
if (!admin_logged_in()) { header('Location: login.php'); exit; }

$search = trim((string)($_GET['q'] ?? ''));
$allowedStatuses = ['Menunggu', 'Diverifikasi', 'Diterima', 'Ditolak'];
$status = (string)($_GET['status'] ?? '');
if (!in_array($status, $allowedStatuses, true)) { $status = ''; }

$sql = "SELECT * FROM pendaftaran WHERE 1=1"; $params = [];
if ($search !== '') { $sql .= " AND (nama_lengkap LIKE ? OR nisn LIKE ? OR nomor_pendaftaran LIKE ?)"; $like = "%$search%"; array_push($params, $like, $like, $like); }
if ($status !== '') { $sql .= " AND status=?"; $params[] = $status; }
$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql); $stmt->execute($params); $rows = $stmt->fetchAll();

$stats = $pdo->query("SELECT COUNT(*) AS total,
    COALESCE(SUM(status='Menunggu'), 0) AS waiting,
    COALESCE(SUM(status='Diverifikasi'), 0) AS verified,
    COALESCE(SUM(status='Diterima'), 0) AS accepted,
    COALESCE(SUM(status='Ditolak'), 0) AS rejected
    FROM pendaftaran")->fetch();
$total = (int)$stats['total'];
$waiting = (int)$stats['waiting'];
$verified = (int)$stats['verified'];
$accepted = (int)$stats['accepted'];
$rejected = (int)$stats['rejected'];

$buildUrl = static function (string $statusValue) use ($search): string {
    $query = array_filter(['q' => $search, 'status' => $statusValue], static fn($v) => $v !== '');
    return 'index.php' . ($query ? '?' . http_build_query($query) : '');
};

$statusFilters = [
    ''             => ['label' => 'Semua', 'count' => $total],
    'Menunggu'     => ['label' => 'Menunggu', 'count' => $waiting],
    'Diverifikasi' => ['label' => 'Diverifikasi', 'count' => $verified],
    'Diterima'     => ['label' => 'Diterima', 'count' => $accepted],
    'Ditolak'      => ['label' => 'Ditolak', 'count' => $rejected],
];

if (!function_exists('admin_initials')) {
    function admin_initials(string $name): string {
        $parts = preg_split('/\s+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        if (!$parts) return '?';
        $first = function_exists('mb_substr') ? mb_substr($parts[0], 0, 1) : substr($parts[0], 0, 1);
        $last = count($parts) > 1 ? (function_exists('mb_substr') ? mb_substr($parts[count($parts) - 1], 0, 1) : substr($parts[count($parts) - 1], 0, 1)) : '';
        $initials = $first . $last;
        return function_exists('mb_strtoupper') ? mb_strtoupper($initials) : strtoupper($initials);
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#0a241c">
<script src="../assets/theme.js?v=<?= filemtime(__DIR__ . '/../assets/theme.js') ?>"></script>
<title>Dashboard Admin | SMA Prestasi</title>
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
      <a class="side-link side-active" href="index.php" aria-current="page">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.6"/><rect x="14" y="3" width="7" height="7" rx="1.6"/><rect x="3" y="14" width="7" height="7" rx="1.6"/><rect x="14" y="14" width="7" height="7" rx="1.6"/></svg>
        <span>Dashboard</span>
        <span class="side-count"><?= $total ?></span>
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
        <span class="topbar-page">Dashboard Pendaftaran</span>
      </div>
      <div class="topbar-actions">
        <button class="theme-toggle topbar-theme" type="button" data-theme-toggle aria-label="Aktifkan mode gelap" title="Aktifkan mode gelap" aria-pressed="false">
          <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
          <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
        </button>
        <a class="btn btn-outline btn-sm" href="../index.php" aria-label="Lihat website">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.5 3.8 5.5 3.8 9s-1.3 6.5-3.8 9c-2.5-2.5-3.8-5.5-3.8-9S9.5 5.5 12 3Z"/></svg>
          <span class="hide-sm">Lihat Website</span>
        </a>
        <a class="btn btn-primary btn-sm" href="export.php" aria-label="Export Excel">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5M4 21h16"/></svg>
          <span class="hide-sm">Export Excel</span>
        </a>
      </div>
    </header>

    <main class="admin-main" id="adminContent">
      <div class="page-heading" data-reveal>
        <div>
          <span class="eyebrow">Ringkasan Data</span>
          <h1>Dashboard Pendaftaran</h1>
          <p>Pantau dan kelola data calon siswa berprestasi yang masuk melalui formulir online.</p>
        </div>
        <span class="heading-chip"><i aria-hidden="true"></i> PPDB 2026/2027</span>
      </div>

      <div class="metric-grid" data-reveal style="--delay:80ms">
        <article class="metric-card metric-total">
          <div class="metric-top">
            <span class="metric-label">Total Pendaftar</span>
            <span class="metric-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9.5" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
          </div>
          <strong class="metric-value" data-count="<?= $total ?>"><?= $total ?></strong>
          <span class="metric-foot">Seluruh data pendaftar masuk</span>
        </article>

        <article class="metric-card">
          <div class="metric-top">
            <span class="metric-label">Menunggu Verifikasi</span>
            <span class="metric-icon amber" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
          </div>
          <strong class="metric-value" data-count="<?= $waiting ?>"><?= $waiting ?></strong>
          <span class="metric-foot">Perlu ditinjau tim sekolah</span>
        </article>

        <article class="metric-card">
          <div class="metric-top">
            <span class="metric-label">Diverifikasi</span>
            <span class="metric-icon blue" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 5 6v5c0 4.4 2.9 7.6 7 10 4.1-2.4 7-5.6 7-10V6l-7-3Z"/><path d="m9 12 2 2 4-4"/></svg></span>
          </div>
          <strong class="metric-value" data-count="<?= $verified ?>"><?= $verified ?></strong>
          <span class="metric-foot">Data telah diperiksa</span>
        </article>

        <article class="metric-card">
          <div class="metric-top">
            <span class="metric-label">Diterima</span>
            <span class="metric-icon green" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.7 2.7L16 9"/></svg></span>
          </div>
          <strong class="metric-value" data-count="<?= $accepted ?>"><?= $accepted ?></strong>
          <span class="metric-foot">Lolos seleksi penerimaan</span>
        </article>

        <article class="metric-card">
          <div class="metric-top">
            <span class="metric-label">Ditolak</span>
            <span class="metric-icon rose" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m9 9 6 6m0-6-6 6"/></svg></span>
          </div>
          <strong class="metric-value" data-count="<?= $rejected ?>"><?= $rejected ?></strong>
          <span class="metric-foot">Belum memenuhi kriteria</span>
        </article>
      </div>

      <section class="table-card" aria-labelledby="tableTitle" data-reveal style="--delay:150ms">
        <div class="table-card-head">
          <div class="table-title">
            <h2 id="tableTitle">Data calon siswa</h2>
            <p>Daftar pendaftar terbaru dari formulir online.</p>
          </div>
          <span class="count-pill"><?= count($rows) ?> pendaftar ditampilkan</span>
          <?php if ($accepted > 0): ?>
          <a class="btn btn-primary btn-sm" href="surat_lulus.php">PDF Surat Lulus (<?= $accepted ?> siswa)</a>
          <?php endif; ?>
        </div>

        <div class="quick-filters" role="navigation" aria-label="Filter status pendaftar">
          <?php foreach ($statusFilters as $key => $filter): ?>
            <a class="filter-chip<?= $status === (string)$key ? ' is-active' : '' ?>" href="<?= e($buildUrl((string)$key)) ?>"<?= $status === (string)$key ? ' aria-current="true"' : '' ?>>
              <?= e($filter['label']) ?> <b><?= (int)$filter['count'] ?></b>
            </a>
          <?php endforeach; ?>
        </div>

        <form class="filter-form" method="get" action="index.php" role="search">
          <div class="search-field">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.8-3.8"/></svg>
            <label class="sr-only" for="searchQuery">Cari pendaftar</label>
            <input id="searchQuery" name="q" type="search" value="<?= e($search) ?>" placeholder="Cari nama, NISN, nomor...">
          </div>
          <?php if ($status !== ''): ?><input type="hidden" name="status" value="<?= e($status) ?>"><?php endif; ?>
          <button class="btn btn-primary btn-sm" type="submit">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.8-3.8"/></svg>
            Cari
          </button>
          <?php if ($search !== '' || $status !== ''): ?>
            <a class="clear-link" href="index.php">Reset filter</a>
          <?php endif; ?>
        </form>

        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th scope="col">Pendaftar</th>
                <th scope="col">Asal Sekolah</th>
                <th scope="col">Prestasi</th>
                <th scope="col">Tingkat</th>
                <th scope="col">Status</th>
                <th scope="col">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!$rows): ?>
              <tr class="empty-row">
                <td colspan="6">
                  <div class="empty-state">
                    <span class="empty-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.8-3.8M8.5 11h5"/></svg></span>
                    <h3>Belum ada data yang sesuai</h3>
                    <p><?= ($search !== '' || $status !== '') ? 'Coba ubah kata kunci pencarian atau reset filter untuk melihat seluruh pendaftar.' : 'Data pendaftar yang dikirim melalui formulir online akan muncul di sini.' ?></p>
                    <?php if ($search !== '' || $status !== ''): ?><a class="btn btn-outline btn-sm" href="index.php">Reset filter</a><?php endif; ?>
                  </div>
                </td>
              </tr>
              <?php endif; ?>

              <?php foreach ($rows as $r): ?>
              <tr>
                <td class="cell-student">
                  <div class="student-cell">
                    <span class="avatar" aria-hidden="true"><?= e(admin_initials($r['nama_lengkap'])) ?></span>
                    <div>
                      <b><?= e($r['nama_lengkap']) ?></b>
                      <small><?= e($r['nomor_pendaftaran']) ?> &middot; NISN <?= e($r['nisn']) ?></small>
                    </div>
                  </div>
                </td>
                <td data-label="Asal Sekolah">
                  <div>
                    <span class="cell-main"><?= e($r['asal_sekolah']) ?></span>
                    <span class="cell-sub">Kelas <?= e($r['kelas_asal']) ?></span>
                  </div>
                </td>
                <td data-label="Prestasi">
                  <div>
                    <span class="cell-main"><?= e($r['nama_prestasi']) ?></span>
                    <span class="cell-sub"><?= e($r['jenis_prestasi']) ?> &middot; <?= e((string)$r['tahun_prestasi']) ?></span>
                  </div>
                </td>
                <td data-label="Tingkat"><span class="level-chip"><?= e($r['tingkat_prestasi']) ?></span></td>
                <td data-label="Status"><span class="badge <?= e(strtolower($r['status'])) ?>"><i aria-hidden="true"></i><?= e($r['status']) ?></span></td>
                <td class="cell-action" data-label="Aksi">
                  <?php if ($r['status'] === 'Diterima'): ?>
                  <a class="detail-btn" href="surat_lulus.php?id=<?= (int)$r['id'] ?>" aria-label="Unduh surat lulus <?= e($r['nama_lengkap']) ?>">PDF</a>
                  <?php endif; ?>
                  <a class="detail-btn" href="detail.php?id=<?= (int)$r['id'] ?>" aria-label="Lihat detail pendaftar <?= e($r['nama_lengkap']) ?>">
                    Detail
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-5-5 5 5-5 5"/></svg>
                  </a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <div class="table-foot">
          <span>Menampilkan <b><?= count($rows) ?></b> dari <b><?= $total ?></b> total pendaftar<?= ($search !== '' || $status !== '') ? ' (sesuai filter)' : '' ?>.</span>
          <?php if ($search !== '' || $status !== ''): ?><a href="index.php">Tampilkan semua data</a><?php endif; ?>
        </div>
      </section>
    </main>
  </div>
</div>
</body>
</html>
