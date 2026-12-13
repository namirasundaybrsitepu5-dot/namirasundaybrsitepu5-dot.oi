<?php
require __DIR__ . '/config.php'; require_student();
$stmt = $pdo->prepare('SELECT id, nomor_urut, nama, kelas, visi, misi, foto FROM candidates WHERE aktif=1 ORDER BY nomor_urut ASC');
$stmt->execute(); $candidates = $stmt->fetchAll();
$check = $pdo->prepare('SELECT id FROM votes WHERE student_id=?'); $check->execute([$_SESSION['student_id']]); $already = (bool)$check->fetch();
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if ($already) { $message = 'Akun ini sudah menggunakan hak pilih.'; }
    else {
        $candidateId = filter_input(INPUT_POST, 'candidate_id', FILTER_VALIDATE_INT);
        if (!$candidateId) $message = 'Pilih salah satu kandidat terlebih dahulu.';
        else {
            try {
                $pdo->beginTransaction();
                $valid = $pdo->prepare('SELECT id FROM candidates WHERE id=? AND aktif=1 FOR UPDATE');
                $valid->execute([$candidateId]);
                if (!$valid->fetch()) throw new RuntimeException('Kandidat tidak tersedia.');
                $insert = $pdo->prepare('INSERT INTO votes (student_id, candidate_id, created_at) VALUES (?, ?, NOW())');
                $insert->execute([$_SESSION['student_id'], $candidateId]);
                $pdo->commit();
                header('Location: vote.php?voted=1'); exit;
            } catch (Throwable $ex) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                $message = $ex instanceof PDOException ? 'Suara tidak dapat disimpan. Pastikan akun belum memilih.' : $ex->getMessage();
            }
        }
    }
}
if (isset($_GET['voted'])) $already = true;
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Bilik Suara • OSIS</title><link rel="stylesheet" href="assets/style.css"></head><body>
<header class="topbar"><a class="brand" href="vote.php"><img src="assets/img/logo-osis.jpg" alt="Logo OSIS" class="brand-logo"><img src="assets/img/logo-sekolah.jpg" alt="Logo SMKN SPP Asahan" class="brand-logo"><span>PEMILIHAN <b>OSIS</b><small>SMKN SPP ASAHAN</small></span></a><div class="user-chip"><?=e($_SESSION['student_name'])?> <span>• <?=e($_SESSION['student_class'])?></span> <a href="logout.php">Keluar</a></div></header>
<main class="container"><section class="welcome"><div><div class="eyebrow">SUARA SISWA, MASA DEPAN SEKOLAH</div><h1>Bilik Suara Digital</h1><p>Pilih calon Ketua dan Wakil Ketua OSIS yang menurutmu paling tepat.</p></div><div class="welcome-icon">✦</div></section>
<?php if ($message): ?><div class="alert"><?=e($message)?></div><?php endif; ?>
<?php if ($already): ?><section class="success-panel"><div class="success-icon">✓</div><h2>Terima kasih sudah berpartisipasi!</h2><p>Suaramu telah tercatat. Satu akun hanya dapat memilih satu kali.</p><a class="btn secondary" href="logout.php">Keluar dari akun</a></section>
<?php else: ?>
<div class="section-heading"><div><div class="eyebrow">KANDIDAT</div><h2>Kenali pilihanmu</h2></div><span class="muted"><?=count($candidates)?> kandidat tersedia</span></div>
<?php if (!$candidates): ?><div class="empty">Belum ada kandidat yang ditambahkan oleh panitia.</div><?php else: ?>
<form method="post" id="voteForm"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<div class="candidate-grid"><?php foreach ($candidates as $c): ?><label class="candidate-card"><input type="radio" name="candidate_id" value="<?=$c['id']?>" required><div class="candidate-top"><span class="number">NO. <?=e((string)$c['nomor_urut'])?></span><span class="choose">PILIH</span></div>
<?php if ($c['foto']): ?><img class="candidate-photo" src="<?=e($c['foto'])?>" alt="Foto <?=e($c['nama'])?>"><?php else: ?><div class="candidate-placeholder">OSIS</div><?php endif; ?>
<h3><?=e($c['nama'])?></h3><p class="candidate-class"><?=e($c['kelas'])?></p><div class="candidate-info"><b>Visi</b><p><?=nl2br(e($c['visi']))?></p><b>Misi</b><p><?=nl2br(e($c['misi']))?></p></div></label><?php endforeach; ?></div>
<div class="vote-action"><span>Periksa pilihanmu sebelum mengirim suara.</span><button class="btn primary" type="submit" onclick="return confirm('Kirim suara sekarang? Pilihan tidak dapat diubah setelah dikirim.')">Kirim suara saya →</button></div></form><?php endif; ?>
<?php endif; ?><footer class="footer">Gunakan hak pilih dengan bijak. <b>Jujur • Adil • Bertanggung jawab</b></footer></main></body></html>
