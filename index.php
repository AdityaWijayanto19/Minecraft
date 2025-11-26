<?php
require_once 'db.php';
// Jika user sudah login, arahkan ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grass Block Memories</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>

<body>
    <div class="enderman-walker">
        <div class="enderman-sprite"></div>
        <div class="doggy-walk"></div>
    </div>
    <main class="main-world">
        <div class="container">
            <h1>Grass Block Memories</h1>
            <p class="description">Sebuah galeri kecil untuk menyimpan setiap blok kenangan dalam perjalanan kita.</p>
            <div class="quote-box">
                <p id="minecraft-quote"></p>
            </div>
            <a href="login.php" class="btn">Login & Masuk ke Dunia Kita</a>
        </div>
    </main>

    <!-- <script src="js/script.js"></script> -->
</body>

</html>