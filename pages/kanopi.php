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

$totalPixels = $width * $height;
$leafPixels = 0;

// Buat gambar biner hitam-putih
$binary = imagecreatetruecolor($width, $height);
$white = imagecolorallocate($binary, 255, 255, 255); // daun = putih
$black = imagecolorallocate($binary, 0, 0, 0);       // bukan daun = hitam

for ($y = 0; $y < $height; $y++) {
    for ($x = 0; $x < $width; $x++) {
        $rgb = imagecolorat($image, $x, $y);
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;

        // deteksi area daun berdasarkan dominasi hijau
        if ($g > $r && $g > $b && $g > 80) {
            imagesetpixel($binary, $x, $y, $white);
            $leafPixels++;
        } else {
            imagesetpixel($binary, $x, $y, $black);
        }
    }
}

$greenPercent = round(($leafPixels / $totalPixels) * 100, 2);

// Simpan hasil citra biner sementara
$binaryPath = 'uploads/binary_preview.png';
imagepng($binary, $binaryPath);
?>

<style>
h2 { color: #2e7d32; }
.image-container {
    display: flex;
    flex-direction: column;
    align-items: center;
}
.result-info {
    margin-top: 1rem;
    background: #f8fff4;
    border-radius: 8px;
    padding: 1rem;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
.chart-container {
    width: 320px;
    margin: 1.5rem auto;
}
</style>

<h2>🌿 Analisis Luas Kanopi Daun</h2>

<div class="image-container">
    <h3>Citra Biner (Segmentasi Daun)</h3>
    <img src="<?= $binaryPath ?>?v=<?= time() ?>" alt="Binary Image" width="60%" style="border-radius:8px; border:2px solid #ddd;">
    
    <div class="result-info">
        <p><strong>Persentase Area Daun:</strong> <?= $greenPercent ?>%</p>
        <p><strong>Total Piksel Daun:</strong> <?= number_format($leafPixels) ?> dari <?= number_format($totalPixels) ?></p>
    </div>

    <div class="chart-container">
        <canvas id="canopyChart"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('canopyChart').getContext('2d');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Daun (Hijau)', 'Non-Daun'],
        datasets: [{
            data: [<?= $leafPixels ?>, <?= $totalPixels - $leafPixels ?>],
            backgroundColor: ['#4caf50', '#c8e6c9']
        }]
    },
    options: {
        plugins: {
            legend: { position: 'bottom' },
            title: { display: true, text: 'Proporsi Area Kanopi Daun' }
        }
    }
});
</script>
