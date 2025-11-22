<?php
// Mulai session
session_start();
require_once "../includes/auth_helper.php";

// Cek login dan role admin
redirectToLogin();
redirectNonAdminToHome();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .wrapper{ width: 800px; margin: 20px auto; padding: 20px; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="d-flex justify-content-between">
            <h1 class="my-5">Halo, <b><?php echo htmlspecialchars($_SESSION["username"]); ?></b>. Selamat datang.</h1>
            <p class="mt-5">
                <a href="../auth/logout.php" class="btn btn-danger">Sign Out</a>
                <a href="../index.php">← Kembali ke Halaman Utama</a>
            </p>
        </div>

        <h3>Upload Artikel Baru</h3>
        <p>Silakan isi form di bawah ini untuk menambahkan artikel baru ke halaman utama.</p>
        
        <form action="handle_upload.php" method="post" enctype="multipart/form-data">
            <div class="form-group mb-3">
                <label>Judul Artikel</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="form-group mb-3">
                <label>Konten Artikel</label>
                <textarea name="content" class="form-control" rows="5" required></textarea>
            </div>
            <div class="form-group mb-3">
                <label>Upload File Pendukung (Gambar/PDF)</label>
                <input type="file" name="fileToUpload" class="form-control">
            </div>
            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="Upload Artikel">
            </div>
        </form>
    </div>
</body>
</html>