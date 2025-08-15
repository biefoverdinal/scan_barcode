document.addEventListener("DOMContentLoaded", async function () {
    // Ambil elemen HTML yang dibutuhkan
    const statusEl = document.getElementById('status');       // Untuk menampilkan status proses
    const videoEl = document.getElementById('camera-feed');   // Video live camera
    const toggleBtn = document.getElementById('toggle-btn');  // Tombol ganti kamera depan/belakang

    let stream = null; // Menyimpan stream kamera
    let currentFacingMode = 'environment'; // Default pakai kamera belakang
    let quaggaInitialized = false; // Penanda apakah Quagga sudah dijalankan

    // Buffer untuk menyimpan hasil scan sebelum diproses
    let resultsBuffer = [];
    const BUFFER_SIZE = 1; // Minimal jumlah deteksi sebelum dianggap valid

    // Fungsi untuk memulai kamera
    async function startCamera(facingMode) {
        stopCamera(); // Hentikan kamera sebelumnya
        resultsBuffer = []; // Reset hasil buffer

        try {
            statusEl.textContent = "Mengaktifkan kamera...";

            // Minta izin kamera dengan resolusi tinggi
            stream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: facingMode, // Kamera depan / belakang
                    width: { ideal: 1920 },
                    height: { ideal: 1080 },
                    frameRate: { ideal: 30 }
                }
            });

            // Tampilkan stream di elemen video
            videoEl.srcObject = stream;
            await videoEl.play();

            // Mulai inisialisasi Quagga untuk deteksi barcode
            await initQuaggaScanner(facingMode);
            statusEl.textContent = "Arahkan barcode ke area hijau...";

        } catch (error) {
            console.error("Camera Error:", error);
            statusEl.textContent = "Gagal mengakses kamera";
        }
    }

    // Fungsi untuk menghentikan kamera dan Quagga
    function stopCamera() {
        if (stream) {
            stream.getTracks().forEach(track => track.stop()); // Matikan semua track kamera
            stream = null;
        }
        if (quaggaInitialized) {
            Quagga.stop(); // Matikan Quagga
            quaggaInitialized = false;
        }
    }

    // Fungsi untuk inisialisasi Quagga
    async function initQuaggaScanner(facingMode) {
        return new Promise((resolve, reject) => {
            Quagga.init({
                inputStream: {
                    name: "Live",
                    type: "LiveStream",
                    target: videoEl, // Video target untuk Quagga
                    constraints: {
                        facingMode: facingMode,
                        width: { ideal: 1920 },
                        height: { ideal: 1080 }
                    },
                    // Area deteksi (hanya bagian tengah layar)
                    area: {
                        top: "5%",
                        right: "5%",
                        left: "5%",
                        bottom: "5%"
                    }
                },
                decoder: {
                    readers: [
                        // Jenis barcode yang bisa dibaca
                        "code_128_reader",
                        "ean_reader",
                        "ean_8_reader",
                        "code_39_reader",
                        "code_39_vin_reader",
                        "upc_reader",
                        "upc_e_reader",
                        "codabar_reader",
                        "i2of5_reader",
                        "2of5_reader"
                    ]
                },
                locator: {
                    patchSize: "medium",
                    halfSample: false
                },
                locate: true, // Cari posisi barcode
                numOfWorkers: navigator.hardwareConcurrency || 4, // Gunakan CPU optimal
                frequency: 15 // Kecepatan scan per detik
            }, function (err) {
                if (err) {
                    console.error("Quagga Init Error:", err);
                    statusEl.textContent = "Gagal memulai scanner";
                    reject(err);
                    return;
                }
                quaggaInitialized = true;
                Quagga.start(); // Jalankan scanner
                resolve();
            });
        });
    }

    // Event saat barcode terdeteksi
    Quagga.onDetected(function (result) {
        if (!result?.codeResult?.code) return; // Jika tidak ada hasil, abaikan

        // Ambil hasil kode dan bersihkan karakter selain huruf/angka
        const code = result.codeResult.code.replace(/[^0-9a-zA-Z]/g, '');
        resultsBuffer.push(code); // Masukkan ke buffer

        // Jika buffer sudah mencapai batas
        if (resultsBuffer.length >= BUFFER_SIZE) {
            // Ambil kode yang paling sering muncul
            const mostFrequent = resultsBuffer.sort((a, b) =>
                resultsBuffer.filter(v => v === a).length -
                resultsBuffer.filter(v => v === b).length
            ).pop();

            Quagga.stop(); // Hentikan scanner
            statusEl.textContent = `Barcode valid: ${mostFrequent}`;

            // Redirect ke halaman input dengan parameter barcode
            window.location.href = `input.php?barcode=${encodeURIComponent(mostFrequent)}`;
        } else {
            statusEl.textContent = `Mendeteksi... (${resultsBuffer.length}/${BUFFER_SIZE})`;
        }
    });

    // Tombol untuk ganti kamera
    toggleBtn.addEventListener("click", () => {
        currentFacingMode = (currentFacingMode === 'environment') ? 'user' : 'environment';
        startCamera(currentFacingMode);
    });

    // Cek apakah browser mendukung kamera
    if (!navigator.mediaDevices?.getUserMedia) {
        statusEl.textContent = "Browser tidak mendukung akses kamera";
        toggleBtn.style.display = 'none'; // Sembunyikan tombol toggle
    } else {
        startCamera(currentFacingMode); // Jalankan kamera default
    }
});
