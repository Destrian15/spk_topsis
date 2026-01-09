<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "db_spk_topsis";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
// Set charset agar data muncul dengan benar
mysqli_set_charset($conn, "utf8");