<?php
session_start();
include('connection.php');

$id = $_GET['id'] ?? 0;

// Ambil data produk dari database
$query = mysqli_query($conn, "SELECT * FROM tb_produk WHERE id='$id'");
$product = mysqli_fetch_assoc($query);

if ($product) {
    // Jika keranjang belum ada, buat array kosong
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Jika produk sudah ada di keranjang, tambah qty
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['qty'] += 1;
    } else {
        $_SESSION['cart'][$id] = [
            'nama' => $product['nama'],
            'harga' => $product['harga'],
            'qty' => 1
        ];
    }
}

header("Location: cart.php");
exit;
?>
