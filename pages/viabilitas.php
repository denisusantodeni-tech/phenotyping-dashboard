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

for ($y = 0; $y < $height; $y++) {
    for ($x = 0; $x < $width; $x++) {
        $rgb = imagecolorat($image, $x, $y);
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;

        $gi = ($r + $b == 0) ? 0 : $g / (($r + $b) / 2);
        $totalGI += $gi;
        $count++;
    }
}

$avgGI = round($totalGI / $count, 3);

// Tentukan kelas viabilitas
if ($avgGI < 0.8) {
    $kelas = "🌰 Belum Bertunas";
    $nilai = 40;
} elseif ($avgGI < 1.2) {
    $kelas = "🌱 Bertunas";
    $nilai = 70;
} else {
    $kelas = "☘️ Muncul Kotiledon";
    $nilai = 90;
}

// Simulasi perkembangan viabilitas selama 7 hari
$viabilitas = [];
for ($i = 0; $i < 7; $i++) {
    $viabilitas[] = round($nilai + rand(-5, 5), 1);
}
?>

<h2>🌿 Analisis Viabilitas Tanaman</h2>
<img src="<?= $file ?>" width="400" style="border:1px solid #ccc; border-radius:6px;">
<p><strong>Rata-rata Green Index:</strong> <?= $avgGI ?></p>
<p><strong>Kelas Viabilitas:</strong> <?= $kelas ?></p>

<canvas id="viabilityChart"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('viabilityChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Hari 1','Hari 2','Hari 3','Hari 4','Hari 5','Hari 6','Hari 7'],
        datasets: [{
            label: 'Tingkat Viabilitas (%)',
            data: <?= json_encode($viabilitas) ?>,
            borderColor: '#388e3c',
            backgroundColor: 'rgba(76,175,80,0.2)',
            fill: true,
            tension: 0.4,
            pointRadius: 5
        }]
    },
    options: {
        plugins: {
            title: { display: true, text: 'Perkembangan Viabilitas Selama 7 Hari' }
        },
        scales: {
            y: { min: 0, max: 100, title: { display: true, text: 'Persentase (%)' } }
        }
    }
});
</script>
