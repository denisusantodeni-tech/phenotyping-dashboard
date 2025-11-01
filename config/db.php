<?php
$host = "localhost";
$user = "root";
$pass = "root1234"; // ganti sesuai password kamu
$dbname = "phenotyping_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("❌ Koneksi database gagal: " . $conn->connect_error);
}
?>
