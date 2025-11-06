<?php
require_once 'config/db.php';
require_once 'config/session.php';

requireLogin();

$product_id = $_GET['id'];
$seller_id =  getCurrentSellerId();

$stmt = $conn->prepare("DELETE FROM products WHERE id = ? AND seller_id =?");
$stmt->bind_param("ii", $product_id, $seller_id);

if ($stmt->execute()) {
    echo "<script>alert('Produk berhasil dihapus!'); window.location='dashboard.php';</script>";
} else {
    echo "<script>alert('Produk gagal dihapus!'); window.location='dashboard.php';</script>";
}

$stmt->close();
$conn->close();
?>