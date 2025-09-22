<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=checkout.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $alamat = $_POST['alamat'];
    // Simpan transaksi ke database
    echo "Transaksi berhasil untuk user: " . $_SESSION['username'] . "<br>";
    echo "Alamat pengiriman: " . htmlspecialchars($alamat);
}
