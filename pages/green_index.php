<?php
session_start();

if (!isset($_SESSION['uploaded_file'])) {
    echo "<p style='color:red;'>⚠️ Silakan unggah gambar terlebih dahulu di menu Upload Gambar.</p>";
    return;
}

$file = $_SESSION['uploaded_file'];
$image = imagecreatefromstring(file_get_contents($file));

$width = imagesx($image);
$height = imagesy($image);

$totalGI = 0;
$count = 0;
$maxGI = 0;
$minGI = 999;

for ($y = 0; $y < $height; $y++) {
    for ($x = 0; $x < $width; $x++) {
        $rgb = imagecolorat($image, $x, $y);
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;

        $gi = ($r + $b == 0) ? 0 : $g / (($r + $b) / 2);
        $totalGI += $gi;
        $maxGI = max($maxGI, $gi);
        $minGI = min($minGI, $gi);
        $count++;
    }
}

$avgGI = round($totalGI / $count, 3);
?>

<h2>🍃 Analisis Indeks Kehijauan Daun</h2>
<img src="<?= $file ?>" width="400" style="border:1px solid #ccc; border-radius:6px;">
<p><strong>Rata-rata Green Index:</strong> <?= $avgGI ?></p>
<p><strong>Nilai Minimum:</strong> <?= number_format($minGI, 3) ?> |
<strong>Maksimum:</strong> <?= number_format($maxGI, 3) ?></p>

<canvas id="greenChart"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('greenChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Min GI', 'Rata-rata GI', 'Max GI'],
        datasets: [{
            label: 'Nilai Green Index',
            data: [<?= $minGI ?>, <?= $avgGI ?>, <?= $maxGI ?>],
            backgroundColor: ['#a5d6a7', '#66bb6a', '#2e7d32']
        }]
    },
    options: {
        scales: {
            y: { beginAtZero: true }
        },
        plugins: {
            title: { display: true, text: 'Distribusi Green Index Daun' }
        }
    }
});
</script>
