<?php
// admin.php - Kerangka panel admin, memilih halaman dari parameter ?page=
session_start();
include "koneksi.php";
include "function.php";

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

$page = $_GET["page"] ?? "dashboard";
if (!in_array($page, ["dashboard", "product", "profile", "orders"])) {
    $page = "dashboard";
}

$stmt = $conn->prepare("SELECT username, nama, email, foto FROM user WHERE username = ?");
$stmt->bind_param("s", $_SESSION["username"]);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin KacamataKita</title>
    <link rel="icon" href="img/avatar.jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css?v=nobadge1">
</head>
<body class="admin-body">
    <nav class="admin-nav sticky-top">
        <div class="container py-3 d-flex align-items-center justify-content-between gap-3 flex-wrap">
            <a class="brand text-white" href="admin.php">Kacamata<span>Kita</span></a>
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <a href="admin.php?page=dashboard" class="<?= $page == "dashboard" ? "active" : "" ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a href="admin.php?page=product" class="<?= $page == "product" ? "active" : "" ?>"><i class="bi bi-box-seam"></i> Product</a>
                <a href="admin.php?page=orders" class="<?= $page == "orders" ? "active" : "" ?>"><i class="bi bi-bell"></i> Notifikasi Pemesanan<?php $jmlBaru = $conn->query("SELECT COUNT(*) AS total FROM orders WHERE status = 'Baru'")->fetch_assoc()["total"]; if ($jmlBaru > 0) { ?> <span class="badge text-bg-danger"><?= $jmlBaru ?></span><?php } ?></a>
                <a href="admin.php?page=profile" class="<?= $page == "profile" ? "active" : "" ?>"><i class="bi bi-person-gear"></i> Edit Profil</a>
                <a href="index.php"><i class="bi bi-shop"></i> Lihat Toko</a>
                <span class="d-flex align-items-center gap-2">
                    <img class="admin-avatar" src="img/<?= e($admin["foto"]) ?>" alt="Foto admin">
                    <strong><?= e($admin["nama"]) ?></strong>
                </span>
                <a class="btn btn-orange btn-sm" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>
    <main class="container py-4">
        <?php
        if ($page == "product") {
            include "product.php";
        } elseif ($page == "orders") {
            include "orders.php";
        } elseif ($page == "profile") {
            include "profile.php";
        } else {
            include "dashboard.php";
        }
        ?>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
    $(document).ready(function () {
        var halaman = 1;
        function muatProduk() {
            $.ajax({
                url: "product_search.php",
                type: "POST",
                dataType: "json",
                data: { admin: 1, keyword: $("#searchProduk").val(), page: halaman },
                success: function (result) {
                    $("#isiTabelProduk").html(result.rows);
                    $("#paginationProduk").html(result.pagination);
                    $("#totalProduk").text(result.total);
                }
            });
        }
        $("#searchProduk").on("keyup", function () {
            halaman = 1;
            muatProduk();
        });
        $(document).on("click", ".page-link-ajax", function (e) {
            e.preventDefault();
            halaman = $(this).data("page");
            muatProduk();
        });
    });
    </script>
</body>
</html>
