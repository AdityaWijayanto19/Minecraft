<?php
require_once 'db.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Song - Grass Block Memories</title>
    <link rel="icon" type="image/png" href="favicon.png">
    <link rel="stylesheet" href="css/style.css"> 
    <link rel="stylesheet" href="css/playlist.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script>
        (function() {
            if (localStorage.getItem('theme') === 'dark') {
                document.documentElement.classList.add('dark-mode');
            }
        })();
    </script>
</head>
<body class="player-page-body fade-in">
    <div id='stars1'></div><div id='stars2'></div><div id='stars3'></div>
    <?php include("components/navbar.php")?>    
    <main class="main-world"> 
        
        <a href="dashboard.php" class="btn-back-music"><img src="img/icon-back.png" alt="Back"> Kembali</a>
        
        <!-- Tambahkan elemen audio yang akan dikontrol oleh JS -->
        <audio id="audio-player" preload="metadata"></audio>
        
        <!-- REPLIKA UI SPOTIFY -->
        <div class="music-player">
            <div class="player-header">
                <a class="player-back-btn"><i class="fas fa-chevron-down"></i></a>
                <div class="playing-from"><span>Grass Block Memories</span></div>
                <button class="player-queue-btn"><i class="fas fa-bars"></i></button>
            </div>

            <div class="player-album-art">
                <!-- Tambahkan id="album-art" -->
                <img id="album-art" src="img/favsong.jpg" alt="Album Art">
            </div>
            <div class="player-track-info">
                <div class="track-details">
                    <!-- Tambahkan id="song-title" dan "song-artist" -->
                    <h4 id="song-title">Ordinary Confession</h4> 
                    <p id="song-artist">Lee Mujin</p>
                </div>
                <div class="track-actions">
                    <button class="action-btn"><i class="fas fa-plus"></i></button>
                    <button class="action-btn"><i class="fas fa-ellipsis-h"></i></button>
                </div>
            </div>
            <div class="player-progress">
                <!-- Tambahkan id="progress-container" -->
                <div class="progress-bar-wrapper" id="progress-container">
                    <!-- Tambahkan id="progress-bar" -->
                    <div id="progress-bar" class="progress-bar-fill" style="width: 0%;"></div>
                    <!-- <div class="progress-bar-handle" style="left: 0%;"></div> -->
                </div>
                <div class="time-stamps">
                    <!-- Tambahkan id="current-time" dan "duration" -->
                    <span id="current-time">0:00</span>
                    <span id="duration">0:00</span>
                </div>
            </div>
            <div class="player-controls">
                <button class="control-btn"><i class="fas fa-random"></i></button>
                <!-- Tambahkan id="prev-btn" -->
                <button id="prev-btn" class="control-btn"><i class="fas fa-step-backward"></i></button>
                <!-- Tambahkan id="play-btn" -->
                <button id="play-btn" class="control-btn play-pause-btn"><i class="fas fa-play"></i></button>
                <!-- Tambahkan id="next-btn" -->
                <button id="next-btn" class="control-btn"><i class="fas fa-step-forward"></i></button>
                <button class="control-btn active"><i class="fas fa-sync-alt"></i></button>
            </div>
            <div class="player-footer">
                <i class="fas fa-desktop"></i><span>DEVICES AVAILABLE</span>
            </div>
        </div>
    </main>
    <script src="js/script.js"></script>
</body>
</html>