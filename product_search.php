<?php
session_start();
include "koneksi.php";
include "function.php";

$keyword = trim($_POST["keyword"] ?? "");
$kategori = trim($_POST["kategori"] ?? "");
$like = "%" . $keyword . "%";

if (isset($_POST["admin"])) {
    if (!isset($_SESSION["username"])) {
        http_response_code(403);
        exit;
    }
    $perHalaman = 5;
    $halaman = max(1, (int) ($_POST["page"] ?? 1));
    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM product WHERE nama LIKE ? OR kategori LIKE ?");
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $total = $stmt->get_result()->fetch_assoc()["total"];
    $totalHalaman = max(1, (int) ceil($total / $perHalaman));
    if ($halaman > $totalHalaman) {
        $halaman = $totalHalaman;
    }
    $offset = ($halaman - 1) * $perHalaman;
    $stmt = $conn->prepare("SELECT * FROM product WHERE nama LIKE ? OR kategori LIKE ? ORDER BY tanggal DESC, id DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("ssii", $like, $like, $perHalaman, $offset);
    $stmt->execute();
    $hasil = $stmt->get_result();

    $rows = "";
    $no = $offset + 1;
    while ($row = $hasil->fetch_assoc()) {
        $rows .= "<tr>";
        $rows .= "<td>" . $no++ . "</td>";
        $rows .= "<td><img src=\"img/" . e($row["gambar"]) . "\" alt=\"" . e($row["nama"]) . "\"></td>";
        $rows .= "<td><strong>" . e($row["nama"]) . "</strong><br><small class=\"text-secondary\">pada: " . e($row["tanggal"]) . "<br>oleh: " . e($row["username"]) . "</small></td>";
        $rows .= "<td>" . e($row["kategori"]) . "</td>";
        $rows .= "<td>" . formatHarga($row["harga"]) . "</td>";
        $rows .= "<td>" . e($row["stok"]) . "</td>";
        $rows .= "<td>" . ($row["best_seller"] == 1 ? "Ya" : "Tidak") . "</td>";
        $rows .= "<td><div class=\"d-flex gap-1\">";
        $rows .= "<a class=\"btn btn-success btn-sm\" href=\"admin.php?page=product&aksi=edit&id=" . e($row["id"]) . "\" title=\"Edit\"><i class=\"bi bi-pencil\"></i></a>";
        $rows .= "<form method=\"post\" onsubmit=\"return confirm('Hapus product ini?')\">";
        $rows .= "<input type=\"hidden\" name=\"id\" value=\"" . e($row["id"]) . "\">";
        $rows .= "<input type=\"hidden\" name=\"gambar\" value=\"" . e($row["gambar"]) . "\">";
        $rows .= "<button type=\"submit\" name=\"hapus\" class=\"btn btn-danger btn-sm\" title=\"Hapus\"><i class=\"bi bi-trash\"></i></button>";
        $rows .= "</form></div></td></tr>";
    }
    if ($rows == "") {
        $rows = "<tr><td colspan=\"8\" class=\"text-center text-secondary py-4\">Product tidak ditemukan.</td></tr>";
    }

    $pagination = "";
    $pagination .= "<li class=\"page-item " . ($halaman <= 1 ? "disabled" : "") . "\"><a class=\"page-link page-link-ajax\" href=\"#\" data-page=\"1\">First</a></li>";
    $pagination .= "<li class=\"page-item " . ($halaman <= 1 ? "disabled" : "") . "\"><a class=\"page-link page-link-ajax\" href=\"#\" data-page=\"" . max(1, $halaman - 1) . "\">&laquo;</a></li>";
    for ($i = 1; $i <= $totalHalaman; $i++) {
        $pagination .= "<li class=\"page-item " . ($i == $halaman ? "active" : "") . "\"><a class=\"page-link page-link-ajax\" href=\"#\" data-page=\"" . $i . "\">" . $i . "</a></li>";
    }
    $pagination .= "<li class=\"page-item " . ($halaman >= $totalHalaman ? "disabled" : "") . "\"><a class=\"page-link page-link-ajax\" href=\"#\" data-page=\"" . min($totalHalaman, $halaman + 1) . "\">&raquo;</a></li>";
    $pagination .= "<li class=\"page-item " . ($halaman >= $totalHalaman ? "disabled" : "") . "\"><a class=\"page-link page-link-ajax\" href=\"#\" data-page=\"" . $totalHalaman . "\">Last</a></li>";

    header("Content-Type: application/json");
    echo json_encode(["rows" => $rows, "pagination" => $pagination, "total" => (int) $total]);
    exit;
}

$petaKategori = [
    "MAN" => ["MAN", "Fashion", "Accessories"],
    "WOMAN" => ["WOMAN", "Fashion", "Beauty", "Fitness"],
    "SUNGLASSES" => ["SUNGLASSES", "Accessories"]
];
if (isset($petaKategori[$kategori])) {
    $daftar = $petaKategori[$kategori];
    $tanda = implode(",", array_fill(0, count($daftar), "?"));
    $stmt = $conn->prepare("SELECT * FROM product WHERE kategori IN ($tanda) ORDER BY tanggal DESC, id DESC");
    $stmt->bind_param(str_repeat("s", count($daftar)), ...$daftar);
} elseif ($kategori != "") {
    $stmt = $conn->prepare("SELECT * FROM product WHERE kategori = ? ORDER BY tanggal DESC, id DESC");
    $stmt->bind_param("s", $kategori);
} else {
    $stmt = $conn->prepare("SELECT * FROM product WHERE nama LIKE ? OR kategori LIKE ? ORDER BY tanggal DESC, id DESC");
    $stmt->bind_param("ss", $like, $like);
}
$stmt->execute();
$hasil = $stmt->get_result();
$ada = false;
while ($row = $hasil->fetch_assoc()) {
    $ada = true;
    echo "<div class=\"col-6 col-md-4 col-lg-3\">";
    echo "<article class=\"product-card\">";
    echo "<div class=\"thumb\"><img src=\"img/" . e($row["gambar"]) . "\" alt=\"" . e($row["nama"]) . "\">";
    echo "<button class=\"wish-btn\" type=\"button\"><i class=\"bi bi-heart\"></i></button></div>";
    echo "<div class=\"body\"><h3>" . e($row["nama"]) . "</h3>";
    echo "<small class=\"text-secondary\">" . e($row["kategori"]) . "</small>";
    echo "<div class=\"d-flex justify-content-between align-items-center mt-1\">";
    echo "<span class=\"price\">" . formatHarga($row["harga"]) . "</span>";
    echo "<button class=\"add-btn btn-add\" type=\"button\" data-id=\"" . e($row["id"]) . "\" data-nama=\"" . e($row["nama"]) . "\" data-harga=\"" . e($row["harga"]) . "\" data-gambar=\"" . e($row["gambar"]) . "\" data-deskripsi=\"" . e($row["deskripsi"]) . "\" data-stok=\"" . e($row["stok"]) . "\" data-kategori=\"" . e($row["kategori"]) . "\"><i class=\"bi bi-cart-plus\"></i></button>";
    echo "</div><div class=\"stok\">Stok: " . e($row["stok"]) . "</div>";
    echo "</div></article></div>";
}
if (!$ada) {
    echo "<div class=\"col-12 text-center text-secondary py-4\">Product tidak ditemukan.</div>";
}
