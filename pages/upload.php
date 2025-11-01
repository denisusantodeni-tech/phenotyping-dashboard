<?php
session_start();
include 'koneksi.php'; // pastikan koneksi ke phenotyping_db aktif

if (isset($_POST['upload'])) {
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

    // Jika data dari kamera (base64)
    if (!empty($_POST['camera_image'])) {
        $imgData = $_POST['camera_image'];
        $imgData = str_replace('data:image/png;base64,', '', $imgData);
        $imgData = str_replace(' ', '+', $imgData);
        $fileName = 'capture_' . date('Ymd_His') . '.png';
        $targetFile = $targetDir . $fileName;
        file_put_contents($targetFile, base64_decode($imgData));
    } else {
        // Jika data dari file upload biasa
        $fileName = basename($_FILES["file"]["name"]);
        $targetFile = $targetDir . $fileName;
        move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile);
    }

    if (file_exists($targetFile)) {
        $_SESSION['uploaded_file'] = $targetFile;

        // --- ANALISIS GAMBAR ---
        $image = @imagecreatefromstring(file_get_contents($targetFile));
        if (!$image) {
            echo "<p style='color:red;'>❌ Gagal membaca gambar!</p>";
            exit;
        }

        $width = imagesx($image);
        $height = imagesy($image);
        $totalPixels = $width * $height;

        $totalGLI = $totalGreen = $totalGray = $greenPixels = $count = 0;

        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                $rgb = imagecolorat($image, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;

                $gli = (2 * $g - $r - $b) / (2 * $g + $r + $b + 0.0001);
                $totalGLI += $gli;

                $greenIndex = $g / (max($r, $b, 1));
                $totalGreen += $greenIndex;

                $gray = ($r + $g + $b) / 3;
                $totalGray += $gray;

                if ($g > $r && $g > $b && $g > 80) $greenPixels++;
                $count++;
            }
        }

        $meanNDVI = round($totalGLI / $count, 3);
        $meanGreen = round($totalGreen / $count, 3);
        $meanGray = round($totalGray / $count, 2);
        $canopyCoverage = round(($greenPixels / $totalPixels) * 100, 2);
        $viabilityIndex = round(($meanNDVI + ($meanGreen / 3) + (1 - ($meanGray / 255)) + ($canopyCoverage / 100)) / 4, 3);

        if ($viabilityIndex < 0.33) $classViability = "🌱 Belum Bertunas";
        elseif ($viabilityIndex < 0.66) $classViability = "🍃 Bertunas";
        else $classViability = "🌿 Muncul Kotiledon";

        $stmt = $conn->prepare("INSERT INTO analysis_results 
            (filename, ndvi, green_index, gray_level, canopy_coverage, viability_index, class_viability)
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sddddds", $fileName, $meanNDVI, $meanGreen, $meanGray, $canopyCoverage, $viabilityIndex, $classViability);
        $stmt->execute();
        $stmt->close();

        echo "<p style='color:green;'>✅ Gambar berhasil dianalisis dan disimpan ke database!</p>";
    } else {
        echo "<p style='color:red;'>❌ Gagal menyimpan file!</p>";
    }
}
?>

<h2>📷 Upload / Ambil Gambar Tanaman</h2>

<style>
    .upload-container {
        background: #f9fff8;
        border: 1px solid #c8e6c9;
        padding: 15px;
        border-radius: 10px;
        width: 380px;
    }
    video, canvas {
        width: 100%;
        border-radius: 10px;
        border: 1px solid #ccc;
    }
    button {
        margin-top: 8px;
        padding: 8px 12px;
        background: #2e7d32;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }
    button:hover {
        background: #1b5e20;
    }
</style>

<div class="upload-container">
    <form method="post" enctype="multipart/form-data" id="uploadForm">
        <input type="file" name="file" accept="image/*" id="fileInput">
        <p style="text-align:center;">atau</p>

        <!-- Tombol untuk membuka kamera -->
        <button type="button" id="openCamera">📸 Buka Kamera</button>
        <div id="cameraSection" style="display:none; margin-top:10px;">
            <video id="camera" autoplay playsinline></video><br>
            <button type="button" id="switchCamera">🔄 Ganti Kamera</button>
            <button type="button" id="capture">📷 Ambil Foto</button>
            <canvas id="snapshot" style="display:none;"></canvas>
            <input type="hidden" name="camera_image" id="cameraImage">
        </div>

        <br>
        <button type="submit" name="upload">Unggah & Analisis</button>
    </form>
</div>

<?php
if (isset($_SESSION['uploaded_file'])) {
    echo "<h3>🖼️ Gambar terakhir:</h3>";
    echo "<img src='{$_SESSION['uploaded_file']}' width='300' style='border:1px solid #ccc;border-radius:10px;'>";
}
?>

<script>
let stream;
let usingFrontCamera = true;
const video = document.getElementById('camera');
const openCameraBtn = document.getElementById('openCamera');
const switchCameraBtn = document.getElementById('switchCamera');
const captureBtn = document.getElementById('capture');
const cameraSection = document.getElementById('cameraSection');
const cameraImageInput = document.getElementById('cameraImage');

async function startCamera() {
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
    }

    try {
        stream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: usingFrontCamera ? 'user' : 'environment' }
        });
        video.srcObject = stream;
        cameraSection.style.display = 'block';
    } catch (err) {
        alert('Kamera gagal diakses: ' + err.message);
    }
}

openCameraBtn.onclick = startCamera;

switchCameraBtn.onclick = () => {
    usingFrontCamera = !usingFrontCamera;
    startCamera();
};

captureBtn.onclick = () => {
    const canvas = document.getElementById('snapshot');
    const context = canvas.getContext('2d');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    context.drawImage(video, 0, 0);
    const dataURL = canvas.toDataURL('image/png');
    cameraImageInput.value = dataURL;
    alert('✅ Foto berhasil diambil! Klik "Unggah & Analisis" untuk memproses.');
};
</script>
