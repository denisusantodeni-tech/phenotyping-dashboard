<?php
// Deteksi otomatis: jika dijalankan di Render, pakai variabel environment
$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: 'root1234';
$db   = getenv('DB_NAME') ?: 'phenotyping_db';

// Membuat koneksi
$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("❌ Koneksi ke database gagal: " . $conn->connect_error);
} else {
    // echo "✅ Koneksi database berhasil.";
}
?>
