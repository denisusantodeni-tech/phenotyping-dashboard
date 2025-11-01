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

$totalGray = 0;
$histogram = array_fill(0, 256, 0);
$totalPixels = $width * $height;

for ($y = 0; $y < $height; $y++) {
    for ($x = 0; $x < $width; $x++) {
        $rgb = imagecolorat($image, $x, $y);
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;

        $gray = intval(($r + $g + $b) / 3);
        $histogram[$gray]++;
        $totalGray += $gray;
    }
}

$meanGray = round($totalGray / $totalPixels, 2);
?>

<h2>🌫️ Analisis Keabuan Daun</h2>
<img src="<?= $file ?>" width="400" style="border:1px solid #ccc; border-radius:6px;">
<p><strong>Rata-rata Keabuan:</strong> <?= $meanGray ?></p>

<canvas id="grayChart"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('grayChart').getContext('2d');
const grayData = <?= json_encode($histogram) ?>;

new Chart(ctx, {
    type: 'line',
    data: {
        labels: Array.from({length: 256}, (_, i) => i),
        datasets: [{
            label: 'Distribusi Intensitas Abu-abu (0–255)',
            data: grayData,
            borderColor: '#555',
            backgroundColor: 'rgba(160,160,160,0.2)',
            pointRadius: 0,
            fill: true,
            tension: 0.3
        }]
    },
    options: {
        plugins: {
            title: { display: true, text: 'Histogram Intensitas Keabuan' }
        },
        scales: {
            x: { title: { display: true, text: 'Level Keabuan' } },
            y: { title: { display: true, text: 'Jumlah Piksel' } }
        }
    }
});
</script>
