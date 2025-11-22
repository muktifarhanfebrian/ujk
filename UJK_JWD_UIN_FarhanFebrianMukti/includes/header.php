<?php
require_once __DIR__ . '/../config.php';

$artikel_titles = [];
$sql = "SELECT id, title FROM articles ORDER BY created_at DESC";
if($result = mysqli_query($link, $sql)){
    while($row = mysqli_fetch_assoc($result)){
        $artikel_titles[] = $row;
    }
    mysqli_free_result($result);
}
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Kreasi Nusantara - Solusi Teknologi Anda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  var submenuToggle = document.querySelector('.has-submenu > a[data-bs-toggle="collapse"]');
  var submenu = document.getElementById('artikelDropdown');
  var parentLi = submenuToggle.closest('.has-submenu');

  submenu.addEventListener('show.bs.collapse', function () {
    parentLi.classList.add('open');
  });
  submenu.addEventListener('hide.bs.collapse', function () {
    parentLi.classList.remove('open');
  });

  // Jika ingin panah sesuai status saat reload (misal default terbuka)
  if(submenu.classList.contains('show')) {
    parentLi.classList.add('open');
  }
});
</script>    
<div class="main-container">
        <div class="sidebar">
            <a href="index.php" class="logo-section-link">
                <div class="logo-section">
                    <img src="assets/images/logo.png" alt="Logo Digital Kreasi Nusantara" class="company-logo">
                    <div class="logo-text">Logo</div>
                </div>
            </a>
            
            <div class="sidebar-menu">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li class="has-submenu">
                        <a href="#artikel" data-bs-toggle="collapse" data-bs-target="#artikelDropdown" aria-expanded="false" aria-controls="artikelDropdown">
                            Artikel <span class="dropdown-arrow">&#9660;</span>
                        </a>
                        <ul class="submenu collapse" id="artikelDropdown">
                            <?php foreach($artikel_titles as $artikel): ?>
                                <li>
                                    <a href="pages/artikel.php?id=<?php echo $artikel['id']; ?>">
                                        <?php echo htmlspecialchars($artikel['title']); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                            <?php if(empty($artikel_titles)): ?>
                                <li><span class="text-muted">Belum ada artikel</span></li>
                            <?php endif; ?>
                        </ul>
                    </li>
                    <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <li><a href="admin/admin.php">Upload Artikel</a></li>
                    <?php endif; ?>
                    <li><a href="pages/event.php">Event</a></li>
                    <li><a href="index.php#galeri">Galeri Foto</a></li>
                    <li><a href="index.php#klien">Klien kami</a></li>
                    <li class="login-section">
                        <?php if(isset($_SESSION['username'])): ?>
                            <div class="sidebar-user-info" style="padding: 10px 0;">
                                <span class="text-success">👤 <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                                <a href="auth/logout.php" class="btn btn-sm btn-danger ms-2">Logout</a>
                            </div>
                        <?php else: ?>
                            <a href="auth/login.php">Login</a>
                            <ul class="login-submenu">
                                <li><a href="auth/login.php" style="padding:0;">Sign in</a></li>
                                <li><a href="auth/signup.php" style="padding:0;">Sign up</a></li>
                            </ul>
                        <?php endif; ?>
                    </li>
                </ul>
            </div>
        </div>

        <div class="content-area">
            <div class="header-content">
                <a href="index.php" class="company-name-link">
                    <div class="company-name">Digital Kreasi Nusantara</div>
                </a>
                
                <nav class="top-nav">
                    <ul>
                        <li><a href="pages/profile.php">Profile</a></li>
                        <li><a href="pages/visi-misi.php">Visi & Misi</a></li>
                        <li><a href="pages/produk.php">Produk kami</a></li>
                        <li><a href="pages/kontak.php">Kontak</a></li>
                        <li><a href="pages/about.php">About us</a></li>
                    </ul>
                </nav>
            </div>
            <div class="main-content">
