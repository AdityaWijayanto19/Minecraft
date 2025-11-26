<?php
require_once 'db.php';

function json_response($success, $message = '', $redirect_url = '') {
    header('Content-Type: application/json');
    echo json_encode(['success' => $success, 'message' => $message, 'redirect' => $redirect_url]);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    header('HTTP/1.1 403 Forbidden');
    json_response(false, 'Sesi tidak valid.');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['photo']) && isset($_POST['photo_type'])) {
    $user_id = $_SESSION['user_id'];
    $photo_type = $_POST['photo_type'];
    $photo = $_FILES['photo'];
    
    // --- KUNCI LOGIKA: Tentukan tabel dan URL redirect berdasarkan tipe foto ---
    $table_name = '';
    $redirect_page = '';

    if ($photo_type === 'tunggal') {
        $table_name = 'photos_tunggal';
        $redirect_page = 'galleryTunggal.php';
    } elseif ($photo_type === 'box') {
        // $table_name = 'photos_photobox'; // Untuk nanti
        // $redirect_page = 'galleryPhotoBox.php'; // Untuk nanti
    }

    if (empty($table_name)) {
        json_response(false, 'Tipe foto tidak valid.');
        exit;
    }

    $upload_dir = 'uploads/';
    // ... (Sisa logika validasi file sama seperti sebelumnya) ...
    $allowed_types = ['image/jpeg', 'image/png'];
    $max_size = 5 * 1024 * 1024;

    if ($photo['error'] === UPLOAD_ERR_OK && in_array($photo['type'], $allowed_types) && $photo['size'] <= $max_size) {
        $filename = 'user_' . $user_id . '_' . uniqid() . '.jpg';
        $target_file = $upload_dir . $filename;

        if (move_uploaded_file($photo['tmp_name'], $target_file)) {
            try {
                // Gunakan nama tabel yang sudah ditentukan
                $stmt = $pdo->prepare("INSERT INTO $table_name (user_id, filename) VALUES (?, ?)");
                $stmt->execute([$user_id, $filename]);
                
                // Kirim respons sukses dengan URL redirect yang benar
                json_response(true, 'Upload berhasil!', $redirect_page);

            } catch (PDOException $e) {
                unlink($target_file);
                json_response(false, 'Gagal menyimpan ke database.');
            }
        } else {
            json_response(false, 'Gagal memindahkan file.');
        }
    } else {
        json_response(false, 'File tidak valid atau ukuran terlalu besar.');
    }
} else {
    json_response(false, 'Request tidak valid.');
}
?>