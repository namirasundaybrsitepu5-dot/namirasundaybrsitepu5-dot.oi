PEMILIHAN OSIS SMKN SPP ASAHAN
================================

KEBUTUHAN
- XAMPP (Apache + MySQL)
- PHP 7.4+ (disarankan PHP 8+)
- Browser

CARA INSTALASI
1. Ekstrak folder pemilihan_osis_smkn_spp_asahan ke:
   C:\xampp\htdocs\
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka http://localhost/phpmyadmin
4. Pilih menu Import, lalu impor file database.sql.
5. Buka http://localhost/pemilihan_osis_smkn_spp_asahan/
6. Login admin di:
   http://localhost/pemilihan_osis_smkn_spp_asahan/admin_login.php

LOGIN ADMIN AWAL
Username: admin
Password: password
Catatan: segera ganti password admin di database dengan hash password baru.
Untuk membuat hash password baru, jalankan sementara file PHP yang berisi:
<?php echo password_hash('PASSWORD_BARU_ANDA', PASSWORD_DEFAULT); ?>
Salin hasilnya ke kolom admins.password_hash melalui phpMyAdmin.

MENDAFTARKAN SISWA
- Login admin > Kelola data siswa > tambahkan NIS, nama lengkap, dan kelas.
- Login siswa hanya berhasil jika ketiga data cocok dengan data terdaftar.
- NIS harus unik. Jangan bagikan daftar NIS kepada pihak yang tidak berwenang.

MENAMBAHKAN KANDIDAT
- Login admin > Kelola kandidat.
- Tambahkan nomor urut, nama pasangan calon Ketua & Wakil Ketua, kelas, visi, misi, dan URL foto opsional.
- Hapus/nonaktifkan contoh kandidat sebelum pemilihan resmi.

FITUR
- Login siswa menggunakan NIS + nama + kelas.
- Data siswa harus didaftarkan lebih dahulu oleh panitia.
- Satu akun hanya dapat memilih satu kali. Database memiliki UNIQUE constraint pada student_id
  dan penyimpanan suara memakai transaksi untuk mencegah suara ganda.
- Dashboard rekap suara dan ekspor CSV.
- Token CSRF, prepared statements, dan session regeneration.

PENTING UNTUK PEMILIHAN RESMI
Login dengan NIS, nama, dan kelas adalah verifikasi dasar, bukan autentikasi kuat:
orang yang mengetahui data siswa lain berpotensi mencoba masuk sebagai siswa tersebut.
Untuk pemilihan resmi, sebaiknya panitia membagikan PIN/kode rahasia unik sekali pakai
kepada setiap siswa, atau gunakan verifikasi tambahan yang dikelola sekolah.
Batasi akses admin, gunakan jaringan sekolah yang aman, backup database, dan tetapkan
aturan kapan hasil boleh ditampilkan. Aplikasi ini adalah template awal dan perlu diuji
oleh operator sekolah sebelum digunakan untuk pemilihan sebenarnya.

GANTI PASSWORD ADMIN
Gunakan password_hash() seperti petunjuk di atas, lalu perbarui hash pada tabel admins.
