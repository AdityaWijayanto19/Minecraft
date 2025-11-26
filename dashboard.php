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

    <?php include("components/navbar.php") ?>

    <main class="main-world">

        <!-- Menu Ikon Utama yang mengarah ke halaman berbeda -->
        <div id="icon-menu" class="icon-menu-container">
            <a href="foto.php" class="icon-item">
                <div class="icon-wrapper">
                    <img src="img/icon-kamera.png" alt="Journey">
                    <span class="icon-label">Journey</span>
                </div>
            </a>
            <a href="gallery.php" class="icon-item">
                <div class="icon-wrapper">
                    <img src="img/icon-chest.png" alt="Gallery">
                    <span class="icon-label">Gallery</span>
                </div>
            </a>
            <a href="moment.php" class="icon-item">
                <div class="icon-wrapper">
                    <img src="img/icon-jam.png" alt="Moment">
                    <span class="icon-label">Our Moment</span>
                </div>
            </a>
            <a href="playlist.php" class="icon-item">
                <div class="icon-wrapper">
                    <img src="img/icon-musik.png" alt="Playlist">
                    <span class="icon-label">Our Song</span>
                </div>
            </a>
        </div>


    </main>

    <script src="js/script.js"></script>
</body>

</html>