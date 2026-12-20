<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "kacamatakita";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (basename($_SERVER["SCRIPT_FILENAME"]) == "koneksi.php") {
    echo "Connected successfully";
}
