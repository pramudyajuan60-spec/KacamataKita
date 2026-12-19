<?php
$totalProduk = $conn->query("SELECT COUNT(*) AS total FROM product")->fetch_assoc()["total"];
$totalKategori = $conn->query("SELECT COUNT(DISTINCT kategori) AS total FROM product")->fetch_assoc()["total"];
$totalStok = $conn->query("SELECT COALESCE(SUM(stok),0) AS total FROM product")->fetch_assoc()["total"];
$totalTerjual = $conn->query("SELECT COALESCE(SUM(terjual),0) AS total FROM product")->fetch_assoc()["total"];
$terbaru = $conn->query("SELECT * FROM product ORDER BY tanggal DESC, id DESC LIMIT 5");
?>
<h1 class="fs-3 fw-bold">Selamat datang, <?= e($admin["nama"]) ?></h1>
<p class="text-secondary">Dashboard admin KacamataKita. Data di bawah ini dibaca langsung dari database kacamatakita.</p>
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="stat-card"><div class="num"><?= e($totalProduk) ?></div><div class="label"><i class="bi bi-box-seam"></i> Total Product</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><div class="num"><?= e($totalKategori) ?></div><div class="label"><i class="bi bi-grid"></i> Kategori</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><div class="num"><?= e($totalStok) ?></div><div class="label"><i class="bi bi-stack"></i> Total Stok</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><div class="num"><?= e($totalTerjual) ?></div><div class="label"><i class="bi bi-cart-check"></i> Total Terjual</div></div></div>
</div>
<div class="form-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fs-5 fw-bold mb-0">Product Terbaru</h2>
        <a class="btn btn-orange btn-sm" href="admin.php?page=product&aksi=tambah"><i class="bi bi-plus-lg"></i> Tambah Product</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle admin-table mb-0">
            <thead class="table-dark"><tr><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Terjual</th></tr></thead>
            <tbody>
            <?php while ($row = $terbaru->fetch_assoc()) { ?>
                <tr>
                    <td><img src="img/<?= e($row["gambar"]) ?>" alt="<?= e($row["nama"]) ?>"></td>
                    <td><strong><?= e($row["nama"]) ?></strong></td>
                    <td><?= e($row["kategori"]) ?></td>
                    <td><?= formatHarga($row["harga"]) ?></td>
                    <td><?= e($row["stok"]) ?></td>
                    <td><?= e($row["terjual"]) ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>
