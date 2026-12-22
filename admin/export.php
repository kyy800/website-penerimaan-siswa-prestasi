<?php
require_once '../config.php';
if (!admin_logged_in()) { header('Location: login.php'); exit; }
$rows=$pdo->query("SELECT nomor_pendaftaran,nama_lengkap,nisn,tempat_lahir,tanggal_lahir,jenis_kelamin,alamat,asal_sekolah,kelas_asal,nama_ortu,no_hp,email,jenis_prestasi,nama_prestasi,tingkat_prestasi,tahun_prestasi,deskripsi_prestasi,status,created_at FROM pendaftaran ORDER BY created_at DESC")->fetchAll();
header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename="data_pendaftar_'.date('Ymd_His').'.xls"');
header('Cache-Control: max-age=0');
echo "\xEF\xBB\xBF";
?>
<table border="1"><thead><tr><?php foreach(['Nomor Pendaftaran','Nama Lengkap','NISN','Tempat Lahir','Tanggal Lahir','Jenis Kelamin','Alamat','Asal Sekolah','Kelas Asal','Orang Tua/Wali','No. HP','Email','Bidang Prestasi','Nama Prestasi','Tingkat','Tahun','Keterangan Prestasi','Status','Tanggal Daftar'] as $h):?><th><?=htmlspecialchars($h,ENT_QUOTES,'UTF-8')?></th><?php endforeach;?></tr></thead><tbody>
<?php foreach($rows as $row):?><tr><?php foreach($row as $value):?><td><?=htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8')?></td><?php endforeach;?></tr><?php endforeach;?>
</tbody></table>
