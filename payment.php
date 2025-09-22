<?php
session_start();
require 'connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'pelanggan') {
    header("Location: login.php?redirect=checkout.php");
    exit;
}

if (isset($_POST['bayar'])) {
    $user_id = $_SESSION['user_id'];
    $total = $_POST['total'];
    $metode = $_POST['metode'];
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);

    // Simpan transaksi ke database
    mysqli_query($conn, "INSERT INTO tb_transaksi (id_pelanggan, total_harga, metode, catatan, tanggal, status) 
                         VALUES ('$user_id', '$total', '$metode', '$catatan', NOW(), 'Menunggu Pembayaran')");

    $id_transaksi = mysqli_insert_id($conn);

    // Hapus keranjang setelah checkout
    mysqli_query($conn, "DELETE FROM tb_keranjang WHERE id_user='$user_id'");

    // Tampilkan instruksi pembayaran
    if ($metode == "transfer") {
        echo "<h2>Instruksi Pembayaran</h2>";
        echo "<p>Silakan transfer sebesar <b>Rp" . number_format($total, 0, ',', '.') . "</b> ke:</p>";
        echo "<p>Bank BCA - 123456789 a/n PT Contoh</p>";
        echo "<p>Setelah transfer, konfirmasi ke admin via WhatsApp.</p>";
    } elseif ($metode == "cod") {
        echo "<h2>Pesanan COD</h2>";
        echo "<p>Pesanan Anda akan diproses dan dibayar saat barang sampai.</p>";
    }

    echo "<br><a href='invoice.php?id=$id_transaksi'>Lihat Invoice</a>";
} else {
    header("Location: checkout.php");
    exit;
}
