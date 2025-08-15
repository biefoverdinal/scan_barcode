<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
        <title>Scanner Barcode</title>
        <link rel="stylesheet" href="style/index.css" />
        <!-- Quagga Library -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/quagga/0.12.1/quagga.min.js"></script>
        <!-- Script Scanner -->
        <script src="app.js"></script>
</head>
<body>
    <div id="scanner-container">
        <video id="camera-feed" playsinline></video>
        <div id="scanner-overlay">
            <div class="scan-box"></div>
            <div class="scan-line"></div>
        </div>
        <div id="status">Mengaktifkan kamera belakang...</div>
        <div class="controls">
            <button id="toggle-btn" class="btn" title="Ganti Kamera">🔄</button>
            <a href="input.php" class="btn" title="Input Manual">✏️</a>
        </div>
    </div>

</body>
</html>
