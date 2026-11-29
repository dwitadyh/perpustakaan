<?php
// koneksi.php - Koneksi ke db_perpustakaan (MySQLi procedural)
mysqli_report(MYSQLI_REPORT_OFF);

$host     = "localhost";
$username = "root";
$password = "";
$database = "db_perpustakaan";

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi gagal: " . htmlspecialchars(mysqli_connect_error()));
}
echo "koneksi berhasil";

mysqli_set_charset($koneksi, "utf8mb4");