<?php
include 'config.php';
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $isi = $_POST['pesan'];
    $stmt = $conn->prepare("INSERT INTO kontak (nama, email, pesan) VALUES (?,?,?)");
    $stmt->bind_param("sss", $nama, $email, $isi);
    $stmt->execute();
    $pesan = "Pesan Anda telah terkirim. Terima kasih!";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kontak Kami - Red Velvet Christmas Cake Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link rel="icon" type="image/jpeg" href="hollogo.jpg">
</head>
<body class="bg-christmas">

<div class="container mt-5 cake-shop-card shadow-lg p-4 rounded-4" style="max-width:700px">
    <div class="text-center mb-4">
        <h2 class="cake-title mb-2">Kontak Kami</h2>
        <p class="lead text-choco">Ada pertanyaan, kritik, atau saran? Hubungi kami, kami siap membantu! 🎄</p>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="bg-white rounded-4 p-3 shadow-sm h-100">
                <h5 class="cake-title mb-2" style="font-size:1.1rem;">Info Toko</h5>
                <ul class="list-unstyled text-choco mb-2">
                    <li><img src="https://img.icons8.com/emoji/24/000000/round-pushpin-emoji.png" style="width:20px;">Jalan Kenanga No. 8, Riau</li>
                    <li><img>☎️ 0812-3456-7890</li>
                    <li><img>📩 <a href="mailto:redvelvetcakeshop@email.com" class="text-redvelvet">redvelvetcakeshop@email.com</a></li>
                </ul>
                <div class="mb-2">
                    <b>Jam Buka:</b>
                    <div class="small">Senin - Minggu: 08.00 - 21.00 WIB</div>
                    <div class="small text-muted">Tutup di hari besar nasional</div>
                </div>
                <div class="mb-2">
                    <b>Ikuti kami:</b>
                    <a href="#" class="ms-1"><img src="https://img.icons8.com/color/24/000000/instagram-new.png"/></a>
                    <a href="#" class="ms-1"><img src="https://img.icons8.com/color/24/000000/facebook-new.png"/></a>
                    <a href="#" class="ms-1"><img src="https://img.icons8.com/color/24/000000/whatsapp.png"/></a>
                </div>
                <div class="rounded-4 overflow-hidden mt-3" style="height:140px;">
                    <iframe src="https://www.google.com/maps?q=rokan hilir&output=embed" width="100%" height="140" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="bg-white rounded-4 p-3 shadow-sm h-100">
                <h5 class="cake-title mb-2" style="font-size:1.1rem;">Formulir Kontak</h5>
                <?php if($pesan): ?>
                    <div class="alert alert-success"><?= $pesan ?></div>
                <?php endif; ?>
                <form method="post">
                    <div class="mb-2">
                        <label class="form-label text-choco">Nama</label>
                        <input type="text" name="nama" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label text-choco">Email</label>
                        <input type="email" name="email" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label text-choco">Pesan</label>
                        <textarea name="pesan" class="form-control rounded-3" required></textarea>
                    </div>
                    <button class="btn btn-redvelvet w-100">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </div>
    <!-- Testimoni mini -->
    <div class="testimoni-section mt-4 p-3 rounded-4 shadow-sm">
        <h5 class="cake-title mb-2" style="font-size:1.1rem;">Apa Kata Pelanggan?</h5>
        <div class="row g-2 justify-content-center">
            <div class="col-md-6">
                <div class="testimoni-card p-2 h-100 rounded-4 bg-white shadow-sm">
                    <div class="d-flex align-items-center mb-1">
                        <img src="https://img.icons8.com/emoji/32/000000/santa-claus-emoji.png" width="28" class="me-2">
                        <span class="fw-bold text-redvelvet">Maria</span>
                    </div>
                    <div class="fst-italic text-choco small">"Respon admin cepat dan ramah, pesananku sampai tepat waktu!"</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="testimoni-card p-2 h-100 rounded-4 bg-white shadow-sm">
                    <div class="d-flex align-items-center mb-1">
                        <img src="https://img.icons8.com/emoji/32/000000/woman-elf.png" width="28" class="me-2">
                        <span class="fw-bold text-redvelvet">Sinta</span>
                    </div>
                    <div class="fst-italic text-choco small">"Saran saya didengar, kue jadi makin enak dan inovatif!"</div>
                </div>
            </div>
        </div>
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