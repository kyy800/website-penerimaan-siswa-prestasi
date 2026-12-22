<?php
require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
verify_csrf();
$required = ['nama_lengkap','nisn','tempat_lahir','tanggal_lahir','jenis_kelamin','alamat','asal_sekolah','kelas_asal','nama_ortu','no_hp','jenis_prestasi','nama_prestasi','tingkat_prestasi','tahun_prestasi'];
foreach ($required as $field) {
    if (trim($_POST[$field] ?? '') === '') {
        header('Location: index.php?error='.urlencode('Mohon lengkapi semua kolom wajib.').'#daftar'); exit;
    }
}
$year = (int)$_POST['tahun_prestasi'];
if ($year < 2000 || $year > (int)date('Y')) {
    header('Location: index.php?error='.urlencode('Tahun prestasi tidak valid.').'#daftar'); exit;
}
$nomor = 'PSB-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
$sql = "INSERT INTO pendaftaran
(nomor_pendaftaran,nama_lengkap,nisn,tempat_lahir,tanggal_lahir,jenis_kelamin,alamat,asal_sekolah,kelas_asal,nama_ortu,no_hp,email,jenis_prestasi,nama_prestasi,tingkat_prestasi,tahun_prestasi,deskripsi_prestasi)
VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $nomor, trim($_POST['nama_lengkap']), trim($_POST['nisn']), trim($_POST['tempat_lahir']),
        $_POST['tanggal_lahir'], $_POST['jenis_kelamin'], trim($_POST['alamat']), trim($_POST['asal_sekolah']),
        trim($_POST['kelas_asal']), trim($_POST['nama_ortu']), trim($_POST['no_hp']),
        trim($_POST['email'] ?? '') ?: null, $_POST['jenis_prestasi'], trim($_POST['nama_prestasi']),
        $_POST['tingkat_prestasi'], $year, trim($_POST['deskripsi_prestasi'] ?? '')
    ]);
    header('Location: index.php?success='.urlencode($nomor).'#daftar'); exit;
} catch (PDOException $e) {
    $msg = $e->getCode() === '23000' ? 'NISN tersebut sudah pernah didaftarkan.' : 'Pendaftaran belum berhasil. Silakan coba kembali.';
    header('Location: index.php?error='.urlencode($msg).'#daftar'); exit;
}
