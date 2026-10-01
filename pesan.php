<?php
include 'config.php';

$success = false;
$error = '';

if (!isset($_GET['id'])) {
    die('<div style="padding:2em;text-align:center;">ID kue tidak ditemukan.</div>');
}

$id = intval($_GET['id']);
$q = $conn->query("SELECT * FROM kue WHERE id=$id");
$kue = $q->fetch_assoc();
if (!$kue) {
    die('<div style="padding:2em;text-align:center;">Kue tidak ditemukan.</div>');
}

// Proses form jika ada POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $alamat = trim($_POST['alamat']);
    $no_hp = trim($_POST['no_hp']);
    $jumlah = intval($_POST['jumlah']);

    if ($jumlah < 1 || $jumlah > $kue['stok']) {
        $error = "Jumlah pesanan tidak valid!";
    } else {
        $total = $jumlah * $kue['harga'];
        // Insert ke pesanan
        $stmt = $conn->prepare("INSERT INTO pesanan (nama_pemesan, alamat, no_hp, total) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssd", $nama, $alamat, $no_hp, $total);
        $stmt->execute();
        $pesanan_id = $stmt->insert_id;
        $stmt->close();

        // Insert ke pesanan_detail
        $stmt2 = $conn->prepare("INSERT INTO pesanan_detail (pesanan_id, kue_id, jumlah, harga) VALUES (?, ?, ?, ?)");
        $stmt2->bind_param("iiid", $pesanan_id, $id, $jumlah, $kue['harga']);
        $stmt2->execute();
        $stmt2->close();

        // Update stok kue
        $conn->query("UPDATE kue SET stok = stok - $jumlah WHERE id = $id");

        $success = true;
        // Refresh data stok
        $q = $conn->query("SELECT * FROM kue WHERE id=$id");
        $kue = $q->fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesan Kue - <?= htmlspecialchars($kue['nama']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="icon" type="image/jpeg" href="hollogo.jpg">
    <style>
    body.bg-christmas {
        min-height: 100vh;
        background: linear-gradient(120deg, #fff0f5 0%, #ffe5ec 60%, #ffe066 100%);
        background-attachment: fixed;
        background-repeat: no-repeat;
        overflow-x: hidden;
    }
.pesan-card-anim {
    background: rgba(255,255,255,0.97);
    border-radius: 32px;
    box-shadow: 0 8px 32px #d7263d33;
    border: 10px solid;
    border-image: repeating-linear-gradient(
        135deg,
        #d7263d 0 16px, #fff 16px 32px
    ) 30;
    animation: card-pop 0.7s cubic-bezier(.68,-0.55,.27,1.55);
    position: relative;
    overflow: hidden;
}
.pesan-card-anim::before {
    content: none; /* Hilangkan animasi kuning */
}
@keyframes card-pop {
    0% { transform: scale(0.92) translateY(40px); opacity: 0; }
    80% { transform: scale(1.04) translateY(-8px); opacity: 1; }
    100% { transform: scale(1) translateY(0); }
}    @keyframes shine-move {
        0% { left: -60px; top: -60px;}
        100% { left: 60px; top: 20px;}
    }
    .pesan-form input:focus, .pesan-form textarea:focus {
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
    /* Animasi confetti saat sukses */
    .confetti {
        position: fixed;
        top: -20px;
        width: 12px;
        height: 18px;
        border-radius: 4px;
        opacity: 0.8;
        z-index: 2000;
        animation: confetti-fall 2.2s linear forwards;
    }
    @keyframes confetti-fall {
        to { transform: translateY(110vh) rotate(360deg);}
    }
    /* Ornamen sudut */
    .corner-decor {
        position: fixed;
        z-index: 10;
        width: 48px;
        opacity: 0.85;
        pointer-events: none;
        animation: decor-float 4s ease-in-out infinite alternate;
    }
    .corner-decor.top-left { top: 12px; left: 12px; animation-delay: 0s;}
    .corner-decor.top-right { top: 12px; right: 12px; animation-delay: 1s;}
    .corner-decor.bottom-left { bottom: 12px; left: 12px; animation-delay: 2s;}
    .corner-decor.bottom-right { bottom: 12px; right: 12px; animation-delay: 3s;}
    @keyframes decor-float {
        0% { transform: translateY(0);}
        100% { transform: translateY(-12px);}
    }
    </style>
</head>
<body class="bg-christmas">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card pesan-card-anim shadow-lg rounded-4">
                <div class="row g-0">
                    <div class="col-md-5 d-flex align-items-center justify-content-center">
                        <img src="uploads/<?= $kue['gambar'] ?>" class="img-fluid rounded-4" alt="<?= htmlspecialchars($kue['nama']) ?>" style="box-shadow:0 4px 24px #ffe06644;">
                    </div>
                    <div class="col-md-7">
                        <div class="card-body position-relative">
                            <h3 class="cake-title"><?= htmlspecialchars($kue['nama']) ?></h3>
                            <div class="mb-2 text-choco"><?= htmlspecialchars($kue['deskripsi']) ?></div>
                            <div class="mb-2 fw-bold text-redvelvet">Rp <?= number_format($kue['harga'], 0, ',', '.') ?></div>
                            <div class="mb-2"><span class="badge bg-<?= $kue['stok'] > 0 ? 'success' : 'danger' ?>"><?= $kue['stok'] > 0 ? 'Stok: '.$kue['stok'] : 'Habis' ?></span></div>
                            <?php if ($success): ?>
                                <div class="alert alert-success mt-3">Pesanan berhasil dikirim! Kami akan segera menghubungi Anda. 🎉</div>
                                <a href="index.php" class="btn btn-redvelvet mt-2">Kembali ke Beranda</a>
                                <script>
                                // Confetti animasi saat sukses
                                for(let i=0;i<40;i++){
                                    let conf = document.createElement('div');
                                    conf.className = 'confetti';
                                    conf.style.left = Math.random()*100 + 'vw';
                                    conf.style.background = ['#d7263d','#ffe066','#3cb371','#3a86ff'][Math.floor(Math.random()*4)];
                                    conf.style.animationDelay = (Math.random()*1.5)+'s';
                                    document.body.appendChild(conf);
                                    setTimeout(()=>conf.remove(), 2500);
                                }
                                </script>
                            <?php elseif ($kue['stok'] > 0): ?>
                                <?php if ($error): ?>
                                    <div class="alert alert-danger"><?= $error ?></div>
                                <?php endif; ?>
                                <form method="post" class="mt-3 pesan-form">
                                    <div class="mb-2">
                                        <input type="text" name="nama" class="form-control" placeholder="Nama Pemesan" required>
                                    </div>
                                    <div class="mb-2">
                                        <textarea name="alamat" class="form-control" placeholder="Alamat Pengiriman" required></textarea>
                                    </div>
                                    <div class="mb-2">
                                        <input type="text" name="no_hp" class="form-control" placeholder="No HP/WA" required>
                                    </div>
                                    <div class="mb-2">
                                        <input type="number" name="jumlah" class="form-control" min="1" max="<?= $kue['stok'] ?>" value="1" required>
                                        <small class="text-muted">Maksimal: <?= $kue['stok'] ?> kue</small>
                                    </div>
                                    <button type="submit" class="btn btn-redvelvet w-100">Kirim Pesanan</button>
                                </form>
                            <?php else: ?>
                                <div class="alert alert-danger mt-3">Stok habis, tidak bisa dipesan.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-3">
                <a href="index.php" class="text-redvelvet">&larr; Kembali ke daftar kue</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>