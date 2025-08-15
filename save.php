<?php
// save.php
include 'koneksi.php';

$barcode   = $_POST['barcode'] ?? '';
$item_name = $_POST['item_name'] ?? '';

if (!$barcode || !$item_name) {
    echo "error: missing field";
    exit;
}

// gunakan prepared statement
$stmt = $conn->prepare("INSERT INTO items (barcode, item_name) VALUES (?, ?)
                        ON DUPLICATE KEY UPDATE item_name = VALUES(item_name)");
if (!$stmt) {
    echo "error: " . $conn->error;
    exit;
}
$stmt->bind_param("ss", $barcode, $item_name);
if ($stmt->execute()) {
    echo "success";
} else {
    echo "error: " . $stmt->error;
}
$stmt->close();
$conn->close();
?>
