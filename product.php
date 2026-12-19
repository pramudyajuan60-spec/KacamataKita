<?php
include_once "upload_foto.php";

$pesan = "";
$error = "";
$aksi = $_GET["aksi"] ?? "";
$edit = null;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["hapus"])) {
    $id = (int) $_POST["id"];
    $gambar = basename($_POST["gambar"]);
    $stmt = $conn->prepare("DELETE FROM product WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        if (strpos($gambar, "produk-") === 0 && file_exists(__DIR__ . "/img/" . $gambar)) {
            unlink(__DIR__ . "/img/" . $gambar);
        }
        $pesan = "Hapus data sukses.";
    } else {
        $error = "Hapus data gagal.";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["simpan"])) {
    $nama = trim($_POST["nama"]);
    $kategori = $_POST["kategori"];
    $harga = (float) $_POST["harga"];
    $deskripsi = trim($_POST["deskripsi"]);
    $stok = (int) $_POST["stok"];
    $bestSeller = isset($_POST["best_seller"]) ? 1 : 0;
    $tanggal = date("Y-m-d H:i:s");
    $username = $_SESSION["username"];

    if (isset($_POST["id"]) && $_POST["id"] != "") {
        $id = (int) $_POST["id"];
        [$gambar, $error] = uploadFoto("gambar", basename($_POST["gambar_lama"]));
        if ($error == "") {
            $stmt = $conn->prepare("UPDATE product SET nama = ?, kategori = ?, harga = ?, gambar = ?, deskripsi = ?, stok = ?, best_seller = ?, tanggal = ?, username = ? WHERE id = ?");
            $stmt->bind_param("ssdssiissi", $nama, $kategori, $harga, $gambar, $deskripsi, $stok, $bestSeller, $tanggal, $username, $id);
            if ($stmt->execute()) {
                $pesan = "Update data sukses.";
                $aksi = "";
            } else {
                $error = "Update data gagal.";
            }
        }
    } else {
        [$gambar, $error] = uploadFoto("gambar", "hoodie.jpg");
        if ($error == "") {
            $stmt = $conn->prepare("INSERT INTO product (nama, kategori, harga, gambar, deskripsi, stok, best_seller, tanggal, username) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdssiiss", $nama, $kategori, $harga, $gambar, $deskripsi, $stok, $bestSeller, $tanggal, $username);
            if ($stmt->execute()) {
                $pesan = "Tambah data sukses.";
                $aksi = "";
            } else {
                $error = "Tambah data gagal.";
            }
        }
    }
}

if ($aksi == "edit" && isset($_GET["id"])) {
    $id = (int) $_GET["id"];
    $stmt = $conn->prepare("SELECT * FROM product WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
    if (!$edit) {
        $aksi = "";
        $error = "Data product tidak ditemukan.";
    }
}

$perHalaman = 5;
$total = $conn->query("SELECT COUNT(*) AS total FROM product")->fetch_assoc()["total"];
$totalHalaman = max(1, (int) ceil($total / $perHalaman));
$daftar = $conn->query("SELECT * FROM product ORDER BY tanggal DESC, id DESC LIMIT $perHalaman");
$kategoriPilihan = ["MAN", "WOMAN", "SUNGLASSES"];
?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
        <h1 class="fs-3 fw-bold mb-0">Product</h1>
        <p class="text-secondary mb-0">Kelola data product dari database kacamatakita.</p>
    </div>
    <a class="btn btn-orange" href="admin.php?page=product&aksi=tambah"><i class="bi bi-plus-lg"></i> Tambah Product</a>
</div>

<?php if ($pesan != "") { ?><div class="alert alert-success"><?= e($pesan) ?></div><?php } ?>
<?php if ($error != "") { ?><div class="alert alert-danger"><?= e($error) ?></div><?php } ?>

<?php if ($aksi == "tambah" || $aksi == "edit") { ?>
<div class="form-card mb-4">
    <h2 class="fs-5 fw-bold mb-3"><?= $aksi == "edit" ? "Edit Product" : "Tambah Product" ?></h2>
    <form method="post" enctype="multipart/form-data">
        <?php if ($edit) { ?>
        <input type="hidden" name="id" value="<?= e($edit["id"]) ?>">
        <input type="hidden" name="gambar_lama" value="<?= e($edit["gambar"]) ?>">
        <?php } ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama Product</label>
                <input type="text" class="form-control" name="nama" value="<?= e($edit["nama"] ?? "") ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Kategori</label>
                <select class="form-select" name="kategori">
                    <?php foreach ($kategoriPilihan as $kat) { ?>
                    <option value="<?= e($kat) ?>" <?= ($edit["kategori"] ?? "") == $kat ? "selected" : "" ?>><?= e($kat) ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" step="0.01" min="0" class="form-control" name="harga" value="<?= e($edit["harga"] ?? "") ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Stok</label>
                <input type="number" min="0" class="form-control" name="stok" value="<?= e($edit["stok"] ?? "10") ?>" required>
            </div>
            <div class="col-md-6">
                <div class="form-check mt-1">
                    <input class="form-check-input" type="checkbox" name="best_seller" value="1" id="bestSeller" <?= ($edit["best_seller"] ?? 0) == 1 ? "checked" : "" ?>>
                    <label class="form-check-label" for="bestSeller">Tampilkan di Best Sellers</label>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Gambar Product</label>
                <input type="file" class="form-control" name="gambar" accept=".jpg,.jpeg,.png,.webp">
                <small class="text-secondary">Kosongkan kalau tidak ganti gambar. Maksimal 2 MB.</small>
                <?php if ($edit) { ?><div class="mt-2"><img src="img/<?= e($edit["gambar"]) ?>" alt="Gambar lama" style="width:110px;height:88px;object-fit:cover;border-radius:10px"></div><?php } ?>
            </div>
            <div class="col-md-6">
                <label class="form-label">Deskripsi</label>
                <textarea class="form-control" name="deskripsi" rows="3" required><?= e($edit["deskripsi"] ?? "") ?></textarea>
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" name="simpan" class="btn btn-orange"><i class="bi bi-save"></i> Simpan</button>
            <a href="admin.php?page=product" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
<?php } ?>

<div class="form-card">
    <div class="row g-2 align-items-center mb-3">
        <div class="col-md-6"><strong>Total product: <span id="totalProduk"><?= e($total) ?></span></strong></div>
        <div class="col-md-6">
            <input type="text" class="form-control" id="searchProduk" placeholder="Search product...">
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle admin-table">
            <thead class="table-dark">
                <tr><th>No</th><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Best Seller</th><th>Aksi</th></tr>
            </thead>
            <tbody id="isiTabelProduk">
            <?php $no = 1; while ($row = $daftar->fetch_assoc()) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><img src="img/<?= e($row["gambar"]) ?>" alt="<?= e($row["nama"]) ?>"></td>
                    <td><strong><?= e($row["nama"]) ?></strong><br><small class="text-secondary">pada: <?= e($row["tanggal"]) ?><br>oleh: <?= e($row["username"]) ?></small></td>
                    <td><?= e($row["kategori"]) ?></td>
                    <td><?= formatHarga($row["harga"]) ?></td>
                    <td><?= e($row["stok"]) ?></td>
                    <td><?= $row["best_seller"] == 1 ? "Ya" : "Tidak" ?></td>
                    <td>
                        <div class="d-flex gap-1">
                            <a class="btn btn-success btn-sm" href="admin.php?page=product&aksi=edit&id=<?= e($row["id"]) ?>" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="post" onsubmit="return confirm('Hapus product ini?')">
                                <input type="hidden" name="id" value="<?= e($row["id"]) ?>">
                                <input type="hidden" name="gambar" value="<?= e($row["gambar"]) ?>">
                                <button type="submit" name="hapus" class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
    <nav>
        <ul class="pagination justify-content-end mb-0" id="paginationProduk">
            <li class="page-item disabled"><a class="page-link" href="#">First</a></li>
            <?php for ($i = 1; $i <= $totalHalaman; $i++) { ?>
            <li class="page-item <?= $i == 1 ? "active" : "" ?>"><a class="page-link page-link-ajax" href="#" data-page="<?= $i ?>"><?= $i ?></a></li>
            <?php } ?>
            <li class="page-item"><a class="page-link page-link-ajax" href="#" data-page="<?= $totalHalaman ?>">Last</a></li>
        </ul>
    </nav>
</div>
