<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Barang</title>
    <link rel="stylesheet" href="style/input.css" />
</head>
<body>
    <div class="container">
        <h2>Input Data Barang</h2>
        
        <div id="message-container"></div>
        
        <form id="item-form">
            <div class="form-group">
                <label for="barcode">Barcode</label>
                <input type="text" id="barcode" name="barcode" readonly>
            </div>
            
            <div class="form-group">
                <label for="item_name">Nama Barang</label>
                <input type="text" id="item_name" name="item_name" required placeholder="Masukkan nama barang">
            </div>
            
            <button type="submit" id="submit-btn">Simpan</button>
        </form>
        
        <div class="nav-links">
            <a href="index.php">← Scan Lagi</a>
            <span class="separator">|</span>
            <a href="daftar.php">Lihat Daftar Barang</a>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Get barcode from URL
            const params = new URLSearchParams(window.location.search);
            const barcode = params.get('barcode') || '';
            document.getElementById('barcode').value = barcode;
            
            // Auto focus on item name field
            document.getElementById('item_name').focus();
            
            // Form submission
            document.getElementById('item-form').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const form = this;
                const submitBtn = document.getElementById('submit-btn');
                const messageContainer = document.getElementById('message-container');
                
                // Show loading state
                form.classList.add('loading');
                submitBtn.textContent = 'Menyimpan...';
                
                // Clear previous messages
                messageContainer.innerHTML = '';
                
                const formData = new FormData(this);
                
                fetch('save.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text())
                .then(result => {
                    // Remove loading state
                    form.classList.remove('loading');
                    submitBtn.textContent = 'Simpan';
                    
                    if (result === 'success') {
                        showMessage('Data berhasil disimpan!', 'success');
                        setTimeout(() => {
                            window.location.href = 'index.php';
                        }, 1500);
                    } else {
                        showMessage('Error: ' + result, 'error');
                    }
                })
                .catch(error => {
                    // Remove loading state
                    form.classList.remove('loading');
                    submitBtn.textContent = 'Simpan';
                    showMessage('Terjadi kesalahan: ' + error, 'error');
                });
            });
            
            // Show message function
            function showMessage(text, type) {
                const messageContainer = document.getElementById('message-container');
                messageContainer.innerHTML = `<div class="message ${type}">${text}</div>`;
                
                // Auto hide success messages
                if (type === 'success') {
                    setTimeout(() => {
                        messageContainer.innerHTML = '';
                    }, 3000);
                }
            }
            
            // Enter key handling for better UX
            document.getElementById('item_name').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    document.getElementById('item-form').dispatchEvent(new Event('submit'));
                }
            });
        });
    </script>
</body>
</html>