<?php include 'includes/header.php'; ?>

<section id="home" class="content-section">
    <h2>Selamat Datang di Digital Kreasi Nusantara</h2>
    <p class="lead">Mewujudkan Inovasi Digital untuk Masa Depan Bisnis Anda.</p>
    <hr>
</section>

<section id="artikel" class="content-section">
    <h2>Artikel Terbaru</h2>
    <?php
    // Sertakan file config untuk koneksi database
    require_once "config.php";
    
    // Ambil data artikel dari database
    $sql = "SELECT title, content, created_at FROM articles ORDER BY created_at DESC";
    if($result = mysqli_query($link, $sql)){
        if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_array($result)){
                echo "<div class='mb-4 p-3 border rounded'>";
                echo "<h4>" . htmlspecialchars($row['title']) . "</h4>";
                echo "<p><small>Dipublikasikan pada: " . date('d F Y', strtotime($row['created_at'])) . "</small></p>";
                echo "<p>" . nl2br(htmlspecialchars($row['content'])) . "</p>";
                echo "</div>";
            }
            mysqli_free_result($result);
        } else{
            echo "<p><em>Belum ada artikel yang dipublikasikan.</em></p>";
        }
    } else{
        echo "ERROR: Tidak dapat mengeksekusi $sql. " . mysqli_error($link);
    }
    mysqli_close($link);
    ?>
    <hr>
</section>

<section id="galeri" class="content-section">
    <h2>Galeri Foto</h2>
    <div id="carouselExample" class="carousel slide">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="assets/images/galeri/gambar1.png" class="img-fluid mb-2"><p><small>Suasana kerja tim kami</small></p>
        </div>
        <div class="carousel-item">
          <img src="assets/images/galeri/gambar2.png" class="img-fluid mb-2"><p><small>Workshop teknologi terbaru</small></p>
        </div>
        <div class="carousel-item">
          <img src="assets/images/galeri/gambar3.png" class="img-fluid mb-2"><p><small>Diskusi bersama klien</small></p>
        </div>
        <div class="carousel-item">
          <img src="assets/images/galeri/gambar4.png" class="img-fluid mb-2"><p><small>Perayaan peluncuran proyek</small></p>
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
    <hr>
</section>

<section id="klien" class="content-section">
    <h2>Klien Kami</h2>
    <p>Kami bangga telah dipercaya oleh berbagai mitra berikut:</p>
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <div class="col">
            <div class="card h-100 text-center shadow-sm">
                <div class="card-body">
                    <div class="mb-3">
                        <span class="fs-1 text-primary"><i class="bi bi-truck"></i></span>
                    </div>
                    <h5 class="card-title">PT. Logistik Cepat Nusantara</h5>
                    <p class="card-text">Perusahaan logistik nasional yang mengandalkan solusi digital kami untuk efisiensi pengiriman.</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100 text-center shadow-sm">
                <div class="card-body">
                    <div class="mb-3">
                        <span class="fs-1 text-success"><i class="bi bi-geo-alt"></i></span>
                    </div>
                    <h5 class="card-title">Dinas Pariwisata Aceh</h5>
                    <p class="card-text">Instansi pemerintah yang mempercayakan promosi wisata digital kepada kami.</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100 text-center shadow-sm">
                <div class="card-body">
                    <div class="mb-3">
                        <span class="fs-1 text-warning"><i class="bi bi-cup-hot"></i></span>
                    </div>
                    <h5 class="card-title">Kopi Gayo Mandiri</h5>
                    <p class="card-text">UMKM kopi yang kini menjangkau pasar nasional melalui platform digital kami.</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100 text-center shadow-sm">
                <div class="card-body">
                    <div class="mb-3">
                        <span class="fs-1 text-info"><i class="bi bi-mortarboard"></i></span>
                    </div>
                    <h5 class="card-title">Startup EduTech "PintarID"</h5>
                    <p class="card-text">Startup pendidikan yang berkembang pesat dengan aplikasi e-learning buatan kami.</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100 text-center shadow-sm">
                <div class="card-body">
                    <div class="mb-3">
                        <span class="fs-1 text-danger"><i class="bi bi-egg-fried"></i></span>
                    </div>
                    <h5 class="card-title">Restoran "Sajian Rasa"</h5>
                    <p class="card-text">Restoran modern yang meningkatkan layanan dengan sistem reservasi online kami.</p>
                </div>
            </div>
        </div>
    </div>
    <hr>
</section>

<?php include 'includes/footer.php'; ?>