<?php
// login.php - Form dan proses login admin
session_start();
include "koneksi.php";

if (isset($_SESSION["username"])) {
    header("Location: admin.php");
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = md5($_POST["password"]);
    $stmt = $conn->prepare("SELECT username, nama, foto FROM user WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $hasil = $stmt->get_result();
    $row = $hasil->fetch_assoc();
    if ($row) {
        $_SESSION["username"] = $row["username"];
        $_SESSION["nama"] = $row["nama"];
        $_SESSION["foto"] = $row["foto"];
        header("Location: admin.php");
        exit;
    }
    $error = "Username atau password salah.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - KacamataKita</title>
    <link rel="icon" href="img/avatar.jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css?v=nobadge1">
</head>
<body>
    <main class="login-wrap py-5 px-3">
        <div class="login-card p-4 p-md-5 w-100">
            <div class="text-center mb-4">
                <a class="brand" href="index.php">Kacamata<span>Kita</span></a>
                <h1 class="fs-4 fw-bold mt-3">Login Admin</h1>
                <p class="text-secondary mb-0">Masuk untuk mengelola produk dan profil toko.</p>
            </div>
            <?php if ($error != "") { ?>
            <div class="alert alert-danger text-center"><?= $error ?></div>
            <?php } ?>
            <form action="login.php" method="post" autocomplete="off">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-orange w-100 btn-lg">Masuk</button>
            </form>
            <p class="text-center mt-3 mb-0"><a href="index.php">Kembali ke Toko</a></p>
        </div>
    </main>
</body>
</html>
