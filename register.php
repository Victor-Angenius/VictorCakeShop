<?php
include 'config.php';
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $pass2 = $_POST['password2'];
    if ($pass !== $pass2) {
        $error = "Password tidak cocok!";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
        $stmt->bind_param("s", $user);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = "Username sudah terdaftar!";
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?,?)");
            $stmt->bind_param("ss", $user, $hash);
            $stmt->execute();
            $success = "Registrasi berhasil! Silakan <a href='login.php' class='text-redvelvet fw-bold'>login</a>.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Red Velvet Christmas Cake Shop</title>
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
            <h2 class="cake-title mb-2">Daftar Akun</h2>
            <p class="text-choco">Bergabung di toko kue Holland!</p>
        </div>
        <?php if($error): ?>
            <div class="alert alert-danger text-center"><?= $error ?></div>
        <?php elseif($success): ?>
            <div class="alert alert-success text-center"><?= $success ?></div>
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
            <div class="mb-3">
                <label class="form-label text-choco">Ulangi Password</label>
                <input type="password" name="password2" class="form-control rounded-3" required>
            </div>
            <button class="btn btn-redvelvet w-100 mb-2">Daftar</button>
            <div class="text-center">
                <span class="text-choco">Sudah punya akun? <a href="login.php" class="text-redvelvet fw-bold">Login</a></span>
            </div>
        </form>
        <div class="text-center mt-3">
            <img src="https://img.icons8.com/emoji/48/000000/shortcake.png" style="width:32px;">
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