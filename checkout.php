<?php
// checkout.php - Proses checkout, harga dihitung ulang di server lalu pesanan dicatat
include "koneksi.php";
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);
if (!$data) {
    echo json_encode(["sukses" => false, "pesan" => "Data tidak valid."]);
    exit;
}

$nama = trim($data["nama"] ?? "");
$alamat = trim($data["alamat"] ?? "");
$noHp = trim($data["no_hp"] ?? "");
$metode = trim($data["metode"] ?? "");
$items = $data["items"] ?? [];

if ($nama == "" || $alamat == "" || $noHp == "") {
    echo json_encode(["sukses" => false, "pesan" => "Nama, alamat, dan nomor HP wajib diisi."]);
    exit;
}
if (!in_array($metode, ["Credit Card", "COD"])) {
    echo json_encode(["sukses" => false, "pesan" => "Pilih metode pembayaran dulu."]);
    exit;
}
if (count($items) == 0) {
    echo json_encode(["sukses" => false, "pesan" => "Keranjang masih kosong."]);
    exit;
}

$kartuLast4 = "";
if ($metode == "Credit Card") {
    $nomorKartu = preg_replace("/\D/", "", $data["nomor_kartu"] ?? "");
    $expiry = trim($data["expiry_kartu"] ?? "");
    $cvv = preg_replace("/\D/", "", $data["cvv_kartu"] ?? "");
    if ($nomorKartu == "" || $expiry == "" || $cvv == "") {
        echo json_encode(["sukses" => false, "pesan" => "Data Credit Card wajib diisi."]);
        exit;
    }
    $kartuLast4 = substr($nomorKartu, -4);
}

$conn->begin_transaction();
$total = 0;
$detail = [];
foreach ($items as $item) {
    $id = (int) ($item["id"] ?? 0);
    $qty = (int) ($item["qty"] ?? 0);
    if ($id <= 0 || $qty <= 0) {
        $conn->rollback();
        echo json_encode(["sukses" => false, "pesan" => "Item tidak valid."]);
        exit;
    }
    $stmt = $conn->prepare("SELECT id, nama, harga, stok FROM product WHERE id = ? FOR UPDATE");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $produk = $stmt->get_result()->fetch_assoc();
    if (!$produk) {
        $conn->rollback();
        echo json_encode(["sukses" => false, "pesan" => "Product tidak ditemukan."]);
        exit;
    }
    if ($produk["stok"] < $qty) {
        $conn->rollback();
        echo json_encode(["sukses" => false, "pesan" => "Stok " . $produk["nama"] . " tidak cukup. Sisa stok: " . $produk["stok"]]);
        exit;
    }
    $subtotal = $produk["harga"] * $qty;
    $total += $subtotal;
    $detail[] = [$produk["id"], $produk["nama"], $produk["harga"], $qty, $subtotal];
}

$stmt = $conn->prepare("INSERT INTO orders (nama, alamat, no_hp, metode, kartu_last4, total, status, tanggal) VALUES (?, ?, ?, ?, ?, ?, 'Baru', NOW())");
$stmt->bind_param("sssssd", $nama, $alamat, $noHp, $metode, $kartuLast4, $total);
$stmt->execute();
$orderId = $conn->insert_id;

foreach ($detail as $d) {
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, nama, harga, qty, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisdid", $orderId, $d[0], $d[1], $d[2], $d[3], $d[4]);
    $stmt->execute();
    $stmt = $conn->prepare("UPDATE product SET stok = stok - ?, terjual = terjual + ? WHERE id = ?");
    $stmt->bind_param("iii", $d[3], $d[3], $d[0]);
    $stmt->execute();
}

$conn->commit();
echo json_encode(["sukses" => true, "pesan" => "Pesanan berhasil dibuat.", "order_id" => $orderId, "total" => $total]);
