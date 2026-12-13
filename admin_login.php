<?php
require __DIR__ . '/config.php';
if (!empty($_SESSION['admin_id'])) { header('Location: admin.php'); exit; }
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf(); $username=trim($_POST['username']??''); $password=$_POST['password']??'';
 $s=$pdo->prepare('SELECT id, username, password_hash FROM admins WHERE username=?'); $s->execute([$username]); $a=$s->fetch();
 if ($a && password_verify($password,$a['password_hash'])) { session_regenerate_id(true); $_SESSION['admin_id']=$a['id']; header('Location: admin.php'); exit; }
 $error='Username atau password salah.';
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin • OSIS</title><link rel="stylesheet" href="assets/style.css"></head><body class="auth-page"><div class="auth-wrap"><a class="brand" href="login.php"><img src="assets/img/logo-osis.jpg" alt="Logo OSIS" class="brand-logo"><img src="assets/img/logo-sekolah.jpg" alt="Logo SMKN SPP Asahan" class="brand-logo"><span>ADMIN <b>OSIS</b><small>SMKN SPP ASAHAN</small></span></a><div class="auth-card"><div class="eyebrow">PANEL PANITIA</div><h1>Login Admin</h1><p class="muted">Khusus panitia pemilihan OSIS.</p><?php if($error):?><div class="alert"><?=e($error)?></div><?php endif;?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Username</label><input name="username" required><label>Password</label><input type="password" name="password" required><button class="btn primary full">Masuk dashboard →</button></form></div></div></body></html>
