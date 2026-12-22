
CREATE DATABASE IF NOT EXISTS db_penerimaan_prestasi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_penerimaan_prestasi;

CREATE TABLE IF NOT EXISTS pendaftaran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nomor_pendaftaran VARCHAR(30) NOT NULL UNIQUE,
  nama_lengkap VARCHAR(120) NOT NULL,
  nisn VARCHAR(20) NOT NULL,
  tempat_lahir VARCHAR(80) NOT NULL,
  tanggal_lahir DATE NOT NULL,
  jenis_kelamin ENUM('Laki-laki','Perempuan') NOT NULL,
  alamat TEXT NOT NULL,
  asal_sekolah VARCHAR(150) NOT NULL,
  kelas_asal VARCHAR(30) NOT NULL,
  nama_ortu VARCHAR(120) NOT NULL,
  no_hp VARCHAR(25) NOT NULL,
  email VARCHAR(120) DEFAULT NULL,
  jenis_prestasi VARCHAR(100) NOT NULL,
  nama_prestasi VARCHAR(180) NOT NULL,
  tingkat_prestasi ENUM('Sekolah','Kecamatan','Kabupaten/Kota','Provinsi','Nasional','Internasional') NOT NULL,
  tahun_prestasi YEAR NOT NULL,
  deskripsi_prestasi TEXT DEFAULT NULL,
  status ENUM('Menunggu','Diverifikasi','Diterima','Ditolak') NOT NULL DEFAULT 'Menunggu',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
