<?php
// upload_foto.php - Helper upload gambar produk dan foto profil
function uploadFoto($field, $gambarLama = "") {
    if (!isset($_FILES[$field]) || $_FILES[$field]["error"] == UPLOAD_ERR_NO_FILE) {
        return [$gambarLama, ""];
    }
    if ($_FILES[$field]["error"] != UPLOAD_ERR_OK) {
        return [$gambarLama, "Upload gambar gagal."];
    }
    if ($_FILES[$field]["size"] > 2 * 1024 * 1024) {
        return [$gambarLama, "Ukuran gambar maksimal 2 MB."];
    }
    $ekstensi = strtolower(pathinfo($_FILES[$field]["name"], PATHINFO_EXTENSION));
    $boleh = ["jpg", "jpeg", "png", "webp"];
    if (!in_array($ekstensi, $boleh)) {
        return [$gambarLama, "Format gambar harus JPG, PNG, atau WEBP."];
    }
    $namaBaru = uniqid("produk-", true) . "." . $ekstensi;
    if (!move_uploaded_file($_FILES[$field]["tmp_name"], __DIR__ . "/img/" . $namaBaru)) {
        return [$gambarLama, "Gambar gagal disimpan ke folder img."];
    }
    if (strpos(basename($gambarLama), "produk-") === 0 && file_exists(__DIR__ . "/img/" . basename($gambarLama))) {
        unlink(__DIR__ . "/img/" . basename($gambarLama));
    }
    return [$namaBaru, ""];
}
