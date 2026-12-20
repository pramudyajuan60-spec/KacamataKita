<?php
// Default untuk XAMPP lokal. Di hosting, buat file config.local.php
// (salin dari config.local.example.php) berisi kredensial database hosting.
// File config.local.php tidak ikut ke Git, lihat .gitignore.
$servername = "localhost";
$username = "root";
$password = "";
$database = "kacamatakita";

if (file_exists(__DIR__ . "/config.local.php")) {
    require __DIR__ . "/config.local.php";
}

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (basename($_SERVER["SCRIPT_FILENAME"]) == "koneksi.php") {
    echo "Connected successfully";
}
