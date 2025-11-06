<?php
require_once 'config/db.php';
require_once 'config/session.php';

$error = '';
$success = '';
$product = [];

if (isset($_SESSION['seller_id'])) {
    $seller_id = $_SESSION['seller_id'];
} else {
    die("Anda harus login.");
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $product_id = intval($_GET['id']);
} else {

    die("ID produk tidak valid.");
}

$stmt = $conn->prepare("SELECT name, description, price, stock, seller_id FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $product = $result->fetch_assoc();

    if ($product['seller_id'] != $seller_id) {
        die("Akses ditolak");
    }
} else {

    die("Produk tidak ditemukan.");
}
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST['name']));
    $description = htmlspecialchars(trim($_POST['description']));
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    //validasi seperti pada kode tambah produk sebelumnya
    if (empty($name) || empty($price) || empty($stock)) {
        $error = 'Nama produk, harga, dan stok harus diisi!';
    } elseif (!is_numeric($price) || $price <= 0) {
        $error = 'Harga harus angka positif yang valid!';
    } elseif (!is_numeric($stock) || $stock < 0) {
        $error = 'Stok harus angka positif atau nol yang valid!';
    } else {
        $update_stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, stock=? WHERE id=? AND seller_id=?");
        $update_stmt->bind_param("ssiiii", $name, $description, $price, $stock, $product_id, $seller_id);


        if ($update_stmt->execute()) {
            $success = 'Produk berhasil diperbarui!';

            $product['name'] = $name;
            $product['description'] = $description;
            $product['price'] = $price;
            $product['stock'] = $stock;

            echo "<script>alert('Produk berhasil diperbarui!'); window.location='dashboard.php';</script>";
        } else {
            $error = 'Terjadi kesalahan saat menyimpan produk!' . $update_stmt->error;
        }
        $update_stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Seller Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold">Seller Panel</h1>
            <a href="dashboard.php" class="hover:text-gray-200">Kembali ke Dashboard</a>
        </div>
    </nav>

    <div class="max-w-2xl mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Edit Produk</h2>

            <?php if ($error): ?>
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="description" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"><?php echo htmlspecialchars($product['description']); ?></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                        <input type="number" name="price" value="<?php echo htmlspecialchars($product['price']); ?>" step="0.01" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
                        <input type="number" name="stock" value="<?php echo htmlspecialchars($product['stock']); ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="submit" class="flex-1 bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition">Simpan Perubahan</button>
                    <a href="dashboard.php" class="flex-1 bg-gray-300 text-gray-700 py-2 rounded-lg font-medium hover:bg-gray-400 transition text-center">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>