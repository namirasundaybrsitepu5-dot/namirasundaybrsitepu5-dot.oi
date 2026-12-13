<?php
require __DIR__.'/config.php'; require_admin();
header('Content-Type: text/csv; charset=utf-8');header('Content-Disposition: attachment; filename="rekap-pemilihan-osis.csv"');
$out=fopen('php://output','w');fputcsv($out,['Nomor Urut','Nama Kandidat','Kelas','Jumlah Suara']);
$q=$pdo->query('SELECT c.nomor_urut,c.nama,c.kelas,COUNT(v.id) total FROM candidates c LEFT JOIN votes v ON v.candidate_id=c.id GROUP BY c.id ORDER BY c.nomor_urut');
while($r=$q->fetch())fputcsv($out,[$r['nomor_urut'],$r['nama'],$r['kelas'],$r['total']]);fclose($out);
