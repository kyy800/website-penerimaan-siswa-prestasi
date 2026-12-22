<?php
require_once '../config.php';
if (!admin_logged_in()) { header('Location: login.php'); exit; }
require_once '../lib/fpdf/fpdf.php';
$set = require '../pengaturan_surat.php';
date_default_timezone_set($set['zona_waktu']);

// ?id=5 untuk satu siswa, tanpa id untuk semua siswa berstatus Diterima.
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM pendaftaran WHERE id=? AND status='Diterima'");
    $stmt->execute([(int)$_GET['id']]);
} else {
    $stmt = $pdo->query("SELECT * FROM pendaftaran WHERE status='Diterima' ORDER BY nama_lengkap");
}
$daftar = $stmt->fetchAll();
if (!$daftar) {
    http_response_code(404);
    exit('Surat hanya dapat dibuat untuk siswa berstatus Diterima (lulus).');
}

// Font bawaan FPDF memakai Windows-1252, sedangkan database memakai UTF-8.
function teks($nilai): string {
    $hasil = @iconv('UTF-8', 'windows-1252//TRANSLIT', (string)$nilai);
    return $hasil === false ? preg_replace('/[^\x20-\x7E]/', '?', (string)$nilai) : $hasil;
}
function tanggal_id(string $tanggal): string {
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $ts = strtotime($tanggal);
    return $ts ? date('j', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts) : '-';
}
function nomor_surat(array $r, array $set): string {
    $romawi = [1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
    return sprintf('%04d/SKL-PPDB/%s/%s/%s', $r['id'], $set['kode_surat'], $romawi[(int)date('n')], date('Y'));
}
function baris_data(FPDF $pdf, string $label, string $nilai): void {
    $pdf->SetX(32);
    $pdf->SetFont('Times', '', 12);
    $pdf->Cell(46, 6.5, teks($label));
    $pdf->Cell(4, 6.5, ':');
    $pdf->MultiCell(96, 6.5, teks($nilai), 0, 'L');
}
function paragraf(FPDF $pdf, string $isi): void {
    $pdf->SetFont('Times', '', 12);
    $pdf->MultiCell(0, 6.2, teks($isi), 0, 'J');
}
function buat_surat(FPDF $pdf, array $r, array $set): void {
    $pdf->AddPage();

    // Kop surat
    $pdf->SetTextColor(12, 42, 33);
    $pdf->SetFont('Times', 'B', 20);
    $pdf->Cell(0, 9, teks($set['nama_sekolah']), 0, 1, 'C');
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont('Times', '', 11);
    $pdf->Cell(0, 5.5, teks('Panitia Penerimaan Siswa Berprestasi Tahun Ajaran ' . $set['tahun_ajaran']), 0, 1, 'C');
    foreach ([$set['alamat'], $set['kontak']] as $info) {
        if ($info !== '') $pdf->Cell(0, 5.5, teks($info), 0, 1, 'C');
    }
    $y = $pdf->GetY() + 3;
    $pdf->SetDrawColor(12, 42, 33);
    $pdf->SetLineWidth(1);   $pdf->Line(25, $y, 185, $y);
    $pdf->SetLineWidth(0.3); $pdf->Line(25, $y + 1.4, 185, $y + 1.4);

    // Judul dan nomor
    $pdf->SetY($y + 9);
    $pdf->SetFont('Times', 'BU', 14);
    $pdf->Cell(0, 7, 'SURAT KETERANGAN LULUS SELEKSI', 0, 1, 'C');
    $pdf->SetFont('Times', '', 12);
    $pdf->Cell(0, 6, teks('Nomor: ' . nomor_surat($r, $set)), 0, 1, 'C');
    $pdf->Ln(5);

    paragraf($pdf, 'Berdasarkan hasil seleksi Penerimaan Siswa Berprestasi ' . $set['nama_sekolah']
        . ' Tahun Ajaran ' . $set['tahun_ajaran'] . ', Panitia Penerimaan dengan ini menerangkan bahwa:');
    $pdf->Ln(3);
    baris_data($pdf, 'Nama Lengkap', $r['nama_lengkap']);
    baris_data($pdf, 'Nomor Pendaftaran', $r['nomor_pendaftaran']);
    baris_data($pdf, 'NISN', $r['nisn']);
    baris_data($pdf, 'Tempat, Tanggal Lahir', $r['tempat_lahir'] . ', ' . tanggal_id($r['tanggal_lahir']));
    baris_data($pdf, 'Jenis Kelamin', $r['jenis_kelamin']);
    baris_data($pdf, 'Asal Sekolah', $r['asal_sekolah']);
    baris_data($pdf, 'Prestasi', $r['nama_prestasi'] . ' (Tingkat ' . $r['tingkat_prestasi'] . ', ' . $r['tahun_prestasi'] . ')');
    $pdf->Ln(4);

    paragraf($pdf, 'dinyatakan:');
    $pdf->Ln(2);
    $pdf->SetFillColor(236, 244, 238);
    $pdf->SetTextColor(12, 42, 33);
    $pdf->SetFont('Times', 'B', 18);
    $pdf->Cell(0, 12, 'LULUS', 1, 1, 'C', true);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->Ln(4);

    paragraf($pdf, 'sebagai calon siswa ' . $set['nama_sekolah'] . ' melalui jalur prestasi. Kami mengucapkan selamat atas keberhasilan tersebut. Yang bersangkutan diharapkan melakukan daftar ulang sesuai jadwal dan ketentuan yang ditetapkan oleh sekolah.');
    $pdf->Ln(2);
    paragraf($pdf, 'Demikian surat keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.');

    // Tanda tangan
    $pdf->Ln(8);
    $kota = $set['kota'] !== '' ? $set['kota'] . ', ' : '';
    foreach ([$kota . tanggal_id(date('Y-m-d')), $set['jabatan'] . ','] as $baris) {
        $pdf->SetX(115);
        $pdf->Cell(70, 6, teks($baris), 0, 1);
    }
    $pdf->Ln(22);
    $pdf->SetX(115);
    $pdf->SetFont('Times', 'B', 12);
    $nama = $set['nama_pejabat'] !== '' ? $set['nama_pejabat'] : '(.............................................)';
    $pdf->MultiCell(70, 6, teks($nama));
    if ($set['nip'] !== '') {
        $pdf->SetX(115);
        $pdf->SetFont('Times', '', 12);
        $pdf->Cell(70, 6, teks('NIP. ' . $set['nip']), 0, 1);
    }
}

$pdf = new FPDF('P', 'mm', 'A4');
$pdf->SetMargins(25, 18, 25);
$pdf->SetAutoPageBreak(true, 15);
$pdf->SetTitle('Surat Keterangan Lulus', true);
foreach ($daftar as $r) buat_surat($pdf, $r, $set);

$berkas = count($daftar) === 1 && isset($_GET['id'])
    ? 'surat_lulus_' . preg_replace('/[^A-Za-z0-9-]/', '_', $daftar[0]['nomor_pendaftaran']) . '.pdf'
    : 'surat_lulus_semua_' . date('Ymd') . '.pdf';
$pdf->Output('D', $berkas);
