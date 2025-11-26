<?php
require_once 'db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare("SELECT filename FROM photos_tunggal WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$photos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Kenangan - Grass Block Memories</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

      <script>
    // Skrip ini hanya akan menambahkan kelas ke <html>, yang sudah pasti ada
    (function() {
        const theme = localStorage.getItem('theme');
        if (theme === 'dark') {
            document.documentElement.classList.add('dark-mode');
        }
    })();
</script>

    <!-- CSS FINAL DENGAN TEKNIK NESTING YANG BENAR -->
    <style>
        .photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 30px;
            padding: 20px 0;
        }

        /* KUNCI #1: INI ADALAH DIV YANG MENJADI BINGKAI */
        .photo-frame {
            /* Membuatnya selalu persegi 1:1, ini lebih modern */
            aspect-ratio: 1 / 1;
            position: relative;

            /* Menerapkan gambar bingkai sebagai border */
            border-style: solid;
            border-width: 16px;
            /* KETEBALAN BINGKAI, bisa diubah ke 12px jika mau lebih tipis */
            border-image-source: url('img/bingkai-mc.png');
            border-image-slice: 25;
            border-image-repeat: stretch;
            image-rendering: pixelated;

            /* Efek & Animasi */
            box-shadow: 4px 4px 0px #2E2E2E;
            transition: all 0.2s ease-out;
            animation: icon-pop-in 0.5s ease-out forwards;
            opacity: 0;
            transform: translateY(15px);
        }

        /* KUNCI #2: INI ADALAH FOTO DI DALAM BINGKAI */
        .photo-frame img {
            display: block;
            /* Ukuran foto 100% dari ruang di DALAM border */
            width: 100%;
            height: 100%;
            /* Membuat foto mengisi ruang tanpa gepeng */
            object-fit: cover;

            /* Efek bingkai dalam (inner bezel) khas Minecraft */
            box-shadow: inset 0 0 0 3px rgba(0, 0, 0, 0.4);
        }

        .photo-frame:hover {
            transform: translateY(-8px) rotate(1deg);
            box-shadow: 10px 10px 0px #1a1a1a;
        }

        /* Tambahkan ini di dalam blok <style> yang sudah ada */

        /* Wadah utama untuk pesan saat galeri kosong */
        .empty-gallery-message {
            /* Membuatnya menempati seluruh lebar grid */
            grid-column: 1 / -1;

            /* Tampilan seperti panel GUI */
            background-color: rgba(0, 0, 0, 0.4);
            border: 2px solid var(--mc-dirt);
            border-radius: 5px;
            padding: 40px 20px;

            /* Layout untuk memusatkan konten */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        /* Ikon kamera di atas teks */
        .empty-gallery-message .fa-camera-retro {
            font-size: 3.5em;
            /* Ukuran ikon diperbesar */
            color: var(--mc-dark-green);
            margin-bottom: 25px;
            /* Jarak antara ikon dan teks */
            text-shadow: 2px 2px #222;
        }

        /* Teks pesan */
        .empty-gallery-message p {
            font-family: var(--mc-font);
            color: #ccc;
            font-size: 0.9em;
            line-height: 1.6;
            margin: 0;
        }

        /* Link di dalam pesan */
        .empty-gallery-message a {
            color: var(--mc-green);
            /* Warna hijau khas tema */
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .empty-gallery-message a:hover {
            color: #FFFFFF;
            /* Menjadi putih saat disentuh */
            text-decoration: underline;
        }

        /* Animasi delay */
        <?php for ($i = 0; $i < count($photos); $i++): ?>
            .photo-frame:nth-child(<?php echo $i + 1; ?>) {
                animation-delay:
                    <?php echo $i * 0.1; ?>
                    s;
            }

        <?php endfor; ?>

        @media (max-width: 768px) {
            .photo-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }
        }
    </style>
</head>

<body class="dashboard-body fade-in">
        <!-- BINTANG-BINTANG -->
    <div id='stars1'></div>
    <div id='stars2'></div>
    <div id='stars3'></div>
    <?php include("components/navbar.php") ?>
    <main class="main-world">
        <div class="content-section feature-container-full-height">
            <a href="gallery.php" class="btn-back"><img src="img/icon-back.png" alt="Back"> Kembali</a>
            <h3>Peti Kenangan</h3>

            <div class="photo-grid">
                <?php if (count($photos) > 0): ?>
                    <?php foreach ($photos as $photo): ?>

                        <!-- Strukturnya sekarang: div bingkai, dan img di dalamnya -->
                        <div class="photo-frame">
                            <img src="uploads/<?php echo htmlspecialchars($photo['filename']); ?>" alt="Kenangan Foto Tunggal">
                        </div>

                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-gallery-message">
                        <i class="fas fa-camera-retro"></i>
                        <p>Peti kenangan masih kosong. <br>Yuk, abadikan momen di <a href="foto.php">halaman foto</a>!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
    <script src="js/script.js"></script>
</body>

</html>