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
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Website Sedang Maintenance</title>
        
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap');
    :root{--mc-green:#5DB533;--mc-dark-green:#386C1D;--mc-brown:#593D28;--mc-dirt:#966C4A;--mc-text:#FFFFFF;--mc-sky-top:#78A7FF;--mc-sky-bottom:#C3D8FF;--mc-font:'Press Start 2P',cursive;--mc-glow:0 0 15px rgba(93,181,51,.8)}
    /* (potong gaya global seperlunya, sisakan yang dipakai di halaman ini) */
    body{background-image:linear-gradient(to bottom,var(--mc-sky-top),var(--mc-sky-bottom));color:var(--mc-text);font-family:Arial,Helvetica,sans-serif;margin:0;display:flex;flex-direction:column;min-height:100vh;align-items:center;justify-content:center;text-align:center}
    body::before { content: ''; position: fixed; bottom: 0; left: 0; width: 100%; height: 120px; background-image: url('img/bg-texture-grass.png'); background-repeat: repeat-x; background-size: auto 120px; z-index: -1; image-rendering: pixelated; border-top: 8px solid var(--mc-brown);}
    h1{font-family:var(--mc-font);font-size:1.6rem;color:var(--mc-dark-green);text-shadow:3px 3px #333;animation:pulseGlow 1.8s infinite ease-in-out;margin:0 0 20px}
    p{max-width:500px;margin:0 auto 30px;font-size:.9rem;line-height:1.6}
    a.btn{background:var(--mc-green);border:3px solid var(--mc-brown);box-shadow:inset -4px -4px 0 var(--mc-dark-green);color:#fff;padding:15px 30px;font-family:var(--mc-font);text-decoration:none;display:inline-block;transition:.15s}
    a.btn:hover{background:#6DE03C;transform:translateY(-2px)}
    @keyframes pulseGlow{0%,100%{text-shadow:3px 3px 0 #333,0 0 5px rgba(255,255,255,.2)}50%{text-shadow:3px 3px 0 #333,var(--mc-glow);color:#8CFF60}}
    </style>

</head>
<body>

    <!-- ========= KONTEN MAINTENANCE ========= -->
    <h1>UNDER MAINTENANCE</h1>
    <p>Hallo sayang.<br>
       AKu sedang memperbaiki Halaman ini.<br>
       Silakan kembali lagi nanti, ya!</p>

    <!-- Tombol refresh -->
    <a href="dashboard.php" class="btn">Coba Muat Ulang</a>
</body>
</html>
