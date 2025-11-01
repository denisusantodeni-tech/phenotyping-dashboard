<?php
// =============================
// 1️⃣  KONEKSI DATABASE
// =============================
$host = "localhost";
$user = "root";
$pass = "root1234";  // ganti sesuai password kamu di MariaDB
$db   = "phenotyping_db"; // pastikan nama DB sama dengan yang kamu buat

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("<p style='color:red;'>❌ Koneksi database gagal: " . $conn->connect_error . "</p>");
}

// =============================
// 2️⃣  AMBIL DATA ANALISIS
// =============================
$result = $conn->query("SELECT * FROM analysis_results ORDER BY created_at DESC LIMIT 20");
$dataLog = [];
while ($row = $result->fetch_assoc()) {
    $dataLog[] = $row;
}

// Jika tidak ada data
if (count($dataLog) == 0) {
    echo "<p style='color:red;'>⚠️ Belum ada hasil analisis. Silakan unggah gambar di menu <strong>Upload Gambar</strong>.</p>";
    exit;
}

// Data terbaru
$latest = $dataLog[0];

// Siapkan data untuk grafik
$labels = array_reverse(array_column($dataLog, 'created_at'));
$ndviData = array_reverse(array_map('floatval', array_column($dataLog, 'ndvi')));
$viabilityData = array_reverse(array_map('floatval', array_column($dataLog, 'viability_index')));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Analisis Tanaman</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body {
    font-family: "Segoe UI", sans-serif;
    background: #f3f6f4;
    margin: 20px;
}
h2 {
    color: #1b5e20;
}
.dashboard {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: nowrap;
    margin-bottom: 20px;
}
.card {
    flex: 1;
    background: #ffffff;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    padding: 10px;
    text-align: center;
}
.card h3 {
    font-size: 0.9rem;
    color: #2e7d32;
    margin-bottom: 5px;
}
.card p {
    font-size: 1.2rem;
    font-weight: bold;
    margin: 0;
    color: #1b5e20;
}
.chart-container {
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    padding: 15px;
    margin-top: 20px;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    font-size: 0.9rem;
}
th, td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: center;
}
th {
    background-color: #c8e6c9;
    color: #1b5e20;
}
tr:nth-child(even) {
    background-color: #f9f9f9;
}
</style>
</head>
<body>

<h2>📊 Dashboard Analisis Tanaman</h2>

<div class="dashboard">
    <div class="card">
        <h3>🌿 NDVI</h3>
        <p><?= number_format($latest['ndvi'], 3) ?></p>
    </div>
    <div class="card">
        <h3>🍃 Indeks Kehijauan</h3>
        <p><?= number_format($latest['green_index'], 3) ?></p>
    </div>
    <div class="card">
        <h3>🌫️ Keabuan</h3>
        <p><?= number_format($latest['gray_level'], 3) ?></p>
    </div>
    <div class="card">
        <h3>🌳 Kanopi</h3>
        <p><?= number_format($latest['canopy_coverage'], 2) ?>%</p>
    </div>
    <div class="card">
        <h3>🌱 Viabilitas</h3>
        <p><?= number_format($latest['viability_index'], 3) ?></p>
    </div>
</div>

<div class="chart-container">
    <canvas id="viabilityChart" height="120"></canvas>
</div>

<h3 style="margin-top:1.5rem;">🔍 Kelas Viabilitas Saat Ini:</h3>
<p style="font-size:1.2rem; color:#1b5e20; font-weight:bold;">
    <?= htmlspecialchars($latest['class_viability']) ?>
</p>

<h3>🧾 Riwayat Analisis</h3>
<table>
    <tr>
        <th>Tanggal</th>
        <th>NDVI</th>
        <th>Kehijauan</th>
        <th>Keabuan</th>
        <th>Kanopi (%)</th>
        <th>Viabilitas</th>
        <th>Kelas</th>
    </tr>
    <?php foreach ($dataLog as $row): ?>
    <tr>
        <td><?= $row['created_at'] ?></td>
        <td><?= number_format($row['ndvi'], 3) ?></td>
        <td><?= number_format($row['green_index'], 3) ?></td>
        <td><?= number_format($row['gray_level'], 3) ?></td>
        <td><?= number_format($row['canopy_coverage'], 2) ?></td>
        <td><?= number_format($row['viability_index'], 3) ?></td>
        <td><?= htmlspecialchars($row['class_viability']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<script>
const ctx = document.getElementById('viabilityChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [
            {
                label: 'NDVI',
                data: <?= json_encode($ndviData) ?>,
                borderColor: 'rgba(67,160,71,1)',
                tension: 0.3,
                fill: false
            },
            {
                label: 'Viabilitas',
                data: <?= json_encode($viabilityData) ?>,
                borderColor: 'rgba(56,142,60,1)',
                backgroundColor: 'rgba(129,199,132,0.3)',
                tension: 0.3,
                fill: true
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'top' },
            title: { display: true, text: '📈 Tren NDVI dan Viabilitas Harian' }
        },
        scales: {
            y: { beginAtZero: true, max: 1 }
        }
    }
});
</script>

</body>
</html>
