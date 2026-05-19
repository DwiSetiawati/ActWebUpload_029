<?php
// Pastikan folder uploads tersedia
$target_dir = "uploads/";
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$message = "";

// 1. LOGIKA FITUR UPLOAD & VALIDASI
if (isset($_POST["submit"])) {
    $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
    $uploadOk = 1;
    $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Periksa apakah berkas sebenarnya adalah gambar
    $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
    if($check !== false) {
        $uploadOk = 1;
    } else {
        $message = "❌ Maaf, berkas bukan gambar.";
        $uploadOk = 0;
    }

    // Periksa apakah berkas sudah ada
    if (file_exists($target_file) && $uploadOk == 1) {
        $message = "❌ Maaf, berkas sudah ada.";
        $uploadOk = 0;
    }

    // Periksa ukuran berkas (Maksimal 500KB)
    if ($_FILES["fileToUpload"]["size"] > 500000 && $uploadOk == 1) {
        $message = "❌ Maaf, berkas Anda terlalu besar.";
        $uploadOk = 0;
    }

    // Hanya izinkan format gambar
    if($fileType != "jpg" && $fileType != "png" && $fileType != "jpeg" && $fileType != "gif" && $uploadOk == 1) {
        $message = "❌ Maaf, hanya berkas JPG, JPEG, PNG & GIF yang diperbolehkan.";
        $uploadOk = 0;
    }

    // Eksekusi Unggah jika semua lolos
    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
            $message = "✅ Berkas " . htmlspecialchars(basename($_FILES["fileToUpload"]["name"])) . " telah berhasil diunggah.";
        } else {
            $message = "❌ Maaf, terjadi kesalahan saat mengunggah berkas Anda.";
        }
    }
}

// 2. LOGIKA FITUR DELETE
if (isset($_GET["delete"])) {
    $file_to_delete = $target_dir . basename($_GET["delete"]);
    if (file_exists($file_to_delete) && strpos($file_to_delete, '..') === false) {
        unlink($file_to_delete);
        $message = "🗑️ Berkas berhasil dihapus.";
    }
}

// 3. LOGIKA FITUR UNDUH (DOWNLOAD)
if (isset($_GET["download"])) {
    $file_to_download = $target_dir . basename($_GET["download"]);
    if (file_exists($file_to_download) && strpos($file_to_download, '..') === false) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($file_to_download) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($file_to_download));
        readfile($file_to_download);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri File - Dwi Setiawati</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="upload-container">
        <h2>Status & Galeri Server</h2>

        <?php if (!empty($message)): ?>
            <div class="alert-info"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="uploaded-gallery">
            <h3>Daftar Berkas di Server:</h3>
            <ul class="file-list">
                <?php
                // Ambil semua file yang ada di folder uploads
                $files = array_diff(scandir($target_dir), array('.', '..'));
                if (count($files) > 0) {
                    foreach ($files as $file) {
                        echo '<li class="file-item">';
                        echo '  <div class="file-info">';
                        echo '      <span>📄</span>';
                        echo '      <span title="' . htmlspecialchars($file) . '">' . htmlspecialchars($file) . '</span>';
                        echo '  </div>';
                        echo '  <div class="file-actions">';
                        echo '      <a href="upload.php?download=' . urlencode($file) . '" class="btn-action btn-download">Unduh</a>';
                        echo '      <a href="upload.php?delete=' . urlencode($file) . '" class="btn-action btn-delete" onclick="return confirm(\'Hapus file ini?\')">Delete</a>';
                        echo '  </div>';
                        echo '</li>';
                    }
                } else {
                    echo '<p style="font-size: 13px; color: #94a3b8; text-align: center;">Belum ada berkas yang diunggah.</p>';
                }
                ?>
            </ul>
        </div>

        <div style="margin-top: 20px; text-align: center;">
            <a href="index.html" class="btn-submit" style="display: inline-block; text-decoration: none;">&larr; Kembali ke Form Upload</a>
        </div>
    </div>

</body>
</html>