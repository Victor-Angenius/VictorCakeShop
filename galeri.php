<?php
include 'config.php';

// Ambil kategori
$kategori = $conn->query("SELECT * FROM kategori ORDER BY nama ASC");
$kategori_aktif = isset($_GET['kategori']) ? intval($_GET['kategori']) : 0;

// Query galeri dengan filter kategori jika ada
if ($kategori_aktif) {
    $galeri = $conn->prepare("SELECT galeri.*, kategori.nama AS kategori_nama, kategori.icon FROM galeri LEFT JOIN kategori ON galeri.kategori_id = kategori.id WHERE kategori_id=? ORDER BY tanggal_upload DESC");
    $galeri->bind_param("i", $kategori_aktif);
    $galeri->execute();
    $result = $galeri->get_result();
} else {
    $result = $conn->query("SELECT galeri.*, kategori.nama AS kategori_nama, kategori.icon FROM galeri LEFT JOIN kategori ON galeri.kategori_id = kategori.id ORDER BY tanggal_upload DESC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Galeri Kue - Red Velvet Christmas Cake Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <style>
    .gallery-thumb { cursor:pointer; transition:.2s; border-radius:16px; }
    .gallery-thumb:hover { transform:scale(1.04); box-shadow:0 4px 24px #d7263d33; }
    .gallery-lightbox-bg {
        display:none; position:fixed; z-index:2000; left:0; top:0; width:100vw; height:100vh;
        background:rgba(0,0,0,0.7); align-items:center; justify-content:center;
    }
    .gallery-lightbox-bg.active { display:flex; }
    .gallery-lightbox-img { max-width:90vw; max-height:80vh; border-radius:24px; box-shadow:0 8px 32px #0008; }
    .gallery-lightbox-close { position:absolute; top:30px; right:40px; font-size:2.5rem; color:#fff; cursor:pointer; }
    .gallery-kategori-btn.active { background:#d7263d; color:#fff; }
    </style>
    <link rel="icon" type="image/jpeg" href="hollogo.jpg">
</head>
<body class="bg-christmas">
<div class="container mt-5 cake-shop-card shadow-lg p-4 rounded-4">
    <div class="text-center mb-4">
        <h2 class="cake-title mb-2">Galeri Kue</h2>
        <p class="lead text-choco">Lihat koleksi kue spesial kami yang siap meramaikan Natal & momen bahagiamu! 🎂✨</p>
    </div>
    <!-- Filter Kategori -->
    <div class="mb-4 text-center">
        <a href="galeri.php" class="btn btn-outline-danger gallery-kategori-btn <?= $kategori_aktif==0?'active':'' ?> me-1 mb-2">
            <img>Semua
        </a>
        <?php while($k = $kategori->fetch_assoc()): ?>
            <a href="galeri.php?kategori=<?= $k['id'] ?>" class="btn btn-outline-danger gallery-kategori-btn <?= $kategori_aktif==$k['id']?'active':'' ?> me-1 mb-2">
                <?= htmlspecialchars($k['nama']) ?>
            </a>
        <?php endwhile; ?>
    </div>
    <!-- Galeri -->
    <div class="row g-4">
        <?php if($result->num_rows > 0): ?>
            <?php while($g = $result->fetch_assoc()): ?>
            <div class="col-md-4">
                <div class="card shadow border-0 h-100">
                    <img src="uploads/<?= htmlspecialchars($g['gambar']) ?>" class="card-img-top gallery-thumb" alt="<?= htmlspecialchars($g['judul']) ?>"
                        data-img="uploads/<?= htmlspecialchars($g['gambar']) ?>" data-title="<?= htmlspecialchars($g['judul']) ?>">
                    <div class="card-body">
                        <h5 class="card-title text-redvelvet"><?= htmlspecialchars($g['judul']) ?></h5>
                        <?php if($g['kategori_nama']): ?>
                            <span class="badge bg-danger mb-2"><?= htmlspecialchars($g['kategori_nama']) ?></span>
                        <?php endif; ?>
                        <p class="card-text text-choco"><?= htmlspecialchars($g['deskripsi']) ?></p>
                        <div class="small text-muted">Diunggah: <?= date('d M Y', strtotime($g['tanggal_upload'])) ?></div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center text-choco">Belum ada foto galeri untuk kategori ini.</div>
        <?php endif; ?>
    </div>
    <!-- Info Upload -->
    <div class="alert alert-info mt-4 rounded-4 text-center">
        <b>Ingin menampilkan kue buatanmu di sini?</b> Hubungi kami lewat <a href="kontak.php" class="text-redvelvet fw-bold">form kontak</a> atau DM Instagram kami!
    </div>
    <!-- Deskripsi Toko -->
    <div class="mt-4 text-center">
        <blockquote class="fst-italic text-choco">"Setiap kue punya cerita, setiap foto punya kenangan. Jadikan Natalmu lebih manis bersama Red Velvet Christmas Cake Shop!"</blockquote>
    </div>
</div>
<!-- Lightbox -->
<div class="gallery-lightbox-bg" id="galleryLightbox">
    <span class="gallery-lightbox-close" onclick="document.getElementById('galleryLightbox').classList.remove('active')">&times;</span>
    <img src="" class="gallery-lightbox-img" id="galleryLightboxImg" alt="">
    <div class="text-center text-white fw-bold mt-2" id="galleryLightboxTitle"></div>
</div>
<footer class="footer-cake text-center py-3 mt-4">
    <div>
        <span class="text-choco">Hubungi kami: <a href="mailto:redvelvetcakeshop@email.com" class="text-redvelvet">redvelvetcakeshop@email.com</a> | 
        <img>☎️ 0812-3456-7890</span>
    </div>
    <div class="small text-choco mt-1">&copy; <?= date('Y') ?> Red Velvet Christmas Cake Shop. All rights reserved.</div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Lightbox gallery
document.querySelectorAll('.gallery-thumb').forEach(function(img){
    img.onclick = function(){
        document.getElementById('galleryLightboxImg').src = this.dataset.img;
        document.getElementById('galleryLightboxTitle').innerText = this.dataset.title;
        document.getElementById('galleryLightbox').classList.add('active');
    }
});
document.getElementById('galleryLightbox').onclick = function(e){
    if(e.target === this) this.classList.remove('active');
};
</script>
</body>
</html>