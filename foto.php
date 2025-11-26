<?php
require_once 'db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Grass Block Memories</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <script>
        // Skrip ini hanya akan menambahkan kelas ke <html>, yang sudah pasti ada
        (function () {
            const theme = localStorage.getItem('theme');
            if (theme === 'dark') {
                document.documentElement.classList.add('dark-mode');
            }
        })();
    </script>
</head>

<body class="dashboard-body fade-in">
    <!-- BINTANG-BINTANG -->
    <div id='stars1'></div>
    <div id='stars2'></div>
    <div id='stars3'></div>
    <?php include("components/navbar.php") ?>

    <main class="main-world">
        <!-- Di dalam foto.php -->
        <div class="content-section feature-container-full-height">
            <a href="dashboard.php" class="btn-back"><img src="img/icon-back.png" alt="Back"> Kembali</a>
            <!-- GANTI SELURUH BLOK feature-container DI foto.php -->
            <div class="feature-container">

                <!-- BARU: Pilihan Mode Foto -->
                <div id="mode-pilihan">
                    <h3>Pilih Mode Foto</h3>
                    <button id="mode-tunggal-btn" class="btn">Foto Tunggal</button>
                    <button id="mode-box-btn" class="btn btn-secondary">Foto Box (Segera)</button>
                </div>

                <!-- === GANTI SELURUH BLOK UPLOAD GALERI ANDA DENGAN INI === -->

                <!-- Garis Pemisah -->
                <p style="margin: 30px 0 10px; font-family: var(--mc-font); color: #ddd;">- ATAU -</p>

                <!-- Container Utama untuk Fitur Upload Galeri -->
                <div class="upload-from-gallery-container">
                    <form id="form-upload-galeri">
                        <!-- Input file asli yang benar-benar kita sembunyikan dengan CSS -->
                        <input type="file" id="file-upload-input" name="photo" accept="image/jpeg, image/png"
                            class="file-input-hidden">

                        <!-- Label ini berfungsi sebagai tombol yang dilihat pengguna -->
                        <label for="file-upload-input" class="btn btn-upload">
                            <i class="fas fa-image"></i> Pilih dari Galeri
                        </label>

                        <!-- KUNCI: Container untuk Pratinjau & Tombol Simpan (Awalnya tersembunyi) -->
                        <!-- Semua yang ada di dalam div ini TIDAK akan terlihat di awal -->
                        <div id="galeri-preview-container" class="hidden">
                            <img id="galeri-preview-img" src="#" alt="Pratinjau Upload">
                            <button type="submit" class="btn">Simpan Kenangan Ini</button>
                        </div>
                    </form>
                </div>
                <!-- === AKHIR DARI BLOK PENGGANTI === -->

                <!-- Area Kamera (BARU & LEBIH BAIK) -->
                <div id="kamera-container" class="hidden">
                    <div class="video-wrapper">
                        <video id="video-feed" autoplay playsinline></video>
                        <div id="countdown-overlay"></div>
                    </div>

                    <!-- KUNCI PERBAIKAN: Pembungkus untuk kontrol kamera -->
                    <div class="kamera-controls">
                        <button id="tutup-kamera-btn" class="btn btn-secondary">Batal</button>
                    </div>

                    <!-- Area Hasil Foto (BARU & LEBIH BAIK) -->
                    <div id="hasil-foto-container" class="hidden">
                        <h4>Hasil Foto Kita!</h4>

                        <!-- KUNCI: BINGKAI PEMANIS DARI HTML & CSS -->
                        <div class="preview-frame">
                            <!-- Hasil foto dari JS akan dimasukkan ke sini -->
                            <img id="hasil-preview-img" src="#" alt="Hasil Foto">
                        </div>

                        <form id="form-upload-kamera">
                            <input type="hidden" id="photo-type" name="photo_type" value="">
                            <button type="submit" class="btn">Simpan Kenangan Ini</button>
                        </form>
                    </div>
                </div>
    </main>
    <script src="js/script.js"></script>
</body>

</html>