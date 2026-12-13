<?php
require __DIR__ . '/config.php';
if (student_logged_in()) { header('Location: vote.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $nis = trim($_POST['nis'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');
    if ($nis === '' || $nama === '' || $kelas === '') {
        $error = 'Lengkapi NIS, nama, dan kelas terlebih dahulu.';
    } else {
        $stmt = $pdo->prepare('SELECT id, nis, nama, kelas FROM students WHERE nis = ? AND LOWER(nama) = LOWER(?) AND LOWER(kelas) = LOWER(?) AND aktif = 1');
        $stmt->execute([$nis, $nama, $kelas]);
        $student = $stmt->fetch();
        if ($student) {
            session_regenerate_id(true);
            $_SESSION['student_id'] = (int)$student['id'];
            $_SESSION['student_name'] = $student['nama'];
            $_SESSION['student_class'] = $student['kelas'];
            header('Location: vote.php'); exit;
        }
        $error = 'Data siswa tidak cocok atau akun belum didaftarkan. Hubungi panitia OSIS.';
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login Siswa • Pemilihan OSIS</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="auth-page"><div class="auth-wrap"><a class="brand" href="index.php"><img src="assets/img/logo-osis.jpg" alt="Logo OSIS" class="brand-logo"><img src="assets/img/logo-sekolah.jpg" alt="Logo SMKN SPP Asahan" class="brand-logo"><span>PEMILIHAN <b>OSIS</b><small>SMKN SPP ASAHAN</small></span></a>
<div class="auth-card"><div class="eyebrow">E-VOTING • PEMILIHAN KETUA OSIS</div><h1>Selamat datang!</h1><p class="muted">Masuk menggunakan data siswa yang telah didaftarkan oleh panitia.</p>
<?php if ($error): ?><div class="alert"><?=e($error)?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<label>NIS</label><input name="nis" placeholder="Masukkan NIS" autocomplete="username" required>
<label>Nama lengkap</label><input name="nama" placeholder="Sesuai data sekolah" required>
<label>Kelas</label><input name="kelas" placeholder="Contoh: XII RPL B" required>
<button class="btn primary full">Masuk ke bilik suara <span>→</span></button></form>
<div class="secure-note">🔒 Satu akun siswa hanya dapat memberikan satu suara.</div></div><p class="copyright">© <?=date('Y')?> Panitia Pemilihan OSIS SMKN SPP Asahan</p></div></body></html>
