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

$totalNDVI = 0;
$count = 0;

for ($y = 0; $y < $height; $y++) {
    for ($x = 0; $x < $width; $x++) {
        $rgb = imagecolorat($image, $x, $y);
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;

        // simulasi sederhana NDVI = (G - R) / (G + R)
        if ($g + $r != 0) {
            $ndvi = ($g - $r) / ($g + $r);
            $totalNDVI += $ndvi;
            $count++;
        }
    }
}

$ndviMean = round($totalNDVI / $count, 3);
?>

<h2>🌱 Analisis NDVI</h2>
<img src="<?= $file ?>" width="400" style="border:1px solid #ccc;">
<p><strong>Nilai NDVI rata-rata:</strong> <?= $ndviMean ?></p>
