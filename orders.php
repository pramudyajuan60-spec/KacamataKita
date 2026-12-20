<?php
// orders.php - Daftar pesanan masuk di panel admin dan ubah statusnya
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["ubah_status"])) {
    $id = (int) $_POST["id"];
    $status = $_POST["status"];
    if (in_array($status, ["Baru", "Diproses", "Dikirim", "Selesai", "Dibatalkan"])) {
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
    }
}

$pesanan = $conn->query("SELECT * FROM orders ORDER BY tanggal DESC, id DESC");
$detailPesanan = [];
$semuaItem = $conn->query("SELECT * FROM order_items ORDER BY id");
while ($row = $semuaItem->fetch_assoc()) {
    $detailPesanan[$row["order_id"]][] = $row;
}
?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h1 class="fw-bold mb-1">Notifikasi Pemesanan</h1>
        <p class="text-secondary">Pesanan dari user masuk di sini.</p>
    </div>
</div>

<?php if ($pesanan->num_rows == 0) { ?>
<div class="form-card text-center text-secondary py-5">Belum ada pesanan masuk.</div>
<?php } ?>

<?php while ($order = $pesanan->fetch_assoc()) { ?>
<div class="form-card mb-3">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div>
            <strong>Pesanan #<?= e($order["id"]) ?> - <?= e($order["nama"]) ?></strong>
            <div class="text-secondary small"><?= e($order["tanggal"]) ?> &bull; <?= e($order["no_hp"]) ?></div>
            <div class="small mt-1"><i class="bi bi-geo-alt"></i> <?= e($order["alamat"]) ?></div>
            <div class="small">Pembayaran: <strong><?= e($order["metode"]) ?></strong><?php if ($order["kartu_last4"] != "") { ?> (kartu **** <?= e($order["kartu_last4"]) ?>)<?php } ?></div>
        </div>
        <span class="badge <?= $order["status"] == "Baru" ? "text-bg-danger" : "text-bg-secondary" ?>"><?= e($order["status"]) ?></span>
    </div>
    <table class="table table-sm mt-3 mb-2">
        <thead><tr><th>Product</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead>
        <tbody>
        <?php foreach ($detailPesanan[$order["id"]] ?? [] as $item) { ?>
            <tr>
                <td><?= e($item["nama"]) ?></td>
                <td><?= formatHarga($item["harga"]) ?></td>
                <td><?= e($item["qty"]) ?></td>
                <td><?= formatHarga($item["subtotal"]) ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <strong>Total: <?= formatHarga($order["total"]) ?></strong>
        <form method="post" class="d-flex gap-2">
            <input type="hidden" name="id" value="<?= e($order["id"]) ?>">
            <select name="status" class="form-select form-select-sm" style="width:150px">
                <?php foreach (["Baru", "Diproses", "Dikirim", "Selesai", "Dibatalkan"] as $st) { ?>
                <option value="<?= $st ?>" <?= $order["status"] == $st ? "selected" : "" ?>><?= $st ?></option>
                <?php } ?>
            </select>
            <button type="submit" name="ubah_status" class="btn btn-orange btn-sm">Ubah Status</button>
        </form>
    </div>
</div>
<?php } ?>
