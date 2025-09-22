<?php
session_start();
require 'connection.php';

if (!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];

// Ambil cart dari POST
$cart_json = $_POST['cart'] ?? null;
$cart = $cart_json ? json_decode($cart_json,true) : [];

if($_SERVER['REQUEST_METHOD'] === 'POST' && $cart){

    $total_harga = array_sum(array_map(fn($item)=> $item['price']*$item['quantity'], $cart));
    $tanggal = date("Y-m-d");

    // Simpan ke tb_transaksi
    mysqli_query($conn, "INSERT INTO tb_transaksi (id_pelanggan,tanggal,total_harga)
                         VALUES ('$user_id','$tanggal','$total_harga')");
    $id_transaksi = mysqli_insert_id($conn);

    // Simpan tiap item ke detail_transaksi dan update stok produk
    foreach($cart as $item){
        $id_produk = intval($item['id']);
        $jumlah = intval($item['quantity']);

        // Insert detail transaksi
        mysqli_query($conn, "INSERT INTO tb_detail (id_transaksi,id_produk,jumlah)
                             VALUES ('$id_transaksi','$id_produk','$jumlah')");

    }

    // Pesan Terima Kasih sebelum redirect
    echo "<script>
            alert('🎉 Terima kasih! Pesanan Anda berhasil disimpan.');
            window.location='profil.php';
          </script>";
    exit;
}
?>