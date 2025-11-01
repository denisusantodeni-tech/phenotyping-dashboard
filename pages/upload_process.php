<?php
if (isset($_POST['upload'])) {
    $targetDir = "../uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = basename($_FILES["file"]["name"]);
    $targetFile = $targetDir . $fileName;

    if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
        // Redirect ke halaman NDVI di dalam iframe
        echo "<script>window.top.document.querySelector('iframe[name=content]').src = 'pages/analisis_ndvi.php?file=" . $targetFile . "';</script>";
    } else {
        echo "<p style='color:red;'>❌ Gagal mengunggah gambar!</p>";
    }
}
?>
