<?php
function e($teks) {
    return htmlspecialchars((string) $teks, ENT_QUOTES, "UTF-8");
}

function formatHarga($harga) {
    return "Rp" . number_format((float) $harga, 0, ",", ".");
}
