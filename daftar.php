<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Daftar Barang</title>
  <link rel="stylesheet" href="style/daftar.css" />
</head>
<body>
  <div class="container">
    <div class="header">
      <h2>
        <span>📋</span>
        <span>Daftar Barang</span>
      </h2>
    </div>

    <div class="content">
      <?php if (!empty($sample_items)): ?>
        <div class="stats">
          <div class="stats-content">
            <span class="stats-icon">📊</span>
            <span>Total: <strong><?= count($sample_items) ?> barang</strong> terdaftar dalam sistem</span>
          </div>
        </div>

        <div class="search-box">
          <input type="text" class="search-input" placeholder="Cari barang atau barcode..." id="searchInput">
          <span class="search-icon">🔍</span>
        </div>

        <div class="table-container">
          <table class="list">
            <thead>
              <tr>
                <th>Barcode</th>
                <th>Nama Barang</th>
              </tr>
            </thead>
            <tbody id="itemTableBody">
              <?php foreach ($sample_items as $index => $row): ?>
                <tr>
                  <td data-label="Barcode"><?= htmlspecialchars($row['barcode']) ?></td>
                  <td data-label="Nama Barang"><?= htmlspecialchars($row['item_name']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="empty-state">
          <div class="empty-state-icon">📦</div>
          <h3>Belum Ada Barang</h3>
          <p>Silakan scan barcode untuk menambahkan barang pertama Anda</p>
          <a href="index.php" class="nav-link">
            <span>📷</span>
            <span>Mulai Scan</span>
          </a>
        </div>
      <?php endif; ?>

      <div class="navigation">
        <a href="index.php" class="nav-link">
          <span>←</span>
          <span>Scan Lagi</span>
        </a>
        <a href="input.php" class="nav-link">
          <span>➕</span>
          <span>Tambah Manual</span>
        </a>
      </div>
    </div>
  </div>

  <script>
    // Search functionality
    document.getElementById('searchInput').addEventListener('input', function() {
      const searchTerm = this.value.toLowerCase();
      const tableBody = document.getElementById('itemTableBody');
      const rows = tableBody.getElementsByTagName('tr');

      Array.from(rows).forEach(row => {
        const barcode = row.cells[0].textContent.toLowerCase();
        const itemName = row.cells[1].textContent.toLowerCase();
        
        if (barcode.includes(searchTerm) || itemName.includes(searchTerm)) {
          row.style.display = '';
          row.style.animation = 'fadeInUp 0.3s ease forwards';
        } else {
          row.style.display = 'none';
        }
      });

      // Show/hide empty state based on search results
      const visibleRows = Array.from(rows).filter(row => row.style.display !== 'none');
      if (visibleRows.length === 0 && searchTerm) {
        showNoResults();
      } else {
        hideNoResults();
      }
    });

    function showNoResults() {
      const existingNoResults = document.getElementById('noResults');
      if (existingNoResults) return;

      const noResults = document.createElement('div');
      noResults.id = 'noResults';
      noResults.className = 'empty-state';
      noResults.innerHTML = `
        <div class="empty-state-icon">🔍</div>
        <h3>Tidak Ada Hasil</h3>
        <p>Tidak ditemukan barang yang sesuai dengan pencarian Anda</p>
      `;
      
      document.querySelector('.table-container').appendChild(noResults);
    }

    function hideNoResults() {
      const noResults = document.getElementById('noResults');
      if (noResults) {
        noResults.remove();
      }
    }

    // Add keyboard navigation
    document.addEventListener('keydown', function(e) {
      if (e.key === '/') {
        e.preventDefault();
        document.getElementById('searchInput').focus();
      }
    });
  </script>
</body>
</html>
<?php 
// $conn->close(); 
?>