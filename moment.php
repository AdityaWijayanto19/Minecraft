<?php
require_once 'db.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our World - Grass Block Memories</title>
    <link rel="icon" type="image/png" href="favicon.png">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

       <script>
    // Skrip ini hanya akan menambahkan kelas ke <html>, yang sudah pasti ada
    (function() {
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
    <?php include("components/navbar.php")?>
    <main class="main-world">
        <div class="content-section">
            <a href="dashboard.php" class="btn-back"><img src="img/icon-back.png" alt="Back"> Kembali</a>
            <h3>Waktu yang Telah Kita Lalui Bersama</h3>
            <p class="anniversary-date">Sejak: 11 Juni 2024</p> 
            <div class="countdown-grid">
                <div class="time-box"><span id="years" class="time-value">0</span><span class="time-label">Tahun</span></div>
                <div class="time-box"><span id="months" class="time-value">0</span><span class="time-label">Bulan</span></div>
                <div class="time-box"><span id="days" class="time-value">0</span><span class="time-label">Hari</span></div>
                <div class="time-box"><span id="hours" class="time-value">0</span><span class="time-label">Jam</span></div>
                <div class="time-box"><span id="minutes" class="time-value">0</span><span class="time-label">Menit</span></div>
                <div class="time-box"><span id="seconds" class="time-value">0</span><span class="time-label">Detik</span></div>
            </div>
        </div>
    </main>
    <script src="js/script.js"></script>
</body>
</html>