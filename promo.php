<?php
include 'config.php';

// Promo aktif
$promo_aktif = $conn->query("SELECT * FROM promo WHERE CURDATE() BETWEEN tanggal_mulai AND tanggal_selesai ORDER BY tanggal_mulai DESC");
// Promo mendatang
$promo_mendatang = $conn->query("SELECT * FROM promo WHERE CURDATE() < tanggal_mulai ORDER BY tanggal_mulai ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Promo - Red Velvet Christmas Cake Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link rel="icon" type="image/jpeg" href="hollogo.jpg">
</head>
<body class="bg-christmas">

<div class="container mt-5 cake-shop-card shadow-lg p-4 rounded-4">
    <div class="text-center mb-4">
        <h2 class="cake-title mb-2">Promo Spesial Natal & Akhir Tahun</h2>
        <p class="lead text-choco">Dapatkan diskon menarik untuk kue favoritmu! 🎁</p>
    </div>
    <!-- Promo Aktif -->
    <h4 class="cake-title mb-3" style="font-size:1.3rem;">Promo Aktif</h4>
    <div class="row g-4 mb-4">
        <?php if($promo_aktif->num_rows > 0): ?>
            <?php while($p = $promo_aktif->fetch_assoc()): ?>
            <div class="col-md-6">
                <div class="alert alert-danger shadow-sm d-flex align-items-center gap-3">
                    <img src="https://img.icons8.com/emoji/48/000000/gift-emoji.png" style="width:40px;">
                    <div>
                        <h5 class="mb-1"><span class="badge bg-success"><?= htmlspecialchars($p['kode']) ?></span></h5>
                        <div class="text-choco"><?= htmlspecialchars($p['deskripsi']) ?></div>
                        <div class="fw-bold text-redvelvet">Diskon <?= $p['diskon_persen'] ?>%</div>
                        <div class="small text-muted">Berlaku: <?= $p['tanggal_mulai'] ?> s/d <?= $p['tanggal_selesai'] ?></div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-warning text-center">Belum ada promo aktif saat ini. Nantikan promo spesial kami!</div>
            </div>
        <?php endif; ?>
    </div>
    <!-- Promo Mendatang -->
    <h4 class="cake-title mb-3" style="font-size:1.1rem;">Promo Mendatang</h4>
    <div class="row g-4 mb-4">
        <?php if($promo_mendatang->num_rows > 0): ?>
            <?php while($p = $promo_mendatang->fetch_assoc()): ?>
            <div class="col-md-6">
                <div class="alert alert-info shadow-sm d-flex align-items-center gap-3">
                    <img src="https://img.icons8.com/emoji/48/000000/calendar-emoji.png" style="width:40px;">
                    <div>
                        <h5 class="mb-1"><span class="badge bg-secondary"><?= htmlspecialchars($p['kode']) ?></span></h5>
                        <div class="text-choco"><?= htmlspecialchars($p['deskripsi']) ?></div>
                        <div class="fw-bold text-redvelvet">Diskon <?= $p['diskon_persen'] ?>%</div>
                        <div class="small text-muted">Akan mulai: <?= $p['tanggal_mulai'] ?> s/d <?= $p['tanggal_selesai'] ?></div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-light text-center">Tidak ada promo mendatang. Pantau terus halaman ini!</div>
            </div>
        <?php endif; ?>
    </div>
    <!-- Cara Pakai Promo -->
    <div class="promo-howto-section p-4 rounded-4 shadow-sm mb-3 bg-white">
        <h5 class="cake-title mb-2" style="font-size:1.1rem;">Cara Menggunakan Kode Promo</h5>
        <ol class="text-choco mb-2">
            <li>Pilih kue favoritmu dan klik <b>Tambah ke Keranjang</b> (atau pesan langsung).</li>
            <li>Di halaman checkout, masukkan <b>kode promo</b> pada kolom yang tersedia.</li>
            <li>Diskon akan otomatis terpotong dari total belanja jika kode valid.</li>
            <li>Selesaikan pembayaran dan nikmati kuenya!</li>
        </ol>
        <div class="text-center">
            <img src="https://img.icons8.com/emoji/48/000000/shopping-cart-emoji.png" style="width:36px;">
        </div>
    </div>
    <!-- Info & Tips -->
    <div class="alert alert-success text-center rounded-4 mt-4">
        <b>Tips:</b> Gunakan kode promo sebelum masa berlaku habis. Satu kode hanya bisa digunakan satu kali per transaksi.
    </div>
</div>
<footer class="footer-cake text-center py-3 mt-4">
    <div>
        <span class="text-choco">Hubungi kami: <a href="mailto:redvelvetcakeshop@email.com" class="text-redvelvet">redvelvetcakeshop@email.com</a> | 
        <img>☎️ 0812-3456-7890</span>
    </div>
    <div class="small text-choco mt-1">&copy; <?= date('Y') ?> Red Velvet Christmas Cake Shop. All rights reserved.</div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>