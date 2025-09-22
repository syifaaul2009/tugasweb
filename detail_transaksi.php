<?php
include 'connection.php';

if(!isset($_GET['id'])) exit;

$id_transaksi = intval($_GET['id']);

// Ambil detail transaksi
$res = $conn->query("
    SELECT d.*, p.nama AS nama_produk
    FROM tb_detail_transaksi d 
    JOIN tb_produk p ON d.id_produk=p.id
    WHERE d.id_transaksi=$id_transaksi
");

echo '<table class="w-full border-collapse border">';
echo '<tr class="bg-pink-100"><th class="p-2 border">Produk</th><th class="p-2 border">Qty</th><th class="p-2 border">Subtotal</th></tr>';

$total = 0;
while($row = $res->fetch_assoc()) {
    echo '<tr>';
    echo '<td class="p-2 border">'.$row['nama_produk'].'</td>';
    echo '<td class="p-2 border text-center">'.$row['qty'].'</td>';
    echo '<td class="p-2 border">Rp'.number_format($row['subtotal'],0,',','.').'</td>';
    echo '</tr>';
    $total += $row['subtotal'];
}
echo '<tr class="font-bold"><td class="p-2 border" colspan="2">Total</td><td class="p-2 border">Rp'.number_format($total,0,',','.').'</td></tr>';
echo '</table>';
