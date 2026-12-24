<?php
$daftarGejala = [
    'G01' => 'Kerontokan Bulu',
    'G02' => 'Rasa Gatal',
    'G03' => 'Benjolan Kecil',
    'G04' => 'Penebalan Kulit',
    'G05' => 'Kemerahan',
    'G06' => 'Kerak Kulit',
    'G07' => 'Kulit Bersisik',
];

function ambil($kunci) {
    $v = $_POST[$kunci] ?? '';
    return htmlspecialchars(is_string($v) && $v !== '' ? $v : '-');
}
$gejala = (array) ($_POST['gejala'] ?? []);
$tingkat = (array) ($_POST['tingkat'] ?? []);
$namaTingkat = ['1' => 'Sangat Rendah', '2' => 'Rendah', '3' => 'Sedang', '4' => 'Tinggi', '5' => 'Sangat Tinggi'];
$bulan = [1 => 'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
date_default_timezone_set('Asia/Jakarta');
$tanggal = date('j') . ' ' . $bulan[(int) date('n')] . ' ' . date('Y');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQVtLaLcu1bdvyhJ6u9RKvFH1JdUhaFOppWmcr6gYAUMWofdmwgUGY-Mxg&s=10">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="halaman-hasil">
    <header class="header-konsul">
        <div class="box-logo">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQVtLaLcu1bdvyhJ6u9RKvFH1JdUhaFOppWmcr6gYAUMWofdmwgUGY-Mxg&s=10" alt="logo website">
            <p>Anabul</p>
        </div>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="konsultasi.php">Konsultasi</a></li>
                <li><a href="hasil.php">Hasil</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <section class="card-hasil">
<?php if (!$gejala): ?>
            <p>Belum ada data konsultasi. <a href="konsultasi.php">Isi formulir konsultasi</a></p>
<?php else: ?>
            <div class="hasil-atas">
                <div>
                    <p class="hasil-label">Hasil Skrining Berdasarkan Input Konsultasi</p>
                    <h1>Ringkasan Analisis untuk <?= ambil('nama_kucing') ?></h1>
                    <p class="hasil-info"><?= ambil('umur_kucing') ?> tahun • <?= ambil('jk_kucing') ?> • Pemilik: <?= ambil('nama_pemilik') ?> • <?= $tanggal ?></p>
                </div>
                <a class="btn-ubah" href="konsultasi.php" onclick="if (history.length > 1) { history.back(); return false; }">✎ Ubah Jawaban Gejala</a>
            </div>
            <div class="hasil-gejala">
                <span>Gejala tercatat:</span>
<?php foreach ($gejala as $kode): if (is_string($kode) && isset($daftarGejala[$kode])): ?>
                <?php $t = $tingkat[$kode] ?? ''; $label = is_string($t) ? ($namaTingkat[$t] ?? 'belum dipilih') : 'belum dipilih'; ?>
                <span class="chip">✓ <?= $daftarGejala[$kode] ?>: <?= $label ?></span>
<?php endif; endforeach; ?>
            </div>
<?php endif; ?>
        </section>
    </main>
</body>
</html>
