<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>🌿Melon Monitoring</title>
<style>
body {
  margin: 0;
  font-family: 'Segoe UI', sans-serif;
  display: flex;
  height: 100vh;
  overflow: hidden;
}
.sidebar {
  width: 250px;
  background: #1b5e20;
  color: white;
  padding: 20px;
  display: flex;
  flex-direction: column;
}
.sidebar h2 {
  text-align: center;
  margin-bottom: 20px;
  color: #c8e6c9;
}
.sidebar ul {
  list-style: none;
  padding: 0;
}
.sidebar li {
  margin: 10px 0;
}
.sidebar a {
  color: #e8f5e9;
  text-decoration: none;
  display: block;
  padding: 10px;
  border-radius: 6px;
}
.sidebar a:hover {
  background: #2e7d32;
}
.content {
  flex: 1;
  background: #f9fbe7;
  overflow-y: auto;
  padding: 20px;
}
iframe {
  border: none;
  width: 100%;
  height: 100%;
}
</style>
</head>
<body>

<div class="sidebar">
  <h2>🌿Melon Monitoring</h2>
  <ul>
    <li><a href="pages/dashboard.php" target="content">🏠 Dashboard</a></li>
    <li><a href="pages/upload.php" target="content">📷 Upload Gambar</a></li>
    <li><a href="pages/ndvi.php" target="content">🌱 Analisis NDVI</a></li>
    <li><a href="pages/green_index.php" target="content">🍃 Analisis Kehijauan</a></li>
    <li><a href="pages/gray_level.php" target="content">🌫️ Analisis Keabuan</a></li>
    <li><a href="pages/kanopi.php" target="content">📊 Luas Kanopi</a></li>
    <li><a href="pages/viabilitas.php" target="content">🌿 Analisis Viabilitas</a></li>
    <li><a href="pages/profile.php" target="content">👤 Profil User</a></li>
  </ul>
</div>

<div class="content">
  <!-- Halaman akan dimuat di sini -->
  <iframe name="content" src="pages/dashboard.php"></iframe>
</div>

</body>
</html>
