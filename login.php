<?php
session_start();
include 'config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    if ($result && password_verify($pass, $result['password'])) {
        $_SESSION['user'] = $user;
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Red Velvet Christmas Cake Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link rel="icon" type="image/jpeg" href="hollogo.jpg">
</head>
<body class="bg-christmas">
<div class="snow"></div>
<div class="container d-flex align-items-center justify-content-center" style="min-height:100vh;">
    <div class="cake-shop-card p-5 shadow-lg rounded-4" style="max-width:400px;width:100%;">
        <div class="text-center mb-4">
            <h2 class="cake-title mb-2">Login</h2>
            <p class="text-choco">Masuk ke toko kue Holland!</p>
        </div>
        <?php if($error): ?>
            <div class="alert alert-danger text-center"><?= $error ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="mb-3">
                <label class="form-label text-choco">Username</label>
                <input type="text" name="username" class="form-control rounded-3" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label text-choco">Password</label>
                <input type="password" name="password" class="form-control rounded-3" required>
            </div>
            <button class="btn btn-redvelvet w-100 mb-2">Masuk</button>
            <div class="text-center">
                <span class="text-choco">Belum punya akun? <a href="register.php" class="text-redvelvet fw-bold">Daftar</a></span>
            </div>
        </form>
        <div class="text-center mt-3">
            <img src="https://img.icons8.com/emoji/48/000000/cupcake-emoji.png" style="width:32px;">
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    for(let i=0;i<30;i++){
        let snow = document.createElement('div');
        snow.className = 'snowflake';
        snow.style.left = Math.random()*100 + 'vw';
        snow.style.animationDuration = (Math.random()*2+3) + 's';
        snow.style.opacity = Math.random();
        snow.style.fontSize = (Math.random()*16+16) + 'px';
        snow.innerHTML = '❄️';
        document.querySelector('.snow').appendChild(snow);
    }
});
</script>
</body>
</html>