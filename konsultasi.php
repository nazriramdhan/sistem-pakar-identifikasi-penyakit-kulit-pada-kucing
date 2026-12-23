<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konsultasi</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQVtLaLcu1bdvyhJ6u9RKvFH1JdUhaFOppWmcr6gYAUMWofdmwgUGY-Mxg&s=10">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="assets/css/js/script.js" defer></script>
</head>

<body>
    <div class="background-konsultasi">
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
            <section class="box-konsultasi">
                <div class="text-konsultasi">
                    <h1>Formulir Konsultasi</h1>
                    <p>Lengkapi data diri dan data kucing anda lalu pilih gejala penyakit pada kucing mu</p>
                </div>
                <form class="layout" id="form-konsultasi" action="hasil.php" method="post">
                    <div class="container-input">
                        <div class="data-diri">
                            <h2 class="judul-data">1. Data Pemilik Kucing</h2>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="nama-pemilik">Nama</label>
                                    <input type="text" id="nama-pemilik" name="nama_pemilik" placeholder="Nama Anda" required>
                                </div>
                                <div class="form-group">
                                    <label for="umur-pemilik">Umur</label>
                                    <input type="number" id="umur-pemilik" name="umur_pemilik" placeholder="Umur" min="0">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Jenis Kelamin</label>
                                <div class="gender-option">
                                    <label><input type="radio" name="jk_pemilik" value="Laki-laki"> Laki-laki</label>
                                    <label><input type="radio" name="jk_pemilik" value="Perempuan"> Perempuan</label>
                                </div>
                            </div>
                        </div>
                        <div class="data-kucing">
                            <h2 class="judul-data">2. Data Kucing</h2>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="nama-kucing">Nama</label>
                                    <input type="text" id="nama-kucing" name="nama_kucing" placeholder="Nama Kucing" required>
                                </div>
                                <div class="form-group">
                                    <label for="umur-kucing">Umur</label>
                                    <input type="number" id="umur-kucing" name="umur_kucing" placeholder="Umur kucing" min="0" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Jenis Kelamin</label>
                                <div class="gender-option">
                                    <label><input type="radio" name="jk_kucing" value="Laki-laki"> Laki-laki</label>
                                    <label><input type="radio" name="jk_kucing" value="Perempuan"> Perempuan</label>
                                </div>
                            </div>
                        </div>
                        <div class="box-gejala">
                            <h2 class="judul-data">3. Daftar Gejala</h2>
                            <p class="teks-gejala">Pilih gejala yang ada</p>
                            <div class="gejala">
                                <label><input type="checkbox" name="gejala[]" value="G01" data-nama="Kerontokan-Bulu"> Kerontokan bulu (Alopecia)</label>
                                <div class="tingkat">
                                    <p>Tingkat keparahan:</p>
                                    <label><input type="radio" name="tingkat[G01]" value="1"> Sangat Rendah</label>
                                    <label><input type="radio" name="tingkat[G01]" value="2"> Rendah</label>
                                    <label><input type="radio" name="tingkat[G01]" value="3"> Sedang</label>
                                    <label><input type="radio" name="tingkat[G01]" value="4"> Tinggi</label>
                                    <label><input type="radio" name="tingkat[G01]" value="4"> Sangat Tinggi</label>
                                </div>
                            </div>
                            <div class="gejala">
                                <label><input type="checkbox" name="gejala[]" value="G02" data-nama="Rasa-Gatal"> Rasa Gatal (Pruritus)</label>
                                <div class="tingkat">
                                    <p>Tingkat keparahan:</p>
                                    <label><input type="radio" name="tingkat[G02]" value="1"> Sangat Rendah</label>
                                    <label><input type="radio" name="tingkat[G02]" value="2"> Rendah</label>
                                    <label><input type="radio" name="tingkat[G02]" value="3"> Sedang</label>
                                    <label><input type="radio" name="tingkat[G02]" value="4"> Tinggi</label>
                                    <label><input type="radio" name="tingkat[G02]" value="4"> Sangat Tinggi</label>
                                </div>
                            </div>
                            <div class="gejala">
                                <label><input type="checkbox" name="gejala[]" value="G03" data-nama="Benjolan-Kecil"> Benjolan Kecil (Papula)</label>
                                <div class="tingkat">
                                    <p>Tingkat keparahan:</p>
                                    <label><input type="radio" name="tingkat[G03]" value="1"> Sangat Rendah</label>
                                    <label><input type="radio" name="tingkat[G03]" value="2"> Rendah</label>
                                    <label><input type="radio" name="tingkat[G03]" value="3"> Sedang</label>
                                    <label><input type="radio" name="tingkat[G03]" value="4"> Tinggi</label>
                                    <label><input type="radio" name="tingkat[G03]" value="4"> Sangat Tinggi</label>
                                </div>
                            </div>
                            <div class="gejala">
                                <label><input type="checkbox" name="gejala[]" value="G04" data-nama="Penebalan-Kulit"> Penebalan Kulit (Hiperkeratosis)</label>
                                <div class="tingkat">
                                    <p>Tingkat keparahan:</p>
                                    <label><input type="radio" name="tingkat[G04]" value="1"> Sangat Rendah</label>
                                    <label><input type="radio" name="tingkat[G04]" value="2"> Rendah</label>
                                    <label><input type="radio" name="tingkat[G04]" value="3"> Sedang</label>
                                    <label><input type="radio" name="tingkat[G04]" value="4"> Tinggi</label>
                                    <label><input type="radio" name="tingkat[G04]" value="4"> Sangat Tinggi</label>
                                </div>
                            </div>
                            <div class="gejala">
                                <label><input type="checkbox" name="gejala[]" value="G05" data-nama="Kemerahan"> Kemerahan (Eritema)</label>
                                <div class="tingkat">
                                    <p>Tingkat keparahan:</p>
                                    <label><input type="radio" name="tingkat[G05]" value="1"> Sangat Rendah</label>
                                    <label><input type="radio" name="tingkat[G05]" value="2"> Rendah</label>
                                    <label><input type="radio" name="tingkat[G05]" value="3"> Sedang</label>
                                    <label><input type="radio" name="tingkat[G05]" value="4"> Tinggi</label>
                                    <label><input type="radio" name="tingkat[G05]" value="4"> Sangat Tinggi</label>
                                </div>
                            </div>
                            <div class="gejala">
                                <label><input type="checkbox" name="gejala[]" value="G06" data-nama="Kerak-Kulit"> Kerak Kulit (Kusta)</label>
                                <div class="tingkat">
                                    <p>Tingkat keparahan:</p>
                                    <label><input type="radio" name="tingkat[G06]" value="1"> Sangat Rendah</label>
                                    <label><input type="radio" name="tingkat[G06]" value="2"> Rendah</label>
                                    <label><input type="radio" name="tingkat[G06]" value="3"> Sedang</label>
                                    <label><input type="radio" name="tingkat[G06]" value="4"> Tinggi</label>
                                    <label><input type="radio" name="tingkat[G06]" value="4"> Sangat Tinggi</label>
                                </div>
                            </div>
                            <div class="gejala">
                                <label><input type="checkbox" name="gejala[]" value="G07" data-nama="Kulit-Bersisik"> Kulit Bersisik (Scale)</label>
                                <div class="tingkat">
                                    <p>Tingkat keparahan:</p>
                                    <label><input type="radio" name="tingkat[G07]" value="1"> Sangat Rendah</label>
                                    <label><input type="radio" name="tingkat[G07]" value="2"> Rendah</label>
                                    <label><input type="radio" name="tingkat[G07]" value="3"> Sedang</label>
                                    <label><input type="radio" name="tingkat[G07]" value="4"> Tinggi</label>
                                    <label><input type="radio" name="tingkat[G07]" value="4"> Sangat Tinggi</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <aside class="card-ringkasan">
                        <h4 class="judul-card">Data &amp; Identifikasi</h4>
                        <p>Terbarui otomatis sesuai input anda</p>
                        <h6>Pemilik</h6>
                        <p id="ringkasan-pemilik">-</p>
                        <h6>Data Kucing</h6>
                        <p id="ringkasan-kucing">-</p>
                        <h6>Gejala</h6>
                        <ul id="ringkasan-gejala"></ul>
                        <button type="submit" class="btn-hasil">Lihat hasil</button>
                    </aside>
                </form>
            </section>
        </main>
    </div>
</body>

</html>