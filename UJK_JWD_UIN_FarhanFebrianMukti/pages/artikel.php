<?php
include '../includes/header-sub.php';
require_once '../config.php';

$artikel = null;
$error = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT title, content, created_at, image_path FROM articles WHERE id = $id";
    if ($result = mysqli_query($link, $sql)) {
        if ($row = mysqli_fetch_assoc($result)) {
            $artikel = $row;
        } else {
            $error = "Artikel tidak ditemukan.";
        }
        mysqli_free_result($result);
    } else {
        $error = "Terjadi kesalahan saat mengambil data artikel.";
    }
} else {
    $error = "Artikel tidak ditemukan.";
}
?>

<div class="main-content-placeholder">
    <section id="artikel" class="content-section">
        <?php if ($artikel): ?>
            <h2><?php echo htmlspecialchars($artikel['title']); ?></h2>
            <small class="text-muted"><?php echo date('d M Y', strtotime($artikel['created_at'])); ?></small>
            <hr>
            <div class="mb-3 text-center">
                <?php
                if (!empty($artikel['image_path'])) {
                    $file_path = htmlspecialchars($artikel['image_path']);
                    $ext = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
                    if ($ext === 'pdf') {
                        // Tampilkan preview PDF atau link download
                        echo '<embed src="' . $file_path . '" type="application/pdf" width="100%" height="500px" style="border:1px solid #ccc;">';
                        echo '<div class="mt-2"><a href="' . $file_path . '" target="_blank" class="btn btn-outline-primary">Buka PDF di Tab Baru</a></div>';
                    } elseif (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
                        echo '<div style="max-width: 600px; margin: 0 auto;">'; // Wrapper dengan max-width
                        echo '<img src="' . $file_path . '" alt="Gambar Artikel" class="img-fluid rounded" style="width: 100%; height: auto; object-fit: cover;">';
                        echo '</div>';
                    } else {
                        echo '<a href="' . $file_path . '" target="_blank">Download File</a>';
                    }
                }
                ?>
            </div>
            <div>
                <?php echo nl2br(htmlspecialchars($artikel['content'])); ?>
            </div>
        <?php else: ?>
            <p><?php echo $error; ?></p>
        <?php endif; ?>
    </section>
</div>

<?php include '../includes/footer.php'; ?>