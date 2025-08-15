// input.js
document.addEventListener("DOMContentLoaded", function () {
    const params = new URLSearchParams(window.location.search);
    const barcode = params.get('barcode') || '';
    const barcodeInput = document.getElementById('barcode');
    const form = document.getElementById('item-form');

    barcodeInput.value = barcode;

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(form);

        fetch('save.php', {
            method: 'POST',
            body: formData
        })
            .then(res => res.text())
            .then(text => {
                if (text.trim() === 'success') {
                    alert('Data berhasil disimpan!');
                    // kembali ke scanner untuk scan berikutnya
                    window.location.href = 'index.html';
                } else {
                    alert('Gagal menyimpan: ' + text);
                }
            })
            .catch(err => {
                console.error(err);
                alert('Terjadi kesalahan koneksi.');
            });
    });
});
