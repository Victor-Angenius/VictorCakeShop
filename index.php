<?php
include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Holland Cake Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link rel="icon" type="image/jpeg" href="hollogo.jpg">
    <style>
    /* Efek animasi produk */
    .cake-showcase-card {
        background: linear-gradient(120deg, #fff0f5 80%, #ffe5ec 100%);
        border-radius: 24px;
        box-shadow: 0 8px 32px #d7263d22;
        transition: transform 0.3s, box-shadow 0.3s;
        overflow: hidden;
        position: relative;
        min-height: 340px;
    }
    .cake-showcase-card:hover {
        transform: scale(1.04) rotate(-2deg);
        box-shadow: 0 16px 48px #d7263d33;
        z-index: 2;
    }
    .cake-showcase-img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 18px 18px 0 0;
        box-shadow: 0 4px 24px #ffe06644;
        transition: filter 0.3s;
    }
    .cake-showcase-card:hover .cake-showcase-img {
        filter: brightness(1.1) saturate(1.2);
    }
    .promo-badge {
        position: absolute;
        top: 18px; left: 18px;
        background: linear-gradient(90deg, #ffe066 60%, #d7263d 100%);
        color: #d7263d;
        font-weight: bold;
        padding: 6px 16px;
        border-radius: 16px;
        font-size: 1rem;
        box-shadow: 0 2px 8px #d7263d22;
        animation: promo-bounce 1.2s infinite alternate;
    }
    @keyframes promo-bounce {
        0% { transform: scale(1);}
        100% { transform: scale(1.08);}
    }
    .cake-title {
        font-family: 'Pacifico', cursive;
        color: #d7263d;
        letter-spacing: 1px;
    }
    /* Testimoni animasi */
    .testimoni-card {
        border: 2px dashed #d7263d22;
        transition: transform 0.2s, box-shadow 0.2s;
        background: #fff;
    }
    .testimoni-card:hover {
        transform: translateY(-8px) scale(1.04) rotate(-2deg);
        box-shadow: 0 8px 24px #d7263d22;
    }
    /* Newsletter animasi */
    .newsletter-section input:focus {
        border-color: #d7263d;
        box-shadow: 0 0 0 0.2rem #d7263d33;
        transition: box-shadow 0.3s, border-color 0.3s;
    }
    .btn-redvelvet, .btn-redvelvet:focus {
        background: linear-gradient(90deg, #d7263d 70%, #ffe066 100%);
        color: #fff;
        border: none;
        transition: transform 0.2s, box-shadow 0.2s;
        box-shadow: 0 2px 8px #d7263d22;
    }
    .btn-redvelvet:hover {
        transform: scale(1.06) rotate(-2deg);
        box-shadow: 0 8px 24px #d7263d33;
        background: linear-gradient(90deg, #ffe066 10%, #d7263d 100%);
        color: #fff;
    }
    /* Kue terbang animasi */
    .flying-cake-anim {
        position: fixed;
        bottom: -60px;
        z-index: 3000;
        pointer-events: none;
        animation: flying-cake-magic linear forwards;
        filter: drop-shadow(0 8px 16px #d7263d55) brightness(1.1);
    }
    @keyframes flying-cake-magic {
        0% { transform: translateY(0) scale(1) rotate(0deg); opacity: 0.8;}
        40% { opacity: 1; filter: drop-shadow(0 16px 32px #ffe06688) brightness(1.2);}
        70% { transform: translateY(-60vh) scale(1.15) rotate(180deg); opacity: 1;}
        100% { transform: translateY(-120vh) scale(0.8) rotate(360deg); opacity: 0;}
    }
    /* SVG pattern background */
    body.bg-christmas {
        min-height: 100vh;
        background-image: linear-gradient(120deg, #fff0f5 0%, #ffe5ec 60%, #ffe066 100%), url('data:image/svg+xml;utf8,<svg width="80" height="80" xmlns="http://www.w3.org/2000/svg"><image href="https://img.icons8.com/emoji/48/000000/shortcake.png" x="0" y="0" width="32" height="32"/><image href="https://img.icons8.com/emoji/48/000000/cupcake-emoji.png" x="40" y="40" width="32" height="32"/></svg>');
        background-repeat: repeat;
        background-size: auto, 120px 120px;
    }

    /* Stylish Candy Cane Frame untuk Kartu Produk */
.cake-showcase-card {
    background: linear-gradient(120deg, #fff0f5 80%, #ffe5ec 100%);
    border-radius: 32px;
    box-shadow: 0 8px 32px #d7263d33, 0 0 0 8px #ffe06622;
    border: 8px solid;
    border-image: repeating-linear-gradient(
        135deg,
        #d7263d 0 18px, #fff 18px 36px,
        #ffe066 36px 54px, #fff 54px 72px
    ) 40;
    transition: 
        transform 0.3s cubic-bezier(.68,-0.55,.27,1.55), 
        box-shadow 0.3s, 
        filter 0.3s;
    overflow: hidden;
    position: relative;
    min-height: 340px;
    filter: drop-shadow(0 2px 12px #ffe06655);
    animation: card-pop 0.7s cubic-bezier(.68,-0.55,.27,1.55);
}
.cake-showcase-card:hover {
    transform: scale(1.06) rotate(-2deg);
    box-shadow: 0 16px 48px #d7263d55, 0 0 0 12px #ffe06644;
    filter: brightness(1.04) drop-shadow(0 8px 32px #d7263d33);
    z-index: 2;
}
@keyframes card-pop {
    0% { transform: scale(0.92) translateY(40px); opacity: 0; }
    80% { transform: scale(1.08) translateY(-8px); opacity: 1; }
    100% { transform: scale(1) translateY(0); }
}
.creative-navbar {
    border: 4px solid;
    border-image: repeating-linear-gradient(135deg, #d7263d 0 14px, #fff 14px 28px, #ffe066 28px 42px, #fff 42px 56px) 30;
    box-shadow: 0 8px 32px #d7263d33, 0 0 0 8px #ffe06622;
    position: relative;
}
.nav-candy-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #fff 60%, #ffe066 100%);
    border: 3px solid #d7263d;
    border-radius: 50%;
    width: 58px;
    height: 58px;
    font-size: 1.5rem;
    color: #d7263d;
    box-shadow: 0 2px 12px #d7263d22;
    margin: 0 2px;
    transition: transform 0.18s, box-shadow 0.18s, background 0.18s;
    position: relative;
    text-decoration: none;
}
.nav-candy-btn span {
    font-size: 1.6rem;
    line-height: 1;
}
.nav-candy-btn small {
    font-size: 0.75rem;
    color: #d7263d;
    font-weight: bold;
    margin-top: 2px;
    letter-spacing: 0.5px;
}
.nav-candy-btn:hover, .nav-candy-btn:focus {
    background: linear-gradient(135deg, #ffe066 40%, #fff0f5 100%);
    color: #fff;
    transform: scale(1.13) rotate(-6deg);
    box-shadow: 0 8px 24px #d7263d44;
    border-color: #ffe066;
    z-index: 2;
}
@keyframes navlogo-bounce {
    0% { transform: scale(1) rotate(-6deg);}
    100% { transform: scale(1.13) rotate(6deg);}
}
/* Efek salju di navbar */
.navbar-snow {
    pointer-events: none;
    position: absolute;
    left: 0; top: 0; width: 100%; height: 100%;
    z-index: 1;
    background: url('https://svgshare.com/i/13wG.svg') repeat-x;
    opacity: 0.18;
    animation: snow-move 8s linear infinite;
}
@keyframes snow-move {
    0% { background-position-x: 0;}
    100% { background-position-x: 400px;}
}
@media (max-width: 600px) {
    .creative-navbar { flex-direction: column; gap: 10px; }
    .nav-candy-btn { width: 44px; height: 44px; font-size:1.1rem; }
    .cake-title { font-size:1.1rem !important; }
}

/* Komentar Bubble Fantastis */
.komentar-section {
    background: linear-gradient(120deg, #fff0f5 80%, #ffe5ec 100%);
    border-radius: 32px;
    border: 4px solid;
    border-image: repeating-linear-gradient(135deg, #d7263d 0 14px, #fff 14px 28px, #ffe066 28px 42px, #fff 42px 56px) 30;
    box-shadow: 0 8px 32px #d7263d33;
    position: relative;
    overflow: hidden;
}
.komentar-form input, .komentar-form button {
    font-size: 1.05rem;
    border-radius: 18px !important;
}
.komentar-bubble {
    background: linear-gradient(120deg, #fff 70%, #ffe06622 100%);
    border-radius: 24px 24px 24px 8px;
    border-left: 6px solid #d7263d;
    border-bottom: 3px dashed #ffe066;
    padding: 1rem 1.2rem;
    min-height: 60px;
    box-shadow: 0 2px 12px #ffe06633;
    position: relative;
    animation: komentar-pop 0.7s cubic-bezier(.68,-0.55,.27,1.55);
}
@keyframes komentar-pop {
    0% { transform: scale(0.92) translateY(40px); opacity: 0; }
    80% { transform: scale(1.08) translateY(-8px); opacity: 1; }
    100% { transform: scale(1) translateY(0); }
}
.komentar-bubble:before {
    content: "🎅";
    position: absolute;
    left: -32px; top: 12px;
    font-size: 1.6rem;
    filter: drop-shadow(0 2px 6px #fff0f5);
    animation: komentar-emoji 1.2s infinite alternate;
}
@keyframes komentar-emoji {
    0% { transform: rotate(-10deg);}
    100% { transform: rotate(10deg);}
}
    </style>
</head>
<body class="bg-christmas">

<!-- Creative Christmas Navbar -->
<nav class="creative-navbar d-flex align-items-center justify-content-between px-3 py-2 mb-4 shadow-lg rounded-4" style="background: linear-gradient(90deg, #ffe066 0%, #fff0f5 100%); position:relative; overflow:hidden;">
    <div class="d-flex align-items-center gap-2">
        <img src="hollogo.jpg" alt="Holland Cake Shop Logo" class="navbar-logo-anim" style="height:48px; width:auto; border-radius:50%; box-shadow:0 2px 8px #ffe06688; animation: navlogo-bounce 1.2s infinite alternate;">
        <span class="cake-title fw-bold" style="font-size:1.5rem; letter-spacing:2px; text-shadow:0 2px 8px #fff;">Holland Cake Shop</span>
    </div>
    <div class="d-flex gap-3">
        <a href="galeri.php" class="nav-candy-btn" title="Galeri"><span>🖼️</span><small>Galeri</small></a>
        <a href="promo.php" class="nav-candy-btn" title="Promo"><span>🎁</span><small>Promo</small></a>
        <a href="kontak.php" class="nav-candy-btn" title="Kontak"><span>☎️</span><small>Kontak</small></a>
        <a href="riwayat.php" class="nav-candy-btn" title="Riwayat"><span>📝</span><small>Riwayat</small></a>
    </div>
    <div class="navbar-snow"></div>
</nav>

<!-- Lampu Natal animasi -->
<div class="lampu-natal-realistic text-center mb-3">
    <span class="lamp-real lamp-red"></span>
    <span class="lamp-real lamp-green"></span>
    <span class="lamp-real lamp-yellow"></span>
    <span class="lamp-real lamp-blue"></span>
    <span class="lamp-real lamp-red"></span>
    <span class="lamp-real lamp-green"></span>
    <span class="lamp-real lamp-yellow"></span>
    <span class="lamp-real lamp-blue"></span>
    <span class="lamp-real lamp-red"></span>
    <span class="lamp-real lamp-green"></span>
    <span class="lamp-real lamp-yellow"></span>
    <span class="lamp-real lamp-blue"></span>
</div>

<!-- Banner promo berjalan -->
<marquee class="promo-marquee fw-bold text-redvelvet mb-2" scrollamount="7">
    🎁 Promo Natal: Diskon 20% untuk semua Red Velvet! | 🎂 Pesan 3 gratis 1 untuk kue kategori Christmas Special! | 🎉 Gunakan kode <b>REDXMAS</b> di checkout! 🎄
</marquee>

<div class="container mt-4 cake-shop-card shadow-lg p-4 rounded-4">
    <div class="text-center mb-4">
        <h1 class="mb-1 text-redvelvet cake-title">Holland Cake Shop</h1>
        <p class="lead text-choco">Selamat datang di toko kue spesial Holland! 🎄🎂</p>
        <img src="https://img.icons8.com/emoji/48/000000/cupcake-emoji.png" style="width:40px;">
        <img src="https://img.icons8.com/emoji/48/000000/shortcake.png" style="width:40px;">
    </div>

<?php
?>
<!-- Produk Kue (Grid Card untuk User, tanpa tambah/edit/hapus) -->
<div class="produk-section mt-5">
    <h4 class="cake-title mb-4" style="font-size:1.3rem;">🍰 Pilih Kue Favoritmu</h4>
<div class="row g-4">
    <?php
    $result = $conn->query("SELECT * FROM kue ORDER BY id DESC");
    while ($row = $result->fetch_assoc()): ?>
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <div class="cake-showcase-card shadow position-relative h-100">
            <?php if($row['stok'] <= 3): ?>
                <div class="promo-badge" style="background:linear-gradient(90deg,#ffe066 60%,#d7263d 100%);color:#d7263d;">Stok Hampir Habis!</div>
            <?php endif; ?>
            <img src="uploads/<?= $row['gambar'] ?>" class="cake-showcase-img" alt="<?= htmlspecialchars($row['nama']) ?>">
            <div class="p-3 text-center">
                <h5 class="cake-title mb-1"><?= htmlspecialchars($row['nama']) ?></h5>
                <div class="fw-bold text-redvelvet mb-1">Rp <?= number_format($row['harga'], 0, ',', '.') ?></div>
                <div class="mb-1"><span class="badge bg-<?= $row['stok'] > 0 ? 'success' : 'danger' ?>"><?= $row['stok'] > 0 ? 'Stok: '.$row['stok'] : 'Habis' ?></span></div>
                <div class="text-choco mb-2" style="min-height:48px;"><?= htmlspecialchars($row['deskripsi']) ?></div>
                <?php if($row['stok'] > 0): ?>
                    <a href="pesan.php?id=<?= $row['id'] ?>" class="btn btn-redvelvet btn-sm">Pesan Sekarang</a>
                <?php else: ?>
                    <button class="btn btn-secondary btn-sm" disabled>Stok Habis</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>
</div>

    <!-- Bagian Testimoni Pelanggan -->
    <div class="testimoni-section mt-5 p-4 rounded-4 shadow-sm bg-white">
        <h4 class="cake-title mb-3" style="font-size:1.5rem;">Apa Kata Pelanggan?</h4>
        <div class="row g-3 justify-content-center">
            <?php
            $testi = $conn->query("SELECT * FROM testimoni ORDER BY tanggal DESC LIMIT 3");
            while($t = $testi->fetch_assoc()): ?>
            <div class="col-md-4">
                <div class="testimoni-card p-3 h-100 rounded-4 bg-white shadow">
                    <div class="d-flex align-items-center mb-2">
                        <img src="<?= htmlspecialchars($t['avatar']) ?>" width="38" class="me-2">
                        <span class="fw-bold text-redvelvet"><?= htmlspecialchars($t['nama']) ?></span>
                    </div>
                    <div class="fst-italic text-choco">"<?= htmlspecialchars($t['isi']) ?>"</div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- FAQ -->
    <div class="faq-section mt-5 p-4 rounded-4 shadow-sm bg-white">
        <h4 class="cake-title mb-3" style="font-size:1.2rem;">❓ FAQ Natal & Toko Kue</h4>
        <div class="accordion" id="faqAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header" id="faq1"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse1" aria-expanded="true">Apakah bisa pesan custom cake?</button></h2>
                <div id="faqCollapse1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-choco">Tentu! Silakan hubungi kami lewat <a href="kontak.php" class="text-redvelvet">form kontak</a> untuk konsultasi desain dan harga.</div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="faq2"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse2">Apakah ada pengiriman ke luar kota?</button></h2>
                <div id="faqCollapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-choco">Kami melayani pengiriman area Bandung dan sekitarnya. Untuk luar kota, hubungi admin untuk info lebih lanjut.</div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="faq3"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse3">Bagaimana cara menggunakan kode promo?</button></h2>
                <div id="faqCollapse3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-choco">Masukkan kode promo saat checkout, diskon akan otomatis terpotong jika kode valid dan aktif.</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Newsletter -->
    <div class="newsletter-section mt-5 mb-4 p-4 rounded-4 shadow-sm bg-white text-center">
        <h4 class="cake-title mb-2" style="font-size:1.2rem;">🎁 Dapatkan Promo & Kabar Kue Terbaru!</h4>
        <p class="text-choco mb-3">Masukkan emailmu untuk langganan newsletter spesial Natal dari kami.</p>
        <form class="row justify-content-center g-2" id="newsletterForm" autocomplete="off">
            <div class="col-md-6">
                <input type="email" class="form-control form-control-lg rounded-3" id="newsletterEmail" placeholder="Email kamu..." required>
            </div>
            <div class="col-md-2">
                <button class="btn btn-redvelvet btn-lg w-100" type="submit" id="newsletterBtn">
                    <span id="newsletterBtnText">Langganan</span>
                    <span id="newsletterBtnLoading" style="display:none;"><span class="spinner-border spinner-border-sm"></span></span>
                </button>
            </div>
        </form>
        <div class="mt-2 text-success fw-bold" id="newsletterMsg" style="display:none;">Terima kasih sudah berlangganan! 🎉</div>
    </div>
</div>
<?php
?>
<!-- Komentar/Masukan Pengunjung -->
<div class="komentar-section mt-5 mb-4 p-4 rounded-4 shadow-lg bg-white">
    <h4 class="cake-title mb-3" style="font-size:1.2rem;">💬 Masukan & Komentar Pengunjung</h4>
    <?php
    // Proses kirim komentar
    $komentar_sukses = false;
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['komentar_nama'])) {
        $nama_komen = trim($_POST['komentar_nama']);
        $isi_komen = trim($_POST['komentar_isi']);
        if ($nama_komen && $isi_komen) {
            $stmt = $conn->prepare("INSERT INTO komentar (nama, isi) VALUES (?, ?)");
            $stmt->bind_param("ss", $nama_komen, $isi_komen);
            $stmt->execute();
            $komentar_sukses = true;
        }
    }
    // Ambil 5 komentar terbaru
    $komentar = $conn->query("SELECT * FROM komentar ORDER BY tanggal DESC LIMIT 5");
    ?>
    <form method="post" class="row g-2 align-items-end komentar-form" autocomplete="off">
        <div class="col-md-3">
            <input type="text" name="komentar_nama" class="form-control rounded-3" placeholder="Nama kamu" required>
        </div>
        <div class="col-md-7">
            <input type="text" name="komentar_isi" class="form-control rounded-3" placeholder="Tulis masukan atau komentar..." required>
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-redvelvet" type="submit">Kirim 🎅</button>
        </div>
        <?php if($komentar_sukses): ?>
        <div class="col-12 mt-2">
            <div class="alert alert-success py-2 px-3 animate__animated animate__tada" style="background:linear-gradient(90deg,#ffe06622,#fff0f5);border:2px solid #ffe066;color:#d7263d;">Terima kasih atas komentarnya! 🎉</div>
        </div>
        <script>
        setTimeout(()=>{document.querySelector('.alert-success').style.display='none'},2000);
        </script>
        <?php endif; ?>
    </form>
</div>
<footer class="footer-cake text-center py-3 mt-4">
    <div>
        <span class="text-choco">Hubungi kami: <a href="mailto:redvelvetcakeshop@email.com" class="text-redvelvet">redvelvetcakeshop@email.com</a> | 
        <img>☎️ 0812-3456-7890</span>
    </div>
    <div class="small text-choco mt-1">&copy; <?= date('Y') ?> Holland Cake Shop. All rights reserved.</div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Animasi kue Natal terbang & berputar (fantastis!)
function spawnFlyingCake() {
    const cakes = [
        "https://img.icons8.com/emoji/64/000000/shortcake.png",
        "https://img.icons8.com/emoji/64/000000/cupcake-emoji.png",
    ];
    const cake = document.createElement('img');
    cake.src = cakes[Math.floor(Math.random()*cakes.length)];
    cake.className = 'flying-cake-anim';
    cake.style.left = Math.random()*90 + 'vw';
    cake.style.animationDuration = (2.5 + Math.random()*2) + 's';
    cake.style.width = (40 + Math.random()*30) + 'px';
    document.body.appendChild(cake);
    setTimeout(()=>cake.remove(), 4000);
}
setInterval(spawnFlyingCake, 1000);

// Newsletter animasi
document.getElementById('newsletterForm').onsubmit = function(e){
    e.preventDefault();
    document.getElementById('newsletterBtnText').style.display = 'none';
    document.getElementById('newsletterBtnLoading').style.display = '';
    setTimeout(function(){
        document.getElementById('newsletterBtnText').style.display = '';
        document.getElementById('newsletterBtnLoading').style.display = 'none';
        document.getElementById('newsletterMsg').style.display = '';
        document.getElementById('newsletterEmail').value = '';
    }, 1200);
};
</script>
</body>
</html>