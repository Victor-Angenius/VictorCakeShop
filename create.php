<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kue</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="icon" type="image/jpeg" href="hollogo.jpg">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h1 class="mb-4">Tambah Kue</h1>
    <form action="create.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Kue</label>
            <input type="text" class="form-control" id="nama" name="nama" required>
        </div>
        <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" class="form-control" id="harga" name="harga" required>
        </div>
        <div class="mb-3">
            <label for="stok" class="form-label">Stok</label>
            <input type="number" class="form-control" id="stok" name="stok" required>
        </div>
        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label for="gambar" class="form-label">Gambar Kue</label>
            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Kue</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];
    $gambar = $_FILES['gambar']['name'];
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($gambar);

    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
        $stmt = $conn->prepare("INSERT INTO kue (nama, harga, stok, deskripsi, gambar) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sdiis", $nama, $harga, $stok, $deskripsi, $gambar);
        if ($stmt->execute()) {
            echo "<div class='alert alert-success mt-3'>Kue berhasil ditambahkan!</div>";
        } else {
            echo "<div class='alert alert-danger mt-3'>Terjadi kesalahan saat menambahkan kue.</div>";
        }
        $stmt->close();
    } else {
        echo "<div class='alert alert-danger mt-3'>Gambar gagal diupload.</div>";
    }
}
?>
</body>
</html>