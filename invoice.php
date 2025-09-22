<?php
session_start();
require 'connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'pelanggan') {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("ID Transaksi tidak ditemukan.");
}

$id_transaksi = intval($_GET['id']);

// Ambil data transaksi
$query = mysqli_query($conn, "
    SELECT t.*, u.nama, u.email, u.alamat, u.hp 
    FROM tb_transaksi t
    JOIN tb_users u ON t.id_pelanggan = u.id
    WHERE t.id_transaksi = '$id_transaksi'
");
$transaksi = mysqli_fetch_assoc($query);

if (!$transaksi) {
    die("Transaksi tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice #<?= $transaksi['id_transaksi'] ?></title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@600&family=Quicksand:wght@500&display=swap');

        body { 
            font-family: 'Quicksand', sans-serif; 
            background: #fff0f5; 
            padding: 40px; 
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 3px dashed #ffb6d9;
            border-radius: 25px;
            background: #fff;
            box-shadow: 0 8px 25px rgba(255,182,193,0.4);
            position: relative;
        }
        .ribbon {
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            background: #ff7eb9;
            color: #fff;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 16px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .ribbon::before, .ribbon::after {
            content: "🎀";
            margin: 0 8px;
        }
        h2 { 
            text-align:center; 
            color:#ff4f8b; 
            margin: 50px 0 20px 0; 
            font-family: 'Nunito', sans-serif;
        }
        table { width: 100%; line-height: 1.8; }
        td { padding: 5px; vertical-align: top; font-size: 14px; }
        th { font-size: 15px; }
        .total { 
            font-weight: bold; 
            color:#ff4f8b; 
            font-size: 18px; 
            background:#fff0f5;
        }
        table.invoice {
            border: 2px solid #ffb6d9;
            border-radius: 12px;
            overflow: hidden;
        }
        table.invoice th {
            background: #ffe4f0;
            padding: 10px;
        }
        table.invoice td {
            padding: 10px;
            text-align:center;
        }
        .btn-box {
            text-align:center;
            margin-top: 25px;
        }
        .btn-print {
            display: inline-block;
            margin: 5px;
            padding: 12px 22px;
            background: #ff7eb9;
            color: #fff;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
            box-shadow: 0 5px 10px rgba(255,126,185,0.4);
            transition: all 0.3s ease;
        }
        .btn-print:hover {
            background:#ff4f8b;
            transform: scale(1.05);
        }
        .btn-back {
            background:#bbb;
        }
        p.note {
            text-align:center;
            margin-top:20px;
            color:#666;
            font-size: 14px;
        }
    </style>
</head>
<body>
<div class="invoice-box">
    <div class="ribbon">Invoice</div>
    <h2>🧾 Invoice Transaksi</h2>
    <table>
        <tr>
            <td><b>👤 Nama:</b> <?= htmlspecialchars($transaksi['nama']) ?></td>
            <td><b>📅 Tanggal:</b> <?= $transaksi['tanggal'] ?></td>
        </tr>
        <tr>
            <td><b>📧 Email:</b> <?= htmlspecialchars($transaksi['email']) ?></td>
            <td><b>📱 No HP:</b> <?= htmlspecialchars($transaksi['hp']) ?></td>
        </tr>
        <tr>
            <td colspan="2"><b>🏠 Alamat:</b> <?= htmlspecialchars($transaksi['alamat']) ?></td>
        </tr>
    </table>

    <hr style="border:1px dashed #ffb6d9; margin:20px 0;">

    <table class="invoice" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <th>Deskripsi</th>
            <th>Total</th>
        </tr>
        <tr>
            <td>🛍 Pesanan Produk/Jasa</td>
            <td>Rp <?= number_format($transaksi['total_harga'], 0, ',', '.') ?></td>
        </tr>
        <tr>
            <td class="total">TOTAL</td>
            <td class="total">Rp <?= number_format($transaksi['total_harga'], 0, ',', '.') ?></td>
        </tr>
    </table>

    <p class="note">Terima kasih sudah belanja di toko kami 💕<br>Semoga hari kamu penuh warna 🎀✨</p>

   <div class="btn-box">
    <a href="#" onclick="window.print()" class="btn-print">🖨 Cetak Invoice</a>
    <a href="profil.php" class="btn-print btn-back">⬅ Kembali</a>
   </div>
</div>
</body>
</html>
