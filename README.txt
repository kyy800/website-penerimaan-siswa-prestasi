WEBSITE PENERIMAAN SISWA BERPRESTASI - PHP + MYSQL

FITUR
- Halaman publik responsif mobile-first dengan desain modern, animasi ringan, dan formulir pendaftaran.
- Data pendaftar tersimpan di database MySQL.
- Dashboard admin responsif dengan ringkasan jumlah pendaftar dan navigasi drawer di HP.
- Pencarian dan filter status.
- Detail data siswa dan perubahan status seleksi.
- Export seluruh data ke file .XLS yang dapat dibuka di Microsoft Excel.
- Validasi formulir, prepared statement PDO, password hashing untuk sesi admin, dan token CSRF.

SURAT KETERANGAN LULUS (PDF)
- Ubah status siswa menjadi Diterima, lalu klik "Unduh Surat Lulus (PDF)" di halaman detail,
  atau tombol "PDF" pada tabel dashboard.
- Tombol "PDF Surat Lulus (n siswa)" membuat satu file berisi semua siswa Diterima (1 halaman per siswa).
- Isi alamat, kota, nama kepala sekolah, dan NIP di file pengaturan_surat.php.
- Pustaka PDF (FPDF 1.9) sudah disertakan di folder lib/fpdf, tidak perlu Composer.

CARA INSTALASI DI XAMPP
1. Ekstrak folder website_penerimaan_siswa_berprestasi ke C:\xampp\htdocs\
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka http://localhost/phpmyadmin
4. Pilih tab Import, lalu impor file database.sql dari folder proyek.
5. Pastikan pengaturan database di config.php sesuai:
   host localhost, database db_penerimaan_prestasi, user root, password kosong (default XAMPP).
6. Buka http://localhost/website_penerimaan_siswa_berprestasi/

LOGIN ADMIN
Alamat: http://localhost/website_penerimaan_siswa_berprestasi/admin/login.php
Username: admin
Password: admin123

PENTING KEAMANAN
- Ganti username/password admin sebelum dipakai di lingkungan nyata.
- Contoh ini ditujukan untuk pembelajaran dan penggunaan lokal. Jangan unggah ke internet sebelum menambahkan pengelolaan akun admin yang aman, HTTPS, backup, dan kebijakan privasi.
- Export menggunakan format Excel-compatible .xls berbasis tabel HTML agar dapat digunakan tanpa Composer/library tambahan. File bisa dibuka dengan Microsoft Excel; jika muncul peringatan format, pilih Yes/Open.
- Untuk kebutuhan produksi, sebaiknya gunakan .xlsx melalui PhpSpreadsheet dan sistem akun admin tersimpan di database.

CARA MELIHAT DATA
Login admin > Dashboard Pendaftaran. Klik Detail untuk melihat data dan memperbarui status.
Klik Export Excel untuk mengunduh seluruh data pendaftar.

AKSES DARI HP (JARINGAN WI-FI YANG SAMA)
1. Pastikan PC dan HP terhubung ke jaringan Wi-Fi yang sama.
2. Cari alamat IPv4 PC dengan menjalankan perintah: ipconfig
   Contoh hasil: 192.168.1.10 (abaikan adaptor VirtualBox/VMware).
3. Buka di browser HP:
   http://<IP-PC>/website_penerimaan_siswa_berprestasi_php/website_penerimaan_siswa_berprestasi/
   Contoh: http://192.168.1.10/website_penerimaan_siswa_berprestasi_php/website_penerimaan_siswa_berprestasi/
4. Jika halaman belum terbuka, izinkan Apache (httpd.exe) pada Windows Firewall untuk jaringan tersebut.
Catatan: alamat IP dapat berubah saat PC tersambung ulang ke Wi-Fi. Formulir dan dashboard admin
sudah responsif sehingga nyaman digunakan di layar HP.
