<?php
include 'config.php';

$pesanan = [];
$showForm = true;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $no_hp = trim($_POST['no_hp']);

    // Ambil pesanan user
    $stmt = $conn->prepare("SELECT * FROM pesanan WHERE nama_pemesan=? AND no_hp=? ORDER BY tanggal_pesan DESC");
    $stmt->bind_param("ss", $nama, $no_hp);
    $stmt->execute();
    $result = $stmt->get_result();
    while($row = $result->fetch_assoc()) {
        // Ambil detail kue
        $detail = [];
        $q = $conn->query("SELECT d.*, k.nama, k.gambar FROM pesanan_detail d JOIN kue k ON d.kue_id=k.id WHERE d.pesanan_id=".$row['id']);
        while($d = $q->fetch_assoc()) $detail[] = $d;
        $row['detail'] = $detail;
        $pesanan[] = $row;
    }
    $stmt->close();

    if (!$pesanan) $error = "Tidak ada riwayat pesanan ditemukan untuk data tersebut.";
    else $showForm = false;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pembelian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="icon" type="image/jpeg" href="hollogo.jpg">
    <style>
    .riwayat-card {
        background: rgba(255,255,255,0.97);
        border-radius: 24px;
        box-shadow: 0 8px 32px #d7263d33;
        border: 6px solid;
        border-image: repeating-linear-gradient(
            135deg,
            #d7263d 0 14px, #fff 14px 28px,
            #ffe066 28px 42px, #fff 42px 56px
        ) 30;
        margin-bottom: 32px;
        animation: card-pop 0.7s cubic-bezier(.68,-0.55,.27,1.55);
    }
    .riwayat-kue-img {
        width: 56px; height: 56px; object-fit:cover; border-radius: 12px; box-shadow:0 2px 8px #ffe06644;
        margin-right: 12px;
    }
    </style>
</head>
<body class="bg-christmas">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card riwayat-card p-4">
                <h2 class="cake-title mb-3 text-center">🍰 Riwayat Pembelian</h2>
                <?php if ($showForm): ?>
                <form method="post" class="row g-3 justify-content-center">
                    <div class="col-md-5">
                        <input type="text" name="nama" class="form-control" placeholder="Nama Pemesan" required>
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="no_hp" class="form-control" placeholder="No HP/WA" required>
                    </div>
                    <div class="col-md-2 d-grid">
                        <button class="btn btn-redvelvet" type="submit">Cek Riwayat</button>
                    </div>
                </form>
                <?php if ($error): ?>
                    <div class="alert alert-danger mt-3"><?= $error ?></div>
                <?php endif; ?>
                <?php endif; ?>

                <?php if (!$showForm): ?>
                    <?php foreach($pesanan as $p): ?>
                        <div class="mt-4 mb-3 p-3 rounded-4 shadow-sm" style="background:#fff9e6;">
                            <div class="mb-2">
                                <b>Tanggal:</b> <?= date('d-m-Y H:i', strtotime($p['tanggal_pesan'])) ?>
                                <span class="badge bg-<?= $p['status']=='selesai'?'success':($p['status']=='batal'?'danger':'warning') ?> ms-2"><?= ucfirst($p['status']) ?></span>
                            </div>
                            <div class="mb-2"><b>Total:</b> Rp <?= number_format($p['total'],0,',','.') ?></div>
                            <div class="mb-2"><b>Alamat:</b> <?= htmlspecialchars($p['alamat']) ?></div>
                            <div class="mb-2"><b>Pesanan:</b></div>
                            <ul class="list-unstyled">
                                <?php foreach($p['detail'] as $d): ?>
                                <li class="d-flex align-items-center mb-2">
                                    <img src="uploads/<?= $d['gambar'] ?>" class="riwayat-kue-img" alt="<?= htmlspecialchars($d['nama']) ?>">
                                    <span>
                                        <b><?= htmlspecialchars($d['nama']) ?></b> &times; <?= $d['jumlah'] ?> <br>
                                        <span class="text-choco">Rp <?= number_format($d['harga'],0,',','.') ?>/pcs</span>
                                    </span>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                    <div class="text-center mt-4">
                        <a href="riwayat.php" class="btn btn-outline-danger">Cek Riwayat Lain</a>
                        <a href="index.php" class="btn btn-redvelvet ms-2">Kembali ke Beranda</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>