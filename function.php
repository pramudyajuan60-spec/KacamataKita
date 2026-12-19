<?php
function e($teks) {
    return htmlspecialchars((string) $teks, ENT_QUOTES, "UTF-8");
}

function formatHarga($harga) {
    return "Rp" . number_format((float) $harga, 0, ",", ".");
}

function bintang($rating) {
    $penuh = (int) round((float) $rating);
    $hasil = "";
    for ($i = 1; $i <= 5; $i++) {
        $hasil .= $i <= $penuh ? "★" : "☆";
    }
    return $hasil;
}
